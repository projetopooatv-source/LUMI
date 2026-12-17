<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fandom;

class FandomSeeder extends Seeder
{
    public function run(): void
    {
        $fandoms = [
            ['BTS', 'bts', 'ARMY'],
            ['GOT7', 'got7', 'Ahgase'],
            ['BLACKPINK', 'blackpink', 'BLINK'],
            ['Stray Kids', 'stray-kids', 'STAY'],
            ['TWICE', 'twice', 'ONCE'],
            ['ENHYPEN', 'enhypen', 'ENGENE'],
            ['SEVENTEEN', 'seventeen', 'CARAT'],
            ['TXT', 'txt', 'MOA'],
            ['ATEEZ', 'ateez', 'ATINY'],
            ['EXO', 'exo', 'EXO-L'],
            ['NCT', 'nct', 'NCTzen'],
            ['Red Velvet', 'red-velvet', 'ReVeluv'],
            ['aespa', 'aespa', 'MY'],
            ['IVE', 'ive', 'DIVE'],
            ['ITZY', 'itzy', 'MIDZY'],
            ['LE SSERAFIM', 'le-sserafim', 'FEARNOT'],
        ];

        foreach ($fandoms as $item) {
            Fandom::updateOrCreate(
                ['slug' => $item[1]],
                [
                    'name' => $item[0],
                    'artist_name' => $item[0],
                    'fandom_name' => $item[2],
                    'is_active' => true,
                ]
            );
        }
    }
}
