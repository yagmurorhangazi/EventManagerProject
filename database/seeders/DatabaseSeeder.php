<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        // Demo hesapların şifresi herkesçe bilinir; canlı ortamda asla oluşturulmaz.
        if (! app()->isProduction()) {
            $this->call(DemoSeeder::class);
        }
    }
}
