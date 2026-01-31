<?php
/**
 * Template Name: Services Page
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<main class="flex-grow bg-slate-50">

    <!-- Hero Section -->
    <section class="relative py-28 bg-simbra-navy text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/60 z-0"></div> <!-- Darker Overlay -->
        <!-- Background Image (First Service Image as Hero BG) -->
        <div class="absolute inset-0 z-[-1] bg-cover bg-center"
            style="background-image: url('<?php echo esc_url($hero_bg); ?>'); opacity: 0.3;">
        </div>

        <?php
        // Fetch Options
        $hero_bg_default = get_template_directory_uri() . '/assets/images/service-officer.png';
        $hero_bg = simbra_get_theme_option('simbra_page_services_hero_bg', $hero_bg_default);
        $hero_title = simbra_get_theme_option('simbra_page_services_hero_title', 'Brandschutz auf <br /><span class="text-transparent bg-clip-text bg-gradient-to-r from-simbra-red to-orange-500">höchstem Niveau</span>');
        $hero_text = simbra_get_theme_option('simbra_page_services_hero_text', 'Wir bieten maßgeschneiderte Sicherheitskonzepte für Industrie, Gewerbe und Immobilien.');
        ?>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <span
                class="inline-block py-1 px-3 rounded-full bg-simbra-red/20 text-simbra-red border border-simbra-red/30 text-sm font-bold uppercase tracking-wider mb-4 backdrop-blur-sm">Unsere
                Expertise</span>
            <h1 class="text-4xl md:text-7xl font-extrabold mb-6 tracking-tight leading-tight">
                <?php echo wp_kses_post($hero_title); ?>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto font-light leading-relaxed">
                <?php echo esc_html($hero_text); ?>
            </p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-24">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

                <!-- Service 1: Brandschutzbeauftragter -->
                <div
                    class="group bg-white rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-simbra-red/10 transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    <div class="h-64 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-officer.png"
                            alt="Brandschutzbeauftragter"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span
                                class="bg-simbra-red text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Expertise</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow relative">
                        <h3
                            class="text-2xl font-bold text-simbra-navy mb-4 group-hover:text-simbra-red transition-colors">
                            Brandschutzbeauftragter</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                            Wir stellen Ihren externen Brandschutzbeauftragten. Rechtssichere Betreuung, regelmäßige
                            Begehungen und lückenlose Dokumentation für Ihr Unternehmen.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Gesetzliche Konformität</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Regelmäßige Berichte</li>
                        </ul>
                        <a href="#"
                            class="mt-auto inline-flex items-center justify-center w-full py-3 border-2 border-gray-100 rounded-xl text-simbra-navy font-bold hover:border-simbra-red hover:text-simbra-red transition-all group-hover:bg-red-50">
                            Jetzt anfragen
                        </a>
                    </div>
                </div>

                <!-- Service 2: Brandschutzordnung -->
                <div
                    class="group bg-white rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-simbra-red/10 transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    <div class="h-64 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-docs.png"
                            alt="Brandschutzordnung"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span
                                class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Dokumentation</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <h3
                            class="text-2xl font-bold text-simbra-navy mb-4 group-hover:text-simbra-red transition-colors">
                            Brandschutzordnung</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                            Individuelle Erstellung Ihrer Brandschutzordnung nach DIN 14096 (Teil A, B, C).
                            Verständlich, aktuell und auf Ihren Betrieb zugeschnitten.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Teil A (Aushang)</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Teil B & C (Mitarbeiter)</li>
                        </ul>
                        <a href="#"
                            class="mt-auto inline-flex items-center justify-center w-full py-3 border-2 border-gray-100 rounded-xl text-simbra-navy font-bold hover:border-simbra-red hover:text-simbra-red transition-all group-hover:bg-red-50">
                            Jetzt anfragen
                        </a>
                    </div>
                </div>

                <!-- Service 3: Flucht- & Rettungspläne -->
                <div
                    class="group bg-white rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-simbra-red/10 transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    <div class="h-64 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-plans.png"
                            alt="Fluchtpläne"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span
                                class="bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Pläne</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <h3
                            class="text-2xl font-bold text-simbra-navy mb-4 group-hover:text-simbra-red transition-colors">
                            Flucht- & Rettungspläne</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                            Normgerechte Erstellung von Flucht- und Rettungsplänen (DIN ISO 23601) sowie
                            Feuerwehrplänen. Klar, übersichtlich und lebensrettend.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> CAD-Erstellung</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Vor-Ort-Aufnahme</li>
                        </ul>
                        <a href="#"
                            class="mt-auto inline-flex items-center justify-center w-full py-3 border-2 border-gray-100 rounded-xl text-simbra-navy font-bold hover:border-simbra-red hover:text-simbra-red transition-all group-hover:bg-red-50">
                            Jetzt anfragen
                        </a>
                    </div>
                </div>

                <!-- Service 4: Unterweisungen -->
                <div
                    class="group bg-white rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-simbra-red/10 transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    <div class="h-64 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-training.png"
                            alt="Unterweisungen"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span
                                class="bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Training</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <h3
                            class="text-2xl font-bold text-simbra-navy mb-4 group-hover:text-simbra-red transition-colors">
                            Schulung & Unterweisung</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                            Praxisnahe Ausbildung von Brandschutzhelfern und Evakuierungshelfern. Jährliche
                            Sicherheitsunterweisungen direkt bei Ihnen vor Ort.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Löschübung inkl.</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Zertifikate</li>
                        </ul>
                        <a href="#"
                            class="mt-auto inline-flex items-center justify-center w-full py-3 border-2 border-gray-100 rounded-xl text-simbra-navy font-bold hover:border-simbra-red hover:text-simbra-red transition-all group-hover:bg-red-50">
                            Jetzt anfragen
                        </a>
                    </div>
                </div>

                <!-- Service 5: Gefährdungsbeurteilung -->
                <div
                    class="group bg-white rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-simbra-red/10 transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    <div class="h-64 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-risk.png"
                            alt="Gefährdungsbeurteilung"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span
                                class="bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Analyse</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <h3
                            class="text-2xl font-bold text-simbra-navy mb-4 group-hover:text-simbra-red transition-colors">
                            Gefährdungsbeurteilung</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                            Detaillierte Analyse und Beurteilung von Brandgefahren in Ihrem Betrieb. Wir erstellen
                            Maßnahmenkataloge zur Risikominimierung.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Risikominimierung</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Arbeitsschutz</li>
                        </ul>
                        <a href="#"
                            class="mt-auto inline-flex items-center justify-center w-full py-3 border-2 border-gray-100 rounded-xl text-simbra-navy font-bold hover:border-simbra-red hover:text-simbra-red transition-all group-hover:bg-red-50">
                            Jetzt anfragen
                        </a>
                    </div>
                </div>

                <!-- Service 6: Baulicher Brandschutz -->
                <div
                    class="group bg-white rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-simbra-red/10 transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    <div class="h-64 relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-construction.png"
                            alt="Baulicher Brandschutz"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 z-20">
                            <span
                                class="bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Bau</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <h3
                            class="text-2xl font-bold text-simbra-navy mb-4 group-hover:text-simbra-red transition-colors">
                            Baulicher Brandschutz</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                            Fachgerechte Abnahme und Überprüfung von Brandschutzmaßnahmen. Beratung bei Neu- und
                            Umbauten sowie Prüfung von Türen und Toren.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Bauabnahme</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="text-green-500 mr-2">✓</span> Bestandsschutz</li>
                        </ul>
                        <a href="#"
                            class="mt-auto inline-flex items-center justify-center w-full py-3 border-2 border-gray-100 rounded-xl text-simbra-navy font-bold hover:border-simbra-red hover:text-simbra-red transition-all group-hover:bg-red-50">
                            Jetzt anfragen
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Us + CTA -->
    <section class="py-28 bg-white border-t border-gray-100 relative overflow-hidden">
        <!-- Abstract Background Shapes -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
            <div
                class="absolute top-0 right-0 w-[500px] h-[500px] bg-simbra-navy/5 rounded-full blur-3xl -mr-32 -mt-32">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-simbra-red/5 rounded-full blur-3xl -ml-32 -mb-32">
            </div>
        </div>

        <div class="container mx-auto px-4 relative z-10">

            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-simbra-navy mb-6">Warum <span
                        class="relative inline-block">Simbra KS<span
                            class="absolute bottom-0 left-0 w-full h-2 bg-simbra-red/20 -mb-1"></span></span>?</h2>
                <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                    Wir verbinden deutsche Ingenieurskunst mit modernster digitaler Planung. Ihr Vorteil: Maximale
                    Sicherheit, minimale Bürokratie.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-24">
                <!-- Feature 1 -->
                <div
                    class="relative bg-white p-10 rounded-3xl shadow-xl border border-gray-100 hover:border-simbra-navy/30 transition-all duration-300 hover:-translate-y-2 group">
                    <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="dashicons dashicons-shield text-8xl text-simbra-navy"></span>
                    </div>
                    <div
                        class="w-16 h-16 bg-simbra-navy text-white rounded-2xl flex items-center justify-center text-3xl mb-8 shadow-lg shadow-simbra-navy/30 group-hover:scale-110 transition-transform">
                        <span class="dashicons dashicons-yes"></span>
                    </div>
                    <h3 class="text-2xl font-bold text-simbra-navy mb-4">100% Rechtssicher</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Unsere Konzepte sind "audit-proof". Wir garantieren die Einhaltung aller aktuellen DIN-Normen,
                        VdS-Richtlinien und gesetzlichen Vorgaben.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="relative bg-white p-10 rounded-3xl shadow-xl border border-gray-100 hover:border-simbra-red/30 transition-all duration-300 hover:-translate-y-2 group">
                    <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="dashicons dashicons-clock text-8xl text-simbra-red"></span>
                    </div>
                    <div
                        class="w-16 h-16 bg-simbra-red text-white rounded-2xl flex items-center justify-center text-3xl mb-8 shadow-lg shadow-simbra-red/30 group-hover:scale-110 transition-transform">
                        <span class="dashicons dashicons-performance"></span>
                    </div>
                    <h3 class="text-2xl font-bold text-simbra-navy mb-4">Digitale Effizienz</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Schluss mit Papierkram. Wir arbeiten mit modernsten Cloud-Tools. Ihre Pläne und Dokumente sind
                        jederzeit digital für Sie verfügbar.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="relative bg-white p-10 rounded-3xl shadow-xl border border-gray-100 hover:border-blue-500/30 transition-all duration-300 hover:-translate-y-2 group">
                    <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="dashicons dashicons-awards text-8xl text-blue-600"></span>
                    </div>
                    <div
                        class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-3xl mb-8 shadow-lg shadow-blue-600/30 group-hover:scale-110 transition-transform">
                        <span class="dashicons dashicons-businessman"></span>
                    </div>
                    <h3 class="text-2xl font-bold text-simbra-navy mb-4">Persönlicher Ansprechpartner</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Kein Callcenter. Bei uns haben Sie einen festen Brandschutzexperten, der Ihr Objekt und Ihre
                        spezifischen Anforderungen genau kennt.
                    </p>
                </div>
            </div>

            <!-- Final CTA Box -->
            <div class="relative rounded-[3rem] overflow-hidden shadow-2xl mx-auto max-w-5xl">
                <div class="absolute inset-0 bg-simbra-navy z-0"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-simbra-navy via-slate-800 to-simbra-navy z-0"></div>
                <div
                    class="absolute top-0 right-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20 z-0 mix-blend-overlay">
                </div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-12 md:p-16 gap-10">
                    <div class="text-left md:w-2/3">
                        <span class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2 block">Kostenloses
                            Erstgespräch</span>
                        <h2 class="text-3xl md:text-5xl font-bold text-white mb-6 leading-tight">Ihre Sicherheit ist
                            <br />unser Auftrag.
                        </h2>
                        <ul class="space-y-3 mb-0">
                            <li class="flex items-center text-gray-300"><span
                                    class="w-2 h-2 bg-simbra-red rounded-full mr-3"></span> Unverbindliche Beratung</li>
                            <li class="flex items-center text-gray-300"><span
                                    class="w-2 h-2 bg-simbra-red rounded-full mr-3"></span> Analyse Ihrer aktuellen
                                Situation</li>
                        </ul>
                    </div>
                    <div class="md:w-1/3 flex justify-center md:justify-end">
                        <a href="<?php echo home_url('/contact'); ?>"
                            class="bg-white text-simbra-navy px-8 py-5 rounded-2xl text-xl font-bold hover:bg-simbra-red hover:text-white hover:scale-105 transition-all shadow-[0_0_40px_rgba(255,255,255,0.3)] text-center w-full md:w-auto">
                            Termin buchen
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php
get_footer();
