<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        if (Customer::count() > 0) {
            return;
        }

        Customer::insert([
            ['nama' => 'Budi Santoso', 'telepon' => '081234567890', 'alamat' => 'Jl. Dago No. 10, Bandung',      'catatan' => 'Kemeja putih, jangan pakai pemutih', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Siti Aminah',  'telepon' => '081298765432', 'alamat' => 'Jl. Braga No. 5, Bandung',      'catatan' => 'Bahan sutra, cuci lembut',           'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Andi Pratama', 'telepon' => '085711223344', 'alamat' => 'Jl. Cihampelas No. 21, Bandung', 'catatan' => 'Jaket kulit, jangan diperas',        'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
