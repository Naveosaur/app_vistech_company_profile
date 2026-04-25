<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name'         => 'Andi Kurniawan',
                'role'         => 'Chief Executive Officer',
                'photo_url'    => 'https://ui-avatars.com/api/?name=Andi+Kurniawan&background=2E2D8F&color=fff&size=300&font-size=0.4',
                'linkedin_url' => 'https://linkedin.com/in/andikurniawan',
                'order'        => 1,
            ],
            [
                'name'         => 'Sari Dewi Pratiwi',
                'role'         => 'Chief Technology Officer',
                'photo_url'    => 'https://ui-avatars.com/api/?name=Sari+Dewi&background=00AEEF&color=fff&size=300&font-size=0.4',
                'linkedin_url' => 'https://linkedin.com/in/saridewi',
                'order'        => 2,
            ],
            [
                'name'         => 'Bima Satria Nugraha',
                'role'         => 'Lead Frontend Engineer',
                'photo_url'    => 'https://ui-avatars.com/api/?name=Bima+Satria&background=1A1A2E&color=00AEEF&size=300&font-size=0.4',
                'linkedin_url' => 'https://linkedin.com/in/bimasatria',
                'order'        => 3,
            ],
            [
                'name'         => 'Rizky Amalia Putri',
                'role'         => 'Head of UI/UX Design',
                'photo_url'    => 'https://ui-avatars.com/api/?name=Rizky+Amalia&background=2E2D8F&color=00AEEF&size=300&font-size=0.4',
                'linkedin_url' => 'https://linkedin.com/in/rizkyamalia',
                'order'        => 4,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], array_merge($member, ['is_active' => true]));
        }
    }
}
