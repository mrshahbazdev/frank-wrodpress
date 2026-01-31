<?php

class Modern_Tailwind_Walker extends Walker_Nav_Menu
{
    /**
     * Start Level.
     *
     * @param string $output Passed by reference. Used to append additional content.
     * @param int    $depth  Depth of menu item. Used for padding.
     * @param array  $args   An array of arguments. @see wp_nav_menu()
     */
    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $classes = array('sub-menu');

        // Desktop Dropdown Styles
        // absolute positioning, white background, shadow, hidden by default, shown on group hover
        $classes[] = 'absolute left-0 top-full w-56 bg-white border border-gray-100 shadow-xl rounded-xl mt-2 hidden group-hover:block z-[100] overflow-hidden';

        $class_names = join(' ', $classes);
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"$class_names\">\n";
    }

    /**
     * Start Element.
     *
     * @param string $output Passed by reference. Used to append additional content.
     * @param object $item   Menu item data object.
     * @param int    $depth  Depth of menu item. Used for padding.
     * @param array  $args   An array of arguments. @see wp_nav_menu()
     * @param int    $id     Current item ID.
     */
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $args = apply_filters('nav_menu_item_args', $args, $item, $depth);

        // Properly format the ID attribute
        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        // Classes for <li>
        $class_names = $value = '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        $classes[] = 'group relative'; // Group for hover effect, Relative for positioning dropdown

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names . '>';

        // Link Attributes
        $atts = array();
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        $atts['href'] = !empty($item->url) ? $item->url : '';

        // Styling for <a>
        $atts['class'] = 'flex items-center justify-between py-2 px-3 text-sm font-medium text-gray-700 hover:text-primary transition-colors';

        // If submenu item (depth > 0), changing styling slightly
        if ($depth > 0) {
            $atts['class'] = 'block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors border-b border-gray-50 last:border-0';
        }

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;

        // Add chevron if it has children (simplified check, might need args->walker->has_children)
        // Note: Walker_Nav_Menu doesn't easily expose has_children in start_el without checking classes or args
        // But we can check if 'menu-item-has-children' is in classes
        if (in_array('menu-item-has-children', $classes) && $depth === 0) {
            $item_output .= '<svg class="w-4 h-4 ml-1 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
        }

        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

/**
 * Mobile Menu Walker
 */
class Modern_Tailwind_Mobile_Walker extends Walker_Nav_Menu
{
    /**
     * Start Level (submenu)
     */
    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $classes = 'sub-menu pl-6 border-l-2 border-gray-100 mt-2 flex flex-col space-y-1';
        $output .= "\n$indent<ul class=\"$classes\">\n";
    }

    /**
     * Start Element
     */
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $args = apply_filters('nav_menu_item_args', $args, $item, $depth);

        // Properly format the ID attribute
        $id = apply_filters('nav_menu_item_id', 'mobile-menu-item-' . $item->ID, $item, $args, $depth);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        // Classes for <li>
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names . '>';

        // Link Attributes
        $atts = array();
        $atts['href'] = !empty($item->url) ? $item->url : '';
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';

        // Mobile link styling - different based on depth
        if ($depth === 0) {
            $atts['class'] = 'block py-3 px-4 rounded-lg hover:bg-gray-50 text-lg font-bold text-slate-800 transition-colors';
        } else {
            $atts['class'] = 'block py-2 px-3 text-base font-medium text-gray-600 hover:text-primary transition-colors';
        }

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}
