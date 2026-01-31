<?php
/**
 * The template for displaying comments
 *
 * @package Modern_Tailwind
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if (have_comments()): ?>
        <h2 class="text-2xl font-bold text-slate-900 mb-6">
            <?php
            $comment_count = get_comments_number();
            if ($comment_count === 1) {
                echo '1 Comment';
            } else {
                echo $comment_count . ' Comments';
            }
            ?>
        </h2>

        <ol class="comment-list space-y-6 mb-12">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'short_ping' => true,
                'avatar_size' => 56,
                'callback' => 'modern_tailwind_comment',
            ));
            ?>
        </ol>

        <?php
        if (get_comment_pages_count() > 1 && get_option('page_comments')):
            ?>
            <nav class="comment-navigation flex justify-between items-center py-4 border-t border-slate-200 mb-8">
                <div class="nav-previous">
                    <?php previous_comments_link('<span class="text-primary-600 hover:text-primary-700 font-medium">← Older Comments</span>'); ?>
                </div>
                <div class="nav-next">
                    <?php next_comments_link('<span class="text-primary-600 hover:text-primary-700 font-medium">Newer Comments →</span>'); ?>
                </div>
            </nav>
            <?php
        endif;
        ?>

    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')): ?>
        <p class="no-comments text-slate-500 italic text-center py-8 bg-slate-50 rounded-xl">
            Comments are closed.
        </p>
    <?php endif; ?>

    <?php
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    $aria_req = ($req ? " aria-required='true'" : '');

    comment_form(array(
        'title_reply_before' => '<h3 id="reply-title" class="text-2xl font-bold text-slate-900 mb-6">',
        'title_reply_after' => '</h3>',
        'title_reply' => 'Leave a Comment',
        'comment_notes_before' => '<p class="text-slate-600 mb-6 text-sm">Your email address will not be published. Required fields are marked <span class="text-red-500">*</span></p>',
        'comment_notes_after' => '',
        'class_form' => 'space-y-6',
        'class_submit' => 'bg-primary-600 hover:bg-primary-700 text-white font-semibold px-8 py-3 rounded-xl transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5 cursor-pointer',
        'submit_button' => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg></button>',
        'fields' => array(
            'author' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-4"><div><label for="author" class="block text-sm font-semibold text-slate-700 mb-2">Name' . ($req ? ' <span class="text-red-500">*</span>' : '') . '</label><input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"' . $aria_req . ' /></div>',
            'email' => '<div><label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email' . ($req ? ' <span class="text-red-500">*</span>' : '') . '</label><input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all"' . $aria_req . ' /></div></div>',
            'url' => '<div class="mt-4"><label for="url" class="block text-sm font-semibold text-slate-700 mb-2">Website</label><input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all" /></div>',
        ),
        'comment_field' => '<div class="mt-4"><label for="comment" class="block text-sm font-semibold text-slate-700 mb-2">Comment <span class="text-red-500">*</span></label><textarea id="comment" name="comment" rows="6" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all resize-y" aria-required="true"></textarea></div>',
    ));
    ?>

</div>