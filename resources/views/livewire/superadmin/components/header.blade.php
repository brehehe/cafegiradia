<div>
    @include('livewire.superadmin.components.modal')
    <header id="page-header">
        <div class="content-header">
            <div class="space-x-1">
                <button class="btn btn-sm btn-alt-secondary" data-toggle="layout" data-action="sidebar_toggle">
                    <i class="fa fa-fw fa-bars"></i>
                </button>
                {{-- <button class="btn btn-alt-secondary" data-toggle="layout" data-action="header_search_on">
                    <i class="opacity-50 fa fa-fw fa-search"></i> <span class="ms-1 d-none d-sm-inline-block">Search</span>
                </button> --}}
            </div>
            <div class="space-x-1">
                <div class="dropdown d-inline-block" wire:poll='foo'>
                    <div class="dropdown d-inline-block">
                        <button class="btn btn-alt-secondary btn-sm" id="page-header-notifications-dropdown">
                            <i class="fa fa-fw fa-bell"></i>
                            {{ $cartTotal }}
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-alt-secondary" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-fw fa-user d-sm-none"></i>
                        <span class="d-none d-sm-inline-block">{{ auth()->user()->name }}</span>
                        <i class="opacity-50 fa fa-fw fa-angle-down ms-1 d-none d-sm-inline-block"></i>
                    </button>
                    <div class="p-0 dropdown-menu dropdown-menu-end" aria-labelledby="page-header-user-dropdown">
                        <div class="p-3 text-center text-white bg-primary-dark rounded-top fw-semibold">
                            Setting
                        </div>
                        <div class="p-2">
                            <a class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal"
                                data-bs-target="#rubah">
                                <i class="far fa-fw fa-cog me-1"></i> Settings
                            </a>
                            <div role="separator" class="dropdown-divider"></div>
                            @livewire('auth.logout')
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div id="page-header-search" class="overlay-header bg-header-dark">
            <div class="bg-white-10">
                <div class="content-header">
                    <form class="w-100" action="be_pages_generic_search.html" method="POST">
                        <div class="input-group">
                            <button class="btn btn-alt-primary" data-toggle="layout" data-action="header_search_off">
                                <i class="fa fa-fw fa-times-circle"></i>
                            </button>
                            <input type="text" class="border-0 form-control" placeholder="Search or hit ESC.." id="page-header-search-input" name="page-header-search-input">
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}
    </header>
</div>
