<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $reviews = [
            [
                'name' => 'Sandy',
                'position' => 'CEO',
                'review' => 'Moso Interior is the most suitable website layout.',
                'rating' => 5,
                'avatar' => null,
                'is_active' => true
            ],
            [
                'name' => 'Jack',
                'position' => 'Partner',
                'review' => 'Explore more HTML Templates to download for your website.',
                'rating' => 3,
                'avatar' => null,
                'is_active' => true
            ],
            [
                'name' => 'Helen',
                'position' => 'Client',
                'review' => 'Please recommend Tooplate website to your friends.',
                'rating' => 5,
                'avatar' => null,
                'is_active' => true
            ],
            [
                'name' => 'Bill',
                'position' => 'Designer',
                'review' => 'This Bootstrap 5 layout is free to use for your website.',
                'rating' => 3,
                'avatar' => null,
                'is_active' => true
            ],
            [
                'name' => 'Susan',
                'position' => 'Boss',
                'review' => 'Thank you for visiting Tooplate to download free templates.',
                'rating' => 5,
                'avatar' => null,
                'is_active' => true
            ]
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
