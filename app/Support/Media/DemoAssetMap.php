<?php

namespace App\Support\Media;

final class DemoAssetMap
{
    /**
     * Shared Git paths for the university demo catalog.
     *
     * @return array<string, array{image_path: string, image_path_tablet: string, image_path_mobile: string}>
     */
    public static function homepage(): array
    {
        return [
            'hero' => [
                'image_path' => 'images/homepage/hero-desktop.png',
                'image_path_tablet' => 'images/homepage/hero-tablet.png',
                'image_path_mobile' => 'images/homepage/hero-mobile.png',
            ],
            'tile-women' => [
                'image_path' => 'images/homepage/tile-women-desktop.png',
                'image_path_tablet' => 'images/homepage/tile-women-tablet.png',
                'image_path_mobile' => 'images/homepage/tile-women-mobile.png',
            ],
            'tile-men' => [
                'image_path' => 'images/homepage/tile-men-desktop.png',
                'image_path_tablet' => 'images/homepage/tile-men-tablet.png',
                'image_path_mobile' => 'images/homepage/tile-men-mobile.png',
            ],
            'tile-season' => [
                'image_path' => 'images/homepage/tile-season-desktop.png',
                'image_path_tablet' => 'images/homepage/tile-season-tablet.png',
                'image_path_mobile' => 'images/homepage/tile-season-mobile.png',
            ],
            'editorial-city' => [
                'image_path' => 'images/homepage/editorial-city-desktop.png',
                'image_path_tablet' => 'images/homepage/editorial-city-tablet.png',
                'image_path_mobile' => 'images/homepage/editorial-city-mobile.png',
            ],
            'editorial-office' => [
                'image_path' => 'images/homepage/editorial-office-desktop.png',
                'image_path_tablet' => 'images/homepage/editorial-office-tablet.png',
                'image_path_mobile' => 'images/homepage/editorial-office-mobile.png',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function products(): array
    {
        return [
            'classic-cotton-tee' => 'images/products/classic-cotton-tee.png',
            'relaxed-oxford-shirt' => 'images/products/relaxed-oxford-shirt.png',
            'merino-crew-sweater' => 'images/products/merino-crew-sweater.png',
            'wide-leg-trouser' => 'images/products/wide-leg-trouser.png',
            'wool-blend-overcoat' => 'images/products/wool-blend-overcoat.png',
            'high-rise-straight-jean' => 'images/products/high-rise-straight-jean.png',
            'slim-tapered-jean' => 'images/products/slim-tapered-jean.png',
            'low-profile-canvas-sneaker' => 'images/products/low-profile-canvas-sneaker.png',
            'suede-penny-loafer' => 'images/products/suede-penny-loafer.png',
            'woven-crossbody-bag' => 'images/products/woven-crossbody-bag.png',
            'linen-pull-on-short' => 'images/products/linen-pull-on-short.png',
            'fluid-midi-dress' => 'images/products/fluid-midi-dress.png',
            'relaxed-chambray-blouse' => 'images/products/relaxed-chambray-blouse.png',
            'silk-blend-camisole-blouse' => 'images/products/silk-blend-camisole-blouse.png',
            'striped-jersey-tee' => 'images/products/striped-jersey-tee.png',
        ];
    }

    /**
     * Storage hashes from this team's original admin uploads of the demo photos.
     *
     * @return list<string>
     */
    public static function legacyStoragePaths(): array
    {
        return [
            'homepage/MPm2SgcIZXLF5puErIOhBgU5YlGTDXAjIk6aAD26.png',
            'homepage/XKzshoyXrYEjP5Er4NeZS2hBsnnHaOJTkFHySlxg.png',
            'homepage/iJeybdjToIP4s7ir69yFX01YjIQ0lwgJfct0c13p.png',
            'homepage/eH5PM3VqNFSdAackyiwNsC5Drqr3W8rFK18ieSGi.png',
            'homepage/48cabWww59rKYzS8IUDrVdJ5fMpRLQ3fTR2M00oQ.png',
            'homepage/A5OHjvtnF6f73D8U43UAa5fGGixyJ7PXk5KQTIkn.png',
            'homepage/D8vEvrScecABUMhkYe46aZifAfWtgw4JpZ6scZ2p.png',
            'homepage/OJEHuaVFqqbSIrDhhLlUFkiNX3gfvkuoCoXGKb2y.png',
            'homepage/qgglM3Duhc24hMlKimkesUDS9a08IvkM8DojqZkl.png',
            'homepage/XPnB4y7cBA8c5Hymh2rr7s7k3zK0KZO2Jr6509fy.png',
            'homepage/dOtnMTRInUCcCNIAGZZIXU7UbUN0WdjFPlEwWSII.png',
            'homepage/sz2yi8Psd8hx78p1m7H0fVDvf5JdZxE2a3HPNTrP.png',
            'homepage/XgXk9Nk526MTUUfWz3OXwiXoswhV1EPPKCrlTBuH.png',
            'homepage/6lMG7wfGKjiFNAzZe7LlxODhXZkr682XocOrn0QW.png',
            'homepage/1fAMBk7Jotcvhf9ma2QNRdmaHKiih9MfrzkFCW7z.png',
            'homepage/ZZwDTSRyp3Of9JLd8rN0lx3UgZdDDw4S0H6UwRu5.png',
            'homepage/hdWe6JwB4c4HsifH8zNOhkfPy1av8z324WQDwYO4.png',
            'homepage/g8QBywCzhz5UGgxkfS6aCpsX7SNl5ewpa4h9nxaE.png',
            'products/1/crtz7yyijjdIEndshtYNvNjTvVGJhJ60nu8ju3zX.png',
            'products/2/itE6WhnmtDbsMPpEoXo0P8Kaw4AJKmABgIMC6wHa.png',
            'products/3/Huz46Sy7aa1sgYOctF9JxfFvfkuzhmxemsP0N3EK.png',
            'products/4/ju7zY2WOCHGur2y6W6s4uRcBfkjSr3wJNsq4pF9c.png',
            'products/5/zqYmYJKzZ5fKPrOaLmV5hJHhM83rSXqjrDsvkCeJ.png',
        ];
    }

    public static function canReplace(?string $current, string $shared): bool
    {
        if (! filled($current) || $current === $shared) {
            return true;
        }

        return in_array($current, self::legacyStoragePaths(), true);
    }
}
