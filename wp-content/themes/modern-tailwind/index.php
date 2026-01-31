<?php get_header(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <?php if (is_home() && !is_front_page()): ?>
        <header class="mb-12 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-4 animate-fade-in">
                <?php single_post_title(); ?>
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto animate-slide-up" style="animation-delay: 0.1s;">
                Explore our latest thoughts, ideas, and stories.
            </p>
        </header>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (have_posts()): ?>
            <?php
            $delay = 0;
            while (have_posts()):
                the_post();
                $delay += 100;
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('flex flex-col bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 animate-slide-up'); ?> style="animation-delay:
            <?php echo $delay; ?>ms;">

                    <?php if (has_post_thumbnail()): ?>
                        <div class="aspect-video w-full overflow-hidden bg-slate-100">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover transform hover:scale-105 transition-transform duration-500')); ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <div
                            class="aspect-video w-full overflow-hidden bg-gradient-to-br from-primary-100 to-secondary-100 flex items-center justify-center">
                            <span class="text-primary-300/50 text-6xl font-bold select-none">WP</span>
                        </div>
                    <?php endif; ?>

                    <div class="p-6 flex-1 flex flex-col">
                        <div
                            class="flex items-center gap-3 text-xs font-semibold text-primary-600 mb-3 uppercase tracking-wider">
                            <?php the_category(', '); ?>
                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                            <span class="text-slate-500 font-normal normal-case">
                                <?php echo get_the_date(); ?>
                            </span>
                        </div>

                        <h2
                            class="text-xl font-bold text-slate-900 mb-3 leading-tight group-hover:text-primary-600 transition-colors">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="text-slate-600 mb-4 line-clamp-3 text-sm leading-relaxed flex-grow">
                            <?php the_excerpt(); ?>
                        </div>

                        <div class="mt-auto pt-4 border-t border-slate-50 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <?php echo get_avatar(get_the_author_meta('ID'), 32, '', '', array('class' => 'rounded-full')); ?>
                                <span class="text-sm font-medium text-slate-900">
                                    <?php the_author(); ?>
                                </span>
                            </div>
                            <span class="text-xs text-slate-400 font-medium">
                                <?php echo ceil(str_word_count(strip_tags(get_post()->post_content)) / 200); ?> min read
                            </span>
                        </div>
                    </div>
                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-span-full text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                <h2 class="text-2xl font-bold text-slate-800 mb-2">No posts found</h2>
                <p class="text-slate-500">It seems we can't find what you're looking for.</p>
            </div>

        <?php endif; ?>
    </div>

    <div class="mt-16 flex justify-center">
        <?php
        the_posts_pagination(
            array(
                'prev_text' => '<span class="sr-only">Previous</span><svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>',
                'next_text' => '<span class="sr-only">Next</span><svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>',
                'class' => 'flex items-center gap-2',
            )
        );
        ?>
    </div>

</div>

<?php get_footer(); ?>