<?php
/**
 * The template for displaying all pages
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden p-8 md:p-12">
        <?php
        while (have_posts()):
            the_post();
            ?>

            <header class="mb-8">
                <?php modern_tailwind_breadcrumbs(); ?>
                <?php if (!is_front_page()): ?>
                    <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                        <?php the_title(); ?>
                    </h1>
                <?php endif; ?>
            </header>

            <div class="prose prose-lg prose-slate max-w-none hover:prose-a:text-primary-600">
                <?php
                the_content();

                wp_link_pages(
                    array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'modern-tailwind'),
                        'after' => '</div>',
                    )
                );
                ?>
            </div>

            <?php
        endwhile;
        ?>
    </div>
</div>

<?php
get_footer();
