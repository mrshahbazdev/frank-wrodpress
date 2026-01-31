<?php
// optimize-media.php
// Converts all PNGs in theme/assets/images to WebP

$theme_path = 'c:/sites/wordpress/wp-content/themes/modern-tailwind/assets/images/';
$files = glob($theme_path . '*.png');

if (!$files) {
    die("No PNG files found in $theme_path\n");
}

echo "Found " . count($files) . " PNG files. Converting to WebP...\n";

foreach ($files as $file) {
    $image = imagecreatefrompng($file);
    if ($image) {
        // Handle transparency
        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        $webp_file = str_replace('.png', '.webp', $file);

        // Quality 80 is a good balance
        if (imagewebp($image, $webp_file, 80)) {
            echo "Converted: " . basename($file) . " -> " . basename($webp_file) . "\n";
            imagedestroy($image);
        } else {
            echo "Failed to convert: " . basename($file) . "\n";
        }
    } else {
        echo "Could not load: " . basename($file) . "\n";
    }
}

echo "Optimization Complete.\n";
