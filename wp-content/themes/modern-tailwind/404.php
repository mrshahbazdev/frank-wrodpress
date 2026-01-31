<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<div class="min-h-[60vh] flex items-center justify-center py-20 px-4">
    <div class="text-center max-w-lg mx-auto">
        <div class="text-9xl font-extrabold text-slate-100 mb-8 select-none">404</div>
        <h1 class="text-4xl font-bold text-slate-900 mb-4">Page Not Found</h1>
        <p class="text-slate-600 text-lg mb-8">It seems we can't find what you're looking for. Perhaps searching can
            help.</p>

        <div class="mb-8">
            <?php get_search_form(); ?>
        </div>

        <a href="<?php echo esc_url(home_url('/')); ?>"
            class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full text-white bg-simbra-red hover:bg-red-700 transition duration-150 ease-in-out">
            Back to Home
        </a>
    </div>
</div>

<?php
get_footer();
