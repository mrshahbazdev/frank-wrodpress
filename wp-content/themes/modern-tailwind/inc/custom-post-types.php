<?php
/**
 * Register Custom Post Types
 *
 * @package Modern_Tailwind
 */

function modern_tailwind_register_cpt()
{
    // Services CPT
    $labels_services = array(
        'name' => _x('Services', 'Post Type General Name', 'modern-tailwind'),
        'singular_name' => _x('Service', 'Post Type Singular Name', 'modern-tailwind'),
        'menu_name' => __('Services', 'modern-tailwind'),
        'name_admin_bar' => __('Service', 'modern-tailwind'),
        'archives' => __('Service Archives', 'modern-tailwind'),
        'attributes' => __('Service Attributes', 'modern-tailwind'),
        'parent_item_colon' => __('Parent Service:', 'modern-tailwind'),
        'all_items' => __('All Services', 'modern-tailwind'),
        'add_new_item' => __('Add New Service', 'modern-tailwind'),
        'add_new' => __('Add New', 'modern-tailwind'),
        'new_item' => __('New Service', 'modern-tailwind'),
        'edit_item' => __('Edit Service', 'modern-tailwind'),
        'update_item' => __('Update Service', 'modern-tailwind'),
        'view_item' => __('View Service', 'modern-tailwind'),
        'view_items' => __('View Services', 'modern-tailwind'),
        'search_items' => __('Search Service', 'modern-tailwind'),
        'not_found' => __('Not found', 'modern-tailwind'),
        'not_found_in_trash' => __('Not found in Trash', 'modern-tailwind'),
        'featured_image' => __('Featured Image', 'modern-tailwind'),
        'set_featured_image' => __('Set featured image', 'modern-tailwind'),
        'remove_featured_image' => __('Remove featured image', 'modern-tailwind'),
        'use_featured_image' => __('Use as featured image', 'modern-tailwind'),
        'insert_into_item' => __('Insert into service', 'modern-tailwind'),
        'uploaded_to_this_item' => __('Uploaded to this service', 'modern-tailwind'),
        'items_list' => __('Services list', 'modern-tailwind'),
        'items_list_navigation' => __('Services list navigation', 'modern-tailwind'),
        'filter_items_list' => __('Filter services list', 'modern-tailwind'),
    );
    $args_services = array(
        'label' => __('Service', 'modern-tailwind'),
        'description' => __('Service Description', 'modern-tailwind'),
        'labels' => $labels_services,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-hammer',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true, // Enable Gutenberg
    );
    register_post_type('service', $args_services);

    // Testimonials CPT
    $labels_testimonials = array(
        'name' => _x('Testimonials', 'Post Type General Name', 'modern-tailwind'),
        'singular_name' => _x('Testimonial', 'Post Type Singular Name', 'modern-tailwind'),
        'menu_name' => __('Testimonials', 'modern-tailwind'),
        'all_items' => __('All Testimonials', 'modern-tailwind'),
        'add_new_item' => __('Add New Testimonial', 'modern-tailwind'),
        'add_new' => __('Add New', 'modern-tailwind'),
        'new_item' => __('New Testimonial', 'modern-tailwind'),
        'edit_item' => __('Edit Testimonial', 'modern-tailwind'),
        'update_item' => __('Update Testimonial', 'modern-tailwind'),
        'view_item' => __('View Testimonial', 'modern-tailwind'),
        'search_items' => __('Search Testimonial', 'modern-tailwind'),
        'not_found' => __('Not found', 'modern-tailwind'),
        'not_found_in_trash' => __('Not found in Trash', 'modern-tailwind'),
        'featured_image' => __('Author Photo', 'modern-tailwind'),
        'set_featured_image' => __('Set author photo', 'modern-tailwind'),
        'remove_featured_image' => __('Remove author photo', 'modern-tailwind'),
    );
    $args_testimonials = array(
        'label' => __('Testimonial', 'modern-tailwind'),
        'description' => __('Testimonial Description', 'modern-tailwind'),
        'labels' => $labels_testimonials,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-format-quote',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true,
    );
    register_post_type('testimonial', $args_testimonials);
}
add_action('init', 'modern_tailwind_register_cpt');
