<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\Role;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class PublicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Publication::exists()) {
            if ($this->command) {
                $this->command->info('Publications already exist, skipping seeder.');
            }

            return;
        }

        $faker = Faker::create();

        $publishers = User::whereHas('role', function ($query) {
            $query->where('name', Role::PUBLISHER);
        })->get();

        if ($publishers->isEmpty()) {
            if ($this->command) {
                $this->command->warn('No publishers found, skipping publication seeder.');
            }

            return;
        }

        for ($i = 1; $i <= 100; $i++) {
            $publisher = $publishers->random();
            $title = $faker->sentence(rand(5, 10));
            $abstract = $faker->paragraphs(rand(2, 4), true);
            $content = $faker->paragraphs(rand(10, 20), true);
            $type = Publication::TYPES[array_rand(Publication::TYPES)];

            $authorCount = rand(2, 5);
            $authors = [];
            for ($j = 0; $j < $authorCount; $j++) {
                $authors[] = $faker->name();
            }

            $keywordCount = rand(3, 8);
            $keywords = [];
            for ($j = 0; $j < $keywordCount; $j++) {
                $keywords[] = $faker->word();
            }

            Publication::forceCreate([
                'title' => $title,
                'abstract' => $abstract,
                'content' => $content,
                'publication_type' => $type,
                'authors' => implode(', ', $authors),
                'keywords' => implode(', ', $keywords),
                'user_id' => $publisher->id,
                'status' => Publication::STATUS_PUBLISHED,
                'views' => rand(10, 1000),
                'downloads' => rand(5, 500),
            ]);
        }
    }
}
