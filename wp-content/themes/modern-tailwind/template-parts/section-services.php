<?php
/**
 * Template part for displaying the Services Section
 *
 * @package Modern_Tailwind
 */

// Defaults
$serv_fire_default = get_template_directory_uri() . '/assets/images/service-extinguisher.png';
$serv_rwa_default = get_template_directory_uri() . '/assets/images/service-rwa.png';
$serv_door_default = get_template_directory_uri() . '/assets/images/service-door.png';

// Service 1
$serv_1_img = isset($args['service_1_img']) && $args['service_1_img'] ? $args['service_1_img'] : simbra_get_theme_option('simbra_service_1_img', $serv_fire_default);
$serv_1_title = isset($args['service_1_title']) && $args['service_1_title'] ? $args['service_1_title'] : simbra_get_theme_option('simbra_service_1_title', 'Feuerlöscher');
$serv_1_desc = isset($args['service_1_desc']) && $args['service_1_desc'] ? $args['service_1_desc'] : simbra_get_theme_option('simbra_service_1_desc', 'Installation, Wartung und regelmäßige Prüfung aller Feuerlöscher-Typen nach DIN-Normen.');

// Service 2
$serv_2_img = isset($args['service_2_img']) && $args['service_2_img'] ? $args['service_2_img'] : simbra_get_theme_option('simbra_service_2_img', $serv_rwa_default);
$serv_2_title = isset($args['service_2_title']) && $args['service_2_title'] ? $args['service_2_title'] : simbra_get_theme_option('simbra_service_2_title', 'RWA-Anlagen');
$serv_2_desc = isset($args['service_2_desc']) && $args['service_2_desc'] ? $args['service_2_desc'] : simbra_get_theme_option('simbra_service_2_desc', 'Rauch- und Wärmeabzugsanlagen (RWA) sind entscheidend für Fluchtwege. Wir planen und warten Ihre Anlagen.');

// Service 3
$serv_3_img = isset($args['service_3_img']) && $args['service_3_img'] ? $args['service_3_img'] : simbra_get_theme_option('simbra_service_3_img', $serv_door_default);
$serv_3_title = isset($args['service_3_title']) && $args['service_3_title'] ? $args['service_3_title'] : simbra_get_theme_option('simbra_service_3_title', 'Brandschutztüren');
$serv_3_desc = isset($args['service_3_desc']) && $args['service_3_desc'] ? $args['service_3_desc'] : simbra_get_theme_option('simbra_service_3_desc', 'Zertifizierte Prüfung und Wartung von Brandschutztüren, Toren und Feststellanlagen.');
?>

<section class="py-24 bg-surface">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">Unsere Expertise</h3>
            <h2 class="text-3xl md:text-5xl font-bold text-simbra-navy break-words hyphens-auto">Komplette
                Brandschutzlösungen</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $services_query = new WP_Query(array(
                'post_type' => 'service',
                'posts_per_page' => 3,
                'orderby' => 'menu_order',
                'order' => 'ASC',
            ));

            if ($services_query->have_posts()):
                while ($services_query->have_posts()):
                    $services_query->the_post();
                    $icon = get_post_meta(get_the_ID(), 'service_icon', true) ?: '🔥'; // Default icon or custom field
                    ?>
                    <div
                        class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col h-full group hover:-translate-y-1">
                        <div class="h-64 bg-cover bg-center shrink-0"
                            style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>')">
                        </div>
                        <div class="p-8 flex-1 flex flex-col relative">
                            <div
                                class="absolute -top-10 right-8 bg-simbra-red text-white w-14 h-14 flex items-center justify-center rounded-xl text-2xl shadow-lg border-4 border-white">
                                <?php echo esc_html($icon); ?>
                            </div>
                            <h3 class="text-2xl font-bold mb-4 text-simbra-navy mt-2">
                                <?php the_title(); ?>
                            </h3>
                            <div class="text-gray-500 mb-6 flex-grow">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="mt-auto text-simbra-red font-bold hover:underline">Mehr
                                erfahren →</a>
                        </div>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            else:
                ?>
                <!-- Fallback Content if no CPTs found -->
                <!-- Service 1 -->
                <div
                    class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col h-full group hover:-translate-y-1">
                    <div class="h-64 bg-cover bg-center shrink-0"
                        style="background-image: url('<?php echo esc_url($serv_1_img); ?>')"></div>
                    <div class="p-8 flex-1 flex flex-col relative">
                        <div
                            class="absolute -top-10 right-8 bg-simbra-red text-white w-14 h-14 flex items-center justify-center rounded-xl text-2xl shadow-lg border-4 border-white">
                            🔥</div>
                        <h3 class="text-2xl font-bold mb-4 text-simbra-navy mt-2">
                            <?php echo esc_html($serv_1_title); ?>
                        </h3>
                        <p class="text-gray-500 mb-6 flex-grow">
                            <?php echo esc_html($serv_1_desc); ?>
                        </p>
                        <a href="<?php echo home_url('/services'); ?>" class="mt-auto text-simbra-red font-bold
                            hover:underline">Mehr erfahren →</a>
                    </div>
                </div>

                <!-- Service 2 -->
                <div
                    class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col h-full group hover:-translate-y-1">
                    <div class="h-64 bg-cover bg-center shrink-0"
                        style="background-image: url('<?php echo esc_url($serv_2_img); ?>')"></div>
                    <div class="p-8 flex-1 flex flex-col relative">
                        <div class=" absolute -top-10 right-8 bg-simbra-navy text-white w-14 h-14 flex items-center
                        justify-center rounded-xl text-xl shadow-lg border-4 border-white">
                            ☁</div>
                        <h3 class="text-2xl font-bold mb-4 text-simbra-navy mt-2">
                            <?php echo esc_html($serv_2_title); ?>
                        </h3>
                        <p class="text-gray-500 mb-6 flex-grow">
                            <?php echo esc_html($serv_2_desc); ?>
                        </p>
                        <a href="<?php echo home_url('/services'); ?>"
                            class="mt-auto text-simbra-red font-bold hover:underline">Mehr erfahren →</a>
                    </div>
                </div>

                <!-- Service 3 -->
                <div
                    class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col h-full group hover:-translate-y-1">
                    <div class="h-64 bg-cover bg-center shrink-0"
                        style="background-image: url('<?php echo esc_url($serv_3_img); ?>')"></div>
                    <div class="p-8 flex-1 flex flex-col relative">
                        <div
                            class="absolute -top-10 right-8 bg-amber-400 text-white w-14 h-14 flex items-center justify-center rounded-xl text-xl shadow-lg border-4 border-white">
                            🛡</div>
                        <h3 class="text-2xl font-bold mb-4 text-simbra-navy mt-2">
                            <?php echo esc_html($serv_3_title); ?>
                        </h3>
                        <p class="text-gray-500 mb-6 flex-grow">
                            <?php echo esc_html($serv_3_desc); ?>
                        </p>
                        <a href="<?php echo home_url('/services'); ?>"
                            class="mt-auto text-simbra-red font-bold hover:underline">Mehr erfahren →</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo home_url('/services'); ?>"
                class="text-simbra-navy font-bold text-lg hover:text-simbra-red transition">
                Alle Leistungen ansehen →
            </a>
        </div>
    </div>
</section>