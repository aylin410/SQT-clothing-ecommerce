<?php

namespace App\Support\Storefront;

final class HomepageImageSpec
{
    /**
     * Upload guidance shown in admin. Pixel sizes are 2× the CSS box for retina.
     *
     * @return array{
     *     uses_images: bool,
     *     desktop: array{width: int, height: int, css: string, viewport: string},
     *     tablet: array{width: int, height: int, css: string, viewport: string},
     *     mobile: array{width: int, height: int, css: string, viewport: string},
     *     composition: string
     * }|array{uses_images: false, composition: string}
     */
    public static function for(string $placement): array
    {
        return match ($placement) {
            'hero' => [
                'uses_images' => true,
                'desktop' => ['width' => 2880, 'height' => 1120, 'css' => '1440×560', 'viewport' => 'Desktop ≥1024px'],
                'tablet' => ['width' => 1536, 'height' => 1120, 'css' => '768×560', 'viewport' => 'Tablet 768–1023px'],
                'mobile' => ['width' => 780, 'height' => 640, 'css' => '390×320', 'viewport' => 'Mobile <768px'],
                'composition' => 'Keep the subject centered. Leave the lower-left area light and uncluttered for dark headline text (no image scrim).',
            ],
            'tiles' => [
                'uses_images' => true,
                'desktop' => ['width' => 904, 'height' => 1206, 'css' => '451×601', 'viewport' => 'Desktop ≥1024px'],
                'tablet' => ['width' => 480, 'height' => 960, 'css' => '240×480', 'viewport' => 'Tablet 768–1023px'],
                'mobile' => ['width' => 732, 'height' => 915, 'css' => '366×458', 'viewport' => 'Mobile <768px'],
                'composition' => 'Portrait framing: keep faces in the upper half. White titles sit on a dark gradient at the bottom.',
            ],
            'editorial' => [
                'uses_images' => true,
                'desktop' => ['width' => 1364, 'height' => 840, 'css' => '682×420', 'viewport' => 'Desktop ≥1024px'],
                'tablet' => ['width' => 732, 'height' => 840, 'css' => '366×420', 'viewport' => 'Tablet 768–1023px'],
                'mobile' => ['width' => 732, 'height' => 640, 'css' => '366×320', 'viewport' => 'Mobile <768px'],
                'composition' => 'Place the subject in the upper 60%. A white text panel covers the bottom of the photo.',
            ],
            default => [
                'uses_images' => false,
                'composition' => 'This block is text-only on the homepage. Images are not displayed.',
            ],
        };
    }
}
