<div>
    @if ($paginator->hasPages())
        @php(isset($this->numberOfPaginatorsRendered[$paginator->getPageName()]) ? $this->numberOfPaginatorsRendered[$paginator->getPageName()]++ : ($this->numberOfPaginatorsRendered[$paginator->getPageName()] = 1))
        <ul class="pagination_nav ul_li_center">
            @if ($paginator->onFirstPage())
                <li aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <a href="javascript:void(0)">
                        <i class="fal fa-angle-double-left"></i>
                    </a>
                </li>
            @else
                <li>
                    <button type="submit" style="height: 50px;
                    min-width: 50px;
                    display: flex;
                    font-size: 15px;
                    border-radius: 45px;
                    align-items: center;
                    color: #7c7770;
                    justify-content: center;
                    background-color: #ffffff;"
                        dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                        wire:click="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                        rel="prev" aria-label="@lang('pagination.previous')">
                        <i class="fal fa-angle-double-left"></i>
                    </button>
                </li>
            @endif

            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span
                            class="page-link">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active"
                                wire:key="paginator-{{ $paginator->getPageName() }}-{{ $this->numberOfPaginatorsRendered[$paginator->getPageName()] }}-page-{{ $page }}"
                                aria-current="page"><a href="javascript:void(0)">{{ $page }}</a></li>
                        @else
                            <li
                                wire:key="paginator-{{ $paginator->getPageName() }}-{{ $this->numberOfPaginatorsRendered[$paginator->getPageName()] }}-page-{{ $page }}">
                                <button type="submit" style="height: 50px;
                                min-width: 50px;
                                display: flex;
                                font-size: 15px;
                                border-radius: 45px;
                                align-items: center;
                                color: #7c7770;
                                justify-content: center;
                                background-color: #ffffff;"
                                    wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')">{{ $page }}
                                </button>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <button type="submit" style="height: 50px;
                    min-width: 50px;
                    display: flex;
                    font-size: 15px;
                    border-radius: 45px;
                    align-items: center;
                    color: #7c7770;
                    justify-content: center;
                    background-color: #ffffff;"
                        dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                        wire:click="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="disabled"
                        rel="next" aria-label="@lang('pagination.next')"><i
                            class="fal fa-angle-double-right"></i></button>
                </li>
            @else
                <li aria-disabled="true" aria-label="@lang('pagination.next')">
                    <a href="javascript:void(0)">
                        <i class="fal fa-angle-double-right"></i>
                    </a>
                </li>
            @endif
        </ul>
    @endif
</div>
