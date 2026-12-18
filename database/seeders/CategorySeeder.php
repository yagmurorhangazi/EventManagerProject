<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    private const array CATEGORIES = [
        'Müzik' => 'Konserler, dinletiler ve açık mikrofon geceleri.',
        'Teknoloji' => 'Yazılım buluşmaları, konferanslar ve hackathon\'lar.',
        'Sanat' => 'Sergiler, tiyatro ve sinema gösterimleri.',
        'Spor' => 'Koşular, turnuvalar ve açık hava antrenmanları.',
        'Atölye' => 'Elinle üreterek öğrendiğin küçük grup çalışmaları.',
        'Yeme İçme' => 'Tadımlar, mutfak buluşmaları ve sokak lezzetleri.',
    ];

    /** Tekrar çalıştırılabilir: var olan kategoriler güncellenir. */
    public function run(): void
    {
        foreach (self::CATEGORIES as $name => $description) {
            Category::updateOrCreate(['slug' => Str::slug($name)], compact('name', 'description'));
        }
    }
}
