<?php

namespace Modules\ServerManager\Database\Seeders;

use Modules\ServerManager\Entities\ServerHosting;
use App\Models\User;
use App\Models\Project;
use App\Models\ClientDetails;
use Illuminate\Database\Seeder;

class ServerHostingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @param int $companyId
     * @return void
     */
    public function run($companyId)
    {
        $faker = \Faker\Factory::create();

        // Get available users, projects, and clients for this company
        $users = User::where('company_id', $companyId)->pluck('id')->toArray();
        $projects = Project::where('company_id', $companyId)->pluck('id')->toArray();
        $clients = ClientDetails::where('company_id', $companyId)->pluck('id')->toArray();

        // Only create server hosting records if users exist (required for foreign key constraints)
        if (!empty($users)) {
            ServerHosting::factory()
                ->count(20)
                ->make()
                ->each(function (ServerHosting $hosting) use ($companyId, $faker, $users, $projects, $clients) {
                    $hosting->company_id = $companyId;

                    // Assign random user (users are guaranteed to exist at this point)
                    // $hosting->assigned_to = $faker->randomElement($users);
                    $hosting->created_by = $faker->randomElement($users);
                    // $hosting->updated_by = $faker->randomElement($users);

                    // Assign random project if available
                    if (!empty($projects)) {
                        $hosting->project_id = $faker->optional(0.7)->randomElement($projects);
                    }

                    // Assign random client if available
                    if (!empty($clients)) {
                        $hosting->client_id = $faker->optional(0.6)->randomElement($clients);
                    }

                    $hosting->ssl_certificate = $faker->boolean();

                    $hosting->save();
                });
        }
    }
}
