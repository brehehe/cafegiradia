<div>
    <ul class="header_btns_group ul_li_right">
        <li>
            <button type="button" class="cart_btn">
                <i class="fal fa-shopping-bag"></i>
                <small class="cart_counter">{{ $cartTotal }}</small>
            </button>
        </li>
        <li>
            <a class="btn btn_primary text-uppercase" href="/contact/{{ session()->get('type') }}">Contact Us</a>
        </li>
    </ul>
</div>
