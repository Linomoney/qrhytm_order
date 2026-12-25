<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Seeder 12 meja default untuk QR Code (meja 01 - 12).
     */
    public function run(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            Table::updateOrCreate(
                ['table_number' => $number],
                [
                    'qr_slug' => 'meja-' . $number,
                    'is_active' => true,
                ]
            );
        }
    }
}

