<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title' => 'Wireless Bluetooth Headphones',
                'slug' => 'wireless-bluetooth-headphones-'.rand(100, 999),
                'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life and superior sound quality.',
            ],
            [
                'title' => 'Smart Watch Series 5',
                'slug' => 'smart-watch-series-5-'.rand(100, 999),
                'description' => 'Advanced fitness tracking, heart rate monitoring, and seamless smartphone integration.',
            ],
            [
                'title' => 'Portable Power Bank 20000mAh',
                'slug' => 'portable-power-bank-20000mah-'.rand(100, 999),
                'description' => 'High-capacity portable charger with fast charging support for all your devices.',
            ],
            [
                'title' => 'USB-C Hub Multiport Adapter',
                'slug' => 'usb-c-hub-multiport-adapter-'.rand(100, 999),
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0 ports, SD card reader, and power delivery.',
            ],
            [
                'title' => 'Mechanical Gaming Keyboard',
                'slug' => 'mechanical-gaming-keyboard-'.rand(100, 999),
                'description' => 'RGB backlit mechanical keyboard with customizable keys and macro support.',
            ],
            [
                'title' => '4K Ultra HD Monitor 27-inch',
                'slug' => '4k-ultra-hd-monitor-27-inch-'.rand(100, 999),
                'description' => 'Professional-grade display with HDR support and color accuracy for creative work.',
            ],
            [
                'title' => 'Wireless Mouse Ergonomic Design',
                'slug' => 'wireless-mouse-ergonomic-design-'.rand(100, 999),
                'description' => 'Ergonomic wireless mouse with precision tracking and long-lasting battery.',
            ],
            [
                'title' => 'Laptop Stand Aluminum',
                'slug' => 'laptop-stand-aluminum-'.rand(100, 999),
                'description' => 'Adjustable aluminum laptop stand for improved ergonomics and cooling.',
            ],
            [
                'title' => 'Webcam 1080p HD',
                'slug' => 'webcam-1080p-hd-'.rand(100, 999),
                'description' => 'Full HD webcam with auto-focus and built-in microphone for video conferencing.',
            ],
            [
                'title' => 'External SSD 1TB USB-C',
                'slug' => 'external-ssd-1tb-usb-c-'.rand(100, 999),
                'description' => 'Ultra-fast portable solid state drive with USB-C connectivity.',
            ],
            [
                'title' => 'Smart Home Speaker',
                'slug' => 'smart-home-speaker-'.rand(100, 999),
                'description' => 'Voice-controlled smart speaker with premium audio and home automation integration.',
            ],
            [
                'title' => 'Wireless Charging Pad',
                'slug' => 'wireless-charging-pad-'.rand(100, 999),
                'description' => 'Fast wireless charging pad compatible with all Qi-enabled devices.',
            ],
            [
                'title' => 'Bluetooth Portable Speaker',
                'slug' => 'bluetooth-portable-speaker-'.rand(100, 999),
                'description' => 'Waterproof portable speaker with 360-degree sound and 12-hour battery.',
            ],
            [
                'title' => 'Tablet Stand Adjustable',
                'slug' => 'tablet-stand-adjustable-'.rand(100, 999),
                'description' => 'Universal tablet stand with multiple angle adjustments for comfortable viewing.',
            ],
            [
                'title' => 'Network Cable Cat6 10ft',
                'slug' => 'network-cable-cat6-10ft-'.rand(100, 999),
                'description' => 'High-speed ethernet cable for reliable wired network connections.',
            ],
        ];

        $categoryIds = Category::pluck('id');

        foreach ($products as $product) {
            $newProduct = Product::create(array_merge($product, ['domain_slug' => 'global']));

            // Attach 0-3 random categories to each product
            if ($categoryIds->isNotEmpty()) {
                $categoriesToAttach = $categoryIds
                    ->shuffle()
                    ->take(rand(0, 3))
                    ->values();

                if ($categoriesToAttach->isNotEmpty()) {
                    $newProduct->categories()->attach($categoriesToAttach);
                }
            }
        }
    }
}
