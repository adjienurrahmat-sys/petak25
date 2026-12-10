<?php
namespace Database\Seeders;

use App\Models\Meja;
use Illuminate\Database\Seeder;

// 17 meja Petak25.
class MejaSeeder extends Seeder
{
    public function run(): void
    {
        // 17 meja mengikuti susunan dan nomor di wireframe Figma (diukur dari gambar).
        // [nomor, kursi, lantai, area, x%, y%, lebar%, tinggi%] (x, y = titik tengah meja di dalam area)
        foreach ([
            // Lantai 1 - Ruang Tamu
            ['1', 6, 1, 'Ruang Tamu', 18.1, 21.7, 20, 31.7], ['2', 4, 1, 'Ruang Tamu', 80.8, 12.2, 28, 15],
            ['3', 4, 1, 'Ruang Tamu', 80.8, 33.4, 28, 14.5], ['4', 6, 1, 'Ruang Tamu', 17.9, 62.2, 19.8, 30.8],
            ['5', 6, 1, 'Ruang Tamu', 80.4, 62.2, 20, 30.8],
            // Lantai 2 - Meja Makan
            ['6', 4, 2, 'Meja Makan', 20.7, 12.4, 28.3, 15.4], ['7', 4, 2, 'Meja Makan', 77.9, 12.4, 29, 15.4],
            ['8', 4, 2, 'Meja Makan', 20.7, 33.4, 28.3, 14.5], ['9', 4, 2, 'Meja Makan', 77.9, 33.4, 29, 14.5],
            ['10', 6, 2, 'Meja Makan', 18.8, 64.8, 19.6, 31.4], ['11', 6, 2, 'Meja Makan', 78.3, 65.7, 19.6, 32],
            // Lantai 2 - Teras
            ['12', 2, 2, 'Teras', 23.9, 9.9, 33, 10.5], ['13', 2, 2, 'Teras', 75.4, 19.5, 33, 10],
            ['14', 2, 2, 'Teras', 23.9, 25.9, 33, 10], ['15', 2, 2, 'Teras', 23.9, 62.1, 33, 10.2],
            ['16', 2, 2, 'Teras', 75.4, 70.1, 33, 10], ['17', 2, 2, 'Teras', 23.9, 75.7, 33, 10.8],
        ] as [$no, $kap, $lt, $area, $x, $y, $w, $h]) {
            Meja::create(['nomor' => $no, 'kapasitas' => $kap, 'lantai' => $lt, 'area' => $area,
                'pos_x' => $x, 'pos_y' => $y, 'lebar' => $w, 'tinggi' => $h]);
        }
    }
}
