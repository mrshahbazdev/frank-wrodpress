</main>

<?php
// Simbra Dynamic Data
$phone = get_option('simbra_phone', '0123-456-789');
$address = get_option('simbra_address', "Schwertstraße 1\n42651 Solingen");
$logo = get_option('simbra_footer_logo_url') ?: get_option('simbra_logo_url');
$company = get_option('simbra_company_name', get_bloginfo('name'));
$hours = get_option('simbra_opening_hours', 'Mo-Fr 08:00 - 17:00');
?>

<footer class="site-footer bg-slate-900 text-white pt-16 pb-8 mt-auto border-t-4 border-primary">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">

        <!-- Col 1: Identity & Mission -->
        <div class="footer-col">
            <?php if (is_active_sidebar('footer-1')): ?>
                <?php dynamic_sidebar('footer-1'); ?>
            <?php else: ?>
                <!-- Fallback Content (shows if no widgets are added) -->
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-white"><?php echo esc_html(get_bloginfo('name')); ?></h3>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Please add widgets to "Footer Column 1" in Appearance > Widgets.
                </p>
            <?php endif; ?>
        </div>

        <!-- Col 2: Services/Links -->
        <div class="footer-col">
            <?php if (is_active_sidebar('footer-2')): ?>
                <?php dynamic_sidebar('footer-2'); ?>
            <?php else: ?>
                <h4 class="text-lg font-bold mb-6 text-white border-b border-slate-700 inline-block pb-2">Widget Area 2</h4>
                <p class="text-slate-400 text-sm">Add widgets to "Footer Column 2".</p>
            <?php endif; ?>
        </div>

        <!-- Col 3: Contact/Action -->
        <div class="footer-col">
            <?php if (is_active_sidebar('footer-3')): ?>
                <?php dynamic_sidebar('footer-3'); ?>
            <?php else: ?>
                <h4 class="text-lg font-bold mb-6 text-white border-b border-slate-700 inline-block pb-2">Widget Area 3</h4>
                <p class="text-slate-400 text-sm">Add widgets to "Footer Column 3".</p>
            <?php endif; ?>
        </div>

    </div>

    <div class="border-t border-slate-800 pt-8 text-center text-slate-500 text-xs">
        <div class="flex flex-col md:flex-row justify-between items-center container mx-auto px-4">
            <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($company); ?>. All rights reserved.</p>
            <div class="space-x-4 mt-4 md:mt-0">
                <a href="#" class="hover:text-white transition">Privacy Policy</a>
                <a href="#" class="hover:text-white transition">Imprint</a>
                <a href="#" class="hover:text-white transition">Terms</a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>