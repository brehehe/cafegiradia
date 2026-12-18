<?php

use Illuminate\Support\Facades\Route;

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

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function () {

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin', \Dashboard\Dashboard::class);
    Route::get('/admin/menu/{type}', \Menu\Menu::class);
    Route::get('/admin/kategori', \Kategori\Kategori::class);
    Route::get('/admin/manajemen-stok/{type}', \ManajemenStok\ManajemenStok::class);
    Route::get('/admin/manajemen-stok/{type}/log', \ManajemenStok\Log::class);
    Route::get('/admin/supplier/{type}', \Supplier\Supplier::class);
    Route::get('/admin/diskon', \Diskon\Diskon::class);
    Route::get('/admin/transaksi', \Transaksi\Transaksi::class);
    Route::get('/admin/pembelian', \Pembelian\Pembelian::class);
    Route::get('/admin/transaksi/{type}/log', \Transaksi\Log::class);
    Route::get('/admin/meja', \Meja\Meja::class);
    Route::get('/admin/konfigurasi', \Konfigurasi\Konfigurasi::class);
    Route::get('/admin/toko', \Toko\Toko::class);
    Route::get('/admin/staff/{type}', \Staff\Staff::class);
    Route::get('/admin/checkout', \Checkout\Checkout::class);
    Route::get('/admin/voucher', \Voucher\Voucher::class);
    Route::get('/admin/penjualan', \Penjualan\Penjualan::class);
    Route::get('/admin/arus-stok', \ArusStok\ArusStok::class);
    Route::get('/admin/laporan', \Laporan\Laporan::class);
    Route::get('/admin/laporan/{tahun}', \Laporan\Tahun::class);
    Route::get('/admin/laporan/{tahun}/{bulan}', \Laporan\Bulan::class);
    Route::get('/admin/laporan/{tahun}/{bulan}/{hari}', \Laporan\Detail::class);
    Route::get('/admin/pengunjung', \Pengunjung\Laporan::class);
    Route::get('/admin/pengunjung/{tahun}', \Pengunjung\Tahun::class);
    Route::get('/admin/pengunjung/{tahun}/{bulan}', \Pengunjung\Bulan::class);
    Route::get('/admin/pengunjung/{tahun}/{bulan}/{hari}', \Pengunjung\Detail::class);
    Route::get('/admin/datatransaksi', \Datatransaksi\Datatransaksi::class);
    Route::get('/admin/datapembelian', \DataPembelian\DataPembelian::class);
    Route::get('/admin/tentangkami', \TentangKami\TentangKami::class);
    Route::get('/admin/laba-rugi', \LabaRugi\LabaRugi::class);
    Route::get('/admin/waktu', \Pengunjung\Pengunjung::class);
    Route::get('/admin/reset', \Reset\Reset::class);
    Route::get('/admin/jam', \Waktu\Waktu::class);
    Route::get('/admin/contact', \Contact\Contact::class);
    Route::get('/admin/penjualan-barang', \PenjualanBarang\PenjualanBarang::class);
    Route::get('/admin/penjualan-barang/{id}', \PenjualanBarang\Detail::class);
    Route::get('/admin/lap-pembelian', \LapPembelian\LapPembelian::class);
    Route::get('/admin/lap-pembelian/{tahun}', \LapPembelian\Tahun::class);
    Route::get('/admin/lap-pembelian/{tahun}/{bulan}', \LapPembelian\Bulan::class);
    Route::get('/admin/lap-pembelian/{tahun}/{bulan}/{hari}', \LapPembelian\Detail::class);
    Route::get('/admin/customer/{type}', \Customer\Customer::class);
    Route::get('/admin/customer/{member_id}/{type}/{data_id}/{detail}', \Customer\Log::class);
    Route::get('/admin/customer/{member_id}/{type}/{detail}', \Customer\Detail::class);
});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Superadmin'], function () {

    // Halaman Utama
    Route::get('/superadmin', \Dashboard\Dashboard::class);
    Route::get('/superadmin/user/{type}', \User\User::class);
    Route::get('/superadmin/coba/{type}', \Coba\Coba::class);
    Route::get('/superadmin/menu/{type}', \Menu\Menu::class);
    Route::get('/superadmin/kategori/{type}', \Kategori\Kategori::class);
    Route::get('/superadmin/customer-a/{type}', \Customer\Customer::class);
    Route::get('/superadmin/manajemen-stok/{type}', \ManajemenStok\ManajemenStok::class);
    Route::get('/superadmin/manajemen-stok/{type}/{log}', \ManajemenStok\Log::class);
    Route::get('/superadmin/customer/{type}', \Customer\Customer::class);
    Route::get('/superadmin/customer/{member_id}/{type}/{data_id}/{detail}', \Customer\Log::class);
    Route::get('/superadmin/customer/{member_id}/{type}/{detail}', \Customer\Detail::class);
    Route::get('/superadmin/customer-a/{member_id}/{type}/{data_id}/{detail}', \Customer\Log::class);
    Route::get('/superadmin/customer-a/{member_id}/{type}/{detail}', \Customer\Detail::class);
    Route::get('/superadmin/supplier/{type}', \Supplier\Supplier::class);
    Route::get('/superadmin/diskon/{type}', \Diskon\Diskon::class);
    Route::get('/superadmin/menu-a/{type}', \Menu\Menu::class);
    Route::get('/superadmin/kategori-a/{type}', \Kategori\Kategori::class);
    Route::get('/superadmin/meja-a/{type}', \Meja\Meja::class);
    Route::get('/superadmin/voucher-a/{type}', \Voucher\Voucher::class);
    Route::get('/superadmin/manajemen-stok-a/{type}', \ManajemenStok\ManajemenStok::class);
    Route::get('/superadmin/manajemen-stok-a/{type}/{log}', \ManajemenStok\Log::class);
    Route::get('/superadmin/supplier-a/{type}', \Supplier\Supplier::class);
    Route::get('/superadmin/diskon-a/{type}', \Diskon\Diskon::class);
    Route::get('/superadmin/transaksi', \Transaksi\Transaksi::class);
    Route::get('/superadmin/pembelian', \Pembelian\Pembelian::class);
    Route::get('/superadmin/transaksi/{type}/log', \Transaksi\Log::class);
    Route::get('/superadmin/meja/{type}', \Meja\Meja::class);
    Route::get('/superadmin/konfigurasi', \Konfigurasi\Konfigurasi::class);
    Route::get('/superadmin/toko', \Toko\Toko::class);
    Route::get('/superadmin/staff/{type}', \Staff\Staff::class);
    Route::get('/superadmin/checkout', \Checkout\Checkout::class);
    Route::get('/superadmin/voucher/{type}', \Voucher\Voucher::class);
    Route::get('/superadmin/penjualan', \Penjualan\Penjualan::class);
    Route::get('/superadmin/arus-stok', \ArusStok\ArusStok::class);
    Route::get('/superadmin/laporan', \Laporan\Laporan::class);
    Route::get('/superadmin/laporan/{tahun}', \Laporan\Tahun::class);
    Route::get('/superadmin/laporan/{tahun}/{bulan}', \Laporan\Bulan::class);
    Route::get('/superadmin/laporan/{tahun}/{bulan}/{hari}', \Laporan\Detail::class);
    Route::get('/superadmin/pengunjung', \Pengunjung\Laporan::class);
    Route::get('/superadmin/pengunjung/{tahun}', \Pengunjung\Tahun::class);
    Route::get('/superadmin/pengunjung/{tahun}/{bulan}', \Pengunjung\Bulan::class);
    Route::get('/superadmin/pengunjung/{tahun}/{bulan}/{hari}', \Pengunjung\Detail::class);
    Route::get('/superadmin/datatransaksi', \Datatransaksi\Datatransaksi::class);
    Route::get('/superadmin/datapembelian', \DataPembelian\DataPembelian::class);
    Route::get('/superadmin/tentangkami', \TentangKami\TentangKami::class);
    Route::get('/superadmin/laba-rugi', \LabaRugi\LabaRugi::class);
    Route::get('/superadmin/waktu', \Pengunjung\Pengunjung::class);
    Route::get('/superadmin/reset', \Reset\Reset::class);
    Route::get('/superadmin/jam', \Waktu\Waktu::class);
    Route::get('/superadmin/contact', \Contact\Contact::class);
    Route::get('/superadmin/penjualan-barang', \PenjualanBarang\PenjualanBarang::class);
    Route::get('/superadmin/penjualan-barang/{id}', \PenjualanBarang\Detail::class);
    Route::get('/superadmin/lap-pembelian', \LapPembelian\LapPembelian::class);
    Route::get('/superadmin/lap-pembelian/{tahun}', \LapPembelian\Tahun::class);
    Route::get('/superadmin/lap-pembelian/{tahun}/{bulan}', \LapPembelian\Bulan::class);
    Route::get('/superadmin/lap-pembelian/{tahun}/{bulan}/{hari}', \LapPembelian\Detail::class);
    Route::get('/superadmin/topping/{type}', \Topping\Topping::class);
    Route::get('/superadmin/ingredients/{type}', \Ingredients\Ingredients::class);
    Route::get('/superadmin/ingredients_category/{type}', \Ingredients\IngredientsCategory::class);
    Route::get('/superadmin/recipe/{type}', \Ingredients\Recipe::class);
});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/{type}', \Main\Index::class);
    Route::get('/cart/{type}', \Cart\Cart::class);
    Route::get('/menu/{type}', \Menu\Menu::class);
    Route::get('/checkout/{type}', \Checkout\Checkout::class);
    Route::get('/receipt/{type}', \Receipt\Receipt::class);
    Route::get('/contact/{type}', \Contact\Contact::class);
    Route::get('/detail/{type}/{menu_id}', \Main\Detail::class);

});
