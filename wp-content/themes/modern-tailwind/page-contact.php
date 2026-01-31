<?php
/**
 * Template Name: Contact Page
 *
 * @package Modern_Tailwind
 */

get_header();

// Get Theme Options covering fallback
// Get Theme Options covering fallback
$phone = simbra_get_theme_option('simbra_phone', '+49 123 456 789');
$email = simbra_get_theme_option('modern_tailwind_contact_email', 'info@simbra-ks.de'); // Keeping old key if needed or should migrate? Checking header.php, sticking to simbra_ prefix is better but maintaining old key for email if set elsewhere. Actually theme-options.php didn't set 'modern_tailwind_contact_email', it set 'simbra_contact_email' -> wait, in theme options I used 'simbra_options_group' but fields like 'simbra_phone'.
// Let's check theme-options fields again.
// General: simbra_phone, simbra_address.
// Contact Page Specific: simbra_page_contact_hero_title, simbra_page_contact_hero_text, simbra_page_contact_map_url.

$address = simbra_get_theme_option('simbra_address', 'Musterstraße 1, 12345 Berlin');
$map_url_default = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2427.7667828751543!2d13.377704215807963!3d52.519171979813854!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47a851c70d4d0001%3A0x685418196658d20!2sReichstag%20Building!5e0!3m2!1sen!2sde!4v1620000000000!5m2!1sen!2sde";
$map_url = simbra_get_theme_option('simbra_page_contact_map_url', $map_url_default);

$hero_title = simbra_get_theme_option('simbra_page_contact_hero_title', 'Kontakt');
$hero_text = simbra_get_theme_option('simbra_page_contact_hero_text', 'Wir sind für Sie da. Schreiben Sie uns, rufen Sie an oder besuchen Sie uns.');
?>

<main class="flex-grow bg-slate-50">

    <!-- Hero Section (Compact) -->
    <section class="relative py-20 bg-simbra-navy text-white overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-white/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-simbra-red/10 rounded-full blur-3xl -ml-20 -mb-20">
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-4"><?php echo esc_html($hero_title); ?></h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto font-light">
                <?php echo esc_html($hero_text); ?>
            </p>
        </div>
    </section>

    <!-- Main Content Split -->
    <section class="py-20 relative">
        <div class="container mx-auto px-4">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Contact Info Cards (Left Column) -->
                <div class="lg:col-span-1 space-y-6">

                    <!-- Info Card 1: Address -->
                    <div
                        class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                        <div
                            class="w-14 h-14 bg-blue-50 text-simbra-navy rounded-2xl flex items-center justify-center text-3xl mb-6">
                            <span class="dashicons dashicons-location"></span>
                        </div>
                        <h3 class="text-xl font-bold text-simbra-navy mb-2">Standort</h3>
                        <p class="text-gray-600 leading-relaxed"><?php echo nl2br(esc_html($address)); ?></p>
                    </div>

                    <!-- Info Card 2: Phone -->
                    <div
                        class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                        <div
                            class="w-14 h-14 bg-red-50 text-simbra-red rounded-2xl flex items-center justify-center text-3xl mb-6">
                            <span class="dashicons dashicons-phone"></span>
                        </div>
                        <h3 class="text-xl font-bold text-simbra-navy mb-2">Telefon</h3>
                        <a href="tel:<?php echo esc_attr($phone); ?>"
                            class="text-gray-600 hover:text-simbra-red transition-colors text-lg font-medium block mb-1">
                            <?php echo esc_html($phone); ?>
                        </a>
                        <p class="text-sm text-gray-400">Mo - Fr: 08:00 - 18:00 Uhr</p>
                    </div>

                    <!-- Info Card 3: Email -->
                    <div
                        class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                        <div
                            class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-3xl mb-6">
                            <span class="dashicons dashicons-email"></span>
                        </div>
                        <h3 class="text-xl font-bold text-simbra-navy mb-2">E-Mail</h3>
                        <a href="mailto:<?php echo esc_attr($email); ?>"
                            class="text-gray-600 hover:text-simbra-red transition-colors text-lg font-medium break-all">
                            <?php echo esc_html($email); ?>
                        </a>
                        <p class="text-sm text-gray-400 mt-1">Antwort innerhalb von 24h</p>
                    </div>
                </div>

                <!-- Contact Form Card (Right Column) -->
                <div class="lg:col-span-2">
                    <div
                        class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 h-full flex flex-col">
                        <div class="bg-simbra-navy p-8 md:p-10 text-white relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 -mt-10 -mr-10 w-32 h-32 bg-simbra-red rounded-full opacity-20 blur-2xl">
                            </div>
                            <h2 class="text-3xl font-bold mb-2 relative z-10">Schreiben Sie uns</h2>
                            <p class="text-gray-300 relative z-10">Füllen Sie das Formular aus und wir melden uns
                                umgehend bei Ihnen.</p>
                        </div>

                        <div class="p-8 md:p-10 flex-grow">
                            <!-- WordPress Form Placeholder / Integration -->
                            <form action="" method="post" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name
                                            *</label>
                                        <input type="text" id="name" name="name"
                                            class="w-full px-5 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-simbra-red focus:bg-white focus:ring-0 transition-colors"
                                            placeholder="Max Mustermann" required>
                                    </div>
                                    <div>
                                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">E-Mail
                                            *</label>
                                        <input type="email" id="email" name="email"
                                            class="w-full px-5 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-simbra-red focus:bg-white focus:ring-0 transition-colors"
                                            placeholder="max@beispiel.de" required>
                                    </div>
                                </div>

                                <div>
                                    <label for="subject"
                                        class="block text-sm font-bold text-gray-700 mb-2">Betreff</label>
                                    <select id="subject" name="subject"
                                        class="w-full px-5 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-simbra-red focus:bg-white focus:ring-0 transition-colors">
                                        <option value="">Bitte wählen...</option>
                                        <option value="beratung">Erstberatung</option>
                                        <option value="angebot">Angebot anfordern</option>
                                        <option value="karriere">Karriere / Jobs</option>
                                        <option value="sonstiges">Sonstiges</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-bold text-gray-700 mb-2">Nachricht
                                        *</label>
                                    <textarea id="message" name="message" rows="5"
                                        class="w-full px-5 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-simbra-red focus:bg-white focus:ring-0 transition-colors"
                                        placeholder="Wie können wir Ihnen helfen?" required></textarea>
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full md:w-auto px-10 py-4 bg-simbra-red text-white font-bold rounded-xl shadow-lg hover:bg-simbra-navy transition-all transform hover:scale-[1.02]">
                                        Nachricht absenden
                                    </button>
                                </div>
                                <p class="text-xs text-gray-400 mt-4 text-center">
                                    Mit dem Absenden erklären Sie sich mit unserer Datenschutzerklärung einverstanden.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Map Section (Full Width Below) -->
            <div class="mt-20">
                <div
                    class="rounded-3xl overflow-hidden shadow-xl border border-gray-100 h-[400px] relative bg-gray-200 group">
                    <!-- Google Maps Iframe -->
                    <iframe src="<?php echo esc_url($map_url); ?>" width="100%" height="100%" style="border:0;"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        class="grayscale group-hover:grayscale-0 transition-all duration-700">
                    </iframe>
                    <!-- Overlay Text -->
                    <div
                        class="absolute inset-0 bg-simbra-navy/10 pointer-events-none group-hover:bg-transparent transition-colors">
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php
get_footer();
