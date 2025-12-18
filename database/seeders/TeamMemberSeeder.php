<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teamMembers = [
            [
                'name' => 'Juan dela Cruz',
                'role' => 'Founder & CEO',
                'bio' => 'Passionate Filipino traveler with 15+ years exploring the beautiful islands of the Philippines.',
                'image' => 'https://i.pravatar.cc/300?img=12',
                'order' => 1,
            ],
            [
                'name' => 'Maria Santos',
                'role' => 'Head of Content',
                'bio' => 'Travel writer and photographer showcasing the rich culture and natural wonders of the Philippines.',
                'image' => 'https://i.pravatar.cc/300?img=45',
                'order' => 2,
            ],
            [
                'name' => 'Jose Rizal Jr.',
                'role' => 'Travel Expert',
                'bio' => 'Adventure specialist and local guide with deep knowledge of Philippine destinations.',
                'image' => 'https://i.pravatar.cc/300?img=33',
                'order' => 3,
            ],
        ];

        foreach ($teamMembers as $member) {
            TeamMember::create($member);
        }
    }
}
