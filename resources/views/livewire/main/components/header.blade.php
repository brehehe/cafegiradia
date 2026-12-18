<div>
    <header class="header_section">
        <div class="content_wrap">
            <div class="container maxw_1560">
                <div class="row align-items-center">

                    <div class="col-lg-2 col-md-6 col-6">
                        <div class="brand_logo">
                            <a class="brand_link" href="index_1-1.html">
                                <img src="{{ asset('assets/images/aaa-putih.png') }}" style="width: 201px; height: 52px;"
                                    srcset="{{ asset('assets/images/aaa-putih.png') }} 2x" alt="logo_not_found">
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-10 col-md-6 col-6">
                        <nav class="main_menu navbar navbar-expand-lg">
                            <button class="mobile_menu_btn navbar-toggler" type="button" data-bs-toggle="collapse"
                                data-bs-target="#main_menu_dropdown" aria-controls="main_menu_dropdown"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"><i class="fal fa-bars"></i></span>
                            </button>
                            <div class="main_menu_inner collapse navbar-collapse" id="main_menu_dropdown">
                                <ul class="main_menu_list ul_li">
                                    <li class="{{ Request::is(session()->get('type'), 'detail/*/*') ? 'active' : ''  }}">
                                        <a class="nav-link" href="/{{ session()->get('type') }}">Home</a>
                                    </li>
                                    <li class="{{ Request::is('menu/*') ? 'active' : ''  }}">
                                        <a class="nav-link" href="/menu/{{ session()->get('type') }}">Menu</a>
                                    </li>
                                    <li class="{{ Request::is('cart/*') ? 'active' : ''  }}">
                                        <a class="nav-link" href="/cart/{{ session()->get('type') }}">Cart</a>
                                    </li>
                                    <li class="{{ Request::is('checkout/*') ? 'active' : ''  }}">
                                        <a class="nav-link" href="/checkout/{{ session()->get('type') }}">Checkout</a>
                                    </li>
                                </ul>
                            </div>

                            <livewire:main.components.total>
                        </nav>
                    </div>

                </div>
            </div>
        </div>

        <!-- collapse search - start -->
        <div class="main_search_collapse collapse" id="main_search_collapse">
            <div class="main_search_form card">
                <div class="container maxw_1560">
                    <form action="#">
                        <div class="form_item">
                            <input type="search" name="search" placeholder="Search here...">
                            <button type="submit" class="submit_btn"><i class="fal fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- collapse search - end -->
    </header>
</div>
