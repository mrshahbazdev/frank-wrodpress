<?php
/**
 * Template Name: About Page
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<main class="flex-grow bg-slate-50">

    <!-- Hero Section -->
    <section class="relative py-28 bg-simbra-navy text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/60 z-0"></div>
        <!-- Using Team Photo as subdued background -->
        <div class="absolute inset-0 z-[-1] bg-cover bg-center"
            style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/team-photo.png'); opacity: 0.2; filter: blur(4px);">
        </div>

        <?php
        // Fetch Options
        $hero_title = simbra_get_theme_option('simbra_page_about_hero_title', 'Sicherheit ist <br /><span class="text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-500">Vertrauenssache</span>');
        $hero_text = simbra_get_theme_option('simbra_page_about_hero_text', 'Wir sind Ihr zertifizierter Partner für vorbeugenden Brandschutz. Individuell, kompetent und immer an Ihrer Seite.');
        $mission_title = simbra_get_theme_option('simbra_page_about_mission_title', 'Wir brennen für <br /><span class="text-simbra-red">Ihre Sicherheit.</span>');
        $mission_text = simbra_get_theme_option('simbra_page_about_mission_text', 'Simbra KS Brandschutztechnik steht seit Jahren für Qualität, Zuverlässigkeit und höchste Sicherheitsstandards. Als zertifizierter Fachbetrieb unterstützen wir Immobilieneigentümer, Verwalter und Unternehmen dabei, rechtliche Vorgaben nicht nur zu erfüllen, sondern gelebte Sicherheit zu etablieren.

Unser Ansatz ist ganzheitlich: Von der ersten Beratung über die Planung bis hin zur regelmäßigen Wartung. Wir lassen Sie im Dschungel der Brandschutzvorschriften nicht allein.');
        $team_img_default = get_template_directory_uri() . '/assets/images/team-photo.png';
        $team_img = simbra_get_theme_option('simbra_page_about_team_img', $team_img_default);
        ?>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <span
                class="inline-block py-1 px-3 rounded-full bg-simbra-red/20 text-simbra-red border border-simbra-red/30 text-sm font-bold uppercase tracking-wider mb-4 backdrop-blur-sm">Simbra
                KS Brandschutztechnik</span>
            <h1 class="text-4xl md:text-7xl font-extrabold mb-6 tracking-tight leading-tight">
                <?php echo wp_kses_post($hero_title); ?>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto font-light leading-relaxed">
                <?php echo esc_html($hero_text); ?>
            </p>
        </div>
    </section>

    <!-- Our Story / Mission with Image -->
    <section class="py-24 bg-white relative">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- Image Collage -->
                <div class="relative">
                    <div class="absolute top-0 -left-4 w-72 h-72 bg-simbra-red/10 rounded-full blur-3xl z-0"></div>
                    <div class="absolute bottom-0 -right-4 w-72 h-72 bg-simbra-navy/10 rounded-full blur-3xl z-0"></div>

                    <div
                        class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform hover:rotate-1 transition duration-500">
                        <img src="<?php echo esc_url($team_img); ?>"
                            alt="Simbra KS Team" class="w-full h-auto object-cover">
                        <div
                            class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md p-4 rounded-xl shadow-lg border border-gray-100 max-w-xs">
                            <p class="text-simbra-navy font-bold text-lg mb-1">Unser Expertenteam</p>
                            <p class="text-xs text-gray-500">Zertifizierte Brandschutzbeauftragte & Ingenieure</p>
                        </div>
                    </div>

                    <!-- Floating Stat Card -->
                    <div
                        class="absolute -bottom-8 -right-8 bg-simbra-navy text-white p-6 rounded-2xl shadow-xl hidden md:block animate-bounce-slow z-20">
                        <div class="text-3xl font-bold text-simbra-red mb-1">15+</div>
                        <div class="text-xs font-bold uppercase tracking-wider opacity-80">Jahre Erfahrung</div>
                    </div>
                </div>

                <!-- Text Content -->
                <div class="space-y-8">
                    <h2 class="text-3xl md:text-5xl font-bold text-simbra-navy leading-tight">
                        <?php echo wp_kses_post($mission_title); ?>
                    </h2>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-simbra-red to-orange-500 rounded-full"></div>

                    <div class="prose prose-lg text-gray-600">
                        <?php echo nl2br(esc_html($mission_text)); ?>
                    </div>

                    <ul class="space-y-4 pt-4">
                        <li class="flex items-center gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">✓</span>
                            <span class="text-lg font-medium text-simbra-navy">Zertifizierte Experten (VdS, TÜV)</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">✓</span>
                            <span class="text-lg font-medium text-simbra-navy">Rechtssichere Dokumentation</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">✓</span>
                            <span class="text-lg font-medium text-simbra-navy">24/7 Notfallservice & Beratung</span>
                        </li>
                    </ul>

                    <div class="pt-6">
                        <a href="<?php echo home_url('/contact'); ?>"
                            class="inline-flex items-center justify-center bg-simbra-navy text-white px-8 py-4 rounded-xl font-bold hover:bg-simbra-red transition-all shadow-lg hover:shadow-xl">
                            Kontakt aufnehmen
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Stats / Trust Bar (Dark Version) -->
    <section class="py-20 bg-simbra-navy text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-white/10">

                <div class="p-4">
                    <div
                        class="text-4xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-400 mb-2">
                        500+</div>
                    <div class="text-gray-400 font-bold uppercase tracking-wider text-xs md:text-sm">Abgeschlossene
                        Projekte</div>
                </div>

                <div class="p-4">
                    <div
                        class="text-4xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-400 mb-2">
                        100%</div>
                    <div class="text-gray-400 font-bold uppercase tracking-wider text-xs md:text-sm">Kundenzufriedenheit
                    </div>
                </div>

                <div class="p-4">
                    <div
                        class="text-4xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-400 mb-2">
                        50+</div>
                    <div class="text-gray-400 font-bold uppercase tracking-wider text-xs md:text-sm">Betreute Standorte
                    </div>
                </div>

                <div class="p-4">
                    <div
                        class="text-4xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-400 mb-2">
                        24h</div>
                    <div class="text-gray-400 font-bold uppercase tracking-wider text-xs md:text-sm">Erreichbarkeit
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Values Section (Polished) -->
    <section class="py-28 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-simbra-navy mb-6">Unsere Werte</h2>
                <p class="text-gray-600 text-lg">
                    Brandschutz ist mehr als nur Vorschrift. Es geht um Verantwortung. Diese Werte prägen unsere
                    tägliche Arbeit.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Value 1 -->
                <div
                    class="bg-white p-10 rounded-3xl shadow-xl hover:shadow-2xl transition hover:-translate-y-2 duration-300 border border-gray-100">
                    <div
                        class="w-20 h-20 mx-auto bg-blue-50 rounded-2xl flex items-center justify-center text-simbra-navy mb-8 shadow-sm">
                        <span class="dashicons dashicons-shield-alt text-5xl"></span>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-simbra-navy">Verlässlichkeit</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Wir halten unsere Versprechen. Termine sind für uns verbindlich, und auf unsere Zusagen können
                        Sie bauen.
                    </p>
                </div>

                <!-- Value 2 -->
                <div
                    class="bg-white p-10 rounded-3xl shadow-xl hover:shadow-2xl transition hover:-translate-y-2 duration-300 border border-gray-100">
                    <div
                        class="w-20 h-20 mx-auto bg-red-50 rounded-2xl flex items-center justify-center text-simbra-red mb-8 shadow-sm">
                        <span class="dashicons dashicons-lightbulb text-5xl"></span>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-simbra-navy">Innovation</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Stillstand ist Rückschritt. Wir nutzen modernste Software und halten uns durch stetige
                        Fortbildung immer auf dem neuesten Stand der Technik.
                    </p>
                </div>

                <!-- Value 3 -->
                <div
                    class="bg-white p-10 rounded-3xl shadow-xl hover:shadow-2xl transition hover:-translate-y-2 duration-300 border border-gray-100">
                    <div
                        class="w-20 h-20 mx-auto bg-green-50 rounded-2xl flex items-center justify-center text-green-600 mb-8 shadow-sm">
                        <span class="dashicons dashicons-groups text-5xl"></span>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-simbra-navy">Partnerschaft</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Wir verstehen uns nicht als externer Prüfer, sondern als Partner an Ihrer Seite. Gemeinsam
                        finden wir die wirtschaftlichste Lösung.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium CTA Section -->
    <section class="relative py-28 overflow-hidden">
        <!-- Background with Overlay -->
        <div class="absolute inset-0 bg-simbra-navy z-0"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-simbra-navy via-slate-900 to-simbra-navy z-0"></div>
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20 z-0 mix-blend-overlay">
        </div>

        <!-- Decorative Shapes -->
        <div
            class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-simbra-red rounded-full opacity-10 blur-3xl animate-pulse">
        </div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 bg-blue-500 rounded-full opacity-10 blur-3xl animate-pulse"
            style="animation-delay: 1s;"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-white/10 text-white border border-white/20 text-xs font-bold uppercase tracking-wider mb-6 backdrop-blur-md">
                    Karriere & Kontakt
                </span>

                <h2 class="text-4xl md:text-6xl font-bold text-white mb-8 leading-tight">
                    Wollen Sie Teil unserer <br />
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-500">Erfolgsgeschichte</span>
                    werden?
                </h2>

                <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto font-light">
                    Ob als Kunde oder neuer Mitarbeiter – wir freuen uns immer über den Austausch mit spannenden
                    Persönlichkeiten.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                    <a href="<?php echo home_url('/contact'); ?>"
                        class="w-full sm:w-auto px-10 py-5 bg-simbra-red text-white text-lg font-bold rounded-2xl shadow-lg shadow-simbra-red/30 hover:bg-red-600 hover:scale-105 transition-all duration-300 block">
                        Kontakt aufnehmen
                    </a>
                    <a href="tel:<?php echo get_option('modern_tailwind_contact_phone'); ?>"
                        class="w-full sm:w-auto px-10 py-5 bg-white/10 text-white border border-white/20 text-lg font-bold rounded-2xl hover:bg-white/20 transition-all duration-300 backdrop-blur-sm block">
                        Direkt anrufen
                    </a>
                </div>

                <p class="mt-8 text-sm text-gray-400">
                    Oder schreiben Sie uns: <a href="mailto:info@simbra-ks.de"
                        class="text-simbra-red hover:underline">info@simbra-ks.de</a>
                </p>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
