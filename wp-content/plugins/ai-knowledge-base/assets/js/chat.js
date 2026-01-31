jQuery(document).ready(function ($) {
    var thread_id = null;
    var user_email = localStorage.getItem('aikb_user_email') || '';

    // Init UI based on lead status
    if (user_email) {
        $('#aikb-lead-form').hide();
        $('#aikb-input-area').css('display', 'flex'); // using flex from css
    }

    $('#aikb-lead-submit').on('click', function () {
        var name = $('#aikb-lead-name').val();
        var email = $('#aikb-lead-email').val();
        if (name && email) {
            localStorage.setItem('aikb_user_name', name);
            localStorage.setItem('aikb_user_email', email);
            user_email = email;

            $('#aikb-lead-form').slideUp();
            $('#aikb-input-area').slideDown().css('display', 'flex');

            // Send Lead to Backend
            $.post(aikb_data.ajax_url, {
                action: 'aikb_capture_lead',
                name: name,
                email: email,
                nonce: aikb_data.nonce
            });

        } else {
            alert('Please fill in all fields.');
        }
    });

    $('#aikb-chat-toggle').on('click', function () {
        $(this).hide();
        $('#aikb-chat-widget').addClass('open');
    });

    function appendMessage(text, sender) {
        var cls = sender === 'user' ? 'user' : 'agent';

        // Parse Smart Actions
        if (sender === 'agent') {
            text = text.replace(/\[ACTION:(\{.*?\})\]/g, function (match, json) {
                try {
                    var action = JSON.parse(json);
                    return '<br><a href="' + action.url + '" target="_blank" class="aikb-action-btn">' + action.label + '</a>';
                } catch (e) { return ''; }
            });
        }

        $('#aikb-messages').append('<div class="aikb-message ' + cls + '">' + text + '</div>');
        $('#aikb-messages').scrollTop($('#aikb-messages')[0].scrollHeight);
    }

    function sendMessage() {
        var msg = $('#aikb-input').val();
        if (!msg) return;

        $('#aikb-input').val('');
        appendMessage(msg, 'user');

        var $btn = $('#aikb-send');
        $btn.prop('disabled', true);
        $('#aikb-messages').append('<div class="aikb-typing">AI is thinking...</div>');

        $.ajax({
            url: aikb_data.ajax_url,
            type: 'POST',
            data: {
                action: 'aikb_chat_message',
                message: msg,
                user_email: user_email, // Send email for logs
                thread_id: thread_id,
                nonce: aikb_data.nonce
            },
            success: function (response) {
                $('.aikb-typing').remove();
                if (response.success) {
                    thread_id = response.data.thread_id;
                    appendMessage(response.data.reply, 'agent');
                } else {
                    appendMessage('Error: ' + response.data, 'agent');
                }
            },
            error: function () {
                $('.aikb-typing').remove();
                appendMessage('Network error.', 'agent');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    }

    $('#aikb-send').on('click', sendMessage);
    $('#aikb-input').on('keypress', function (e) {
        if (e.which == 13) sendMessage();
    });
});
