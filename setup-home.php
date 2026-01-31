<?php
define('WP_USE_THEMES', false);
require_once(__DIR__ . '/wp-load.php');

// 1. Get Image URLs
$hero_bg = content_url() . '/plugins/simbra-elementor-addons/assets/images/hero-bg.png';
$serv_fire = content_url() . '/plugins/simbra-elementor-addons/assets/images/service-extinguisher.png';

// 2. Construct Content HTML (using Simbra Classes)
$content = '
<!-- Master Wrapper -->
<div class="simbra-home-layout">

    <!-- HERO SECTION -->
    <section class="simbra-hero" style="background: linear-gradient(rgba(2,6,23,0.85), rgba(2,6,23,0.9)), url(' . $hero_bg . ') center/cover fixed;">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl md:text-6xl font-bold mb-6">Professional Fire Protection <br> <span class="text-red-600">Made Simple.</span></h2>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">Certified safety for your business. We install, maintain, and certify fire protection systems across Germany.</p>
            <div class="flex gap-4 justify-center">
                <a href="/contact" class="simbra-cta-btn">Get Free Quote</a>
                <a href="/services" class="px-8 py-3 rounded-full border border-white text-white font-bold hover:bg-white hover:text-navy-900 transition">Our Services</a>
            </div>
        </div>
    </section>

    <!-- TRUST BAR -->
    <div class="container mx-auto px-4 -mt-10 relative z-10">
        <div class="simbra-trust-bar shadow-xl">
            <span>✅ DIN 14675 Certified</span>
            <span>✅ 24/7 Emergency Service</span>
            <span>✅ ISO 9001 Approved</span>
            <span>✅ VdS Partner</span>
        </div>
    </div>

    <!-- SERVICES GRID -->
    <section class="py-20 bg-surface">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h3 class="text-red-600 font-bold uppercase tracking-wide mb-2">What We Do</h3>
                <h2 class="text-3xl font-bold text-navy-900">Complete Fire Safety Solutions</h2>
            </div>
            
            <div class="simbra-services-grid">
                <!-- Service 1 -->
                <div class="service-card group">
                    <div class="h-48 rounded-t-2xl mb-6 bg-cover bg-center" style="background-image: url(' . $serv_fire . ')"></div>
                    <h3 class="text-xl font-bold mb-3">Fire Extinguishers</h3>
                    <p class="text-gray-500 mb-6">Installation, maintenance, and regular inspection of all extinguisher types according to DIN standards.</p>
                    <a href="#" class="text-red-600 font-bold hover:text-navy-900">Learn More &rarr;</a>
                </div>

                <!-- Service 2 -->
                <div class="service-card group">
                    <div class="h-48 rounded-t-2xl mb-6 bg-gray-100 flex items-center justify-center text-6xl">💨</div>
                    <h3 class="text-xl font-bold mb-3">RWA Systems</h3>
                    <p class="text-gray-500 mb-6">Smoke and heat extraction systems to keep escape routes clear and safe.</p>
                    <a href="#" class="text-red-600 font-bold hover:text-navy-900">Learn More &rarr;</a>
                </div>

                <!-- Service 3 -->
                <div class="service-card group">
                    <div class="h-48 rounded-t-2xl mb-6 bg-gray-100 flex items-center justify-center text-6xl">🚪</div>
                    <h3 class="text-xl font-bold mb-3">Fire Doors</h3>
                    <p class="text-gray-500 mb-6">Certified inspection and maintenance of fire protection doors and gates.</p>
                    <a href="#" class="text-red-600 font-bold hover:text-navy-900">Learn More &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA STRIPE -->
    <section class="py-16 bg-navy-900 text-white text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6">Need a Fire Safety Concept?</h2>
            <p class="text-gray-400 mb-8 text-lg">We create customized fire protection concepts for businesses of all sizes.</p>
            <a href="/contact" class="simbra-cta-btn bg-white text-navy-900 hover:bg-gray-100">Contact Us Today</a>
        </div>
    </section>

</div>';

// 3. Create or Update Page
$page_title = 'Home';
$page_check = get_page_by_title($page_title);
$page_id = 0;

$page_data = array(
    'post_type' => 'page',
    'post_title' => $page_title,
    'post_content' => $content,
    'post_status' => 'publish',
    'post_author' => 1,
);

if (isset($page_check->ID)) {
    $page_data['ID'] = $page_check->ID;
    $page_id = wp_update_post($page_data);
    echo "Updated Homepage (ID: $page_id)\n";
} else {
    $page_id = wp_insert_post($page_data);
    echo "Created Homepage (ID: $page_id)\n";
}

// 4. Set as Front Page
update_option('show_on_front', 'page');
update_option('page_on_front', $page_id);
echo "Set 'Home' as Front Page.\n";

// 5. Ensure "Full Width" Template (if supported)
update_post_meta($page_id, '_wp_page_template', 'templates/full-width.php');
