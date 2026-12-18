<div>
    {{-- The Master doesn't talk, he acts. --}}

    <a href="/cart/{{ session()->get('type') }}" id="scrollTop" class="whatsApp btn-show"
        target="_blank">
        <span class="icon-paper-bag"></span>
        <sup style="background-color: #c51c23;
        border-radius: 50%;
        color: white;
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        height: 20px;
        line-height: 20px;
        position: absolute;
        right: 0px;
        text-align: center;
        top: -2px;
        width: 20px;">{{ $cartTotal }}</sup>
    </a>
</div>
