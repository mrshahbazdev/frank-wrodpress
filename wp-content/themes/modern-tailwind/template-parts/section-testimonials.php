<?php
/**
 * Template part for displaying the Testimonials Section
 *
 * @package Modern_Tailwind
 */

// Currently testimonials are hardcoded in the design. 
// We can expose them to options later if requested, but for now we extract the markup.
?>

<section class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-red-50 rounded-full opacity-50 blur-3xl">
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">Erfolgsgeschichten
            </h3>
            <h2 class="text-4xl font-bold text-simbra-navy">Vertraut von Branchenführern</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php
            $testimonials_query = new WP_Query(array(
                'post_type' => 'testimonial',
                'posts_per_page' => 2,
                'orderby' => 'date',
                'order' => 'DESC',
            ));

            if ($testimonials_query->have_posts()):
                while ($testimonials_query->have_posts()):
                    $testimonials_query->the_post();
                    $role = get_post_meta(get_the_ID(), 'testimonial_role', true);
                    $location = get_post_meta(get_the_ID(), 'testimonial_location', true);
                    $initials = '??';
                    $title_parts = explode(' ', get_the_title());
                    if (count($title_parts) >= 2) {
                        $initials = substr($title_parts[0], 0, 1) . substr($end = end($title_parts), 0, 1);
                    } else {
                        $initials = substr(get_the_title(), 0, 2);
                    }
                    ?>
                    <div class="bg-surface p-8 rounded-3xl relative">
                        <div class="text-simbra-red text-6xl font-serif absolute top-4 left-6 opacity-20">"</div>
                        <div class="text-gray-600 italic mb-6 relative z-10 text-lg">
                            <?php the_content(); ?>
                        </div>
                        <div class="flex items-center gap-4">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="w-12 h-12 rounded-full overflow-hidden">
                                    <?php the_post_thumbnail('thumbnail', array('class' => 'w-full h-full object-cover')); ?>
                                </div>
                            <?php else: ?>
                                <div
                                    class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center font-bold text-white">
                                    <?php echo esc_html($initials); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h4 class="font-bold text-simbra-navy"><?php the_title(); ?></h4>
                                <?php if ($role || $location): ?>
                                    <p class="text-xs text-gray-500 uppercase">
                                        <?php echo esc_html(implode(', ', array_filter([$role, $location]))); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            else:
                ?>
                <!-- Fallback Content -->
                <div class="bg-surface p-8 rounded-3xl relative">
                    <div class="text-simbra-red text-6xl font-serif absolute top-4 left-6 opacity-20">"</div>
                    <p class="text-gray-600 italic mb-6 relative z-10 text-lg">"Simbra hat unsere gesamte
                        Brandschutzzertifizierung für das Lager übernommen. Professionell, schnell und hat die
                        gesamte Bürokratie mit der Stadt erledigt. Sehr empfehlenswert."</p>
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center font-bold text-white">
                            MJ</div>
                        <div>
                            <h4 class="font-bold text-simbra-navy">Michael Jaeger</h4>
                            <p class="text-xs text-gray-500 uppercase">Logistikleiter, Hamburg</p>
                        </div>
                    </div>
                </div>
                <div class="bg-surface p-8 rounded-3xl relative">
                    <div class="text-simbra-red text-6xl font-serif absolute top-4 left-6 opacity-20">"</div>
                    <p class="text-gray-600 italic mb-6 relative z-10 text-lg">"Schnelle Reaktion, als unser
                        Alarmsystem eine Störung hatte. Der Techniker war innerhalb von 2 Stunden da.
                        Exzellenter
                        24/7 Service."</p>
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center font-bold text-white">
                            SK</div>
                        <div>
                            <h4 class="font-bold text-simbra-navy">Sarah Krause</h4>
                            <p class="text-xs text-gray-500 uppercase">Immobilienverwalterin, Solingen</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>