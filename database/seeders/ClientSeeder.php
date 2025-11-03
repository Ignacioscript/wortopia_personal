<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //load client listing from path
        $clientListing = include database_path('seeders/data/client_listings.php');

        //get test user id
        $testUserId = User::where('name', 'Test User')->value('id');

        //get other users id as an array
        $usersIds = User::where('name', '!=', 'Test User')->pluck('id')->toArray();

        foreach ($clientListing as $index => &$client) {
            if($index < 1) {
                $client['user_id'] = $testUserId;
            }else {
                $client['user_id'] = $usersIds[array_rand($usersIds)];
            }
            $client['created_at'] = now();
            $client['updated_at'] = now();
        }

        DB::table('clients')->insert($clientListing);
        echo "clients inserted successfully";

    }
}
