<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_SEO_Manager
{

    public function __construct()
    {
        add_action('wp_head', array($this, 'inject_local_business_schema'));
    }

    public function inject_local_business_schema()
    {
        $name = get_option('simbra_company_name');
        $phone = get_option('simbra_phone');
        $address = get_option('simbra_address');
        $logo = get_option('simbra_logo_url');
        $hours = get_option('simbra_opening_hours');

        if (!$name)
            return;

        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness', // Could be 'FireProtectionService' if valid in Schema.org or specific Service
            'name' => $name,
            'image' => $logo,
            'telephone' => $phone,
            'address' => array(
                '@type' => 'PostalAddress',
                'streetAddress' => $address // Simplified for MVP, user puts full address string
            ),
            'openingHours' => $hours,
            'priceRange' => '$$'
        );

        echo '<!-- Simbra Auto-SEO -->' . "\n";
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        echo '<!-- /Simbra Auto-SEO -->' . "\n";
    }
}

new Simbra_SEO_Manager();
