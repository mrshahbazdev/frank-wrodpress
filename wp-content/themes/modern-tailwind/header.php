<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth overflow-x-hidden">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    $seo_desc = get_option('simbra_seo_desc');
    if ($seo_desc): ?>
        <meta name="description" content="<?php echo esc_attr($seo_desc); ?>">
    <?php endif; ?>
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('antialiased text-gray-800 bg-surface min-h-screen flex flex-col overflow-x-hidden'); ?>>
    <?php wp_body_open(); ?>

    <?php
    // Simbra Dynamic Data
    $logo = get_theme_mod('simbra_logo_url');
    $company = get_theme_mod('simbra_company_name', get_bloginfo('name'));
    $phone = get_theme_mod('simbra_phone', '0123-456-789');
    ?>

    <header
        class="site-header sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300"
        id="main-header">
        <div class="container mx-auto px-4 h-auto py-4 flex items-center justify-between">
            <!-- Logo -->
            <div class="logo flex-shrink-0">
                <a href="<?php echo home_url(); ?>" class="flex flex-row items-center gap-3 group text-left">
                    <?php if ($logo): ?>
                        <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($company); ?>"
                            class="h-14 w-auto object-contain group-hover:opacity-90 transition">
                    <?php else: ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-simbra.png"
                            alt="<?php echo esc_attr($company); ?>"
                            class="h-14 w-auto object-contain group-hover:opacity-90 transition">
                    <?php endif; ?>

                </a>
            </div>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center space-x-8">
                <!-- Dynamic Menu Styles Based on Customizer Selection -->
                <style>
                    <?php
                    $menu_style = get_theme_mod('simbra_menu_style', 'style-1');

                    if ($menu_style === 'style-1'): // Classic Horizontal
                    ?>
                    /* Style 1: Classic Horizontal */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 2rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.5rem 0.75rem !important;
                        font-size: 0.95rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        transition: color 0.2s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        color: #e60000 !important;
                    }

                    <?php elseif ($menu_style === 'style-2'): // Modern Underline ?>
                    /* Style 2: Modern Underline Effect */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 2.5rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.5rem 0 !important;
                        font-size: 0.95rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        position: relative !important;
                        transition: color 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a::after {
                        content: '' !important;
                        position: absolute !important;
                        bottom: 0 !important;
                        left: 0 !important;
                        width: 0 !important;
                        height: 2px !important;
                        background-color: #e60000 !important;
                        transition: width 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a:hover::after,
                    #main-menu-desktop>li.current-menu-item>a::after {
                        width: 100% !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        color: #e60000 !important;
                    }

                    <?php elseif ($menu_style === 'style-3'): // Centered Minimal ?>
                    /* Style 3: Centered Minimal */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        justify-content: center !important;
                        gap: 3rem !important;
                        list-style: none !important;
                        margin: 0 auto !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.75rem 1.25rem !important;
                        font-size: 0.95rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        border-radius: 0.5rem !important;
                        transition: all 0.2s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        background-color: #f3f4f6 !important;
                        color: #e60000 !important;
                    }

                    <?php elseif ($menu_style === 'style-4'): // Bold Uppercase ?>
                    /* Style 4: Bold Uppercase */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 2rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.5rem 0.75rem !important;
                        font-size: 0.85rem !important;
                        font-weight: 700 !important;
                        text-transform: uppercase !important;
                        letter-spacing: 0.05em !important;
                        color: #374151 !important;
                        transition: all 0.2s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        color: #e60000 !important;
                        transform: translateY(-2px) !important;
                    }

                    <?php elseif ($menu_style === 'style-5'): // Gradient Background ?>
                    /* Style 5: Gradient Background */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 1rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.75rem 1.5rem !important;
                        font-size: 0.95rem !important;
                        font-weight: 600 !important;
                        color: #374151 !important;
                        border-radius: 0.5rem !important;
                        transition: all 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        background: linear-gradient(135deg, #e60000 0%, #b30000 100%) !important;
                        color: #ffffff !important;
                        transform: scale(1.05) !important;
                    }

                    <?php elseif ($menu_style === 'style-6'): // Border Highlight ?>
                    /* Style 6: Border Highlight */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 2rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.75rem 0.75rem !important;
                        font-size: 0.95rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        border-top: 3px solid transparent !important;
                        transition: all 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        border-top-color: #e60000 !important;
                        color: #e60000 !important;
                    }

                    <?php elseif ($menu_style === 'style-7'): // Separated Items ?>
                    /* Style 7: Separated Items */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 0 !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 1.5rem !important;
                        padding-bottom: 0.5rem !important;
                        border-right: 1px solid #e5e7eb !important;
                    }

                    #main-menu-desktop>li:last-child {
                        border-right: none !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.5rem 0 !important;
                        font-size: 0.95rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        transition: color 0.2s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        color: #e60000 !important;
                    }

                    <?php elseif ($menu_style === 'style-8'): // Floating Pills ?>
                    /* Style 8: Floating Pills */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 0.75rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.5rem 1.25rem !important;
                        font-size: 0.9rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        background-color: #f9fafb !important;
                        border-radius: 9999px !important;
                        border: 1px solid #e5e7eb !important;
                        transition: all 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        background-color: #e60000 !important;
                        color: #ffffff !important;
                        border-color: #e60000 !important;
                        box-shadow: 0 4px 8px rgba(230, 0, 0, 0.2) !important;
                    }

                    <?php elseif ($menu_style === 'style-9'): // Double Line ?>
                    /* Style 9: Double Line */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 2.5rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 1rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.5rem 0 !important;
                        font-size: 0.95rem !important;
                        font-weight: 500 !important;
                        color: #374151 !important;
                        position: relative !important;
                        transition: color 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a::before,
                    #main-menu-desktop>li>a::after {
                        content: '' !important;
                        position: absolute !important;
                        left: 0 !important;
                        width: 0 !important;
                        height: 2px !important;
                        background-color: #e60000 !important;
                        transition: width 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a::before {
                        bottom: -5px !important;
                    }

                    #main-menu-desktop>li>a::after {
                        bottom: -10px !important;
                    }

                    #main-menu-desktop>li>a:hover::before,
                    #main-menu-desktop>li>a:hover::after,
                    #main-menu-desktop>li.current-menu-item>a::before,
                    #main-menu-desktop>li.current-menu-item>a::after {
                        width: 100% !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        color: #e60000 !important;
                    }

                    <?php elseif ($menu_style === 'style-10'): // Shadow Depth ?>
                    /* Style 10: Shadow Depth */
                    #main-menu-desktop {
                        display: flex !important;
                        flex-direction: row !important;
                        align-items: center !important;
                        gap: 1rem !important;
                        list-style: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                    }

                    #main-menu-desktop>li {
                        display: inline-flex !important;
                        align-items: center !important;
                        height: 100% !important;
                        position: relative !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        padding-bottom: 0.5rem !important;
                    }

                    #main-menu-desktop>li>a {
                        display: inline-flex !important;
                        align-items: center !important;
                        white-space: nowrap !important;
                        padding: 0.75rem 1.25rem !important;
                        font-size: 0.95rem !important;
                        font-weight: 600 !important;
                        color: #374151 !important;
                        border-radius: 0.375rem !important;
                        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
                        transition: all 0.3s ease !important;
                    }

                    #main-menu-desktop>li>a:hover,
                    #main-menu-desktop>li.current-menu-item>a {
                        color: #e60000 !important;
                        box-shadow: 0 10px 20px rgba(230, 0, 0, 0.15), 0 4px 8px rgba(0, 0, 0, 0.1) !important;
                        transform: translateY(-2px) !important;
                    }

                    <?php endif; ?>

                    /* Common Dropdown Styles (All menu styles) */
                    #main-menu-desktop .sub-menu,
                    #main-menu-desktop .children {
                        display: none;
                        position: absolute !important;
                        top: 100% !important;
                        left: 0 !important;
                        min-width: 200px !important;
                        background-color: #ffffff !important;
                        border: 1px solid #f3f4f6 !important;
                        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
                        border-radius: 0.75rem !important;
                        z-index: 100 !important;
                        padding: 0.5rem 0 !important;
                        margin-top: 0 !important;
                    }

                    #main-menu-desktop li:hover>.sub-menu,
                    #main-menu-desktop li:hover>.children {
                        display: block !important;
                    }

                    #main-menu-desktop .sub-menu li,
                    #main-menu-desktop .children li {
                        display: block !important;
                        width: 100% !important;
                        padding-bottom: 0 !important;
                    }

                    #main-menu-desktop .sub-menu a,
                    #main-menu-desktop .children a {
                        display: block !important;
                        padding: 0.75rem 1rem !important;
                        color: #374151 !important;
                        white-space: nowrap !important;
                    }

                    #main-menu-desktop .sub-menu a:hover,
                    #main-menu-desktop .children a:hover {
                        background-color: #f9fafb !important;
                        color: #e60000 !important;
                        /* Primary Color */
                    }
                </style>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id' => 'main-menu-desktop', // Explicit ID for styling
                    'menu_class' => 'flex flex-row items-center space-x-6 text-sm font-medium text-gray-600 list-none',
                    'container' => false,
                    'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>', // Ensure UL is rendered
                    'fallback_cb' => 'modern_tailwind_menu_fallback', // Custom styled fallback
                    'walker' => new Modern_Tailwind_Walker(), // Use Custom Walker
                ));
                ?>
            </nav>

            <!-- CTA / Phone -->
            <div class="hidden md:flex items-center space-x-6">
                <?php if ($phone): ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>"
                        class="text-slate-700 font-bold hidden lg:flex items-center gap-2 hover:text-primary transition">
                        <span class="dashicons dashicons-phone"></span> <?php echo esc_html($phone); ?>
                    </a>
                <?php endif; ?>

                <!-- Header CTA Widget Area -->
                <?php if (is_active_sidebar('header-cta')): ?>
                    <?php dynamic_sidebar('header-cta'); ?>
                <?php else: ?>
                    <a href="<?php echo home_url('/contact'); ?>"
                        class="bg-simbra-red text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-red-500/30 hover:shadow-red-500/50 hover:-translate-y-0.5 transition-all duration-200">
                        Offer
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-800 focus:outline-none p-2 relative z-50" id="mobile-menu-toggle">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobile-menu-overlay"
            class="hidden md:hidden bg-white w-full min-h-screen pt-20 px-6 shadow-2xl overflow-hidden transform translate-x-full transition-transform duration-300 ease-in-out"
            style="position: relative; z-index: 40;">

            <style>
                /* Mobile Menu Styling */
                #mobile-menu {
                    list-style: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    display: flex !important;
                    flex-direction: column !important;
                    gap: 0.5rem !important;
                }

                #mobile-menu>li {
                    display: block !important;
                    width: 100% !important;
                }

                #mobile-menu>li>a {
                    display: block !important;
                    padding: 0.75rem 1rem !important;
                    border-radius: 0.5rem !important;
                    font-size: 1.125rem !important;
                    font-weight: 700 !important;
                    color: #1e293b !important;
                    background: transparent !important;
                    transition: background-color 0.2s ease !important;
                }

                #mobile-menu>li>a:hover {
                    background-color: #f1f5f9 !important;
                }

                /* Mobile Menu Submenu Indentation */
                #mobile-menu-overlay .sub-menu,
                #mobile-menu .sub-menu {
                    padding-left: 1.5rem !important;
                    border-left: 2px solid #f3f4f6 !important;
                    margin-top: 0.5rem !important;
                    display: flex !important;
                    flex-direction: column !important;
                    gap: 0.5rem !important;
                    list-style: none !important;
                }

                #mobile-menu-overlay .sub-menu a,
                #mobile-menu .sub-menu a {
                    font-size: 1rem !important;
                    font-weight: 500 !important;
                    color: #4b5563 !important;
                }
            </style>

            <nav class="flex flex-col space-y-2">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary', // Use same menu as desktop
                    'menu_id' => 'mobile-menu',
                    'menu_class' => 'flex flex-col space-y-2',
                    'container' => false,
                    'fallback_cb' => 'modern_tailwind_menu_fallback',
                    'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    'link_before' => '',
                    'link_after' => '',
                    'walker' => new Modern_Tailwind_Mobile_Walker(), // Use mobile walker
                ));
                ?>
            </nav>

            <div class="mt-auto mb-8 border-t border-gray-100 pt-8">
                <?php if ($phone): ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>"
                        class="flex items-center justify-center gap-2 w-full py-3 text-lg font-bold text-slate-600 hover:text-primary transition-colors mb-4 bg-gray-50 rounded-xl">
                        <span class="dashicons dashicons-phone"></span> <?php echo esc_html($phone); ?>
                    </a>
                <?php endif; ?>

                <a href="<?php echo home_url('/contact'); ?>"
                    class="block w-full text-center bg-gradient-to-r from-primary to-red-600 text-white py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                    Free Inspection
                </a>
            </div>
        </div>

        <script>
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu-overlay');
            const body = document.body;
            let isOpen = false;

            toggleBtn.addEventListener('click', () => {
                isOpen = !isOpen;
                if (isOpen) {
                    // Open Menu
                    // First make it visible (display: block)
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.add('flex', 'flex-col');

                    // Small delay to ensure display change applies before animation
                    setTimeout(() => {
                        mobileMenu.classList.remove('translate-x-full');
                        mobileMenu.classList.add('translate-x-0');
                    }, 10);

                    body.style.overflow = 'hidden'; // Prevent scrolling
                } else {
                    // Close Menu
                    // First slide out
                    mobileMenu.classList.remove('translate-x-0');
                    mobileMenu.classList.add('translate-x-full');

                    // After transition completes, hide it (display: none)
                    setTimeout(() => {
                        mobileMenu.classList.remove('flex', 'flex-col');
                        mobileMenu.classList.add('hidden');
                    }, 300); // Match transition duration

                    body.style.overflow = '';
                }
            });

            // Mobile Submenu Toggle
            document.addEventListener('DOMContentLoaded', function () {
                const mobileMenuItems = document.querySelectorAll('#mobile-menu > li.menu-item-has-children > a');

                mobileMenuItems.forEach(function (menuLink) {
                    menuLink.addEventListener('click', function (e) {
                        e.preventDefault(); // Prevent navigation

                        const parentLi = this.parentElement;
                        const submenu = parentLi.querySelector('.sub-menu');

                        if (submenu) {
                            // Toggle submenu visibility
                            if (submenu.style.display === 'none' || submenu.style.display === '') {
                                submenu.style.display = 'flex';
                                parentLi.classList.add('submenu-open');
                            } else {
                                submenu.style.display = 'none';
                                parentLi.classList.remove('submenu-open');
                            }
                        }
                    });
                });
            });
        </script>

        <style>
            /* Mobile Menu Submenu Styling */
            #mobile-menu .sub-menu {
                display: none;
                /* Initially hidden */
                transition: all 0.3s ease;
            }

            #mobile-menu .submenu-open .sub-menu {
                display: flex !important;
            }
        </style>
    </header>