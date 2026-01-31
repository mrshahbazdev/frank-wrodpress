<?php

function aikb_chat_shortcode()
{
    $color = get_option('aikb_brand_color', '#0ea5e9');
    $welcome = get_option('aikb_welcome_msg', 'Hello! Ask me anything about our documents.');
    ?>
    <style>
        :root {
            --aikb-brand:
                <?php echo esc_html($color); ?>
            ;
        }

        #aikb-chat-header,
        #aikb-chat-toggle,
        #aikb-send,
        .aikb-message.user,
        #aikb-lead-submit {
            background-color: var(--aikb-brand) !important;
            color: #fff;
        }
    </style>

    <div id="aikb-chat-toggle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
    </div>

    <div id="aikb-chat-widget">
        <div id="aikb-chat-header">
            <span>Support Assistant</span>
            <span style="cursor:pointer;"
                onclick="document.getElementById('aikb-chat-widget').classList.remove('open'); document.getElementById('aikb-chat-toggle').style.display='flex'">✕</span>
        </div>
        <div id="aikb-messages">
            <div class="aikb-message agent"><?php echo esc_html($welcome); ?></div>
        </div>

        <!-- Lead Capture Form (Overlay) -->
        <div id="aikb-lead-form">
            <p>Please enter your details to start chatting.</p>
            <input type="text" id="aikb-lead-name" placeholder="Your Name" required />
            <input type="email" id="aikb-lead-email" placeholder="Your Email" required />
            <button id="aikb-lead-submit">Start Chat</button>
        </div>

        <div id="aikb-input-area" style="display:none;"> <!-- Hidden until lead captured -->
            <input type="text" id="aikb-input" placeholder="Type a message..." />
            <button id="aikb-send">Send</button>
        </div>
    </div>
    <?php
}
add_shortcode('ai_knowledge_chat', 'aikb_chat_shortcode');
