<?php

namespace Database\Seeders;

use App\Models\CountryNode;
use Illuminate\Database\Seeder;

class CountryNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'sub_region_node_id' => '1',
                'country_id' => '1',
                'no_of_partners' => '12',
            ],
            [
                'sub_region_node_id' => '1',
                'country_id' => '2',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '1',
                'country_id' => '3',
                'no_of_partners' => '4',
            ],
            [
                'sub_region_node_id' => '1',
                'country_id' => '4',
                'no_of_partners' => '3',
            ],
            [
                'sub_region_node_id' => '1',
                'country_id' => '5',
                'no_of_partners' => '2',
            ],
            [
                'sub_region_node_id' => '1',
                'country_id' => '6',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '2',
                'country_id' => '7',
                'no_of_partners' => '3',
            ],
            [
                'sub_region_node_id' => '2',
                'country_id' => '8',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '2',
                'country_id' => '9',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '2',
                'country_id' => '10',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '3',
                'country_id' => '11',
                'no_of_partners' => '2',
            ],
            [
                'sub_region_node_id' => '3',
                'country_id' => '12',
                'no_of_partners' => '2',
            ],
            [
                'sub_region_node_id' => '3',
                'country_id' => '13',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '4',
                'country_id' => '14',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '4',
                'country_id' => '15',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '4',
                'country_id' => '16',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '4',
                'country_id' => '17',
                'no_of_partners' => '1',
            ],
            [
                'sub_region_node_id' => '4',
                'country_id' => '18',
                'no_of_partners' => '1',
            ],

        ];

        foreach ($items as $item) {
            CountryNode::create($item);
        }
    }
}
