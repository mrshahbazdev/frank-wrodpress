<?php
/**
 * Register Block Patterns
 *
 * @package Modern_Tailwind
 */

function modern_tailwind_register_block_patterns()
{
    if (!function_exists('register_block_pattern_category')) {
        return;
    }

    register_block_pattern_category(
        'simbra',
        array('label' => __('Simbra Theme', 'modern-tailwind'))
    );

    /**
     * Hero Pattern
     */
    register_block_pattern(
        'simbra/hero',
        array(
            'title' => __('Hero Section', 'modern-tailwind'),
            'categories' => array('simbra'),
            'content' => '
				<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"secondary","layout":{"type":"constrained","contentSize":"1280px"}} -->
				<div class="wp-block-group alignfull has-secondary-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
					<!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
					<div class="wp-block-columns alignwide are-vertically-aligned-center">
						<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
						<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
							<!-- wp:heading {"level":1,"style":{"typography":{"lineHeight":"1.1","textTransform":"none","fontSize":"4rem"}},"textColor":"white"} -->
							<h1 class="wp-block-heading has-white-color has-text-color" style="font-size:4rem;line-height:1.1;text-transform:none">Protect What Matters Most.</h1>
							<!-- /wp:heading -->

							<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.6"}},"textColor":"gray-300"} -->
							<p class="has-gray-300-color has-text-color" style="font-size:1.25rem;line-height:1.6">Leading fire protection services in Solingen. Certified safety, 24/7 support, and digital maintenance logs.</p>
							<!-- /wp:paragraph -->

							<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
							<div class="wp-block-buttons">
								<!-- wp:button {"backgroundColor":"primary","style":{"border":{"radius":"9999px"}}} -->
								<div class="wp-block-button"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" style="border-radius:9999px">Get a Quote</a></div>
								<!-- /wp:button -->

								<!-- wp:button {"style":{"border":{"radius":"9999px"}},"className":"is-style-outline","textColor":"white"} -->
								<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color wp-element-button" style="border-radius:9999px">Learn More</a></div>
								<!-- /wp:button -->
							</div>
							<!-- /wp:buttons -->
						</div>
						<!-- /wp:column -->

						<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
						<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
							<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-default rounded-3xl shadow-xl"} -->
							<figure class="wp-block-image size-large is-style-default rounded-3xl shadow-xl"><img src="https://placehold.co/800x600/png" alt="Hero Image"/></figure>
							<!-- /wp:image -->
						</div>
						<!-- /wp:column -->
					</div>
					<!-- /wp:columns -->
				</div>
				<!-- /wp:group -->
			',
        )
    );

    /**
     * Services Grid Pattern
     */
    register_block_pattern(
        'simbra/services-grid',
        array(
            'title' => __('Services Grid', 'modern-tailwind'),
            'categories' => array('simbra'),
            'content' => '
				<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
				<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
					<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"3rem"}},"className":"mb-12"} -->
					<h2 class="wp-block-heading has-text-align-center mb-12" style="font-size:3rem">Our Services</h2>
					<!-- /wp:heading -->

					<!-- wp:columns {"align":"wide"} -->
					<div class="wp-block-columns alignwide">
						<!-- wp:column {"style":{"border":{"width":"1px","radius":"16px"},"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}}},"borderColor":"gray-200"} -->
						<div class="wp-block-column has-border-color has-gray-200-border-color" style="border-width:1px;border-radius:16px;padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem">
							<!-- wp:heading {"level":3,"fontSize":"large"} -->
							<h3 class="wp-block-heading has-large-font-size">Fire Extinguishers</h3>
							<!-- /wp:heading -->
							<!-- wp:paragraph -->
							<p>Installation and maintenance of all types of extinguishers.</p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:column -->

						<!-- wp:column {"style":{"border":{"width":"1px","radius":"16px"},"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}}},"borderColor":"gray-200"} -->
						<div class="wp-block-column has-border-color has-gray-200-border-color" style="border-width:1px;border-radius:16px;padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem">
							<!-- wp:heading {"level":3,"fontSize":"large"} -->
							<h3 class="wp-block-heading has-large-font-size">Smoke Detectors</h3>
							<!-- /wp:heading -->
							<!-- wp:paragraph -->
							<p>Advanced detection systems for early warning.</p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:column -->

						<!-- wp:column {"style":{"border":{"width":"1px","radius":"16px"},"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}}},"borderColor":"gray-200"} -->
						<div class="wp-block-column has-border-color has-gray-200-border-color" style="border-width:1px;border-radius:16px;padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem">
							<!-- wp:heading {"level":3,"fontSize":"large"} -->
							<h3 class="wp-block-heading has-large-font-size">Safety Training</h3>
							<!-- /wp:heading -->
							<!-- wp:paragraph -->
							<p>Employee training for emergency situations.</p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:column -->
					</div>
					<!-- /wp:columns -->
				</div>
				<!-- /wp:group -->
			',
        )
    );

    /**
     * CTA Pattern
     */
    register_block_pattern(
        'simbra/cta',
        array(
            'title' => __('CTA Banner', 'modern-tailwind'),
            'categories' => array('simbra'),
            'content' => '
				<!-- wp:cover {"url":"https://placehold.co/1920x600/020617/ffffff","dimRatio":70,"overlayColor":"secondary","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}}} -->
				<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><span aria-hidden="true" class="wp-block-cover__background has-secondary-background-color has-background-dim-70 has-background-dim"></span><img class="wp-block-cover__image-background" src="https://placehold.co/1920x600/020617/ffffff" alt="" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
				<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"3.5rem"}},"textColor":"white"} -->
				<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color" style="font-size:3.5rem">Ready to Secure Your Property?</h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.5rem"}},"textColor":"gray-300"} -->
				<p class="has-text-align-center has-gray-300-color has-text-color" style="font-size:1.5rem">Contact us today for a free consultation.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button {"backgroundColor":"primary","size":"large","style":{"border":{"radius":"9999px"}}} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-50 has-custom-font-size has-large-font-size"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" style="border-radius:9999px">Contact Us</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
				</div></div>
				<!-- /wp:cover -->
			',
        )
    );
}
add_action('init', 'modern_tailwind_register_block_patterns');
