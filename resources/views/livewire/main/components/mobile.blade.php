<div>
    <a href="/cart/{{ session()->get('type') }}" class="shopcart  xl-none">
        <i class="las la-shopping-cart"></i>
        <span>{{ $cartTotal }}</span>
    </a>
    <div class="mobile-menu xl-none">
        <a href="javascript:void(0)"><i class="las la-bars"></i></a>
    </div>
</div>
