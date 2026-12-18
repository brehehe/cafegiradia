<div>
    <nav id="sidebar">
        <div class="bg-header-dark">
            <div class="content-header bg-white-5">
                <a class="tracking-wide text-white fw-semibold" href="/admin">
                    <span class="smini-visible">
                        A<span class="opacity-75">P</span>
                    </span>
                    <span class="smini-hidden">
                        Admin<span class="opacity-75">Panel</span>
                    </span>
                </a>
                <div>
                    <button class="btn btn-sm btn-alt-secondary" data-toggle="class-toggle"
                        data-target="#dark-mode-toggler" data-class="far fa"
                        onclick="Dashmix.layout('dark_mode_toggle');">
                        <i class="far fa-moon" id="dark-mode-toggler"></i>
                    </button>
                    <button class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout"
                        data-action="sidebar_close">
                        <i class="fa fa-times-circle"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="js-sidebar-scroll">
            <div class="content-side">
                @if (auth()->user()->role == 'admin')
                    <ul class="nav-main">
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                                <i class="nav-main-link-icon fa fa-location-arrow"></i>
                                <span class="nav-main-link-name">Dashboard</span>
                            </a>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/menu/*','admin/kategori','admin/manajemen-stok/*','admin/supplier/*','admin/diskon','admin/pajak','admin/meja','admin/voucher','admin/customer/*')? 'open': '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-database"></i>
                                <span class="nav-main-link-name">Database</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/menu/*') ? 'active' : '' }}"
                                        href="/admin/menu/data">
                                        <span class="nav-main-link-name">Menu</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/kategori') ? 'active' : '' }}"
                                        href="/admin/kategori">
                                        <span class="nav-main-link-name">Kategori</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/manajemen-stok/*') ? 'active' : '' }}"
                                        href="/admin/manajemen-stok/data">
                                        <span class="nav-main-link-name">Manajemen Stok</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/supplier/*') ? 'active' : '' }}"
                                        href="/admin/supplier/data">
                                        <span class="nav-main-link-name">Supllier</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/diskon') ? 'active' : '' }}"
                                        href="/admin/diskon">
                                        <span class="nav-main-link-name">Diskon</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/meja') ? 'active' : '' }}"
                                        href="/admin/meja">
                                        <span class="nav-main-link-name">Meja</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/voucher') ? 'active' : '' }}"
                                        href="/admin/voucher">
                                        <span class="nav-main-link-name">Voucher Hotspot</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/customer/*') ? 'active' : '' }}"
                                        href="/admin/customer/data">
                                        <span class="nav-main-link-name">Customer</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/penjualan', 'admin/pembelian', 'admin/transaksi', 'admin/transaksi/*') ? 'open' : '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-shopping-cart"></i>
                                <span class="nav-main-link-name">Transaksi</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/penjualan') ? 'active' : '' }}"
                                        href="/admin/penjualan">
                                        <span class="nav-main-link-name">Penjualan</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/pembelian') ? 'active' : '' }}"
                                        href="/admin/pembelian">
                                        <span class="nav-main-link-name">Pembelian</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/transaksi', 'admin/transaksi/*') ? 'active' : '' }}"
                                        href="/admin/transaksi">
                                        <span class="nav-main-link-name">Transaksi</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/laporan','admin/laporan/*','admin/laba-rugi','admin/arus-keuangan','admin/transaksi-penjualan','admin/penjualan-menu','admin/arus-stok','admin/waktu','admin/datatransaksi','admin/penjualan-barang','admin/penjualan-barang/*','admin/lap-pembelian','admin/lap-pembelian/*','admin/datapembelian','admin/datapembelian/*','admin/pengunjung','admin/pengunjung/*')? 'open': '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-file"></i>
                                <span class="nav-main-link-name">Laporan</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/laporan', 'admin/laporan/*') ? 'active' : '' }}"
                                        href="/admin/laporan">
                                        <span class="nav-main-link-name">Laporan Transaksi</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/datatransaksi') ? 'active' : '' }}"
                                        href="/admin/datatransaksi">
                                        <span class="nav-main-link-name">Laporan Data Transaksi</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/penjualan-barang', 'admin/penjualan-barang/*') ? 'active' : '' }}"
                                        href="/admin/penjualan-barang">
                                        <span class="nav-main-link-name">Laporan Penjualan Barang</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/lap-pembelian', 'admin/lap-pembelian/*') ? 'active' : '' }}"
                                        href="/admin/lap-pembelian">
                                        <span class="nav-main-link-name">Laporan Pembelian Barang</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/datapembelian', 'admin/datapembelian/*') ? 'active' : '' }}"
                                        href="/admin/datapembelian">
                                        <span class="nav-main-link-name">Laporan Data Pembelian</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/laba-rugi') ? 'active' : '' }}"
                                        href="/admin/laba-rugi">
                                        <span class="nav-main-link-name">Laporan Laba Rugi</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/arus-stok') ? 'active' : '' }}"
                                        href="/admin/arus-stok">
                                        <span class="nav-main-link-name">Laporan Arus Stok</span>
                                    </a>
                                </li>
                                <li
                                    class="nav-main-item {{ Request::is('admin/waktu', 'admin/pengunjung', 'admin/pengunjung/*') ? 'open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="false" href="#">
                                        <span class="nav-main-link-name">Laporan Pembeli</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ Request::is('admin/waktu') ? 'active' : '' }}"
                                                href="/admin/waktu">
                                                <i class="nav-main-link-icon fa fa-clock"></i>
                                                <span class="nav-main-link-name">Per Waktu</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ Request::is('admin/pengunjung', 'admin/pengunjung/*') ? 'active' : '' }}"
                                                href="/admin/pengunjung">
                                                <i class="nav-main-link-icon fa fa-calendar-week"></i>
                                                <span class="nav-main-link-name">Per Tahun</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin/contact') ? 'active' : '' }}"
                                href="/admin/contact">
                                <i class="nav-main-link-icon fa fa-phone"></i>
                                <span class="nav-main-link-name">Contact Us</span>
                            </a>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/config','admin/staff/*','admin/checkout','admin/reset','admin/jam','admin/konfigurasi','admin/toko','admin/tentangkami')? 'open': '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-cogs"></i>
                                <span class="nav-main-link-name">Pengaturan</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/staff/*') ? 'active' : '' }}"
                                        href="/admin/staff/data">
                                        <span class="nav-main-link-name">Staff</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/checkout') ? 'active' : '' }}"
                                        href="/admin/checkout">
                                        <span class="nav-main-link-name">Checkout</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/jam') ? 'active' : '' }}"
                                        href="/admin/jam">
                                        <span class="nav-main-link-name">Jam Operasional</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/konfigurasi') ? 'active' : '' }}"
                                        href="/admin/konfigurasi">
                                        <span class="nav-main-link-name">Konfigurasi</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/reset') ? 'active' : '' }}"
                                        href="/admin/reset">
                                        <span class="nav-main-link-name">Reset</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/toko') ? 'active' : '' }}"
                                        href="/admin/toko">
                                        <span class="nav-main-link-name">Toko</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/tentangkami') ? 'active' : '' }}"
                                        href="/admin/tentangkami">
                                        <span class="nav-main-link-name">Tentang Kami</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @livewire('auth.log')
                    </ul>
                @elseif (auth()->user()->role == 'kasir')
                    <ul class="nav-main">
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                                <i class="nav-main-link-icon fa fa-location-arrow"></i>
                                <span class="nav-main-link-name">Dashboard</span>
                            </a>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/penjualan', 'admin/transaksi', 'admin/transaksi/*') ? 'open' : '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-shopping-cart"></i>
                                <span class="nav-main-link-name">Transaksi</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/penjualan') ? 'active' : '' }}"
                                        href="/admin/penjualan">
                                        <span class="nav-main-link-name">Penjualan</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/transaksi', 'admin/transaksi/*') ? 'active' : '' }}"
                                        href="/admin/transaksi">
                                        <span class="nav-main-link-name">Transaksi</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @livewire('auth.log')

                    </ul>
                @elseif (auth()->user()->role == 'kitchen')
                    <ul class="nav-main">
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                                <i class="nav-main-link-icon fa fa-location-arrow"></i>
                                <span class="nav-main-link-name">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin/transaksi') ? 'active' : '' }}"
                                href="/admin/transaksi">
                                <i class="nav-main-link-icon fa fa-shopping-cart"></i>
                                <span class="nav-main-link-name">Transaksi</span>
                            </a>
                        </li>
                        @livewire('auth.log')

                    </ul>
                @elseif (auth()->user()->role == 'manajer')
                    <ul class="nav-main">
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                                <i class="nav-main-link-icon fa fa-location-arrow"></i>
                                <span class="nav-main-link-name">Dashboard</span>
                            </a>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/menu/*','admin/kategori','admin/manajemen-stok/*','admin/supplier/*','admin/diskon','admin/pajak','admin/meja','admin/voucher')? 'open': '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-database"></i>
                                <span class="nav-main-link-name">Database</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/menu/*') ? 'active' : '' }}"
                                        href="/admin/menu/data">
                                        <span class="nav-main-link-name">Menu</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/kategori') ? 'active' : '' }}"
                                        href="/admin/kategori">
                                        <span class="nav-main-link-name">Kategori</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/manajemen-stok/*') ? 'active' : '' }}"
                                        href="/admin/manajemen-stok/data">
                                        <span class="nav-main-link-name">Manajemen Stok</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/supplier/*') ? 'active' : '' }}"
                                        href="/admin/supplier/data">
                                        <span class="nav-main-link-name">Supllier</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/diskon') ? 'active' : '' }}"
                                        href="/admin/diskon">
                                        <span class="nav-main-link-name">Diskon</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/meja') ? 'active' : '' }}"
                                        href="/admin/meja">
                                        <span class="nav-main-link-name">Meja</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/voucher') ? 'active' : '' }}"
                                        href="/admin/voucher">
                                        <span class="nav-main-link-name">Voucher Hotspot</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/penjualan', 'admin/pembelian', 'admin/transaksi', 'admin/transaksi/*') ? 'open' : '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-shopping-cart"></i>
                                <span class="nav-main-link-name">Transaksi</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/penjualan') ? 'active' : '' }}"
                                        href="/admin/penjualan">
                                        <span class="nav-main-link-name">Penjualan</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/pembelian') ? 'active' : '' }}"
                                        href="/admin/pembelian">
                                        <span class="nav-main-link-name">Pembelian</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/transaksi', 'admin/transaksi/*') ? 'active' : '' }}"
                                        href="/admin/transaksi">
                                        <span class="nav-main-link-name">Transaksi</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/laporan','admin/laporan/*','admin/laba-rugi','admin/arus-keuangan','admin/transaksi-penjualan','admin/penjualan-menu','admin/arus-stok','admin/waktu','admin/datatransaksi','admin/penjualan-barang','admin/penjualan-barang/*','admin/lap-pembelian','admin/lap-pembelian/*','admin/datapembelian','admin/datapembelian/*','admin/pengunjung','admin/pengunjung/*')? 'open': '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-file"></i>
                                <span class="nav-main-link-name">Laporan</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/laporan', 'admin/laporan/*') ? 'active' : '' }}"
                                        href="/admin/laporan">
                                        <span class="nav-main-link-name">Laporan Transaksi</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/datatransaksi') ? 'active' : '' }}"
                                        href="/admin/datatransaksi">
                                        <span class="nav-main-link-name">Laporan Data Transaksi</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/penjualan-barang', 'admin/penjualan-barang/*') ? 'active' : '' }}"
                                        href="/admin/penjualan-barang">
                                        <span class="nav-main-link-name">Laporan Penjualan Barang</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/lap-pembelian', 'admin/lap-pembelian/*') ? 'active' : '' }}"
                                        href="/admin/lap-pembelian">
                                        <span class="nav-main-link-name">Laporan Pembelian Barang</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/datapembelian', 'admin/datapembelian/*') ? 'active' : '' }}"
                                        href="/admin/datapembelian">
                                        <span class="nav-main-link-name">Laporan Data Pembelian</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/laba-rugi') ? 'active' : '' }}"
                                        href="/admin/laba-rugi">
                                        <span class="nav-main-link-name">Laporan Laba Rugi</span>
                                    </a>
                                </li>
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/arus-stok') ? 'active' : '' }}"
                                        href="/admin/arus-stok">
                                        <span class="nav-main-link-name">Laporan Arus Stok</span>
                                    </a>
                                </li>
                                <li
                                    class="nav-main-item {{ Request::is('admin/waktu', 'admin/pengunjung', 'admin/pengunjung/*') ? 'open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="false" href="#">
                                        <span class="nav-main-link-name">Laporan Pembeli</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ Request::is('admin/waktu') ? 'active' : '' }}"
                                                href="/admin/waktu">
                                                <i class="nav-main-link-icon fa fa-clock"></i>
                                                <span class="nav-main-link-name">Per Waktu</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ Request::is('admin/pengunjung', 'admin/pengunjung/*') ? 'active' : '' }}"
                                                href="/admin/pengunjung">
                                                <i class="nav-main-link-icon fa fa-calendar-week"></i>
                                                <span class="nav-main-link-name">Per Tahun</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin/contact') ? 'active' : '' }}"
                                href="/admin/contact">
                                <i class="nav-main-link-icon fa fa-phone"></i>
                                <span class="nav-main-link-name">Contact Us</span>
                            </a>
                        </li>
                        <li
                            class="nav-main-item {{ Request::is('admin/config','admin/staff/*','admin/checkout','admin/reset','admin/jam','admin/konfigurasi','admin/toko','admin/tentangkami')? 'open': '' }}">
                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                                aria-expanded="true" href="#">
                                <i class="nav-main-link-icon fa fa-cogs"></i>
                                <span class="nav-main-link-name">Pengaturan</span>
                            </a>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/staff/*') ? 'active' : '' }}"
                                        href="/admin/staff/data">
                                        <span class="nav-main-link-name">Staff</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/checkout') ? 'active' : '' }}"
                                        href="/admin/checkout">
                                        <span class="nav-main-link-name">Checkout</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/jam') ? 'active' : '' }}"
                                        href="/admin/jam">
                                        <span class="nav-main-link-name">Jam Operasional</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/konfigurasi') ? 'active' : '' }}"
                                        href="/admin/konfigurasi">
                                        <span class="nav-main-link-name">Konfigurasi</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/reset') ? 'active' : '' }}"
                                        href="/admin/reset">
                                        <span class="nav-main-link-name">Reset</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/toko') ? 'active' : '' }}"
                                        href="/admin/toko">
                                        <span class="nav-main-link-name">Toko</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-main-submenu">
                                <li class="nav-main-item">
                                    <a class="nav-main-link {{ Request::is('admin/tentangkami') ? 'active' : '' }}"
                                        href="/admin/tentangkami">
                                        <span class="nav-main-link-name">Tentang Kami</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @livewire('auth.log')

                    </ul>
                @elseif (auth()->user()->role == 'waiter')
                    <ul class="nav-main">
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                                <i class="nav-main-link-icon fa fa-location-arrow"></i>
                                <span class="nav-main-link-name">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ Request::is('admin/transaksi') ? 'active' : '' }}"
                                href="/admin/transaksi">
                                <i class="nav-main-link-icon fa fa-shopping-cart"></i>
                                <span class="nav-main-link-name">Transaksi</span>
                            </a>
                        </li>
                        @livewire('auth.log')

                    </ul>
                @endif
            </div>
        </div>
    </nav>
</div>
