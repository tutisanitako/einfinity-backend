<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Cameras
            [
                'name' => 'Sony Alpha a7 V Mirrorless Digital Camera (Body Only)',
                'description' => 'The Sony Alpha a7 V is a powerhouse mirrorless camera with advanced features for professionals.',
                'price' => 2699.00,
                'original_price' => 2829.00,
                'image_url' => 'https://www.bhphotovideo.com/images/images2500x2500/sony_ilce_7m5_a7_v_mirrorless_camera_1935439.jpg',
                'product_type' => 'camera',
                'brand' => 'Sony',
                'category' => 'Mirrorless Camera',
                'stock' => 15,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Nikon Z8 Mirrorless Digital Camera (Body Only)',
                'description' => 'Professional full-frame mirrorless camera with 45.7MP sensor.',
                'price' => 2385.00,
                'original_price' => 4719.00,
                'image_url' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&h=400&fit=crop',
                'product_type' => 'camera',
                'brand' => 'Nikon',
                'category' => 'Mirrorless Camera',
                'stock' => 10,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Nikon Z6 III Mirrorless Digital Camera (Body Only)',
                'description' => 'Versatile full-frame camera perfect for photo and video.',
                'price' => 1559.00,
                'original_price' => 2449.00,
                'image_url' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=400&h=400&fit=crop',
                'product_type' => 'camera',
                'brand' => 'Nikon',
                'category' => 'Mirrorless Camera',
                'stock' => 8,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Sony Alpha a7 IV Mirrorless Digital Camera (Body Only)',
                'description' => 'High-resolution hybrid camera for professionals.',
                'price' => 1619.00,
                'original_price' => 2259.00,
                'image_url' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400&h=400&fit=crop',
                'product_type' => 'camera',
                'brand' => 'Sony',
                'category' => 'Mirrorless Camera',
                'stock' => 12,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Sony Alpha a7R V Mirrorless Digital Camera (Body Only)',
                'description' => 'Ultra-high resolution camera with 61MP sensor.',
                'price' => 2339.00,
                'original_price' => 2809.00,
                'image_url' => 'https://static.bhphoto.com/images/images500x500/1689157832_1776281.jpg',
                'product_type' => 'camera',
                'brand' => 'Sony',
                'category' => 'Mirrorless Camera',
                'stock' => 6,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Canon EOS R6 III Mirrorless Digital Camera (Body Only)',
                'description' => 'Fast and powerful mirrorless camera with excellent autofocus.',
                'price' => 2329.00,
                'original_price' => 3099.00,
                'image_url' => 'https://images.unsplash.com/photo-1495121553079-4c61bcce1894?w=400&h=400&fit=crop',
                'product_type' => 'camera',
                'brand' => 'Canon',
                'category' => 'Mirrorless Camera',
                'stock' => 7,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            // Lenses
            [
                'name' => 'Sony FE 35mm f/1.4 GM Lens (SEL35F14GM)',
                'description' => 'Lightweight wide-angle prime lens with exceptional sharpness.',
                'price' => 949.00,
                'original_price' => 1169.00,
                'image_url' => 'https://static.bhphoto.com/images/images150x150/1457968816_843008.jpg',
                'product_type' => 'lens',
                'brand' => 'Sony',
                'category' => 'Prime Lenses',
                'mount' => 'Sony E FE (Full-Frame)',
                'filter_size' => '67mm',
                'stock' => 20,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Sony FE 50mm f/1.4 GM Lens (SEL50F14GM)',
                'description' => 'Classic 50mm prime with G Master optics.',
                'price' => 929.00,
                'original_price' => null,
                'image_url' => 'https://www.bhphotovideo.com/cdn-cgi/image/fit=scale-down,width=500/https://static.bhphoto.com/images/multiple_images/images500x500/1762387460_IMG_2600905.jpg',
                'product_type' => 'lens',
                'brand' => 'Sony',
                'category' => 'Prime Lenses',
                'mount' => 'Sony E FE (Full-Frame)',
                'filter_size' => '72mm',
                'stock' => 15,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Canon RF 45mm f/1.2 STM Lens',
                'description' => 'Compact and affordable prime lens.',
                'price' => 479.00,
                'original_price' => 609.00,
                'image_url' => 'https://www.bhphotovideo.com/cdn-cgi/image/fit=scale-down,width=500/https://static.bhphoto.com/images/multiple_images/images500x500/1594281073_IMG_1384539.jpg',
                'product_type' => 'lens',
                'brand' => 'Canon',
                'category' => 'Prime Lenses',
                'mount' => 'Canon RF (APS-C)',
                'filter_size' => '52mm',
                'stock' => 25,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}