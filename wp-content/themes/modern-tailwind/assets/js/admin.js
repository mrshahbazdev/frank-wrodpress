jQuery(document).ready(function ($) {
    // Tabbed Interface Logic
    $('.simbra-nav-tab-wrapper a').on('click', function (e) {
        e.preventDefault();
        // Switch Tabs
        $('.simbra-nav-tab-wrapper a').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');

        // Show/Hide Sections
        var targetGroup = $(this).data('target');
        $('.simbra-settings-section').hide();
        $('#' + targetGroup).show();

        // Save state to localStorage to persist on reload
        localStorage.setItem('simbra_active_tab', targetGroup);
    });

    // Restore active tab on page load
    var activeTab = localStorage.getItem('simbra_active_tab');
    if (activeTab && $('#' + activeTab).length) {
        $('.simbra-nav-tab-wrapper a[data-target="' + activeTab + '"]').click();
    } else {
        // Default to first tab
        $('.simbra-nav-tab-wrapper a:first').click();
    }

    // Media Uploader Logic
    $('.simbra-upload-btn').click(function (e) {
        e.preventDefault();
        var button = $(this);
        var inputId = button.data('input');
        var previewId = button.data('preview');

        var customUploader = wp.media({
            title: 'Select Image',
            button: {
                text: 'Use this Image'
            },
            multiple: false
        }).on('select', function () {
            var attachment = customUploader.state().get('selection').first().toJSON();
            $('#' + inputId).val(attachment.url);
            $('#' + previewId).html('<img src="' + attachment.url + '" style="max-width:100px; height:auto; display:block; margin-bottom:10px;">');
        }).open();
    });

    // Remove Image Logic
    $(document).on('click', '.simbra-remove-img', function (e) {
        e.preventDefault();
        var wrapper = $(this).closest('.simbra-img-preview-wrapper');
        wrapper.find('input').val('');
        wrapper.find('.simbra-img-preview').html('');
    });
});
