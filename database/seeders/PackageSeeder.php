<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'category' => 'personal-portrait',
                'category_name' => 'Personal Portrait',
                'name' => 'Personal Signature',
                'slug' => 'personal-signature',
                'description' => 'A personal photoshoot to capture your best side with an elegant concept.',
                'price' => 250000,
                'duration' => 60,
                'details' => [
                    '1 hour photoshoot session',
                    '1 photo backdrop',
                    '5 edited photos',
                    'All original photos',
                ],
            ],
            [
                'category' => 'graduation',
                'category_name' => 'Graduation',
                'name' => 'Graduation Memories',
                'slug' => 'graduation-memories',
                'description' => 'Celebrate your graduation with beautiful and memorable portraits.',
                'price' => 350000,
                'duration' => 90,
                'details' => [
                    '90 minutes photoshoot session',
                    'Graduation-themed props',
                    '8 edited photos',
                    'All original photos',
                ],
            ],
            [
                'category' => 'couple-prewedding',
                'category_name' => 'Couple & Prewedding',
                'name' => 'Couple Story',
                'slug' => 'couple-story',
                'description' => 'Capture your special moments together in a romantic photoshoot.',
                'price' => 450000,
                'duration' => 90,
                'details' => [
                    '90 minutes photoshoot session',
                    'Couple photo concept',
                    '10 edited photos',
                    'All original photos',
                ],
            ],
            [
                'category' => 'family-group',
                'category_name' => 'Family & Group',
                'name' => 'Together Forever',
                'slug' => 'together-forever',
                'description' => 'Create warm memories with your family and closest people.',
                'price' => 500000,
                'duration' => 90,
                'details' => [
                    '90 minutes photoshoot session',
                    'Family/group photo concept',
                    '10 edited photos',
                    'All original photos',
                ],
            ],
            [
                'category' => 'creative-editorial',
                'category_name' => 'Creative & Editorial',
                'name' => 'Creative Expression',
                'slug' => 'creative-expression',
                'description' => 'Express your creativity through a unique editorial photoshoot.',
                'price' => 400000,
                'duration' => 90,
                'details' => [
                    '90 minutes photoshoot session',
                    'Creative photo concept',
                    '8 edited photos',
                    'All original photos',
                ],
            ],
        ];

        foreach ($packages as $item) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $item['category']],
                [
                    'name' => $item['category_name'],
                    'description' => $item['category_name'] . ' photography package',
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $category = DB::table('categories')
                ->where('slug', $item['category'])
                ->first();

            DB::table('packages')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'duration_minutes' => $item['duration'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $package = DB::table('packages')
                ->where('slug', $item['slug'])
                ->first();

            if (DB::table('package_details')
                ->where('package_id', $package->id)
                ->count() === 0) {

                foreach ($item['details'] as $detail) {
                    DB::table('package_details')->insert([
                        'package_id' => $package->id,
                        'detail' => $detail,
                    ]);
                }
            }
        }
    }
}
