<div>
    <nav id="sidebar">
        <div class="bg-header-dark">
            <div class="content-header bg-white-5">
                <a class="tracking-wide text-white fw-semibold" href="/superadmin">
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
                <ul class="nav-main">
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('superadmin') ? 'active' : '' }}" href="/superadmin">
                            <i class="nav-main-link-icon fa fa-location-arrow"></i>
                            <span class="nav-main-link-name">Dashboard</span>
                        </a>
                    </li>
                    <li
                        class="nav-main-item {{ Request::is('superadmin/menu/*','superadmin/kategori/*','superadmin/topping/*','superadmin/manajemen-stok/*','superadmin/supplier/*','superadmin/diskon/*','superadmin/pajak/*','superadmin/meja/*','superadmin/voucher/*','superadmin/customer/*')? 'open': '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="true" href="#">
                            <i class="nav-main-link-icon fa fa-database"></i>
                            <span class="nav-main-link-name">Library</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/menu/*') ? 'active' : '' }}"
                                    href="/superadmin/menu/data">
                                    <span class="nav-main-link-name">Menu</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/kategori/*') ? 'active' : '' }}"
                                    href="/superadmin/kategori/data">
                                    <span class="nav-main-link-name">Kategori</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/manajemen-stok/*') ? 'active' : '' }}"
                                    href="/superadmin/manajemen-stok/data">
                                    <span class="nav-main-link-name">Manajemen Stok</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/supplier/*') ? 'active' : '' }}"
                                    href="/superadmin/supplier/data">
                                    <span class="nav-main-link-name">Supllier</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/diskon/*') ? 'active' : '' }}"
                                    href="/superadmin/diskon/data">
                                    <span class="nav-main-link-name">Diskon</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/meja/*') ? 'active' : '' }}"
                                    href="/superadmin/meja/data">
                                    <span class="nav-main-link-name">Meja</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/voucher/*') ? 'active' : '' }}"
                                    href="/superadmin/voucher/data">
                                    <span class="nav-main-link-name">Voucher Hotspot</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/customer/*') ? 'active' : '' }}"
                                    href="/superadmin/customer/data">
                                    <span class="nav-main-link-name">Customer</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/topping/*') ? 'active' : '' }}"
                                    href="/superadmin/topping/data">
                                    <span class="nav-main-link-name">Topping</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    {{-- <li
                        class="nav-main-item {{ Request::is('superadmin/menu-a/all','superadmin/kategori-a/all','superadmin/manajemen-stok-a/all','superadmin/manajemen-stok-a/*/all','superadmin/supplier-a/all','superadmin/diskon-a/all','superadmin/pajak-a/all','superadmin/meja-a/all','superadmin/voucher-a/all','superadmin/customer-a/all','superadmin/customer-a/*')? 'open': '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="true" href="#">
                            <i class="nav-main-link-icon fa fa-file"></i>
                            <span class="nav-main-link-name">All Data</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/menu-a/all') ? 'active' : '' }}"
                                    href="/superadmin/menu-a/all">
                                    <span class="nav-main-link-name">Menu</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/kategori-a/all') ? 'active' : '' }}"
                                    href="/superadmin/kategori-a/all">
                                    <span class="nav-main-link-name">Kategori</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/manajemen-stok-a/all','superadmin/manajemen-stok-a/*/all') ? 'active' : '' }}"
                                    href="/superadmin/manajemen-stok-a/all">
                                    <span class="nav-main-link-name">Manajemen Stok</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/supplier-a/all') ? 'active' : '' }}"
                                    href="/superadmin/supplier-a/all">
                                    <span class="nav-main-link-name">Supllier</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/diskon-a/all') ? 'active' : '' }}"
                                    href="/superadmin/diskon-a/all">
                                    <span class="nav-main-link-name">Diskon</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/meja-a/all') ? 'active' : '' }}"
                                    href="/superadmin/meja-a/all">
                                    <span class="nav-main-link-name">Meja</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/voucher-a/all') ? 'active' : '' }}"
                                    href="/superadmin/voucher-a/all">
                                    <span class="nav-main-link-name">Voucher Hotspot</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/customer-a/all','superadmin/customer-a/*') ? 'active' : '' }}"
                                    href="/superadmin/customer-a/all">
                                    <span class="nav-main-link-name">Customer</span>
                                </a>
                            </li>
                        </ul>
                    </li> --}}
                    <li
                        class="nav-main-item {{ Request::is('superadmin/ingredients/*', 'superadmin/ingredients_category/*', 'superadmin/recipe/*')? 'open': '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="true" href="#">
                            <i class="nav-main-link-icon fa fa-knife-kitchen"></i>
                            <span class="nav-main-link-name">Ingredients</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/ingredients/*') ? 'active' : '' }}"
                                    href="/superadmin/ingredients/data">
                                    <span class="nav-main-link-name">Bahan - Bahan</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/ingredients_category/*') ? 'active' : '' }}"
                                    href="/superadmin/ingredients_category/data">
                                    <span class="nav-main-link-name">Kategori Bahan</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/recipe/*') ? 'active' : '' }}"
                                    href="/superadmin/recipe/data">
                                    <span class="nav-main-link-name">Resep</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li
                        class="nav-main-item {{ Request::is('superadmin/penjualan', 'superadmin/pembelian', 'superadmin/transaksi', 'superadmin/transaksi/*')? 'open': '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="true" href="#">
                            <i class="nav-main-link-icon fa fa-shopping-cart"></i>
                            <span class="nav-main-link-name">Transaksi</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/penjualan') ? 'active' : '' }}"
                                    href="/superadmin/penjualan">
                                    <span class="nav-main-link-name">Penjualan</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/pembelian') ? 'active' : '' }}"
                                    href="/superadmin/pembelian">
                                    <span class="nav-main-link-name">Pembelian</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/transaksi', 'superadmin/transaksi/*') ? 'active' : '' }}"
                                    href="/superadmin/transaksi">
                                    <span class="nav-main-link-name">Transaksi</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li
                        class="nav-main-item {{ Request::is('superadmin/laporan','superadmin/laporan/*','superadmin/laba-rugi','superadmin/arus-keuangan','superadmin/transaksi-penjualan','superadmin/penjualan-menu','superadmin/arus-stok','superadmin/waktu','superadmin/datatransaksi','superadmin/penjualan-barang','superadmin/penjualan-barang/*','superadmin/lap-pembelian','superadmin/lap-pembelian/*','superadmin/datapembelian','superadmin/datapembelian/*','superadmin/pengunjung','superadmin/pengunjung/*')? 'open': '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="true" href="#">
                            <i class="nav-main-link-icon fa fa-file"></i>
                            <span class="nav-main-link-name">Laporan</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/laporan', 'superadmin/laporan/*') ? 'active' : '' }}"
                                    href="/superadmin/laporan">
                                    <span class="nav-main-link-name">Laporan Transaksi</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/datatransaksi') ? 'active' : '' }}"
                                    href="/superadmin/datatransaksi">
                                    <span class="nav-main-link-name">Laporan Data Transaksi</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/penjualan-barang', 'superadmin/penjualan-barang/*') ? 'active' : '' }}"
                                    href="/superadmin/penjualan-barang">
                                    <span class="nav-main-link-name">Laporan Penjualan Barang</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/lap-pembelian', 'superadmin/lap-pembelian/*') ? 'active' : '' }}"
                                    href="/superadmin/lap-pembelian">
                                    <span class="nav-main-link-name">Laporan Pembelian Barang</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/datapembelian', 'superadmin/datapembelian/*') ? 'active' : '' }}"
                                    href="/superadmin/datapembelian">
                                    <span class="nav-main-link-name">Laporan Data Pembelian</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/laba-rugi') ? 'active' : '' }}"
                                    href="/superadmin/laba-rugi">
                                    <span class="nav-main-link-name">Laporan Laga Rugi</span>
                                </a>
                            </li>
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/arus-stok') ? 'active' : '' }}"
                                    href="/superadmin/arus-stok">
                                    <span class="nav-main-link-name">Laporan Arus Stok</span>
                                </a>
                            </li>
                            <li
                                class="nav-main-item {{ Request::is('superadmin/waktu', 'superadmin/pengunjung', 'superadmin/pengunjung/*') ? 'open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                    aria-haspopup="true" aria-expanded="false" href="#">
                                    <span class="nav-main-link-name">Laporan Pembeli</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ Request::is('superadmin/waktu') ? 'active' : '' }}"
                                            href="/superadmin/waktu">
                                            <i class="nav-main-link-icon fa fa-clock"></i>
                                            <span class="nav-main-link-name">Per Waktu</span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ Request::is('superadmin/pengunjung', 'superadmin/pengunjung/*') ? 'active' : '' }}"
                                            href="/superadmin/pengunjung">
                                            <i class="nav-main-link-icon fa fa-calendar-week"></i>
                                            <span class="nav-main-link-name">Per Tahun</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('superadmin/contact') ? 'active' : '' }}"
                            href="/superadmin/contact">
                            <i class="nav-main-link-icon fa fa-phone"></i>
                            <span class="nav-main-link-name">Contact Us</span>
                        </a>
                    </li>
                    <li
                        class="nav-main-item {{ Request::is('superadmin/config','superadmin/staff/*','superadmin/checkout','superadmin/reset','superadmin/jam','superadmin/konfigurasi','superadmin/toko','superadmin/tentangkami')? 'open': '' }}">
                        <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                            aria-expanded="true" href="#">
                            <i class="nav-main-link-icon fa fa-cogs"></i>
                            <span class="nav-main-link-name">Pengaturan</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/staff/*') ? 'active' : '' }}"
                                    href="/superadmin/staff/data">
                                    <span class="nav-main-link-name">Staff</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/checkout') ? 'active' : '' }}"
                                    href="/superadmin/checkout">
                                    <span class="nav-main-link-name">Checkout</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/jam') ? 'active' : '' }}"
                                    href="/superadmin/jam">
                                    <span class="nav-main-link-name">Jam Operasional</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/konfigurasi') ? 'active' : '' }}"
                                    href="/superadmin/konfigurasi">
                                    <span class="nav-main-link-name">Konfigurasi</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/reset') ? 'active' : '' }}"
                                    href="/superadmin/reset">
                                    <span class="nav-main-link-name">Reset</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/toko') ? 'active' : '' }}"
                                    href="/superadmin/toko">
                                    <span class="nav-main-link-name">Toko</span>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('superadmin/tentangkami') ? 'active' : '' }}"
                                    href="/superadmin/tentangkami">
                                    <span class="nav-main-link-name">Tentang Kami</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @livewire('auth.log')
                </ul>
            </div>
        </div>
    </nav>
</div>
