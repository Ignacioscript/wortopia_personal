<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Load JobListing from seeder/data/job_listings
        $jobListings = include database_path('seeders/data/job_listings.php');

        //get test user id
        $testUserId = User::where('name', 'Test User')->value('id');

        //Get User ids from  user model
        $userIds = User::where('name', '!=', 'Test User')->pluck('id')->toArray();

        foreach($jobListings as $index => &$listing) {
            if($index < 2) {
                $listing['user_id'] = $testUserId;
            }else {
                //Assign user id to listing
                $listing['user_id'] = $userIds[array_rand($userIds)];
            }

            //add Timestamp
            $listing['created_at'] = now();
            $listing['updated_at'] = now();
        }

        //Insert JObl Listings
        DB::table('job_listings')->insert($jobListings);
        echo 'Jobs created successfully';
    }
}
