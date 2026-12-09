<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Existing rows keep admin edits; only missing themes are inserted.
     * A theme can only be activated when its Blade view exists (ThemeResource).
     */
    public function run(): void
    {
        $themes = [
            ['slug' => 'rose-garden', 'name' => 'Rose Garden', 'description' => 'Nuansa mawar lembut, romantis, dan elegan.', 'badge' => 'new', 'sort_order' => 1, 'is_active' => true],
            ['slug' => 'classic-gold', 'name' => 'Classic Gold', 'description' => 'Gading, hitam, dan emas yang klasik dan mewah.', 'badge' => null, 'sort_order' => 2, 'is_active' => true],
            ['slug' => 'sage-minimalist', 'name' => 'Sage Minimalist', 'description' => 'Hijau sage yang tenang, bersih, dan minimalis.', 'badge' => null, 'sort_order' => 3, 'is_active' => true],
            ['slug' => 'gapura-senja', 'name' => 'Gapura Senja', 'description' => 'Gerbang 3D yang terbuka megah, nuansa senja yang hangat dan modern.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'tirai-beludru', 'name' => 'Tirai Beludru', 'description' => 'Tirai panggung beludru yang tersibak, berkilau emas bak malam gala.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'lipat-tiga', 'name' => 'Lipat Tiga', 'description' => 'Kartu lipat yang terbuka dua sisi, bersih dan bertekstur cetak timbul.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'kartu-popup', 'name' => 'Kartu Pop-up', 'description' => 'Kartu lipat yang dibuka lalu taman kertasnya berdiri lapis demi lapis.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'pintu-gebyok', 'name' => 'Pintu Gebyok', 'description' => 'Pintu ukir jati khas Jawa yang terlipat terbuka, berhias janur kuning.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'kotak-kado', 'name' => 'Kotak Kado', 'description' => 'Kotak kado berpita yang dibuka, lalu kartu undangan naik dari dalamnya.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'buku-kenangan', 'name' => 'Buku Kenangan', 'description' => 'Buku bersampul kain yang dibuka halaman demi halaman, hangat seperti album.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
            ['slug' => 'amplop-lilin', 'name' => 'Amplop Lilin', 'description' => 'Amplop kertas bersegel lilin yang terbuka, kartu undangannya meluncur keluar.', 'badge' => 'new', 'sort_order' => 0, 'is_active' => true],
        ];

        // Engine themes are declared in config/themes.php (ADR 009).
        foreach (config('themes.themes') as $slug => $definition) {
            if (! isset($definition['engine'])) {
                continue;
            }
            $themes[] = [
                'slug' => $slug,
                'name' => $definition['name'],
                'description' => $definition['description'] ?? null,
                'badge' => 'new',
                'sort_order' => $definition['sort'] ?? 100,
                'is_active' => true,
            ];
        }

        foreach ($themes as $theme) {
            Theme::query()->firstOrCreate(['slug' => $theme['slug']], $theme);
        }
    }
}
