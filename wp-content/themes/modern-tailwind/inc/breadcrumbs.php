<?php
/**
 * Breadcrumbs Helper Function
 *
 * @package Modern_Tailwind
 */

function modern_tailwind_breadcrumbs()
{
    // Settings
    $separator = '<svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg>';
    $breadcrums_id = 'breadcrumbs';
    $breadcrums_class = 'flex items-center py-4 text-xs';
    $home_title = 'Home';

    // If breadcrumbs are deactivated or it's front page, return
    if (is_front_page()) {
        return;
    }

    // Dynamic Output
    echo '<nav id="' . esc_attr($breadcrums_id) . '" class="' . esc_attr($breadcrums_class) . '" aria-label="Breadcrumb">';
    echo '<ol class="inline-flex items-center space-x-1 md:space-x-3">';

    // Home Link
    echo '<li class="inline-flex items-center">';
    echo '<a href="' . get_home_url() . '" class="inline-flex items-center text-gray-700 hover:text-primary-600 font-medium">' . esc_html($home_title) . '</a>';
    echo '</li>';

    if (is_archive() && !is_tax() && !is_category() && !is_tag()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . post_type_archive_title('', false) . '</span>';
        echo '</div></li>';

    } else if (is_archive() && is_tax() && !is_category() && !is_tag()) {

        // If post is a custom post type
        $post_type = get_post_type();

        // If it is a custom post type display name and link
        if ($post_type != 'post') {

            $post_type_object = get_post_type_object($post_type);
            $post_type_archive = get_post_type_archive_link($post_type);

            echo '<li><div class="flex items-center">' . $separator;
            echo '<a href="' . $post_type_archive . '" class="ml-1 text-gray-700 hover:text-primary-600 md:ml-2 font-medium">' . $post_type_object->labels->name . '</a>';
            echo '</div></li>';
        }

        $custom_tax_name = get_queried_object()->name;
        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . $custom_tax_name . '</span>';
        echo '</div></li>';

    } else if (is_single()) {

        $post_type = get_post_type();

        if ($post_type != 'post') {
            $post_type_object = get_post_type_object($post_type);
            $post_type_archive = get_post_type_archive_link($post_type);

            echo '<li><div class="flex items-center">' . $separator;
            echo '<a href="' . $post_type_archive . '" class="ml-1 text-gray-700 hover:text-primary-600 md:ml-2 font-medium">' . $post_type_object->labels->name . '</a>';
            echo '</div></li>';
        }

        // Get category (standard posts)
        $category = get_the_category();

        if (!empty($category)) {
            // Get last category
            $last_category = end($category);
            // Get parent categories
            $get_cat_parents = rtrim(get_category_parents($last_category->term_id, true, ','), ',');
            $cat_parents = explode(',', $get_cat_parents);

            // Loop through parent categories and store in variable $cat_display
            $cat_display = '';
            foreach ($cat_parents as $parents) {
                $cat_display .= '<li><div class="flex items-center">' . $separator . '<span class="ml-1 text-gray-700 hover:text-primary-600 md:ml-2 font-medium">' . $parents . '</span></div></li>';
            }
        }

        // Check if the post is in a category
        if (!empty($last_category)) {
            echo $cat_display; // Display parent categories
        }

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium truncate max-w-xs">' . get_the_title() . '</span>';
        echo '</div></li>';

    } else if (is_category()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . single_cat_title('', false) . '</span>';
        echo '</div></li>';

    } else if (is_page()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . get_the_title() . '</span>';
        echo '</div></li>';

    } elseif (is_tag()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . single_tag_title('', false) . '</span>';
        echo '</div></li>';

    } elseif (is_day()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . get_the_time('F jS, Y') . '</span>';
        echo '</div></li>';

    } elseif (is_month()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . get_the_time('F, Y') . '</span>';
        echo '</div></li>';

    } elseif (is_year()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . get_the_time('Y') . '</span>';
        echo '</div></li>';

    } elseif (is_author()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">' . get_the_author() . '</span>';
        echo '</div></li>';

    } elseif (is_search()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">Search: ' . get_search_query() . '</span>';
        echo '</div></li>';

    } elseif (is_404()) {

        echo '<li><div class="flex items-center">' . $separator;
        echo '<span class="ml-1 text-gray-500 md:ml-2 font-medium">Error 404</span>';
        echo '</div></li>';

    }

    echo '</ol>';
    echo '</nav>';
}
