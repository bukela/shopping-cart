<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $parts = [
            'Intel Core i9 CPU', 'Intel Core i7 CPU', 'Intel Core i5 CPU',
            'AMD Ryzen 9 CPU', 'AMD Ryzen 7 CPU', 'AMD Ryzen 5 CPU',
            'Corsair Vengeance 16GB RAM', 'Corsair Vengeance 32GB RAM',
            'Kingston Fury 32GB RAM', 'G.Skill Trident Z 16GB RAM',
            'NVIDIA RTX 4090 GPU', 'NVIDIA RTX 4080 GPU', 'NVIDIA RTX 4070 GPU',
            'AMD Radeon RX 7900 XT GPU', 'AMD Radeon RX 7800 XT GPU',
            'Samsung 970 EVO SSD', 'Samsung 980 PRO SSD',
            'WD Black 2TB HDD', 'Seagate Barracuda 4TB HDD',
            'Crucial MX500 1TB SSD',
            'ASUS ROG Motherboard', 'MSI B550 Motherboard', 'Gigabyte Z690 Motherboard',
            'ASRock X570 Motherboard',
            'Cooler Master 750W PSU', 'EVGA 650W PSU', 'Corsair RM850x PSU',
            'NZXT H510 Case', 'Fractal Design Meshify C Case', 'Lian Li PC-O11 Case',
            'Noctua NH-D15 Cooler', 'be quiet! Dark Rock Pro 4 Cooler', 'Corsair iCUE H150i Liquid Cooler',
            'Logitech MX Master Mouse', 'Razer DeathAdder Mouse', 'SteelSeries Rival 600 Mouse',
            'Razer BlackWidow Keyboard', 'Corsair K95 Keyboard', 'Logitech G Pro Keyboard',
            'Dell UltraSharp Monitor', 'LG 27" 4K Monitor', 'Samsung Odyssey G7 Monitor',
            'AOC 24G2 Monitor',
            'TP-Link WiFi Card', 'Intel AX200 WiFi Card', 'Ubiquiti UniFi Switch',
            'Elgato Stream Deck', 'Blue Yeti Microphone', 'Logitech C920 Webcam',
            'APC Back-UPS 1000VA', 'CableMod Custom Cables', 'Thermaltake RGB Fan Kit',
        ];
        return [
            'name' => $this->faker->randomElement($parts),
            'price' => $this->faker->randomFloat(2, 50, 2500),
            'stock_quantity' => $this->faker->numberBetween(10, 100),
        ];
    }
}