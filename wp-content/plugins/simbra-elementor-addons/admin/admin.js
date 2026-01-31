jQuery(document).ready(function ($) {
    var mediaUploader;

    $('#simbra-upload-logo').click(function (e) {
        e.preventDefault();

        // If the uploader object has already been created, reopen the dialog
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        // Extend the wp.media object
        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Logo',
            button: {
                text: 'Choose Logo'
            },
            multiple: false
        });

        // When a file is selected, grab the URL and set it as the text field's value
        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#simbra_logo_url').val(attachment.url);
            $('#simbra-logo-preview').attr('src', attachment.url).show();
        });

        // Open the uploader dialog
        mediaUploader.open();
    });
});
