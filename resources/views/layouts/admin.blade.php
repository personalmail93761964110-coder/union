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

    .nav-sidebar .nav-header {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #aeb5bd;
    }

    .nav-sidebar .nav-treeview {
        padding-left: 8px;
    }

    .nav-sidebar .nav-treeview .nav-link {
        font-size: 13px;
    }

    .nav-sidebar .nav-link p {
        white-space: normal;
    }

    .nav-sidebar .nav-link.active {
        background-color: #007bff;
        color: #fff;
    }

    .nav-sidebar .nav-item>.nav-link>.right {
        top: 50%;
        transform: translateY(-50%);
    }
    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        {{-- Navbar --}}
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle navigation">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-center">

                @auth
                <li class="nav-item mr-3 text-muted">
                    {{ auth()->user()->name }}
                    ({{ ucfirst(auth()->user()->role ?? 'User') }})
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm" type="submit">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            Sign out
                        </button>
                    </form>
                </li>
                @endauth

            </ul>
        </nav>


        {{-- Sidebar --}}
        <aside class="main-sidebar sidebar-dark-primary elevation-4">

            <a href="{{ route('dashboard') }}" class="brand-link text-center">
                <span class="brand-text font-weight-light">
                    {{ config('app.name') }}
                </span>
            </a>

            <div class="sidebar">

                <nav class="mt-2">

                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        {{-- Dashboard --}}
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-gauge-high"></i>
                                <p>Dashboard</p>

                            </a>
                        </li>

                        {{-- Certificate Menu Configuration --}}
                        @php

                        $certificateGroups = [

                        /*
                        |--------------------------------------------------------------------------
                        |নাগরিক ও পরিচয় সংক্রান্ত সনদ
                        |--------------------------------------------------------------------------
                        */

                        'নাগরিক ও পরিচয়' => [
                        'icon' => 'fa-id-card',
                        'menus' => [

                        [
                        'name' => 'নাগরিকত্ব সনদ',
                        'route' => 'citizenships.index',
                        'icon' => 'fa-id-card'
                        ],

                        [
                        'name' => 'নাগরিকত্ব সনদ',
                        'route' => 'certificates.citizenship-english.index',
                        'icon' => 'fa-language'
                        ],

                        [
                        'name' => 'জাতীয়তা সনদ',
                        'route' => 'certificates.nationality.index',
                        'icon' => 'fa-flag'
                        ],

                        [
                        'name' => 'স্থায়ী বাসিন্দা সনদ',
                        'route' => 'certificates.permanent-resident.index',
                        'icon' => 'fa-house-user'
                        ],

                        [
                        'name' => 'অস্থায়ী বাসিন্দা সনদ',
                        'route' => 'certificates.temporary-resident.index',
                        'icon' => 'fa-house'
                        ],

                        [
                        'name' => 'একই নামের প্রত্যয়ন',
                        'route' => 'certificates.same-person.index',
                        'icon' => 'fa-user-tag'
                        ],

                        ]
                        ],


                        /*
                        |--------------------------------------------------------------------------
                        |পারিবারিক ও উত্তরাধিকার সংক্রান্ত সনদ
                        |--------------------------------------------------------------------------
                        */

                        'পারিবারিক' => [
                        'icon' => 'fa-people-roof',
                        'menus' => [

                        [
                        'name' => 'ওয়ারিশান সনদ',
                        'route' => 'warish-certificates.index',
                        'icon' => 'fa-users'
                        ],

                        [
                        'name' => 'উত্তরাধিকারী সনদ',
                        'route' => 'certificates.heir.index',
                        'icon' => 'fa-people-group'
                        ],

                        [
                        'name' => 'পারিবারিক সনদ',
                        'route' => 'certificates.family.index',
                        'icon' => 'fa-house-user'
                        ],

                        [
                        'name' => 'বিবাহিত সনদ',
                        'route' => 'certificates.marriage.index',
                        'icon' => 'fa-ring'
                        ],

                        [
                        'name' => 'অবিবাহিত সনদ',
                        'route' => 'unmarried-certificates.index',
                        'icon' => 'fa-user'
                        ],

                        [
                        'name' => 'পুনঃবিবাহ না হওয়ার সনদ',
                        'route' => 'certificates.no-remarriage.index',
                        'icon' => 'fa-heart'
                        ],

                        [
                        'name' => 'এতিম সনদ',
                        'route' => 'certificates.orphan.index',
                        'icon' => 'fa-child'
                        ],

                        [
                        'name' => 'বিধবা সনদ',
                        'route' => 'certificates.widow.index',
                        'icon' => 'fa-person-dress'
                        ],

                        [
                        'name' => 'দ্বিতীয় বিবাহের অনুমতিপত্র',
                        'route' => 'certificates.second-marriage-permission.index',
                        'icon' => 'fa-file-signature'
                        ],

                        ]
                        ],


                        /*
                        |--------------------------------------------------------------------------
                        |ব্যক্তিগত ও সামাজিক সনদ
                        |--------------------------------------------------------------------------
                        */

                        'ব্যক্তিগত' => [
                        'icon' => 'fa-hand-holding-heart',
                        'menus' => [

                        [
                        'name' => 'চারিত্রিক সনদ',
                        'route' => 'character-certificates.index',
                        'icon' => 'fa-user-check'
                        ],

                        [
                        'name' => 'ভূমিহীন সনদ',
                        'route' => 'certificates.landless.index',
                        'icon' => 'fa-house'
                        ],

                        [
                        'name' => 'বেকারত্ব সনদ',
                        'route' => 'certificates.unemployed.index',
                        'icon' => 'fa-user-clock'
                        ],

                        [
                        'name' => 'আর্থিক অস্বচ্ছলতার সনদ',
                        'route' => 'certificates.financially-insolvent.index',
                        'icon' => 'fa-hand-holding-dollar'
                        ],

                        [
                        'name' => 'বার্ষিক আয়ের প্রত্যয়ন',
                        'route' => 'certificates.annual-income.index',
                        'icon' => 'fa-money-bill-wave'
                        ],

                        [
                        'name' => 'মাসিক আয়ের প্রত্যয়ন',
                        'route' => 'certificates.monthly-income.index',
                        'icon' => 'fa-wallet'
                        ],

                        [
                        'name' => 'প্রতিবন্ধিতা সংক্রান্ত প্রত্যয়ন',
                        'route' => 'certificates.disability.index',
                        'icon' => 'fa-wheelchair'
                        ],

                        [
                        'name' => 'ধর্ম সংক্রান্ত প্রত্যয়ন',
                        'route' => 'certificates.religion.index',
                        'icon' => 'fa-pray'
                        ],

                        [
                        'name' => 'এতিম / অভিভাবকহীন প্রত্যয়ন',
                        'route' => 'certificates.orphan-guardianless.index',
                        'icon' => 'fa-user-shield'
                        ],

                        ]
                        ],


                        /*
                        |--------------------------------------------------------------------------
                        |ব্যবসা ও প্রতিষ্ঠান সংক্রান্ত
                        |--------------------------------------------------------------------------
                        */

                        'ব্যবসা ও প্রতিষ্ঠান' => [
                        'icon' => 'fa-store',
                        'menus' => [

                        [
                        'name' => 'ট্রেড লাইসেন্স',
                        'route' => 'trade-licenses.index',
                        'icon' => 'fa-store'
                        ],

                        [
                        'name' => 'ট্রেড লাইসেন্স নবায়ন',
                        'route' => 'certificates.trade-license-renewal.index',
                        'icon' => 'fa-arrows-rotate'
                        ],

                        [
                        'name' => 'প্রিমিসেস লাইসেন্স',
                        'route' => 'certificates.premises-license.index',
                        'icon' => 'fa-building'
                        ],

                        [
                        'name' => 'ব্যবসা প্রতিষ্ঠানের প্রত্যয়ন',
                        'route' => 'certificates.business-establishment.index',
                        'icon' => 'fa-shop'
                        ],

                        [
                        'name' => 'অনাপত্তি সনদ (NOC)',
                        'route' => 'certificates.noc.index',
                        'icon' => 'fa-file-circle-check'
                        ],

                        ]
                        ],


                        /*
                        |--------------------------------------------------------------------------
                        |ভোটার ও অন্যান্য প্রত্যয়ন
                        |--------------------------------------------------------------------------
                        */

                        'ভোটার ও অন্যান্য' => [
                        'icon' => 'fa-file-lines',
                        'menus' => [

                        [
                        'name' => 'নতুন ভোটার হওয়ার প্রত্যয়ন',
                        'route' => 'certificates.new-voter.index',
                        'icon' => 'fa-user-plus'
                        ],

                        [
                        'name' => 'ভোটার স্থানান্তরের প্রত্যয়ন',
                        'route' => 'certificates.voter-transfer.index',
                        'icon' => 'fa-right-left'
                        ],

                        [
                        'name' => 'জন্ম সংক্রান্ত প্রত্যয়ন',
                        'route' => 'births.index',
                        'icon' => 'fa-baby'
                        ],

                        [
                        'name' => 'মৃত্যু সংক্রান্ত প্রত্যয়ন',
                        'route' => 'deaths.index',
                        'icon' => 'fa-book-dead'
                        ],

                        [
                        'name' => 'জীবিত থাকার প্রত্যয়ন',
                        'route' => 'certificates.alive.index',
                        'icon' => 'fa-heart-pulse'
                        ],

                        [
                        'name' => 'পাসপোর্ট সংক্রান্ত প্রত্যয়ন',
                        'route' => 'certificates.passport.index',
                        'icon' => 'fa-passport'
                        ],

                        [
                        'name' => 'কৃষি সংক্রান্ত প্রত্যয়ন',
                        'route' => 'certificates.agriculture.index',
                        'icon' => 'fa-seedling'
                        ],

                        [
                        'name' => 'অভিভাবকের সম্মতিপত্র',
                        'route' => 'certificates.guardian-consent.index',
                        'icon' => 'fa-user-shield'
                        ],

                        [
                        'name' => 'ক্ষমতা অর্পণের প্রত্যয়নপত্র',
                        'route' => 'certificates.power-of-attorney.index',
                        'icon' => 'fa-file-signature'
                        ],

                        [
                        'name' => 'বিবিধ প্রত্যয়নপত্র',
                        'route' => 'certificates.other.index',
                        'icon' => 'fa-file-lines'
                        ],

                        ]
                        ],

                        ];

                        @endphp


                        {{-- Certificate Groups --}}
                        <!-- <li class="nav-header">CERTIFICATE SERVICES</li> -->

                        @foreach($certificateGroups as $groupName => $group)

                        @php

                        $availableMenus = collect($group['menus'])
                        ->filter(function ($menu) {
                        return \Illuminate\Support\Facades\Route::has($menu['route']);
                        })
                        ->values();

                        $groupActive = $availableMenus->contains(function ($menu) {
                        return request()->routeIs($menu['route']);
                        });

                        @endphp

                        @if($availableMenus->isNotEmpty())

                        <li class="nav-item {{ $groupActive ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link {{ $groupActive ? 'active' : '' }}">

                                <i class="nav-icon fas {{ $group['icon'] }}"></i>

                                <p>
                                    {{ $groupName }}
                                    <i class="right fas fa-angle-left"></i>
                                </p>

                            </a>

                            <ul class="nav nav-treeview">

                                @foreach($availableMenus as $menu)

                                <li class="nav-item">

                                    <a href="{{ route($menu['route']) }}"
                                        class="nav-link {{ request()->routeIs($menu['route']) ? 'active' : '' }}">

                                        <i class="nav-icon fas {{ $menu['icon'] }}"></i>

                                        <p>{{ $menu['name'] }}</p>

                                    </a>

                                </li>

                                @endforeach

                            </ul>

                        </li>

                        @endif

                        @endforeach

                    </ul>

                </nav>

            </div>

        </aside>


        {{-- Main Content --}}
        <div class="content-wrapper">

            <section class="content-header">

                <div class="container-fluid">

                    <div class="row mb-2">

                        <div class="col-sm-8">
                            <h1>@yield('page-title', 'Dashboard')</h1>
                        </div>

                        <div class="col-sm-4">

                            <ol class="breadcrumb float-sm-right">

                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}">Home</a>
                                </li>

                                <li class="breadcrumb-item active">
                                    @yield('page-title', 'Dashboard')
                                </li>

                            </ol>

                        </div>

                    </div>

                </div>

            </section>


            <section class="content">

                <div class="container-fluid">

                    @if(session('status'))

                    <div class="alert alert-success alert-dismissible">

                        {{ session('status') }}

                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>

                    </div>

                    @endif

                    @yield('content')

                </div>

            </section>

        </div>


        {{-- Footer --}}
        <!-- <footer class="main-footer text-sm">

            <strong>
                Village Birth and Death Register System
            </strong>

        </footer> -->

    </div>


    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>

    @stack('scripts')

</body>

</html>