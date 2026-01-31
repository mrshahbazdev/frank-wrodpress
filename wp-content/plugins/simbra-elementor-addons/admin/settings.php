<?php
if (!defined('ABSPATH')) {
    exit;
}

function simbra_register_settings()
{
    // Identity
    register_setting('simbra_options', 'simbra_company_name');
    register_setting('simbra_options', 'simbra_logo_url');
    register_setting('simbra_options', 'simbra_phone');
    register_setting('simbra_options', 'simbra_email');
    register_setting('simbra_options', 'simbra_address');

    // SEO
    register_setting('simbra_options', 'simbra_seo_desc');
    register_setting('simbra_options', 'simbra_opening_hours');

    // Homepage Content
    register_setting('simbra_options', 'simbra_hero_title');
    register_setting('simbra_options', 'simbra_hero_subtitle');
    register_setting('simbra_options', 'simbra_hero_bg');
    register_setting('simbra_options', 'simbra_tech_img');
    register_setting('simbra_options', 'simbra_plan_img');
    register_setting('simbra_options', 'simbra_impl_img');
    register_setting('simbra_options', 'simbra_cert_img');
}
add_action('admin_init', 'simbra_register_settings');

function simbra_admin_scripts() {
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'simbra_admin_scripts');

function simbra_admin_menu()
{
    add_menu_page(
        'Simbra Site Builder',
        'Simbra Builder',
        'manage_options',
        'simbra-settings',
        'simbra_settings_page',
        'dashicons-hammer',
        20
    );
}
add_action('admin_menu', 'simbra_admin_menu');

function simbra_settings_page()
{
    if (isset($_GET['settings-updated'])) {
        add_settings_error('simbra_messages', 'simbra_message', __('Settings Saved', 'simbra-addons'), 'updated');
    }
    settings_errors('simbra_messages');
    ?>
    <div class="wrap">
        <h1>Simbra Site Builder Control Panel</h1>
        <p>Manage your site's core identity and SEO from one place.</p>

        <form method="post" action="options.php">
            <?php settings_fields('simbra_options'); ?>

            <h2 class="title">Company Identity</h2>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Company Name</th>
                    <td><input type="text" name="simbra_company_name"
                            value="<?php echo esc_attr(get_option('simbra_company_name')); ?>" class="regular-text" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Logo</th>
                    <td>
                        <input type="hidden" id="simbra_logo_url" name="simbra_logo_url"
                            value="<?php echo esc_attr(get_option('simbra_logo_url')); ?>" />
                        <div class="image-preview-wrapper" style="margin-bottom: 10px;">
                            <img id="simbra-logo-preview" src="<?php echo esc_attr(get_option('simbra_logo_url')); ?>"
                                style="max-height: 100px; display: <?php echo get_option('simbra_logo_url') ? 'block' : 'none'; ?>;" />
                        </div>
                        <input type="button" name="simbra-upload-logo" id="simbra-upload-logo"
                            class="button button-secondary" value="Upload Logo" />
                        <p class="description">Upload your company logo.</p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Phone Number</th>
                    <td><input type="text" name="simbra_phone" value="<?php echo esc_attr(get_option('simbra_phone')); ?>"
                            class="regular-text" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Email Address</th>
                    <td><input type="email" name="simbra_email" value="<?php echo esc_attr(get_option('simbra_email')); ?>"
                            class="regular-text" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Full Address</th>
                    <td><textarea name="simbra_address" rows="3"
                            class="large-text"><?php echo esc_textarea(get_option('simbra_address')); ?></textarea></td>
                </tr>
            </table>

            <h2 class="title">SEO & Schema</h2>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Meta Description (Global)</th>
                    <td><textarea name="simbra_seo_desc" rows="3"
                            class="large-text"><?php echo esc_textarea(get_option('simbra_seo_desc')); ?></textarea>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Opening Hours</th>
                    <td>
                        <input type="text" name="simbra_opening_hours"
                            value="<?php echo esc_attr(get_option('simbra_opening_hours', 'Mo-Fr 09:00-17:00')); ?>"
                            class="regular-text" />
                        <p class="description">Format: Mo-Fr 09:00-17:00</p>
                    </td>
                </tr>
            </table>

            <h2 class="title" style="margin-top: 40px; border-top: 1px solid #ccc; padding-top: 20px;">Homepage Content</h2>
            <p>Customize the text and images on your front page.</p>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Hero Title</th>
                    <td><input type="text" name="simbra_hero_title"
                            value="<?php echo esc_attr(get_option('simbra_hero_title', 'Certified Fire Protection')); ?>"
                            class="regular-text" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Hero Subtitle</th>
                    <td><input type="text" name="simbra_hero_subtitle"
                            value="<?php echo esc_attr(get_option('simbra_hero_subtitle', 'Your partner for DIN 14675 certified fire alarm systems...')); ?>"
                            class="large-text" /></td>
                </tr>

                <!-- Hero Image -->
                <tr valign="top">
                    <th scope="row">Hero Background Image</th>
                    <td>
                        <input type="hidden" id="simbra_hero_bg" name="simbra_hero_bg"
                            value="<?php echo esc_attr(get_option('simbra_hero_bg')); ?>" />
                        <div class="image-preview-wrapper" style="margin-bottom: 10px;">
                            <img id="simbra-hero-bg-preview" src="<?php echo esc_attr(get_option('simbra_hero_bg')); ?>"
                                style="max-height: 100px; display: <?php echo get_option('simbra_hero_bg') ? 'block' : 'none'; ?>;" />
                        </div>
                        <input type="button" class="button button-secondary simbra-upload-btn" data-target="simbra_hero_bg"
                            value="Upload Image" />
                    </td>
                </tr>

                <!-- Technician Image -->
                <tr valign="top">
                    <th scope="row">Technician Image (About)</th>
                    <td>
                        <input type="hidden" id="simbra_tech_img" name="simbra_tech_img"
                            value="<?php echo esc_attr(get_option('simbra_tech_img')); ?>" />
                        <div class="image-preview-wrapper" style="margin-bottom: 10px;">
                            <img id="simbra-tech-img-preview" src="<?php echo esc_attr(get_option('simbra_tech_img')); ?>"
                                style="max-height: 100px; display: <?php echo get_option('simbra_tech_img') ? 'block' : 'none'; ?>;" />
                        </div>
                        <input type="button" class="button button-secondary simbra-upload-btn" data-target="simbra_tech_img"
                            value="Upload Image" />
                    </td>
                </tr>

                <!-- Process Images -->
                <tr valign="top">
                    <th scope="row">Process Step 1 (Planning)</th>
                    <td>
                        <input type="hidden" id="simbra_plan_img" name="simbra_plan_img"
                            value="<?php echo esc_attr(get_option('simbra_plan_img')); ?>" />
                        <div class="image-preview-wrapper" style="margin-bottom: 10px;">
                            <img id="simbra-plan-img-preview" src="<?php echo esc_attr(get_option('simbra_plan_img')); ?>"
                                style="max-height: 100px; display: <?php echo get_option('simbra_plan_img') ? 'block' : 'none'; ?>;" />
                        </div>
                        <input type="button" class="button button-secondary simbra-upload-btn" data-target="simbra_plan_img"
                            value="Upload Image" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Process Step 2 (Implementation)</th>
                    <td>
                        <input type="hidden" id="simbra_impl_img" name="simbra_impl_img"
                            value="<?php echo esc_attr(get_option('simbra_impl_img')); ?>" />
                        <div class="image-preview-wrapper" style="margin-bottom: 10px;">
                            <img id="simbra-impl-img-preview" src="<?php echo esc_attr(get_option('simbra_impl_img')); ?>"
                                style="max-height: 100px; display: <?php echo get_option('simbra_impl_img') ? 'block' : 'none'; ?>;" />
                        </div>
                        <input type="button" class="button button-secondary simbra-upload-btn" data-target="simbra_impl_img"
                            value="Upload Image" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Process Step 3 (Certification)</th>
                    <td>
                        <input type="hidden" id="simbra_cert_img" name="simbra_cert_img"
                            value="<?php echo esc_attr(get_option('simbra_cert_img')); ?>" />
                        <div class="image-preview-wrapper" style="margin-bottom: 10px;">
                            <img id="simbra-cert-img-preview" src="<?php echo esc_attr(get_option('simbra_cert_img')); ?>"
                                style="max-height: 100px; display: <?php echo get_option('simbra_cert_img') ? 'block' : 'none'; ?>;" />
                        </div>
                        <input type="button" class="button button-secondary simbra-upload-btn" data-target="simbra_cert_img"
                            value="Upload Image" />
                    </td>
                </tr>
            </table>

            <script>
                jQuery(document).ready(function ($) {
                    $('.simbra-upload-btn').click(function (e) {
                        e.preventDefault();
                        var button = $(this);
                        var targetId = button.data('target');
                        var custom_uploader = wp.media({
                            title: 'Select Image',
                            button: { text: 'Use this Image' },
                            multiple: false
                        }).on('select', function () {
                            var attachment = custom_uploader.state().get('selection').first().toJSON();
                            $('#' + targetId).val(attachment.url);
                            $('#' + targetId + '-preview').attr('src', attachment.url).show();
                        }).open();
                    });

                    // Keep original logo logic working if needed, but generic class above handles all
                    $('#simbra-upload-logo').click(function (e) {
                        e.preventDefault();
                        var custom_uploader = wp.media({
                            title: 'Select Logo',
                            button: { text: 'Use this Logo' },
                            multiple: false
                        }).on('select', function () {
                            var attachment = custom_uploader.state().get('selection').first().toJSON();
                            $('#simbra_logo_url').val(attachment.url);
                            $('#simbra-logo-preview').attr('src', attachment.url).show();
                        }).open();
                    });
                });
            </script>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
