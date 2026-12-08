<?php

// database/seeders/LeavesAdminSeeder.php

use App\Models\LeavesAdmin;
use Illuminate\Database\Seeder;

class LeavesAdminSeeder extends Seeder
{
    public function run()
    {
        LeavesAdmin::create([
            'user_id' => 1, // Replace with an existing user_id from your users table
            'leave_type' => 'Casual Leave 12 Days',
            'from_date' => now()->toDateString(),
            'to_date' => now()->addDays(2)->toDateString(),
            'day' => 2,
            'leave_reason' => 'Vacation',
        ]);

        // Add more seed data as needed
    }
}
