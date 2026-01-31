<?php
/**
 * Theme functions and definitions
 *
 * @package Modern_Tailwind
 */

if (!defined('_S_VERSION')) {
	// Define version for cache busting
	define('_S_VERSION', '1.0.0');
}

function modern_tailwind_setup()
{
	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	// Let WordPress manage the document title.
	add_theme_support('title-tag');

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support('post-thumbnails');

	// Add Elementor Support
	add_theme_support('elementor');

	// Switch default core markup for search form, comment form, and comments to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Register Navigation Menus
	register_nav_menus(
		array(
			'primary' => esc_html__('Primary Menu', 'modern-tailwind'),
			'mobile' => esc_html__('Mobile Menu', 'modern-tailwind'),
			'footer-menu' => esc_html__('Footer Menu', 'modern-tailwind'),
		)
	);
}
add_action('after_setup_theme', 'modern_tailwind_setup');

/**
 * Custom comment display callback
 */
function modern_tailwind_comment($comment, $args, $depth)
{
	$GLOBALS['comment'] = $comment;
	?>
	<li <?php comment_class('bg-slate-50 rounded-2xl p-6 hover:bg-slate-100 transition-colors'); ?>
		id="comment-<?php comment_ID(); ?>">
		<div class="flex gap-4">
			<div class="flex-shrink-0">
				<?php echo get_avatar($comment, 56, '', '', array('class' => 'rounded-full ring-2 ring-white shadow-md')); ?>
			</div>
			<div class="flex-1 min-w-0">
				<div class="flex items-start justify-between mb-2">
					<div>
						<h4 class="font-bold text-slate-900 text-lg">
							<?php echo get_comment_author_link(); ?>
						</h4>
						<time class="text-xs text-slate-500" datetime="<?php comment_time('c'); ?>">
							<?php printf('%1$s at %2$s', get_comment_date(), get_comment_time()); ?>
						</time>
					</div>
					<?php
					comment_reply_link(array_merge($args, array(
						'depth' => $depth,
						'max_depth' => $args['max_depth'],
						'reply_text' => '<span class="inline-flex items-center gap-1 text-sm font-medium text-primary-600 hover:text-primary-700"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg> Reply</span>',
					)));
					?>
				</div>

				<?php if ($comment->comment_approved == '0'): ?>
					<p class="text-amber-600 bg-amber-50 px-3 py-2 rounded-lg text-sm mb-3 inline-flex items-center gap-2">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
						</svg>
						Your comment is awaiting moderation.
					</p>
				<?php endif; ?>

				<div class="prose prose-sm max-w-none text-slate-700">
					<?php comment_text(); ?>
				</div>
			</div>
		</div>
		<?php
}


/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function modern_tailwind_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Footer Column 1', 'modern-tailwind'),
			'id' => 'footer-1',
			'description' => esc_html__('Add widgets here to appear in the first column of the footer.', 'modern-tailwind'),
			'before_widget' => '<section id="%1$s" class="widget %2$s mb-6">',
			'after_widget' => '</section>',
			'before_title' => '<h3 class="widget-title text-lg font-bold mb-4 text-white border-b border-slate-700 inline-block pb-2">',
			'after_title' => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name' => esc_html__('Footer Column 2', 'modern-tailwind'),
			'id' => 'footer-2',
			'description' => esc_html__('Add widgets here to appear in the second column of the footer.', 'modern-tailwind'),
			'before_widget' => '<section id="%1$s" class="widget %2$s mb-6">',
			'after_widget' => '</section>',
			'before_title' => '<h3 class="widget-title text-lg font-bold mb-4 text-white border-b border-slate-700 inline-block pb-2">',
			'after_title' => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name' => esc_html__('Footer Column 3', 'modern-tailwind'),
			'id' => 'footer-3',
			'description' => esc_html__('Add widgets here to appear in the third column of the footer.', 'modern-tailwind'),
			'before_widget' => '<section id="%1$s" class="widget %2$s mb-6">',
			'after_widget' => '</section>',
			'before_title' => '<h3 class="widget-title text-lg font-bold mb-4 text-white border-b border-slate-700 inline-block pb-2">',
			'after_title' => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name' => esc_html__('Header CTA Area', 'modern-tailwind'),
			'id' => 'header-cta',
			'description' => esc_html__('Replaces the "Get Quote" button in the header.', 'modern-tailwind'),
			'before_widget' => '<div id="%1$s" class="header-widget %2$s">',
			'after_widget' => '</div>',
			'before_title' => '<h3 class="hidden">',
			'after_title' => '</h3>',
		)
	);
}
add_action('widgets_init', 'modern_tailwind_widgets_init');

/**
 * Enqueue scripts and styles.
 */
/**
 * Enqueue scripts and styles.
 */
function modern_tailwind_scripts()
{
	$css_file = get_template_directory() . '/assets/css/main.css';
	$version = file_exists($css_file) ? filemtime($css_file) : _S_VERSION;
	wp_enqueue_style('modern-tailwind-style', get_template_directory_uri() . '/assets/css/main.css', array(), $version);

	// Enqueue Google Fonts (Inter and Merriweather)
	wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@300;400;700&display=swap', array(), null);
}
add_action('wp_enqueue_scripts', 'modern_tailwind_scripts');

/**
 * Enqueue Admin Scripts and Styles
 */
function modern_tailwind_admin_scripts($hook)
{
	// Load only on Theme Options page
	if ('toplevel_page_simbra-theme-options' != $hook) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script('simbra-admin-js', get_template_directory_uri() . '/assets/js/admin.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_style('simbra-admin-css', get_template_directory_uri() . '/assets/css/admin.css', array(), _S_VERSION);
}
add_action('admin_enqueue_scripts', 'modern_tailwind_admin_scripts');

/**

/**
 * Custom Post Types
 */
require get_template_directory() . '/inc/custom-post-types.php';

/**
 * Page Builder Meta Fields
 */
require get_template_directory() . '/inc/meta-builder.php';
// Theme Options (Legacy Removed in Phase 6)
// require get_template_directory() . '/inc/theme-options.php';

// Customizer
require get_template_directory() . '/inc/customizer.php';

// Block Patterns
require get_template_directory() . '/inc/block-patterns.php';

// Breadcrumbs
require get_template_directory() . '/inc/breadcrumbs.php';

/**
 * Custom Menu Fallback
 * uses wp_list_pages with the same classes as the main menu.
 */
require get_template_directory() . '/inc/class-tailpress-walker.php';

function modern_tailwind_menu_fallback($args)
{
	// Check if a menu_id was passed, otherwise generate one or leave empty
	$id_attr = !empty($args['menu_id']) ? ' id="' . esc_attr($args['menu_id']) . '"' : '';

	// Check for menu_class
	$class_attr = !empty($args['menu_class']) ? ' class="' . esc_attr($args['menu_class']) . '"' : '';

	// Output the list
	// Note: We use items_wrap format if possible, but wp_list_pages outputs LIs.
	// So we manually wrap it in a UL with the correct classes/IDs.
	echo '<ul' . $id_attr . $class_attr . '>';

	wp_list_pages(array(
		'title_li' => '',
		'echo' => true,
		'depth' => 0, // Allow depth even in fallback if pages are nested
	));

	echo '</ul>';
}

/**
 * Helper to get theme options.
 * Prioritizes Customizer (get_theme_mod) over legacy Page Options (get_option).
 */
function simbra_get_theme_option($key, $default = '')
{
	// 1. Try Customizer first
	$mod = get_theme_mod($key);
	if ($mod !== false && $mod !== null && $mod !== '') {
		return $mod;
	}

	// 2. Fallback to legacy Option Page
	$val = get_option($key);
	if ($val !== false && trim($val) !== '') {
		return $val;
	}

	return $default;
}

/**
 * Get current layout style
 */
function modern_tailwind_get_layout()
{
	return get_theme_mod('simbra_layout_style', 'layout-4');
}

/**
 * Add layout class to body
 */
function modern_tailwind_layout_body_class($classes)
{
	$layout = modern_tailwind_get_layout();
	$classes[] = 'theme-' . $layout;
	return $classes;
}
add_filter('body_class', 'modern_tailwind_layout_body_class');

/**
 * Get current footer style
 */
function modern_tailwind_get_footer_style()
{
	return get_theme_mod('simbra_footer_style', 'footer-1');
}

/**
 * Add footer class to body
 */
function modern_tailwind_footer_body_class($classes)
{
	$footer = modern_tailwind_get_footer_style();
	$classes[] = 'footer-' . $footer;
	return $classes;
}
add_filter('body_class', 'modern_tailwind_footer_body_class');

/**
 * Get current blog style
 */
function modern_tailwind_get_blog_style()
{
	return get_theme_mod('simbra_blog_style', 'blog-1');
}

/**
 * Add blog class to body (only on blog/archive pages)
 */
function modern_tailwind_blog_body_class($classes)
{
	if (is_home() || is_archive() || is_search()) {
		$blog = modern_tailwind_get_blog_style();
		$classes[] = 'blog-' . $blog;
	}
	return $classes;
}
add_filter('body_class', 'modern_tailwind_blog_body_class');

/**
 * Get current single post style
 */
function modern_tailwind_get_single_post_style()
{
	return get_theme_mod('simbra_single_post_style', 'single-1');
}

/**
 * Add single post class to body (only on single post pages)
 */
function modern_tailwind_single_post_body_class($classes)
{
	if (is_single()) {
		$single = modern_tailwind_get_single_post_style();
		$classes[] = 'single-post-' . $single;
	}
	return $classes;
}
add_filter('body_class', 'modern_tailwind_single_post_body_class');

/**
 * ===================================================================
 * THEME LAYOUT SYSTEM - Helper Functions
 * ===================================================================
 */

/**
 * Get current theme layout style
 */
function modern_tailwind_get_theme_layout()
{
	return get_theme_mod('simbra_theme_layout_style', 'layout-custom');
}

/**
 * Add theme layout class to body (applied globally)
 */
function modern_tailwind_theme_layout_body_class($classes)
{
	$layout = modern_tailwind_get_theme_layout();

	// Only add class if not custom layout
	if ($layout !== 'layout-custom') {
		$classes[] = 'theme-' . $layout;
	}

	return $classes;
}
add_filter('body_class', 'modern_tailwind_theme_layout_body_class');

