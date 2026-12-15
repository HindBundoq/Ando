<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Occasion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

// Reference data the app needs in every environment.
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Electronics', 'Fashion & Accessories', 'Beauty & Self-Care', 'Home & Decor'] as $name) {
            Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'is_active' => true]);
        }

        foreach (['Birthday', 'Wedding Anniversary', 'Graduation', 'New Baby', 'Engagement', 'Housewarming'] as $name) {
            Occasion::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'is_personal' => true, 'is_recurring' => in_array($name, ['Birthday', 'Wedding Anniversary']), 'is_active' => true,
            ]);
        }

        // Eid dates follow the lunar calendar, so they are set per year.
        $public = [
            ["Mother's Day", 'mothers-day', '2000-03-21', true],
            ["Valentine's Day", 'valentines-day', '2000-02-14', true],
            ['New Year', 'new-year', '2000-01-01', true],
            ['Christmas', 'christmas', '2000-12-25', true],
            ['Eid al-Fitr', 'eid-al-fitr', '2027-03-10', false],
            ['Eid al-Adha', 'eid-al-adha', '2027-05-16', false],
        ];

        foreach ($public as [$name, $slug, $date, $recurring]) {
            Occasion::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'is_personal' => false, 'is_recurring' => $recurring, 'date' => $date,
                'image_path' => "demo/occasions/{$slug}.svg", 'is_active' => true,
            ]);
        }

        $this->call(JordanOccasionSeeder::class);
    }
}
