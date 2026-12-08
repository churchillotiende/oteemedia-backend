<?php

namespace Database\Seeders;

use App\Models\SubRegionNode;
use Illuminate\Database\Seeder;

class SubRegionNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nodes = [
            'Eastern Sub-Regional Node',
            'Western Sub-Regional Node',
            'Southern Sub-Regional Node',
            'North-Centre Sub-Regional Node',
        ];

        foreach ($nodes as $nodeName) {
            SubRegionNode::create([
                'name' => $nodeName,
            ]);
        }
    }
}
