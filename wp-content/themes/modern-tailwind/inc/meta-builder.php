<?php
/**
 * Page Builder Meta Box
 *
 * @package Modern_Tailwind
 */

function simbra_add_builder_meta_box()
{
    add_meta_box(
        'simbra_page_builder',
        'Simbra Page Builder',
        'simbra_render_builder_meta_box',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'simbra_add_builder_meta_box');

function simbra_render_builder_meta_box($post)
{
    wp_nonce_field('simbra_builder_save', 'simbra_builder_nonce');

    // Get current values
    $sections = get_post_meta($post->ID, '_simbra_sections', true) ?: [];

    // Helper to check if section is active
    $is_active = function ($start) use ($sections) {
        return in_array($start, $sections);
    };

    // Helper for input fields
    $get_val = function ($key) use ($post) {
        return esc_attr(get_post_meta($post->ID, $key, true));
    };
    ?>
    <div class="simbra-builder-wrapper">
        <p class="description">Select sections to include on this page. Configure their content below (leave empty to use
            Theme Options defaults).</p>

        <!-- Section Toggles -->
        <div class="simbra-builder-toggles">
            <label><input type="checkbox" name="simbra_sections[]" value="hero" <?php checked($is_active('hero')); ?>> Hero
                Section</label> <br>
            <label><input type="checkbox" name="simbra_sections[]" value="services" <?php checked($is_active('services')); ?>> Services Section</label> <br>
            <label><input type="checkbox" name="simbra_sections[]" value="about" <?php checked($is_active('about')); ?>>
                About Section</label> <br>
            <label><input type="checkbox" name="simbra_sections[]" value="process" <?php checked($is_active('process')); ?>>
                Process Section</label> <br>
            <label><input type="checkbox" name="simbra_sections[]" value="cta" <?php checked($is_active('cta')); ?>> CTA
                Section</label>
        </div>

        <hr>

        <!-- Hero Settings -->
        <div class="simbra-builder-group" data-section="hero">
            <h3>Hero Settings</h3>
            <p>
                <label>Hero Title:</label><br>
                <input type="text" name="simbra_build_hero_title" value="<?php echo $get_val('simbra_build_hero_title'); ?>"
                    class="widefat">
            </p>
            <p>
                <label>Hero Tagline:</label><br>
                <input type="text" name="simbra_build_hero_tagline"
                    value="<?php echo $get_val('simbra_build_hero_tagline'); ?>" class="widefat">
            </p>
            <p>
                <label>Hero Subtitle:</label><br>
                <textarea name="simbra_build_hero_subtitle" class="widefat"
                    rows="2"><?php echo $get_val('simbra_build_hero_subtitle'); ?></textarea>
            </p>
            <p>
                <label>Hero Background Image:</label><br>
                <input type="text" name="simbra_build_hero_bg" id="simbra_build_hero_bg"
                    value="<?php echo $get_val('simbra_build_hero_bg'); ?>" class="widefat">
                <button type="button" class="button simbra-upload-btn-meta" data-target="simbra_build_hero_bg">Select
                    Image</button>
            </p>
        </div>

        <!-- Services Settings -->
        <div class="simbra-builder-group" data-section="services">
            <h3>Services Settings</h3>
            <p><em>Note: Individual Service items are best managed via Theme Options for consistency, or we can add repeated
                    fields here later. For now, this toggle enables the standard Services Grid.</em></p>
        </div>

        <!-- About Settings -->
        <div class="simbra-builder-group" data-section="about">
            <h3>About Settings</h3>
            <p>
                <label>About Title:</label><br>
                <input type="text" name="simbra_build_about_title"
                    value="<?php echo $get_val('simbra_build_about_title'); ?>" class="widefat">
            </p>
            <p>
                <label>About Text:</label><br>
                <textarea name="simbra_build_about_text" class="widefat"
                    rows="3"><?php echo $get_val('simbra_build_about_text'); ?></textarea>
            </p>
            <p>
                <label>About Image:</label><br>
                <input type="text" name="simbra_build_about_img" id="simbra_build_about_img"
                    value="<?php echo $get_val('simbra_build_about_img'); ?>" class="widefat">
                <button type="button" class="button simbra-upload-btn-meta" data-target="simbra_build_about_img">Select
                    Image</button>
            </p>
        </div>

        <!-- Process Settings -->
        <div class="simbra-builder-group" data-section="process">
            <h3>Process Settings</h3>
            <p><em>Enables the 3-Step Process section.</em></p>
        </div>

        <!-- CTA Settings -->
        <div class="simbra-builder-group" data-section="cta">
            <h3>CTA Settings</h3>
            <p>
                <label>CTA Title:</label><br>
                <input type="text" name="simbra_build_cta_title" value="<?php echo $get_val('simbra_build_cta_title'); ?>"
                    class="widefat">
            </p>
            <p>
                <label>CTA Text:</label><br>
                <textarea name="simbra_build_cta_text" class="widefat"
                    rows="2"><?php echo $get_val('simbra_build_cta_text'); ?></textarea>
            </p>
            <p>
                <label>CTA Button Text:</label><br>
                <input type="text" name="simbra_build_cta_btn" value="<?php echo $get_val('simbra_build_cta_btn'); ?>"
                    class="widefat">
            </p>
        </div>

    </div>
    <script>
        jQuery(document).ready(function ($) {
            // Simple Toggle Logic
            function toggleGroups() {
                $('.simbra-builder-toggles input').each(function () {
                    var val = $(this).val();
                    var group = $('.simbra-builder-group[data-section="' + val + '"]');
                    if ($(this).is(':checked')) {
                        group.show();
                    } else {
                        group.hide();
                    }
                });
            }
            $('.simbra-builder-toggles input').on('change', toggleGroups);
            toggleGroups(); // Init

            // Meta Uploader
            $('.simbra-upload-btn-meta').click(function (e) {
                e.preventDefault();
                var button = $(this);
                var targetId = button.data('target');

                var customUploader = wp.media({
                    title: 'Select Image',
                    button: { text: 'Use this Image' },
                    multiple: false
                }).on('select', function () {
                    var attachment = customUploader.state().get('selection').first().toJSON();
                    $('#' + targetId).val(attachment.url);
                }).open();
            });
        });
    </script>
    <style>
        .simbra-builder-wrapper {
            margin-top: 10px;
        }

        .simbra-builder-toggles label {
            margin-right: 15px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 5px;
        }

        .simbra-builder-group {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
        }

        .simbra-builder-group h3 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
    </style>
    <?php
}

function simbra_save_builder_meta($post_id)
{
    if (!isset($_POST['simbra_builder_nonce']) || !wp_verify_nonce($_POST['simbra_builder_nonce'], 'simbra_builder_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        return;
    if (!current_user_can('edit_page', $post_id))
        return;

    // Save Sections (Array)
    if (isset($_POST['simbra_sections'])) {
        update_post_meta($post_id, '_simbra_sections', array_map('sanitize_text_field', $_POST['simbra_sections']));
    } else {
        delete_post_meta($post_id, '_simbra_sections');
    }

    // Save Content Fields
    $fields = [
        'simbra_build_hero_title',
        'simbra_build_hero_tagline',
        'simbra_build_hero_subtitle',
        'simbra_build_hero_bg',
        'simbra_build_about_title',
        'simbra_build_about_text',
        'simbra_build_about_img',
        'simbra_build_cta_title',
        'simbra_build_cta_text',
        'simbra_build_cta_btn'
    ];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field])); // sanitize_textarea_field for proper text areas ideally, but text work for now
        }
    }
}
add_action('save_post', 'simbra_save_builder_meta');
