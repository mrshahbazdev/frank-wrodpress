<?php
/**
 * Template part for displaying the Process Section
 *
 * @package Modern_Tailwind
 */

// Defaults
$plan_img_default = get_template_directory_uri() . '/assets/images/simbra-planning.png';
$impl_img_default = get_template_directory_uri() . '/assets/images/simbra-implementation.png';
$cert_img_default = get_template_directory_uri() . '/assets/images/simbra-certification.png';

$process_1_img = isset($args['process_1_img']) && $args['process_1_img'] ? $args['process_1_img'] : simbra_get_theme_option('simbra_process_1_img', $plan_img_default);
$process_2_img = isset($args['process_2_img']) && $args['process_2_img'] ? $args['process_2_img'] : simbra_get_theme_option('simbra_process_2_img', $impl_img_default);
$process_3_img = isset($args['process_3_img']) && $args['process_3_img'] ? $args['process_3_img'] : simbra_get_theme_option('simbra_process_3_img', $cert_img_default);
?>

<section class="py-32 bg-slate-50 relative">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-20">
            <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-4">Unser Prozess</h3>
            <h2 class="text-4xl md:text-5xl font-bold text-simbra-navy">3 Schritte zur Konformität</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div
                class="relative group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                <div
                    class="absolute -top-6 left-8 bg-simbra-red text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl ring-4 ring-white shadow-lg">
                    1</div>
                <img src="<?php echo esc_url($process_1_img); ?>" width="400" height="250"
                    class="h-48 w-full object-cover rounded-2xl mb-6 group-hover:scale-105 transition duration-500"
                    alt="Planung">
                <h3 class="text-2xl font-bold text-simbra-navy mb-3">Analyse & Konzept</h3>
                <p class="text-gray-500 leading-relaxed">Wir inspizieren Ihre Räumlichkeiten und erstellen ein
                    maßgeschneidertes Brandschutzkonzept, das alle gesetzlichen Anforderungen erfüllt.</p>
            </div>

            <!-- Step 2 -->
            <div class=" relative group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all
            duration-300 border border-gray-100 md:mt-12">
                <div
                    class="absolute -top-6 left-8 bg-simbra-navy text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl ring-4 ring-white shadow-lg">
                    2</div>
                <img src="<?php echo esc_url($process_2_img); ?>" width="400" height="250"
                    class="h-48 w-full object-cover rounded-2xl mb-6 group-hover:scale-105 transition duration-500"
                    alt="Umsetzung">
                <h3 class="text-2xl font-bold text-simbra-navy mb-3 mt-4">Umsetzung</h3>
                <p class="text-gray-500 mb-6 leading-relaxed">Installation von Meldern, Löschern und
                    Beschilderung durch zertifizierte Experten mit neuester Technologie.</p>
            </div>

            <!-- Step 3 -->
            <div
                class="relative group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 md:mt-24">
                <div
                    class="absolute -top-6 left-8 bg-amber-400 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl ring-4 ring-white shadow-lg">
                    3</div>
                <img src="<?php echo esc_url($process_3_img); ?>" width="400" height="250"
                    class="h-48 w-full object-cover rounded-2xl mb-6 group-hover:scale-105 transition duration-500"
                    alt="Zertifizierung">
                <h3 class="text-2xl font-bold text-simbra-navy mb-3">Zertifizierung</h3>
                <p class="text-gray-500 leading-relaxed">Sie erhalten offizielle Dokumente, die Ihre gesetzliche
                    Konformität belegen. Wir erledigen den Papierkram.</p>
            </div>
        </div>
    </div>
</section>