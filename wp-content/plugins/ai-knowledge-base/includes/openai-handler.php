<?php

class AIKB_OpenAI_Handler
{

    private $api_key;

    public function __construct()
    {
        $this->api_key = get_option('aikb_openai_key');
        add_action('wp_ajax_aikb_train_agent', array($this, 'ajax_train_agent'));
        add_action('wp_ajax_aikb_chat_message', array($this, 'ajax_chat_message'));
        add_action('wp_ajax_nopriv_aikb_chat_message', array($this, 'ajax_chat_message'));
        add_action('wp_ajax_aikb_capture_lead', array($this, 'ajax_capture_lead'));
        add_action('wp_ajax_nopriv_aikb_capture_lead', array($this, 'ajax_capture_lead'));
    }

    private function log_message($msg, $sender, $email = '')
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'aikb_chat_logs';
        $wpdb->insert(
            $table_name,
            array(
                'timestamp' => current_time('mysql'),
                'user_email' => sanitize_email($email),
                'sender' => $sender,
                'message' => $msg
            )
        );
    }

    private function request($endpoint, $method = 'GET', $body = null)
    {
        $url = 'https://api.openai.com/v1/' . $endpoint;
        $args = array(
            'method' => $method,
            'headers' => array(
                'Authorization' => 'Bearer ' . $this->api_key,
                'Content-Type' => 'application/json',
                'OpenAI-Beta' => 'assistants=v2',
            ),
            'timeout' => 60,
        );
        if ($body) {
            $args['body'] = json_encode($body);
        }

        $response = wp_remote_request($url, $args);

        if (is_wp_error($response)) {
            return $response;
        }

        return json_decode(wp_remote_retrieve_body($response), true);
    }

    // 1. Upload File & Create Vector Store
    public function ajax_train_agent()
    {
        check_ajax_referer('aikb_admin_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }

        $attachment_ids = isset($_POST['attachments']) ? array_map('intval', $_POST['attachments']) : array();
        if (empty($attachment_ids)) {
            wp_send_json_error('No files selected');
        }

        // A. Upload files to OpenAI
        $openai_file_ids = array();
        foreach ($attachment_ids as $id) {
            $path = get_attached_file($id);
            if (!file_exists($path)) {
                continue;
            }

            // Use cURL for multipart/form-data because wp_remote_post is tricky with it
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.openai.com/v1/files',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer ' . $this->api_key
                ),
                CURLOPT_POSTFIELDS => array(
                    'purpose' => 'assistants',
                    'file' => new CURLFile($path)
                )
            ));
            $response = curl_exec($curl);
            curl_close($curl);

            $data = json_decode($response, true);
            if (isset($data['id'])) {
                $openai_file_ids[] = $data['id'];
            }
        }

        if (empty($openai_file_ids)) {
            wp_send_json_error('Failed to upload files to OpenAI');
        }

        // B. Create Vector Store
        $vs_response = $this->request('vector_stores', 'POST', array(
            'name' => 'Knowledge Base Store - ' . date('Y-m-d H:i:s'),
            'file_ids' => $openai_file_ids
        ));

        if (!isset($vs_response['id'])) {
            wp_send_json_error('Failed to create Vector Store: ' . json_encode($vs_response));
        }
        $vs_id = $vs_response['id'];

        // C. Create Assistant (or update)
        $assistant_id = get_option('aikb_assistant_id');
        $instructions = get_option('aikb_system_instructions');
        if (empty($instructions)) {
            $instructions = 'You are a helpful assistant. Use the attached files to answer user questions. If the answer is not in the files, say you do not know.';
        }

        // Inject Smart Actions Instructions
        $actions_json = get_option('aikb_smart_actions');
        if (!empty($actions_json)) {
            $instructions .= "\n\nIMPORTANT: You have access to the following 'Smart Actions'. If the user's intent matches a trigger, you MUST append the exact JSON string `[ACTION:{\"label\":\"...\",\"url\":\"...\"}]` to your response. Do not markdown format it. Actions: " . $actions_json;
        }

        $assistant_body = array(
            'model' => 'gpt-4o',
            'name' => 'Knowledge Base Agent',
            'instructions' => $instructions,
            'tools' => array(array('type' => 'file_search')),
            'tool_resources' => array(
                'file_search' => array(
                    'vector_store_ids' => array($vs_id)
                )
            )
        );

        if ($assistant_id) {
            $ass_response = $this->request('assistants/' . $assistant_id, 'POST', $assistant_body);
        } else {
            $ass_response = $this->request('assistants', 'POST', $assistant_body);
        }

        if (isset($ass_response['id'])) {
            update_option('aikb_assistant_id', $ass_response['id']);
            update_option('aikb_vector_store_id', $vs_id);
            wp_send_json_success('Training Complete! Assistant ID: ' . $ass_response['id']);
        } else {
            wp_send_json_error('Failed to create assistant: ' . json_encode($ass_response));
        }
    }

    // 2. Chat Logic (Thread -> Run -> Poll)
    public function ajax_chat_message()
    {
        check_ajax_referer('aikb_nonce', 'nonce');

        $message = sanitize_text_field($_POST['message']);
        $email = isset($_POST['user_email']) ? sanitize_email($_POST['user_email']) : '';
        $thread_id = isset($_POST['thread_id']) ? sanitize_text_field($_POST['thread_id']) : '';
        $assistant_id = get_option('aikb_assistant_id');

        // LOG USER MESSAGE
        $this->log_message($message, 'user', $email);

        if (!$assistant_id) {
            wp_send_json_error('Assistant not configured.');
        }

        // Create Thread if new
        if (empty($thread_id)) {
            $thread_res = $this->request('threads', 'POST');
            if (!isset($thread_res['id'])) {
                wp_send_json_error('Failed to create thread');
            }
            $thread_id = $thread_res['id'];
        }

        // Add Message
        $this->request('threads/' . $thread_id . '/messages', 'POST', array(
            'role' => 'user',
            'content' => $message
        ));

        // Run
        $run_res = $this->request('threads/' . $thread_id . '/runs', 'POST', array(
            'assistant_id' => $assistant_id
        ));

        if (!isset($run_res['id'])) {
            wp_send_json_error('Failed to run assistant');
        }
        $run_id = $run_res['id'];

        // Poll for completion (Simple polling for MVP)
        $attempts = 0;
        while ($attempts < 30) {
            sleep(1);
            $check = $this->request('threads/' . $thread_id . '/runs/' . $run_id);
            if ($check['status'] === 'completed') {
                // Get messages
                $msgs = $this->request('threads/' . $thread_id . '/messages');
                $reply = $msgs['data'][0]['content'][0]['text']['value'];

                // Remove citations for cleaner output if needed, or process them
                $reply = preg_replace('/【\d+:\d+†source】/', '', $reply);

                // LOG AI RESPONSE
                $this->log_message($reply, 'agent', $email);

                wp_send_json_success(array(
                    'reply' => $reply,
                    'thread_id' => $thread_id
                ));
                exit;
            }
            if ($check['status'] === 'failed') {
                wp_send_json_error('Run failed');
            }
            $attempts++;
        }

        wp_send_json_error('Timeout waiting for response');
    }

    // 3. Lead Capture Email
    public function ajax_capture_lead()
    {
        check_ajax_referer('aikb_nonce', 'nonce');

        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);

        if (empty($email)) {
            wp_send_json_error('Email required');
        }

        $to = get_option('aikb_notification_email', get_option('admin_email'));
        $subject = 'New AI Lead: ' . $name;
        $message = "A new lead has started a chat.\n\nName: $name\nEmail: $email\nTime: " . current_time('mysql');
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        wp_mail($to, $subject, $message, $headers);

        wp_send_json_success('Lead captured');
    }
}

new AIKB_OpenAI_Handler();
