<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $apparelGuide = [
            'unit' => 'cm',
            'headers' => ['Size', 'Chest', 'Length', 'Shoulder'],
            'rows' => [
                ['S', '114', '69', '52'],
                ['M', '120', '72', '55'],
                ['L', '126', '75', '58'],
                ['XL', '132', '78', '61'],
            ],
        ];

        $pantsGuide = [
            'unit' => 'cm',
            'headers' => ['Size', 'Waist', 'Inseam', 'Hem'],
            'rows' => [
                ['S', '76', '77', '26'],
                ['M', '81', '78', '27'],
                ['L', '86', '79', '28'],
                ['XL', '91', '80', '29'],
            ],
        ];

        $capGuide = [
            'unit' => 'cm',
            'headers' => ['Size', 'Circumference', 'Crown', 'Brim'],
            'rows' => [
                ['OS', '55 - 61', '12', '7.2'],
            ],
        ];

        $products = [
            [
                'category' => 't-shirts',
                'name' => 'VOID ARCHIVE TEE',
                'slug' => 'void-archive-tee',
                'sku' => 'VD-TS-001',
                'subtitle' => '290GSM Sun-Faded Jersey',
                'description' => 'Cut in a dropped-shoulder boxy block from custom-milled 290GSM organic cotton jersey. Enzyme-washed for a lived-in vintage drape and finished with cracked water-based typographic print across the chest and spine.',
                'details' => "100% Organic Combed Cotton (290GSM)\nEnzyme & mineral pigment wash\nSingle-stitch collar rib\nCracked archival plastisol print\nModel is 183cm wearing size L",
                'price' => 78.00,
                'compare_at_price' => 92.00,
                'collection_name' => 'DROP 04 // UNDEFINED',
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'is_limited_edition' => false,
                'is_featured' => true,
                'popularity_score' => 480,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/void-archive-tee-1.png', 'alt' => 'VOID ARCHIVE TEE front editorial'],
                    ['path' => 'images/products/void-archive-tee-2.png', 'alt' => 'VOID ARCHIVE TEE detail texture'],
                ],
                'colors' => [
                    ['name' => 'Aged Ivory', 'hex' => '#E5D9C5'],
                    ['name' => 'Dark Espresso', 'hex' => '#302621'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 't-shirts',
                'name' => 'DISTORTED TYPOGRAPHY TEE',
                'slug' => 'distorted-typography-tee',
                'sku' => 'VD-TS-002',
                'subtitle' => '280GSM Pigment Dyed',
                'description' => 'Inspired by underground zine xerox culture, the Distorted Typography Tee features layered serif-and-grotesque lettering screen-printed over raw oxblood cotton. Pre-shrunk with blind-stitched hems.',
                'details' => "100% Heavyweight Ring-Spun Cotton (280GSM)\nPigment-dyed Oxblood tone\nOversized boxy silhouette\nMade in Portugal",
                'price' => 84.00,
                'compare_at_price' => null,
                'collection_name' => 'DROP 04 // UNDEFINED',
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'is_limited_edition' => false,
                'is_featured' => true,
                'popularity_score' => 450,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/distorted-typography-tee-1.png', 'alt' => 'DISTORTED TYPOGRAPHY TEE editorial view'],
                    ['path' => 'images/products/distorted-typography-tee-2.png', 'alt' => 'DISTORTED TYPOGRAPHY TEE close up'],
                ],
                'colors' => [
                    ['name' => 'Oxblood', 'hex' => '#55232D'],
                    ['name' => 'Vintage Cream', 'hex' => '#D2C1A7'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'shirts',
                'name' => 'AFTER HOURS OVERSIZED SHIRT',
                'slug' => 'after-hours-oversized-shirt',
                'sku' => 'VD-SH-003',
                'subtitle' => 'Washed Brushed Twill',
                'description' => 'Tailored yet deliberately unrestrained. Crafted from brushed cotton-linen twill with mother-of-pearl buttons, dropped yoke, and subtle raw-edge seam finishing that softens further with wear.',
                'details' => "75% Cotton, 25% European Linen\nSmoked horn-effect buttons\nSplit side gussets\nRelaxed architectural drape",
                'price' => 148.00,
                'compare_at_price' => null,
                'collection_name' => 'ARCHIVE NOCTURNE',
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'is_limited_edition' => false,
                'is_featured' => true,
                'popularity_score' => 360,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/after-hours-shirt-1.png', 'alt' => 'AFTER HOURS OVERSIZED SHIRT studio portrait'],
                    ['path' => 'images/products/after-hours-shirt-2.png', 'alt' => 'AFTER HOURS OVERSIZED SHIRT collar detail'],
                ],
                'colors' => [
                    ['name' => 'Aged Ivory', 'hex' => '#E5D9C5'],
                    ['name' => 'Dusty Taupe', 'hex' => '#A18B78'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'outerwear',
                'name' => 'DECONSTRUCTED WORK JACKET',
                'slug' => 'deconstructed-work-jacket',
                'sku' => 'VD-OW-004',
                'subtitle' => '14oz Waxed Duck Canvas',
                'description' => 'Numbered limited release. Engineered from 14oz dry-waxed cotton duck canvas with contrast oxblood corduroy collar, exposed triple-needle seams, and antique brass hardware.',
                'details' => "100% 14oz Dry-Waxed Cotton Canvas\nQuilted cupro interior lining\nTwo-way antique brass zipper\nIndividually numbered woven archive label",
                'price' => 295.00,
                'compare_at_price' => 340.00,
                'collection_name' => 'LIMITED ARCHIVE',
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'is_limited_edition' => true,
                'is_featured' => true,
                'popularity_score' => 520,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/deconstructed-work-jacket-1.png', 'alt' => 'DECONSTRUCTED WORK JACKET full editorial'],
                    ['path' => 'images/products/deconstructed-work-jacket-2.png', 'alt' => 'DECONSTRUCTED WORK JACKET hardware detail'],
                ],
                'colors' => [
                    ['name' => 'Dark Espresso', 'hex' => '#302621'],
                    ['name' => 'Oxblood', 'hex' => '#55232D'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'outerwear',
                'name' => 'NO SIGNAL HOODIE',
                'slug' => 'no-signal-hoodie',
                'sku' => 'VD-OW-005',
                'subtitle' => '520GSM Loopback Fleece',
                'description' => 'Ultra-heavy 520GSM French terry hoodie constructed without drawstrings for a stark, sculptural hood. Features tonal embroidered coordinates on the sleeve and double-layered rib cuffs.',
                'details' => "100% Loopback Cotton Fleece (520GSM)\nDouble-lined structured hood\nKangaroo pocket with concealed media sleeve\nGarment-dyed aged maroon finish",
                'price' => 175.00,
                'compare_at_price' => null,
                'collection_name' => 'DROP 04 // UNDEFINED',
                'is_new_arrival' => true,
                'is_best_seller' => true,
                'is_limited_edition' => false,
                'is_featured' => true,
                'popularity_score' => 495,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/no-signal-hoodie-1.png', 'alt' => 'NO SIGNAL HOODIE editorial front'],
                    ['path' => 'images/products/no-signal-hoodie-2.png', 'alt' => 'NO SIGNAL HOODIE fleece texture'],
                ],
                'colors' => [
                    ['name' => 'Aged Maroon', 'hex' => '#743B45'],
                    ['name' => 'Dark Espresso', 'hex' => '#302621'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'pants',
                'name' => 'STATIC WIDE LEG DENIM',
                'slug' => 'static-wide-leg-denim',
                'sku' => 'VD-PT-006',
                'subtitle' => '13.5oz Tea-Dyed Selvedge',
                'description' => 'Voluminous wide-leg silhouette cut from 13.5oz Japanese selvedge denim over-dyed in warm earth tea tones. Detailed with subtle whiskering, darted knees, and raw-finish leather back patch.',
                'details' => "100% 13.5oz Japanese Cotton Denim\nTea-stained vintage wash\nYKK Excella zip fly\nWide puddle-hem cut",
                'price' => 190.00,
                'compare_at_price' => null,
                'collection_name' => 'DROP 04 // UNDEFINED',
                'is_new_arrival' => false,
                'is_best_seller' => true,
                'is_limited_edition' => false,
                'is_featured' => true,
                'popularity_score' => 430,
                'size_guide' => $pantsGuide,
                'images' => [
                    ['path' => 'images/products/static-wide-denim-1.png', 'alt' => 'STATIC WIDE LEG DENIM editorial'],
                    ['path' => 'images/products/static-wide-denim-2.png', 'alt' => 'STATIC WIDE LEG DENIM drape detail'],
                ],
                'colors' => [
                    ['name' => 'Dark Espresso', 'hex' => '#302621'],
                    ['name' => 'Dusty Taupe', 'hex' => '#A18B78'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'accessories',
                'name' => 'ARCHIVE LOGO CAP',
                'slug' => 'archive-logo-cap',
                'sku' => 'VD-AC-007',
                'subtitle' => 'Washed Cotton Twill',
                'description' => 'Unstructured six-panel dad cap rendered in heavy enzyme-washed cotton twill. Features high-density chain-stitched VOID DEPT. serif insignia and tarnished brass rear clasp.',
                'details' => "100% Brushed Cotton Twill\nUnstructured low-profile crown\nCustom brass buckle strap\nOne size fits all (adjustable)",
                'price' => 54.00,
                'compare_at_price' => null,
                'collection_name' => 'ESSENTIAL OBJECTS',
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'is_limited_edition' => false,
                'is_featured' => true,
                'popularity_score' => 310,
                'size_guide' => $capGuide,
                'images' => [
                    ['path' => 'images/products/archive-logo-cap-1.png', 'alt' => 'ARCHIVE LOGO CAP side profile'],
                    ['path' => 'images/products/archive-logo-cap-2.png', 'alt' => 'ARCHIVE LOGO CAP embroidery detail'],
                ],
                'colors' => [
                    ['name' => 'Oxblood', 'hex' => '#55232D'],
                    ['name' => 'Vintage Cream', 'hex' => '#D2C1A7'],
                ],
                'sizes' => ['OS'],
            ],
            [
                'category' => 't-shirts',
                'name' => 'UNKNOWN TERRITORY LONGSLEEVE',
                'slug' => 'unknown-territory-longsleeve',
                'sku' => 'VD-TS-008',
                'subtitle' => '310GSM Thermal Waffle & Jersey',
                'description' => 'Limited capsule release combining heavyweight jersey body with exposed overlock stitching and archival sleeve graphics. Designed for effortless layering beneath tailored outerwear.',
                'details' => "100% Organic Cotton (310GSM)\nContrast reverse-seam overlock\nRibbed thumbhole cuffs\nLimited batch of 150 units",
                'price' => 112.00,
                'compare_at_price' => 130.00,
                'collection_name' => 'LIMITED ARCHIVE',
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'is_limited_edition' => true,
                'is_featured' => true,
                'popularity_score' => 390,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/unknown-territory-longsleeve-1.png', 'alt' => 'UNKNOWN TERRITORY LONGSLEEVE front'],
                    ['path' => 'images/products/unknown-territory-longsleeve-2.png', 'alt' => 'UNKNOWN TERRITORY LONGSLEEVE sleeve print'],
                ],
                'colors' => [
                    ['name' => 'Vintage Cream', 'hex' => '#D2C1A7'],
                    ['name' => 'Aged Maroon', 'hex' => '#743B45'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'pants',
                'name' => 'MONOLITH PLEATED TROUSERS',
                'slug' => 'monolith-pleated-trousers',
                'sku' => 'VD-PT-009',
                'subtitle' => 'Wool-Blend Gabardine',
                'description' => 'Deep double-pleated trousers bridging street proportion with mid-century atelier tailoring. Fluid drape, extended waist tab, and concealed back welt pockets.',
                'details' => "55% Virgin Wool, 45% Recycled Polyester\nHalf-lined knee construction\nExtended horn-button waistband\nDry clean recommended",
                'price' => 210.00,
                'compare_at_price' => null,
                'collection_name' => 'ARCHIVE NOCTURNE',
                'is_new_arrival' => true,
                'is_best_seller' => false,
                'is_limited_edition' => false,
                'is_featured' => false,
                'popularity_score' => 280,
                'size_guide' => $pantsGuide,
                'images' => [
                    ['path' => 'images/products/monolith-trousers-1.png', 'alt' => 'MONOLITH PLEATED TROUSERS full look'],
                    ['path' => 'images/products/monolith-trousers-2.png', 'alt' => 'MONOLITH PLEATED TROUSERS pleat detail'],
                ],
                'colors' => [
                    ['name' => 'Dark Espresso', 'hex' => '#302621'],
                    ['name' => 'Oxblood', 'hex' => '#55232D'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            [
                'category' => 'shirts',
                'name' => 'OXBLOOD UTILITY OVERSHIRT',
                'slug' => 'oxblood-utility-overshirt',
                'sku' => 'VD-SH-010',
                'subtitle' => 'Heavy Herringbone Twill',
                'description' => 'Structured overshirt built from dense herringbone twill in our signature Oxblood dye. Dual bellow chest pockets, dropped shoulders, and matte oxidized snaps.',
                'details' => "100% Heavy Cotton Herringbone\nGarment-dyed Oxblood finish\nMatte dark brass snap closures\nLimited production run",
                'price' => 168.00,
                'compare_at_price' => null,
                'collection_name' => 'LIMITED ARCHIVE',
                'is_new_arrival' => false,
                'is_best_seller' => false,
                'is_limited_edition' => true,
                'is_featured' => false,
                'popularity_score' => 340,
                'size_guide' => $apparelGuide,
                'images' => [
                    ['path' => 'images/products/oxblood-overshirt-1.png', 'alt' => 'OXBLOOD UTILITY OVERSHIRT editorial'],
                    ['path' => 'images/products/oxblood-overshirt-2.png', 'alt' => 'OXBLOOD UTILITY OVERSHIRT fabric detail'],
                ],
                'colors' => [
                    ['name' => 'Oxblood', 'hex' => '#55232D'],
                    ['name' => 'Dusty Taupe', 'hex' => '#A18B78'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
        ];

        foreach ($products as $data) {
            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $categories[$data['category']],
                    'name' => $data['name'],
                    'sku' => $data['sku'],
                    'subtitle' => $data['subtitle'],
                    'description' => $data['description'],
                    'details' => $data['details'],
                    'price' => $data['price'],
                    'compare_at_price' => $data['compare_at_price'],
                    'collection_name' => $data['collection_name'],
                    'is_new_arrival' => $data['is_new_arrival'],
                    'is_best_seller' => $data['is_best_seller'],
                    'is_limited_edition' => $data['is_limited_edition'],
                    'is_featured' => $data['is_featured'],
                    'is_active' => true,
                    'popularity_score' => $data['popularity_score'],
                    'size_guide' => $data['size_guide'],
                ]
            );

            foreach ($data['images'] as $index => $img) {
                ProductImage::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'image_path' => $img['path'],
                    ],
                    [
                        'alt_text' => $img['alt'],
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]
                );
            }

            foreach ($data['colors'] as $cIndex => $color) {
                foreach ($data['sizes'] as $sIndex => $size) {
                    $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $color['name']), 0, 3));
                    $variantSku = $data['sku'] . '-' . $colorCode . '-' . $size;

                    ProductVariant::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color_name' => $color['name'],
                        ],
                        [
                            'color_hex' => $color['hex'],
                            'sku' => $variantSku,
                            'stock' => ($data['is_limited_edition'] ? 8 : 18) + (($cIndex + $sIndex) % 5),
                            'price_adjustment' => 0,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
