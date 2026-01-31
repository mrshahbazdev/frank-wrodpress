<?php

function aikb_logs_page()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'aikb_chat_logs';

    // Check if table exists, if not create (Self-repair)
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        aikb_create_db_table();
    }

    $logs = $wpdb->get_results("SELECT * FROM $table_name ORDER BY timestamp DESC LIMIT 100");
    ?>
    <div class="wrap">
        <h1>Chat History & Logs</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th width="15%">Time</th>
                    <th width="20%">User (Email)</th>
                    <th width="10%">Role</th>
                    <th width="55%">Message</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="4">No chats yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td>
                                <?php echo esc_html($log->timestamp); ?>
                            </td>
                            <td>
                                <?php echo esc_html($log->user_email ?: 'Anonymous'); ?>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $log->sender === 'user' ? 'info' : 'success'; ?>"
                                    style="background: <?php echo $log->sender === 'user' ? '#e0f2fe' : '#dcfce7'; ?>; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 11px; text-transform: uppercase;">
                                    <?php echo esc_html($log->sender); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo esc_html($log->message); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}
