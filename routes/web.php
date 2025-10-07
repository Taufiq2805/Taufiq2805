<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\TeleponController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProduckController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\TransaksiController;
use App\Http\Middleware\isAdmin;
use App\Http\Controllers\FrontController;


/*
|--------------------------------------------------------------------------
| Web Routes 
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index']);

Route::get('/', [FrontController::class, 'index']);

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('about', function() {
    return 'Ini Halaman About';
});
Route::get('contact', function() {
    return 'Ini Halaman contact';
});
Route::get('biodata', function() {
    return "Nama Depan : Taufiq"."<br>".
           "Nama Belakang : Mustofa"."<br>".
           "Jenis Kelamin : Laki-Laki"."<br>".
           "Tanggal Lahir : 28-05-2008"."<br>".
           "Agama : Islam"."<br>".
           "Alamat : Kp.Citepus"."<br>".
           "Telepon : 085159229313";
  });

  // parameter
Route::get('biodata2/{depan}/{belakang}/{kelamin}/{tanggal}/{agama}/{alamat}/{telepon}', function($nama_depan,$nama_belakang,$jenis_kelamin,$tanggal_lahir,$agama,$alamat,$telepon){
    return "Nama Depan : $nama_depan"."<br>".
           "Nama Belakang : $nama_belakang"."<br>".
           "Jenis Kelamin : $jenis_kelamin"."<br>".
           "Tanggal Lahir : $tanggal_lahir"."<br>".
           "Agama : $agama"."<br>".
           "Alamat : $alamat"."<br>".
           "Telepon : $telepon";
});

Route::get('latihan/{bil_1}/{bil_2}', function($bilangan1,$bilangan2){
    $penjumlahan = $bilangan1 + $bilangan2;
    $pengurangan = $bilangan1 - $bilangan2;
    $perkalian = $bilangan1 * $bilangan2;
    $pembagian = $bilangan1 / $bilangan2;
    return "Bilangan Ke 1 : $bilangan1"."<br>".
           "Bilangan  2 : $bilangan2"."<br>"."<br>".
           "Penjumlahan : $penjumlahan"."<br>".
           "Pengurangan : $pengurangan"."<br>".
           "Perkalian : $perkalian"."<br>".
           "Pembagian : $pembagian"."<br>";
        });

// Route::get('murid', function(){

//     $data_murid = ["Robben","Marsel","Fauzan","Kirana","Adit"];
//     $kelas = ["XI RPL 1","XI RPL 2","XI RPL 3"];
//     return view('halaman_murid',compact('data_murid','kelas'));
// });


Route::get('post', [PostsController::class, 'menampilkan']);

Route::get('post', function(){

    $posts = Post::all();

    return view('tampil_post',compact('posts'));
});




// crud nilai
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::resource('nilai', NilaiController::class);

// crud produk

Route::resource('produk', ProdukController::class);

Route::resource('pendaftaran', PendaftaranController::class);

Route::resource('product', ProductController::class);

Route::resource('pengguna', PenggunaController::class);

Route::resource('telepon', TeleponController::class);

Route::resource('kategori', KategoriController::class);

Route::resource('produck', ProduckController::class);

Route::resource('obat', ObatController::class);

Route::resource('pembeli', PembeliController::class);

Route::resource('transaksi', TransaksiController::class);

Route::prefix('admin')->middleware('auth', isAdmin::class)->group(function(){
     Route::resource('produck',ProduckController::class);
     Route::resource('kategori',KategoriController::class);
     Route::resource('pendaftaran',PendaftaranController::class);    
});