<?php
/**
 * Template part for displaying the About Section
 *
 * @package Modern_Tailwind
 */

// Defaults
$tech_img_default = get_template_directory_uri() . '/assets/images/simbra-technician.png';

$about_img = isset($args['about_img']) && $args['about_img'] ? $args['about_img'] : simbra_get_theme_option('simbra_about_img', $tech_img_default);
$about_title = isset($args['about_title']) && $args['about_title'] ? $args['about_title'] : simbra_get_theme_option('simbra_about_title', 'Wir schützen Leben & Werte mit Präzision.');
$about_text = isset($args['about_text']) && $args['about_text'] ? $args['about_text'] : simbra_get_theme_option('simbra_about_text', 'Brandschutzvorschriften in Deutschland sind komplex. Simbra Brandschutz vereinfacht die Einhaltung bei maximaler Sicherheit.');
?>

<section class="py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class=" flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2 relative">
                <img src="<?php echo esc_url($about_img); ?>" alt="Simbra Technician" width="600" height="800"
                    class="rounded-3xl shadow-2xl relative z-10 w-full transform group-hover:scale-[1.02] transition duration-700">
                <div class="absolute -bottom-8 -right-8 bg-white p-6 rounded-2xl shadow-xl z-20 max-w-xs border-l-4
            border-simbra-red hidden md:block animate-slide-up">
                    <p class="text-gray-800 font-bold italic">"Sicherheit ist kein Haken auf einer Liste. Es ist
                        unser Versprechen."</p>
                    <p class="text-sm text-gray-500 mt-2">- Leitender Techniker</p>
                </div>
            </div>
            <div class="lg:w-1/2">
                <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">Warum Simbra?</h3>
                <h2 class="text-4xl font-bold text-simbra-navy mb-6">
                    <?php echo esc_html($about_title); ?>
                </h2>
                <p class="text-gray-500 text-lg mb-8">
                    <?php echo esc_html($about_text); ?>
                </p>

                <ul class="space-y-6">
                    <li class="flex gap-4">
                        <span
                            class="bg-red-50 text-simbra-red p-3 rounded-lg h-12 w-12 flex items-center justify-center text-xl">📄</span>
                        <div>
                            <h4 class="font-bold text-simbra-navy text-lg">Bürokratie erledigt</h4>
                            <p class="text-gray-500 text-sm">Wir kümmern uns um die gesamte Dokumentation und
                                Kommunikation mit den Behörden.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="bg-red-50 text-simbra-red p-3 rounded-lg h-12 w-12 flex items-center justify-center text-xl">⚡</span>
                        <div>
                            <h4 class="font-bold text-simbra-navy text-lg">Schnelle Reaktion</h4>
                            <p class="text-gray-500 text-sm">Techniker im Notfall innerhalb von 24 Stunden
                                verfügbar.</p>
                        </div>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="bg-red-50 text-simbra-red p-3 rounded-lg h-12 w-12 flex items-center justify-center text-xl">🎓</span>
                        <div>
                            <h4 class="font-bold text-simbra-navy text-lg">Experten-Schulung</h4>
                            <p class="text-gray-500 text-sm">Wir reparieren nicht nur Geräte; wir schulen Ihr
                                Personal im Umgang damit.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>