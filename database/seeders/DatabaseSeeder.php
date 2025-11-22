<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employer;
use App\Models\Job;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1) Create users
        $users = User::factory(10)->create();

        // 2) Create employers
        $employers = Employer::factory(50)->create();

        // 3) Create jobs and attach BOTH:
        //    - user_id
        //    - employer_id
        Job::factory(100)->make()->each(function ($job) use ($users, $employers) {
            $job->user_id = $users->random()->id;        // attach to a random user
            $job->employer_id = $employers->random()->id; // attach to a random employer
            $job->save();
        });
    }
}
