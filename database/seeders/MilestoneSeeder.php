<?php

namespace Database\Seeders;

use App\Models\Milestone;
use Illuminate\Database\Seeder;

class MilestoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $milestones = [
            [
                'title' => 'Company Founded',
                'slug' => 'company-founded-'.rand(100, 999),
                'year' => 2005,
                'description' => 'Our journey began with a vision to create innovative technology solutions that would transform how businesses operate.',
                'featured' => true,
            ],
            [
                'title' => 'First Product Launch',
                'slug' => 'first-product-launch-'.rand(100, 999),
                'year' => 2007,
                'description' => 'We launched our flagship product, receiving overwhelming market response and establishing our brand presence.',
                'featured' => false,
            ],
            [
                'title' => 'Expanded to International Markets',
                'slug' => 'expanded-to-international-markets-'.rand(100, 999),
                'year' => 2010,
                'description' => 'Opened offices in Europe and Asia, marking the beginning of our global expansion strategy.',
                'featured' => false,
            ],
            [
                'title' => 'Reached 1 Million Customers',
                'slug' => 'reached-1-million-customers-'.rand(100, 999),
                'year' => 2013,
                'description' => 'A significant milestone as we surpassed one million active customers worldwide.',
                'featured' => false,
            ],
            [
                'title' => 'Series C Funding Round',
                'slug' => 'series-c-funding-round-'.rand(100, 999),
                'year' => 2015,
                'description' => 'Successfully raised $50 million in Series C funding to accelerate product development and market expansion.',
                'featured' => false,
            ],
            [
                'title' => 'Acquired TechStart Inc',
                'slug' => 'acquired-techstart-inc-'.rand(100, 999),
                'year' => 2017,
                'description' => 'Strategic acquisition of TechStart Inc brought new talent and technology to our portfolio.',
                'featured' => false,
            ],
            [
                'title' => 'Launched Cloud Platform',
                'slug' => 'launched-cloud-platform-'.rand(100, 999),
                'year' => 2019,
                'description' => 'Introduced our comprehensive cloud platform, enabling businesses to scale their operations seamlessly.',
                'featured' => false,
            ],
            [
                'title' => 'Forbes 500 Recognition',
                'slug' => 'forbes-500-recognition-'.rand(100, 999),
                'year' => 2021,
                'description' => 'Honored to be listed in the Forbes 500 for the first time, recognizing our impact on the industry.',
                'featured' => false,
            ],
            [
                'title' => 'Carbon Neutral Certified',
                'slug' => 'carbon-neutral-certified-'.rand(100, 999),
                'year' => 2023,
                'description' => 'Achieved carbon neutrality certification across all operations, demonstrating our commitment to sustainability.',
                'featured' => false,
            ],
            [
                'title' => '10 Million Users Milestone',
                'slug' => '10-million-users-milestone-'.rand(100, 999),
                'year' => 2024,
                'description' => 'Celebrated reaching 10 million active users, a testament to the trust and value we provide to our customers.',
                'featured' => false,
            ],
        ];

        foreach ($milestones as $milestone) {
            Milestone::create(array_merge($milestone, ['domain_slug' => 'global']));
        }
    }
}
