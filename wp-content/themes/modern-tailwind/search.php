<?php
/**
 * The template for displaying search results pages
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <header class="mb-12 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
            <?php
            /* translators: %s: search query. */
            printf(esc_html__('Search Results for: %s', 'modern-tailwind'), '<span class="text-simbra-red">' . get_search_query() . '</span>');
            ?>
        </h1>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (have_posts()): ?>
            <?php
            while (have_posts()):
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('flex flex-col bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300'); ?>>

                    <?php if (has_post_thumbnail()): ?>
                        <div class="aspect-video w-full overflow-hidden bg-slate-100">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover transform hover:scale-105 transition-transform duration-500')); ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <div
                            class="aspect-video w-full overflow-hidden bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                            <span class="text-slate-300 text-6xl font-bold select-none">?</span>
                        </div>
                    <?php endif; ?>

                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center gap-3 text-xs font-semibold text-slate-500 mb-3 uppercase tracking-wider">
                            <?php echo get_post_type(); ?>
                        </div>

                        <h2
                            class="text-xl font-bold text-slate-900 mb-3 leading-tight group-hover:text-simbra-red transition-colors">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="text-slate-600 mb-4 line-clamp-3 text-sm leading-relaxed flex-grow">
                            <?php the_excerpt(); ?>
                        </div>

                        <div class="mt-auto pt-4 border-t border-slate-50">
                            <a href="<?php the_permalink(); ?>" class="text-simbra-red font-bold text-sm hover:underline">Read
                                More →</a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-span-full">
                <div
                    class="max-w-2xl mx-auto text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">Nothing Found</h2>
                    <p class="text-slate-500 mb-8">Sorry, but nothing matched your search terms. Please try again with some
                        different keywords.</p>
                    <div class="max-w-md mx-auto">
                        <?php get_search_form(); ?>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>

    <div class="mt-16 flex justify-center">
        <?php
        the_posts_pagination(
            array(
                'prev_text' => '<span class="sr-only">Previous</span>←',
                'next_text' => '<span class="sr-only">Next</span>→',
                'class' => 'flex items-center gap-4 text-slate-900 font-bold',
            )
        );
        ?>
    </div>

</div>

<?php
get_footer();
