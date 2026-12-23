@php
    $isTrademarkModule = Request::is('trademarks*');
    $isOpenFile = Route::is('show.trademarks', 'edit.trademarks') && isset($trademark);
    $isFileSearch = Route::is('show.trademarks', 'edit.trademarks', 'create.trademarks');
    $isFileEdit = Route::is('edit.trademarks');
    $signedUser = Auth::user();
    $module = $isTrademarkModule ? 'Trademarks' : (Request::is('clients*') ? 'Clients' : (Request::is('holder*') ? 'Owners' : null));
    $moduleRoute = $isTrademarkModule ? 'index.trademarks' : (Request::is('clients*') ? 'index.clients' : 'index.holder');
    $activePage = Route::is('account.settings') ? 'Account Settings' : (Route::is('account.profile') ? 'My Profile' : (Request::is('*/create') ? 'New '.($module === 'Clients' ? 'Client' : ($module === 'Owners' ? 'Owner' : 'Trademark')) : (Request::is('*/edit/*') ? 'Edit' : ($module ? 'Search' : trim($__env->yieldContent('page_actuality', 'Dashboard'))))));
@endphp
<nav aria-label="Main navigation" class="legal-navbar legal-topbar legal-topbar-global {{ $isTrademarkModule && config('kept.search_frosted_header') ? 'legal-search-frosted' : '' }}" id="navbarBlur">
    <div class="legal-topbar-left">
        <button type="button" class="legal-menu-toggle legal-control-feedback" id="legalMobileSidebarToggle" data-sidebar-toggle aria-label="Toggle sidebar" aria-controls="sidenav-main" aria-expanded="true"><i class="bi bi-list" aria-hidden="true"></i></button>
        <nav aria-label="Breadcrumb"><ol class="legal-breadcrumb">
            @if($module)<li><a href="{{ route($moduleRoute) }}">{{ $module }}</a></li>@endif
            @if($isOpenFile)
            <li aria-current="page"><span data-breadcrumb-reference>File No. {{ $trademark->our_ref ?: '—' }}</span></li>
            @else
            <li aria-current="page"><span>{{ $activePage }}</span></li>
            @endif
        </ol></nav>
    </div>
    <div class="legal-header-tools">
    <form class="legal-global-search" data-global-search data-search-mode="{{ $isFileSearch ? 'file' : 'global' }}" data-live-results="{{ route('advance_search', ['status' => 'Live']) }}" action="{{ $isFileSearch ? route('trademarks.quick-search') : route('trademarks.global-search') }}" method="GET" role="search" novalidate>
        <button type="submit" aria-label="Global Search"><i class="bi bi-search" aria-hidden="true"></i></button>
        <input id="global-search-query" name="q" aria-label="Global Search" placeholder="{{ $isFileSearch ? 'Search by file, application or registration number...' : 'Search by trademark, reference, number, owner or client...' }}" value="{{ Route::is('index.trademarks', 'advance_search') ? request('q') : '' }}" autocomplete="off" required>
        <button type="button" data-global-clear aria-label="Clear search"><i class="bi bi-x" aria-hidden="true"></i></button>
        <span class="legal-global-status" role="status" aria-live="polite" hidden></span>
    </form>
    @if(Route::is('index.trademarks','advance_search','index.clients','advance_search.clients'))
    <button type="button" class="legal-filter-button legal-control-feedback" data-search-filters aria-label="Search Filters" title="Search Filters"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/><circle cx="8" cy="6" r="2"/><circle cx="16" cy="12" r="2"/><circle cx="9" cy="18" r="2"/></svg></button>
    @endif
    <div class="dropdown legal-new">
        <button class="legal-new-button legal-control-feedback" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="New" title="New"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M12 4v16M4 12h16"/></svg></button>
        <ul class="dropdown-menu dropdown-menu-end legal-menu-glass">
            <li><a class="dropdown-item" href="{{ route('create.trademarks') }}">New Trademark</a></li>
            <li><button class="dropdown-item" type="button" data-new-owner>New Owner</button></li>
            <li><button class="dropdown-item" type="button" data-new-client>New Client</button></li>
            <li><a class="dropdown-item" href="{{ route('tasks.create') }}">New Task</a></li>
            <li><a class="dropdown-item" href="{{ route('events.create') }}">New Event</a></li>
        </ul>
    </div>
    <div class="dropdown">
        <button class="legal-header-icon legal-control-feedback" type="button" aria-label="Notifications" data-bs-toggle="dropdown" aria-expanded="false"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg></button>
        <div class="dropdown-menu dropdown-menu-end p-3"><p class="mb-0 text-sm">No notifications.</p></div>
    </div>
    <div class="dropdown legal-profile">
        <button class="legal-profile-button legal-control-feedback" type="button" id="legalProfileButton" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ $signedUser->name }}" title="{{ $signedUser->name }}">
            @include('shared.profile-avatar', ['user' => $signedUser, 'avatarClass' => 'legal-header-avatar'])
        </button>
        <ul class="dropdown-menu dropdown-menu-end legal-profile-menu legal-menu-glass" aria-labelledby="legalProfileButton">
            <li class="legal-profile-summary">
                @include('shared.profile-avatar', ['user' => $signedUser, 'avatarClass' => 'legal-menu-avatar'])
                <div><strong>{{ $signedUser->name }}</strong>
                    @if(filled($signedUser->job_title))<span>{{ $signedUser->job_title }}</span>@endif
                    @if(filled($signedUser->email))<span>{{ $signedUser->email }}</span>@endif
                </div>
            </li>
            <li role="separator"><hr class="legal-profile-divider"></li>
            <li><a class="dropdown-item" href="{{ route('account.profile') }}">My Profile</a></li>
            <li><a class="dropdown-item" href="{{ route('account.settings') }}">Account Settings</a></li>
            <li><form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item">Sign Out</button></form></li>
        </ul>
    </div>
    </div>
</nav>
<dialog class="legal-search-results" aria-labelledby="quick-search-results-title">
    <div class="legal-search-results-heading"><h2 id="quick-search-results-title">Search Results</h2><button type="button" data-close-search aria-label="Close search results"><i class="bi bi-x-lg" aria-hidden="true"></i></button></div>
    <p data-result-count></p><div data-result-list></div>
</dialog>
