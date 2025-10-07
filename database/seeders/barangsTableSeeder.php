<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class barangsTableSedeer extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $barangs = [
        ['nama_barang'=>'Kipas', 'jenis_barang'=>'Elektronik','harga'=>'Rp.1.500.000','stok'=>'7'],
        ['nama_barang'=>'Televisi', 'jenis_barang'=>'Elektronik','harga'=>'Rp.2.000.000','stok'=>'10'],
        ['nama_barang'=>'Vario 160', 'jenis_barang'=>'Kendaraan','harga'=>'Rp.25.000.000','stok'=>'5'],
        ['nama_barang'=>'Mouse', 'jenis_barang'=>'Elektronik','harga'=>'Rp.350.000','stok'=>'50'],
        ['nama_barang'=>'Keyboard', 'jenis_barang'=>'Elektronik','harga'=>'Rp.500.000','stok'=>'45'],
        ['nama_barang'=>'Laptop', 'jenis_barang'=>'Elektronik','harga'=>'Rp.3.500.000','stok'=>'30'],
        ['nama_barang'=>'Civic', 'jenis_barang'=>'Kendaraan','harga'=>'Rp.800.000.000','stok'=>'6'],
        ['nama_barang'=>'Handphone', 'jenis_barang'=>'Elektronik','harga'=>'Rp.2.500.000','stok'=>'15'],
        ['nama_barang'=>'Jam', 'jenis_barang'=>'Elektronik','harga'=>'Rp.900.000','stok'=>'60'],
        ['nama_barang'=>'Ac', 'jenis_barang'=>'Elektronik','harga'=>'Rp.3.000.000','stok'=>'24'],
        ];
         // masukan data ke database
         DB::table('Barangs')->insert($barangs);
    }
}
