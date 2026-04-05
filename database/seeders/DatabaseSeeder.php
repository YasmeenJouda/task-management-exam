<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
  public function run(): void
{
    // إنشاء 3 مستخدمين
    \App\Models\User::factory(3)->create();

    // إنشاء 5 أقسام
    $categories = [
        ['name' => 'برمجة', 'color' => 'blue'],
        ['name' => 'تصميم', 'color' => 'pink'],
        ['name' => 'تسويق', 'color' => 'green'],
        ['name' => 'إدارة', 'color' => 'yellow'],
        ['name' => 'تطوير', 'color' => 'red'],
    ];

    foreach ($categories as $cat) {
        \App\Models\Category::create($cat);
    }

}
}
