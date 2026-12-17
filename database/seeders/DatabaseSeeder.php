<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data for the preview site.
     * Demo admin login: admin@wigglegiggle.test / demo1234 (preview only; change before going live).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wigglegiggle.test'],
            ['name' => 'Admin', 'password' => 'demo1234'],
        );

        if (Enquiry::exists()) {
            return;
        }

        $demo = [
            ['Nur Aisyah binti Rahman', '012-345 6701', 'Muhammad Iman', '-3 years -2 months', 'full_day', 'opening', 'new', 'I work until 6 pm, is late pick-up OK?'],
            ['Ahmad Faiz bin Kamal', '019-876 5402', 'Sofea Humaira', '-2 years -5 months', 'half_day', 'opening', 'new', null],
            ['Siti Khadijah binti Omar', '013-222 9103', 'Adam Rayyan', '-5 years -1 month', 'full_day', 'jan_2028', 'contacted', 'Both of us work full time.'],
            ['Farah Nadia binti Ismail', '017-555 1204', 'Aleesya Zahra', '-4 years -7 months', 'full_day', 'mid_2027', 'visited', null],
            ['Hafiz bin Zulkifli', '011-2345 6705', 'Umar Al-Fateh', '-2 years -9 months', 'not_sure', 'just_looking', 'booked', 'Visited, wants to start right away.'],
        ];

        foreach ($demo as $i => [$parent, $phone, $child, $age, $programme, $start, $status, $message]) {
            Enquiry::create([
                'parent_name' => $parent,
                'phone' => $phone,
                'child_name' => $child,
                'child_dob' => now()->modify($age)->toDateString(),
                'programme' => $programme,
                'start_term' => $start,
                'status' => $status,
                'message' => $message,
            ])->forceFill(['created_at' => now()->subDays(6 - $i)->subHours(3 * $i)])->save();
        }
    }
}
