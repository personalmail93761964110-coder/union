<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
    .content-wrapper {
        min-height: 100vh;
    }

    .form-label {
        font-weight: 600;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }
    </style>
    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"
                        aria-label="Toggle navigation"><i class="fas fa-bars"></i></a></li>
            </ul>
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item mr-3 text-muted">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm" type="submit"><i
                                class="fas fa-sign-out-alt mr-1"></i>Sign out</button>
                    </form>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="{{ route('dashboard') }}" class="brand-link text-center">
                <span class="brand-text font-weight-light">{{ config('app.name') }}</span>
            </a>

            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-gauge-high"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">REGISTRATION</li>

                        <li class="nav-item">
                            <a href="{{ route('births.index') }}"
                                class="nav-link {{ request()->routeIs('births.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-baby"></i>
                                <p>Birth records</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('deaths.index') }}"
                                class="nav-link {{ request()->routeIs('deaths.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book-dead"></i>
                                <p>Death records</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('trade-licenses.index') }}"
                                class="nav-link {{ request()->routeIs('trade-licenses.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-store"></i>
                                <p>ট্রেড লাইসেন্স</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('warish-certificates.index') }}"
                                class="nav-link {{ request()->routeIs('warish-certificates.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>ওয়ারিশ সনদ</p>
                            </a>
                        </li>

                        @php
                        $certificateMenus = [
                        ['name' => 'ট্রেড লাইসেন্স', 'route' => 'certificates.trade-license.index', 'icon' =>
                        'fa-store'],
                        ['name' => 'পারিবারিক সনদ', 'route' => 'certificates.family.index', 'icon' => 'fa-people-roof'],
                        ['name' => 'ওয়ারিশ সনদ', 'route' => 'certificates.heir.index', 'icon' => 'fa-users'],
                        ['name' => 'মৃত্যু সনদ', 'route' => 'certificates.death.index', 'icon' =>
                        'fa-file-circle-xmark'],
                        ['name' => 'জাতীয়তা সনদ', 'route' => 'certificates.nationality.index', 'icon' => 'fa-flag'],
                        ['name' => 'নাগরিকত্ব সনদ', 'route' => 'citizenships.index', 'icon' => 'fa-id-card'],
                        ['name' => 'নতুন ভোটার প্রত্যয়ন', 'route' => 'certificates.new-voter.index', 'icon' =>
                        'fa-user-plus'],
                        ['name' => 'পুনঃবিবাহ সনদ', 'route' => 'certificates.remarriage.index', 'icon' => 'fa-ring'],
                        ['name' => 'কৃষি প্রত্যয়ন', 'route' => 'certificates.agriculture.index', 'icon' =>
                        'fa-seedling'],
                        ['name' => 'বার্ষিক আয়ের সনদ', 'route' => 'certificates.annual-income.index', 'icon' =>
                        'fa-money-bill-wave'],
                        ['name' => 'মাসিক আয়ের সনদ', 'route' => 'certificates.monthly-income.index', 'icon' =>
                        'fa-wallet'],
                        ['name' => 'চারিত্রিক সনদ', 'route' => 'certificates.character.index', 'icon' =>
                        'fa-user-check'],
                        ['name' => 'ভোটার এলাকা স্থানান্তর প্রত্যয়ন', 'route' => 'certificates.voter-transfer.index',
                        'icon' => 'fa-right-left'],
                        ['name' => 'জাতীয় পরিচয় তথ্য সংশোধন সনদ', 'route' => 'certificates.nid-correction.index', 'icon'
                        => 'fa-pen-to-square'],
                        ['name' => 'একই ব্যক্তির প্রত্যয়ন', 'route' => 'certificates.same-person.index', 'icon' =>
                        'fa-user-tag'],
                        ['name' => 'অবিবাহিত সনদ', 'route' => 'certificates.unmarried.index', 'icon' => 'fa-user'],
                        ['name' => 'ভূমিহীন সনদ', 'route' => 'certificates.landless.index', 'icon' => 'fa-house'],
                        ['name' => 'বিধবা প্রত্যয়ন', 'route' => 'certificates.widow.index', 'icon' =>
                        'fa-person-dress'],
                        ['name' => 'প্রতিবন্ধী সনদ', 'route' => 'certificates.disability.index', 'icon' =>
                        'fa-wheelchair'],
                        ['name' => 'অভিভাবক সম্মতিপত্র', 'route' => 'certificates.guardian-consent.index', 'icon' =>
                        'fa-user-shield'],
                        ['name' => 'পাসপোর্ট', 'route' => 'certificates.passport.index', 'icon' => 'fa-passport'],
                        ['name' => 'জীবিত থাকার প্রত্যয়ন', 'route' => 'certificates.alive.index', 'icon' =>
                        'fa-heart-pulse'],
                        ['name' => 'স্থায়ী বাসিন্দা সনদ', 'route' => 'certificates.permanent-resident.index', 'icon' =>
                        'fa-house-user'],
                        ['name' => 'অন্যান্য সনদ', 'route' => 'certificates.other.index', 'icon' => 'fa-file-lines'],
                        ['name' => 'দ্বৈত নামের প্রত্যয়ন', 'route' => 'certificates.dual-name.index', 'icon' =>
                        'fa-user-pen'],
                        ];
                        @endphp

                        @foreach ($certificateMenus as $menu)
                        @if (Route::has($menu['route']))
                        <li class="nav-item">
                            <a href="{{ route($menu['route']) }}"
                                class="nav-link {{ request()->routeIs($menu['route']) ? 'active' : '' }}">
                                <i class="nav-icon fas {{ $menu['icon'] }}"></i>
                                <p>{{ $menu['name'] }}</p>
                            </a>
                        </li>
                        @endif
                        @endforeach

                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-8">
                            <h1>@yield('page-title', 'Dashboard')</h1>
                        </div>
                        <div class="col-sm-4">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">@yield('page-title', 'Dashboard')</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible">
                        {{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                    </div>
                    @endif
                    @yield('content')
                </div>
            </section>
        </div>

        <footer class="main-footer text-sm"><strong>Village Birth and Death Register System</strong></footer>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
    @stack('scripts')
</body>

</html>