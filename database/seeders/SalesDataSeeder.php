<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalesDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            'Ordinateur portable Pro',
            'Souris sans fil',
            'Clavier mécanique',
            'Écran 27 pouces',
            'Webcam HD',
            'Casque audio',
            'Disque dur externe',
            'Clé USB 128GB',
            'Tablette graphique',
            'Imprimante laser',
        ];

        $categories = [
            'Informatique',
            'Périphériques',
            'Audio',
            'Stockage',
            'Bureautique',
        ];

        $statuses = ['completed', 'pending', 'cancelled'];

        // Generate 75 sales records
        for ($i = 0; $i < 75; $i++) {
            \App\Models\SaleData::create([
                'product' => $products[array_rand($products)],
                'category' => $categories[array_rand($categories)],
                'amount' => rand(50, 2000) + (rand(0, 99) / 100), // Random price between 50 and 2000
                'quantity' => rand(1, 15),
                'date' => now()->subDays(rand(1, 90)), // Random date in last 90 days
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
