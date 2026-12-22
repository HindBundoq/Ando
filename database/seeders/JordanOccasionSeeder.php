<?php

namespace Database\Seeders;

use App\Models\Occasion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JordanOccasionSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed Gregorian dates. These are gifting occasions, not all official holidays.
        $fixed = [
            ['Independence Day', 'independence-day', '2000-05-25'],
            ['Arab Renaissance Day', 'arab-renaissance-day', '2000-06-10'],
            ['Jordanian Flag Day', 'jordanian-flag-day', '2000-04-16'],
            ['Father\'s Day', 'fathers-day', '2000-06-21'],
            ['International Women\'s Day', 'womens-day', '2000-03-08'],
            ['World Teachers\' Day', 'teachers-day', '2000-10-05'],
            ['Labour Day', 'labour-day', '2000-05-01'],
            ['Christmas Eve', 'christmas-eve', '2000-12-24'],
        ];

        foreach ($fixed as [$name, $slug, $date]) {
            Occasion::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'is_personal' => false,
                'is_recurring' => true,
                'date' => $date,
                'is_active' => true,
            ]);
        }

        // Movable dates must be confirmed and entered by an administrator each year.
        $movable = [
            'Ramadan' => 'ramadan',
            'Islamic New Year' => 'islamic-new-year',
            'Prophet\'s Birthday (Mawlid)' => 'mawlid',
            'Isra and Mi\'raj' => 'isra-and-miraj',
            'Easter' => 'easter',
            'Palm Sunday' => 'palm-sunday',
            'Orthodox Easter' => 'orthodox-easter',
            'Orthodox Christmas' => 'orthodox-christmas',
            'Eid al-Fitr' => 'eid-al-fitr',
            'Eid al-Adha' => 'eid-al-adha',
        ];

        foreach ($movable as $name => $slug) {
            Occasion::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'is_personal' => false,
                'is_recurring' => false,
                'date' => null,
                'is_active' => true,
            ]);
        }

        // Life events and thoughtful gifts, not tied to a national calendar.
        $personal = [
            'Wedding', 'Henna Night', 'Engagement', 'Graduation', 'New Home', 'New Baby', 'Tawjihi Success', 'Academic Achievement',
            'Baby Shower', 'Aqiqah', 'New Job', 'Promotion', 'Retirement',
            'New Business', 'Get Well Soon', 'Hajj Return', 'Umrah Return',
            'Thank You', 'Just Because', 'Farewell', 'Welcome Back',
        ];

        foreach ($personal as $name) {
            Occasion::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'is_personal' => true,
                'is_recurring' => false,
                'is_active' => true,
            ]);
        }
    }
}
