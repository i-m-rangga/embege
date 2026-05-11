<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $items = [
            ['sku'=>'BRS-001','name'=>'Beras Merah Organik','category'=>'Bahan Pokok','supplier'=>'PT Padi Nusantara','stock'=>500,'reorder_point'=>100,'unit_price'=>18000.00,'status'=>'active'],
            ['sku'=>'BRS-002','name'=>'Beras Putih Premium','category'=>'Bahan Pokok','supplier'=>'PT Padi Nusantara','stock'=>750,'reorder_point'=>150,'unit_price'=>14000.00,'status'=>'active'],
            ['sku'=>'AYM-001','name'=>'Ayam Kampung Segar','category'=>'Protein Hewani','supplier'=>'CV Ternak Sehat','stock'=>200,'reorder_point'=>50,'unit_price'=>45000.00,'status'=>'active'],
            ['sku'=>'IKN-001','name'=>'Ikan Lele Segar','category'=>'Protein Hewani','supplier'=>'Koperasi Nelayan Jaya','stock'=>30,'reorder_point'=>80,'unit_price'=>28000.00,'status'=>'backordered'],
            ['sku'=>'TMP-001','name'=>'Tempe Segar','category'=>'Protein Nabati','supplier'=>'UD Tempe Murni','stock'=>400,'reorder_point'=>100,'unit_price'=>8000.00,'status'=>'active'],
            ['sku'=>'THU-001','name'=>'Tahu Putih','category'=>'Protein Nabati','supplier'=>'UD Tempe Murni','stock'=>350,'reorder_point'=>80,'unit_price'=>6000.00,'status'=>'active'],
            ['sku'=>'SYR-001','name'=>'Bayam Hijau Segar','category'=>'Sayur & Buah','supplier'=>'Tani Segar Group','stock'=>150,'reorder_point'=>50,'unit_price'=>12000.00,'status'=>'active'],
            ['sku'=>'SYR-002','name'=>'Wortel Lokal','category'=>'Sayur & Buah','supplier'=>'Tani Segar Group','stock'=>180,'reorder_point'=>40,'unit_price'=>10000.00,'status'=>'active'],
            ['sku'=>'SYR-003','name'=>'Jagung Manis','category'=>'Sayur & Buah','supplier'=>'Tani Segar Group','stock'=>220,'reorder_point'=>60,'unit_price'=>8000.00,'status'=>'active'],
            ['sku'=>'BUH-001','name'=>'Pisang Cavendish','category'=>'Sayur & Buah','supplier'=>'Kebun Buah Sejahtera','stock'=>300,'reorder_point'=>80,'unit_price'=>15000.00,'status'=>'active'],
            ['sku'=>'BMP-001','name'=>'Minyak Goreng','category'=>'Bumbu & Minyak','supplier'=>'PT Sinar Mas','stock'=>100,'reorder_point'=>30,'unit_price'=>22000.00,'status'=>'active'],
            ['sku'=>'BMP-002','name'=>'Garam Halus','category'=>'Bumbu & Minyak','supplier'=>'PT Garam Nasional','stock'=>50,'reorder_point'=>20,'unit_price'=>5000.00,'status'=>'active'],
            ['sku'=>'TPG-001','name'=>'Tepung Terigu','category'=>'Bahan Pokok','supplier'=>'PT Bogasari','stock'=>0,'reorder_point'=>50,'unit_price'=>11000.00,'status'=>'discontinued'],
            ['sku'=>'BMP-003','name'=>'Kecap Manis','category'=>'Bumbu & Minyak','supplier'=>'PT ABC President','stock'=>85,'reorder_point'=>25,'unit_price'=>18000.00,'status'=>'active'],
            ['sku'=>'KNT-001','name'=>'Kentang Lokal','category'=>'Sayur & Buah','supplier'=>'Tani Segar Group','stock'=>25,'reorder_point'=>60,'unit_price'=>14000.00,'status'=>'active'],
        ];

        foreach ($items as $item) {
            $item['currency'] = 'IDR';
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
            DB::table('inventory_items')->insert($item);
        }
    }
}
