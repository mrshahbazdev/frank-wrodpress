<?php
/**
 * OpenAI Integration for Modern Tailwind Theme
 *
 * @package Modern_Tailwind
 */

// 1. Settings Page
function modern_tailwind_openai_menu()
{
    add_theme_page(
        'Theme AI Settings',
        'Theme AI',
        'manage_options',
        'modern-tailwind-ai',
        'modern_tailwind_openai_settings_page'
    );
}
add_action('admin_menu', 'modern_tailwind_openai_menu');

function modern_tailwind_openai_register_settings()
{
    register_setting('modern_tailwind_openai_options', 'modern_tailwind_openai_key');
}
add_action('admin_init', 'modern_tailwind_openai_register_settings');

function modern_tailwind_openai_settings_page()
{
    ?>
    <div class="wrap">
        <h1>Theme AI Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('modern_tailwind_openai_options'); ?>
            <?php do_settings_sections('modern_tailwind_openai_options'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">OpenAI API Key</th>
                    <td>
                        <input type="password" name="modern_tailwind_openai_key"
                            value="<?php echo esc_attr(get_option('modern_tailwind_openai_key')); ?>"
                            class="regular-text" />
                        <p class="description">Get your API key from <a href="https://platform.openai.com/account/api-keys"
                                target="_blank">OpenAI</a>.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// 2. Meta Box
function modern_tailwind_ai_add_meta_box()
{
    $screens = ['post', 'page']; // Add 'post' and 'page' support
    foreach ($screens as $screen) {
        add_meta_box(
            'modern_tailwind_ai_box',
            'AI Content Generator',
            'modern_tailwind_ai_meta_box_callback',
            $screen,
            'side', // Position in sidebar
            'high'
        );
    }
}
add_action('add_meta_boxes', 'modern_tailwind_ai_add_meta_box');

function modern_tailwind_ai_meta_box_callback($post)
{
    ?>
    <div style="margin-top: 10px;">
        <label for="mt_ai_prompt" style="display:block; margin-bottom: 5px;"><strong>Enter Prompt:</strong></label>
        <textarea id="mt_ai_prompt" rows="4" style="width:100%; box-sizing:border-box;"
            placeholder="e.g. Write an intro about modern web design..."></textarea>
        <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
            <button type="button" id="mt_ai_generate_btn" class="button button-primary button-large">Generate
                Content</button>
            <span id="mt_ai_status" style="margin-left: 10px; color: #666;"></span>
        </div>
        <p class="description" style="margin-top:5px;">Content will be appended to the editor.</p>
    </div>
    <script>
        jQuery(document).ready(function ($) {
            $('#mt_ai_generate_btn').on('click', function (e) {
                e.preventDefault();
                var prompt = $('#mt_ai_prompt').val();
                if (!prompt) {
                    alert('Please enter a prompt');
                    return;
                }

                var $btn = $(this);
                var $status = $('#mt_ai_status');

                $btn.prop('disabled', true);
                $status.text('Generating...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'generate_ai_content',
                        prompt: prompt,
                        security: '<?php echo wp_create_nonce("mt_ai_nonce"); ?>'
                    },
                    success: function (response) {
                        if (response.success) {
                            var content = response.data;

                            // Insert into Gutenberg (Block Editor)
                            if (typeof wp !== 'undefined' && wp.data && wp.data.select('core/block-editor')) {
                                var block = wp.blocks.createBlock('core/paragraph', { content: content });
                                wp.data.dispatch('core/block-editor').insertBlocks(block);
                            }
                            // Insert into Classic Editor (TinyMCE)
                            else if (typeof tinyMCE !== 'undefined' && tinyMCE.activeEditor && !tinyMCE.activeEditor.isHidden()) {
                                tinyMCE.activeEditor.insertContent(content);
                            }
                            // Fallback to Textarea
                            else {
                                var $content = $('#content');
                                $content.val($content.val() + "\n\n" + content);
                            }

                            $status.text('Done!');
                            $('#mt_ai_prompt').val('');
                        } else {
                            alert('Error: ' + response.data);
                            $status.text('Failed.');
                        }
                    },
                    error: function () {
                        alert('Connection error');
                        $status.text('Error.');
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });
        });
    </script>
    <?php
}

// 3. AJAX Handler
function modern_tailwind_ajax_generate_content()
{
    check_ajax_referer('mt_ai_nonce', 'security');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Permission denied');
    }

    $prompt = sanitize_text_field($_POST['prompt']);
    $api_key = get_option('modern_tailwind_openai_key');

    if (empty($api_key)) {
        wp_send_json_error('API Key is missing. Please set it in Appearance > Theme AI.');
    }

    $body = [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful assistant writing content for a WordPress website. Output HTML formatted text.'],
            ['role' => 'user', 'content' => $prompt]
        ],
        'temperature' => 0.7,
    ];

    $args = [
        'body' => json_encode($body),
        'headers' => [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $api_key,
        ],
        'timeout' => 60,
    ];

    $response = wp_remote_post('https://api.openai.com/v1/chat/completions', $args);

    if (is_wp_error($response)) {
        wp_send_json_error($response->get_error_message());
    }

    $response_body = wp_remote_retrieve_body($response);
    $data = json_decode($response_body, true);

    if (isset($data['error'])) {
        wp_send_json_error($data['error']['message']);
    }

    if (isset($data['choices'][0]['message']['content'])) {
        wp_send_json_success($data['choices'][0]['message']['content']);
    } else {
        wp_send_json_error('Unknown error from OpenAI');
    }
}
add_action('wp_ajax_generate_ai_content', 'modern_tailwind_ajax_generate_content');
