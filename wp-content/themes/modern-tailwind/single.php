<?php
/**
 * The template for displaying all single posts
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<div class="w-full px-4 sm:px-6 lg:px-8 py-12">
    <?php
    while (have_posts()):
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden max-w-5xl mx-auto'); ?>>

            <?php if (has_post_thumbnail()): ?>
                <div class="aspect-video w-full overflow-hidden">
                    <?php the_post_thumbnail('full', array('class' => 'w-full h-full object-cover')); ?>
                </div>
            <?php endif; ?>

            <div class="p-8 md:p-12">
                <?php modern_tailwind_breadcrumbs(); ?>
                <header class="mb-8 text-center max-w-2xl mx-auto">
                    <div
                        class="flex items-center justify-center gap-3 text-sm font-semibold text-primary-600 mb-4 uppercase tracking-wider">
                        <?php the_category(', '); ?>
                    </div>

                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-6 leading-tight">
                        <?php the_title(); ?>
                    </h1>

                    <div class="flex items-center justify-center gap-4 text-slate-500 text-sm">
                        <span class="flex items-center gap-2">
                            <?php echo get_avatar(get_the_author_meta('ID'), 32, '', '', array('class' => 'rounded-full')); ?>
                            <?php the_author(); ?>
                        </span>
                        <span>&bull;</span>
                        <span>
                            <?php echo get_the_date(); ?>
                        </span>
                    </div>
                </header>

                <div
                    class="prose prose-lg prose-slate max-w-none mx-auto first-letter:text-5xl first-letter:font-bold first-letter:text-primary-600 first-letter:float-left first-letter:mr-3">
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

                <footer class="mt-12 pt-8 border-t border-slate-100">
                    <div class="flex flex-wrap gap-2">
                        <?php the_tags('<span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-sm font-medium hover:bg-slate-200 transition-colors">#', '</span><span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-sm font-medium hover:bg-slate-200 transition-colors">#', '</span>'); ?>
                    </div>
                </footer>
            </div>

        </article>

        <!-- Related Posts -->
        <?php
        $categories = get_the_category();
        if ($categories) {
            $category_ids = array();
            foreach ($categories as $individual_category)
                $category_ids[] = $individual_category->term_id;
            $args = array(
                'category__in' => $category_ids,
                'post__not_in' => array(get_the_ID()),
                'posts_per_page' => 3,
                'ignore_sticky_posts' => 1
            );
            $my_query = new wp_query($args);
            if ($my_query->have_posts()) {
                echo '<div class="mt-12"><h3 class="text-2xl font-bold mb-6">Related Posts</h3><div class="grid grid-cols-1 md:grid-cols-3 gap-6">';
                while ($my_query->have_posts()) {
                    $my_query->the_post();
                    ?>
                    <div
                        class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow">
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('medium', array('class' => 'w-full h-48 object-cover')); ?>
                            <?php else: ?>
                                <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-300 font-bold">No Image
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="p-4">
                            <h4 class="font-bold text-lg leading-tight mb-2"><a href="<?php the_permalink() ?>"
                                    class="hover:text-primary-600 transition-colors"><?php the_title(); ?></a></h4>
                            <span class="text-xs text-slate-500"><?php echo get_the_date(); ?></span>
                        </div>
                    </div>
                    <?php
                }
                echo '</div></div>';
            }
            wp_reset_query();
        }
        ?>

        <div class="mt-8 flex justify-between px-4">
            <div class="w-1/2 pr-4">
                <?php previous_post_link('<span class="text-sm text-slate-400 uppercase tracking-wide block mb-1">Previous</span> %link', '%title'); ?>
            </div>
            <div class="w-1/2 pl-4 text-right">
                <?php next_post_link('<span class="text-sm text-slate-400 uppercase tracking-wide block mb-1">Next</span> %link', '%title'); ?>
            </div>
        </div>

        <?php
        if (comments_open() || get_comments_number()):
            ?>
            <div class="mt-16 bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-12">
                <?php comments_template(); ?>
            </div>
            <?php
        endif;

    endwhile;
    ?>
</div>

<?php
get_footer();
