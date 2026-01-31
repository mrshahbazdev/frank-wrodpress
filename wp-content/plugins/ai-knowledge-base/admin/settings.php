<?php

function aikb_admin_menu()
{
    add_menu_page(
        'AI Knowledge Base',
        'AI Knowledge Base',
        'manage_options',
        'aikb-settings',
        'aikb_settings_page',
        'dashicons-book',
        30
    );
    add_submenu_page(
        'aikb-settings',
        'Chat Logs',
        'Chat Logs',
        'manage_options',
        'aikb-logs',
        'aikb_logs_page' // Function in logs.php
    );
}
add_action('admin_menu', 'aikb_admin_menu');

function aikb_register_settings()
{
    register_setting('aikb_options', 'aikb_openai_key');
    register_setting('aikb_options', 'aikb_assistant_id');
    register_setting('aikb_options', 'aikb_system_instructions');

    // Branding
    register_setting('aikb_options', 'aikb_brand_color');
    register_setting('aikb_options', 'aikb_welcome_msg');

    // Sales / Business
    register_setting('aikb_options', 'aikb_notification_email');
    register_setting('aikb_options', 'aikb_smart_actions');
}
add_action('admin_init', 'aikb_register_settings');

function aikb_settings_page()
{
    // Enqueue Media Uploader
    wp_enqueue_media();
    ?>
    <div class="wrap">
        <h1>AI Knowledge Base Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('aikb_options'); ?>
            <?php do_settings_sections('aikb_options'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">OpenAI API Key</th>
                    <td>
                        <input type="password" name="aikb_openai_key"
                            value="<?php echo esc_attr(get_option('aikb_openai_key')); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">System Instructions</th>
                    <td>
                        <textarea name="aikb_system_instructions" rows="5" cols="50" class="large-text code"
                            placeholder="e.g. You are a helpful support agent for [Company Name]. Answer clearly based ONLY on the provided files."><?php echo esc_textarea(get_option('aikb_system_instructions')); ?></textarea>
                        <p class="description">Define how the AI should behave (Persona, Tone, Rules).</p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Brand Color</th>
                    <td>
                        <input type="color" name="aikb_brand_color"
                            value="<?php echo esc_attr(get_option('aikb_brand_color', '#0ea5e9')); ?>" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Welcome Message</th>
                    <td>
                        <input type="text" name="aikb_welcome_msg"
                            value="<?php echo esc_attr(get_option('aikb_welcome_msg', 'Hello! Ask me anything about our documents.')); ?>"
                            class="large-text" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Notification Email</th>
                    <td>
                        <input type="email" name="aikb_notification_email"
                            value="<?php echo esc_attr(get_option('aikb_notification_email', get_option('admin_email'))); ?>"
                            class="regular-text" />
                        <p class="description">Receive an instant alert when a new lead starts a chat.</p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Smart Actions (JSON)</th>
                    <td>
                        <textarea name="aikb_smart_actions" rows="6" cols="50" class="large-text code"
                            placeholder='[{"trigger":"pricing","label":"View Pricing","url":"/pricing"},{"trigger":"book","label":"Book Call","url":"/book"}]'><?php echo esc_textarea(get_option('aikb_smart_actions')); ?></textarea>
                        <p class="description">Enter a JSON array of actions. Triggers are keywords/intents. The AI will
                            show these buttons when relevant.</p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Assistant ID</th>
                    <td>
                        <input type="text" name="aikb_assistant_id"
                            value="<?php echo esc_attr(get_option('aikb_assistant_id')); ?>" class="regular-text"
                            readonly />
                        <p class="description">This is generated automatically when you train the agent.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>

        <hr>

        <h2>Training Data</h2>
        <p>Upload PDF, CSV, or Text files to train your AI agent.</p>

        <div style="margin-bottom: 20px;">
            <button id="aikb_select_files" class="button">Select Files to Train</button>
            <div id="aikb_file_list" style="margin-top: 10px;"></div>
            <input type="hidden" id="aikb_attachment_ids" name="aikb_attachment_ids" />
        </div>

        <button id="aikb_train_btn" class="button button-primary button-large">Train Agent Now</button>
        <p id="aikb_train_status" style="margin-top: 10px; font-weight: bold;"></p>

        <script>
            jQuery(document).ready(function ($) {
                var file_frame;
                var attachment_ids = [];

                $('#aikb_select_files').on('click', function (event) {
                    event.preventDefault();

                    if (file_frame) {
                        file_frame.open();
                        return;
                    }

                    file_frame = wp.media.frames.file_frame = wp.media({
                        title: 'Select Knowledge Base Files',
                        button: {
                            text: 'Use Files'
                        },
                        multiple: true
                    });

                    file_frame.on('select', function () {
                        var selection = file_frame.state().get('selection');
                        $('#aikb_file_list').empty();
                        attachment_ids = [];

                        selection.map(function (attachment) {
                            attachment = attachment.toJSON();
                            $('#aikb_file_list').append('<div>' + attachment.filename + ' (' + attachment.type + ')</div>');
                            attachment_ids.push(attachment.id);
                        });
                    });

                    file_frame.open();
                });

                $('#aikb_train_btn').on('click', function (e) {
                    e.preventDefault();
                    if (attachment_ids.length === 0) {
                        alert('Please select files first.');
                        return;
                    }

                    var $btn = $(this);
                    var $status = $('#aikb_train_status');

                    $btn.prop('disabled', true);
                    $status.text('Uploading to OpenAI and Indexing (Vector Store)... This may take a minute.');

                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'aikb_train_agent',
                            attachments: attachment_ids,
                            nonce: '<?php echo wp_create_nonce("aikb_admin_nonce"); ?>'
                        },
                        success: function (response) {
                            if (response.success) {
                                $status.html('<span style="color:green">' + response.data + '</span>');
                                setTimeout(function () { location.reload(); }, 2000);
                            } else {
                                $status.html('<span style="color:red">Error: ' + response.data + '</span>');
                                $btn.prop('disabled', false);
                            }
                        },
                        error: function () {
                            $status.text('Server Error');
                            $btn.prop('disabled', false);
                        }
                    });
                });
            });
        </script>
    </div>
    <?php
}
