<?php

namespace Modules\ServerManager\Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Modules\ServerManager\Database\Seeders\ServerProviderSeeder;
use Modules\ServerManager\Database\Seeders\ServerTypeSeeder;

class ServerManagerDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        config(['app.seeding' => true]);

        $companies = Company::all();

        foreach ($companies as $company) {

            if (! App::environment('codecanyon')) {
                $this->call(ServerProviderSeeder::class, false, ['companyId' => $company->id]);
                $this->call(ServerTypeSeeder::class, false, ['companyId' => $company->id]);
            }

        }

        config(['app.seeding' => false]);
    }
}
