<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Database\Seeders\Payroll\NhifSeeder;
use Database\Seeders\Payroll\NssfSeeder;
use Database\Seeders\Payroll\PayeSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\Client::factory(25)->create();
        // \App\Models\Supplier::factory(25)->create();
        // \App\Models\BankAccount::factory(4)->create();
        // \App\Models\Transaction::factory(10000)->create();

        $this->call([
            SubRegionNodeSeeder::class,
            CountrySeeder::class,
            CountryNodeSeeder::class,
            // ClientSeeder::class,

            RolesAndPermissionsSeeder::class,
            AccountTypeSeeder::class,
            TransactionCategorySeeder::class,
            AccountSeeder::class,

            NssfSeeder::class,
            NhifSeeder::class,
            PayeSeeder::class,
        ]);

        if ((app()->environment('local') || app()->environment('testing')) && app()->hasDebugModeEnabled()) {
            $this->call(DevDatabaseSeeder::class);
        }

        $user = User::firstOrCreate([
            'first_name' => 'Super',
            'surname' => 'Admin',
            'email' => 'admin@oteelabs.org',
            'password' => \Hash::make('password'),
        ]);
        $user->assignRole('super-admin');

        // $invoices = \App\Models\Invoice::factory(200)->create();
        // foreach ($invoices as $invoice) {
        //     $invoice->items()->createMany(
        //         [
        //             'invoice_id' => rand(1, 200),
        //             'item' => fake()->name(),
        //             'quantity' => rand(1, 100),
        //             'rate' => rand(1000, 100000),
        //             'amount' => rand(1000000, 1000000),
        //         ]
        //     );
        // }
    }
}
