<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ডিজিটাল ইউনিয়ন পরিষদ | নাগরিক সেবা পোর্টাল</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
    :root {
        --green: #087443;
        --dark-green: #075b37;
        --light-green: #eaf6ef;
        --red: #e63946;
        --gold: #e8b84a;
        --text: #263238;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Hind Siliguri', sans-serif;
        color: var(--text);
        background: #f5f8f6;
    }

    a {
        text-decoration: none !important;
    }

    .top-strip {
        background: #075b37;
        color: #fff;
        padding: 7px 0;
        font-size: 13px;
    }

    .main-header {
        background: #fff;
        border-bottom: 3px solid var(--green);
        padding: 14px 0;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .brand-logo {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        object-fit: contain;
        border: 2px solid #e2eee6;
        padding: 4px;
    }

    .brand h4 {
        font-weight: 700;
        color: var(--dark-green);
        margin: 0;
        font-size: 23px;
    }

    .brand small {
        color: #64748b;
        font-size: 13px;
    }

    .admin-btn {
        background: var(--green);
        color: white !important;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 600;
    }

    .admin-btn:hover {
        background: var(--dark-green);
    }

    .nav-area {
        background: var(--dark-green);
    }

    .nav-area a {
        display: inline-block;
        color: #fff;
        padding: 12px 16px;
        font-weight: 500;
    }

    .nav-area a:hover {
        background: #0b784b;
    }

    .hero {
        background: linear-gradient(110deg, rgba(4, 75, 43, .96), rgba(8, 116, 67, .87)),
        url('{{ asset("assets/images/union-banner.jpg") }}') center/cover;
        color: #fff;
        padding: 65px 0;
    }

    .hero h1 {
        font-size: 38px;
        font-weight: 700;
        line-height: 1.5;
    }

    .hero p {
        font-size: 17px;
        color: #e7f5ec;
        max-width: 700px;
    }

    .hero-btn {
        display: inline-block;
        background: var(--gold);
        color: #253323 !important;
        padding: 12px 25px;
        border-radius: 5px;
        font-weight: 700;
        margin-top: 12px;
    }

    .hero-btn:hover {
        background: #f5ca64;
    }

    .section {
        padding: 45px 0;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .section-heading h2 {
        color: var(--dark-green);
        font-weight: 700;
    }

    .section-heading p {
        color: #64748b;
        margin: 0;
    }

    .service-search {
        max-width: 600px;
        margin: 0 auto 30px;
        position: relative;
    }

    .service-search input {
        height: 50px;
        border-radius: 7px;
        padding-left: 45px;
        border: 1px solid #d6e3da;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
    }

    .service-search i {
        position: absolute;
        top: 17px;
        left: 16px;
        color: var(--green);
    }

    .category-title {
        color: var(--dark-green);
        font-size: 19px;
        font-weight: 700;
        border-left: 4px solid var(--green);
        padding-left: 12px;
        margin: 30px 0 17px;
    }

    .service-card {
        background: #fff;
        border: 1px solid #e5eee8;
        border-radius: 8px;
        padding: 19px 14px;
        min-height: 125px;
        height: 100%;
        text-align: center;
        transition: .2s;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .025);
    }

    .service-card:hover {
        transform: translateY(-4px);
        border-color: #9ac9aa;
        box-shadow: 0 7px 20px rgba(0, 0, 0, .08);
    }

    .service-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        background: var(--light-green);
        color: var(--green);
        border-radius: 50%;
        font-size: 18px;
    }

    .service-card h6 {
        font-size: 15px;
        font-weight: 600;
        color: #263b30;
        margin-bottom: 5px;
    }

    .service-status {
        font-size: 11px;
        color: #087443;
    }

    .service-status.pending {
        color: #a16b13;
    }

    .info-card {
        background: #fff;
        border-radius: 8px;
        border: 1px solid #e6eee8;
        padding: 25px;
        height: 100%;
    }

    .info-card i {
        font-size: 27px;
        color: var(--green);
        margin-bottom: 14px;
    }

    .info-card h5 {
        font-weight: 700;
        color: var(--dark-green);
    }

    .notice-section {
        background: #eaf4ed;
    }

    .notice-box {
        background: white;
        border-left: 4px solid var(--green);
        padding: 17px;
        border-radius: 5px;
    }

    .footer {
        background: #073e29;
        color: #dcebe1;
        padding: 35px 0 15px;
    }

    .footer h5 {
        color: #fff;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .footer a {
        color: #dcebe1;
    }

    .footer a:hover {
        color: #fff;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, .15);
        margin-top: 25px;
        padding-top: 15px;
        font-size: 13px;
    }

    .no-result {
        display: none;
        text-align: center;
        color: #64748b;
        padding: 20px;
    }

    @media(max-width: 767px) {
        .hero {
            padding: 42px 0;
        }

        .hero h1 {
            font-size: 27px;
        }

        .brand h4 {
            font-size: 18px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
        }

        .nav-area a {
            padding: 10px 9px;
            font-size: 13px;
        }

        .admin-btn {
            padding: 8px 12px;
            font-size: 13px;
        }
    }
    </style>
</head>

<body>

    <!-- Top information -->
    <div class="top-strip">
        <div class="container d-flex justify-content-between flex-wrap">
            <span>
                <i class="fas fa-landmark mr-1"></i>
                গণপ্রজাতন্ত্রী বাংলাদেশ সরকার
            </span>
            <span>
                <i class="fas fa-globe mr-1"></i>
                ডিজিটাল নাগরিক সেবা পোর্টাল
            </span>
        </div>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="container d-flex justify-content-between align-items-center flex-wrap">

            <div class="brand">
                <img src="{{ asset('assets/images/logo.png') }}" class="brand-logo" alt="ইউনিয়ন পরিষদের লোগো"
                    onerror="this.style.display='none'">

                <div>
                    <h4>ডিজিটাল ইউনিয়ন পরিষদ</h4>
                    <small>নাগরিক সেবা ও সনদ ব্যবস্থাপনা পোর্টাল</small>
                </div>
            </div>

            <a href="{{ url('/login') }}" class="admin-btn mt-2 mt-md-0">
                <i class="fas fa-user-lock mr-1"></i>
                প্রশাসনিক লগইন
            </a>

        </div>
    </header>

    <!-- Navigation -->
    <nav class="nav-area">
        <div class="container">
            <a href="#home"><i class="fas fa-home mr-1"></i> হোম</a>
            <a href="#services"><i class="fas fa-th-large mr-1"></i> সকল সেবা</a>
            <a href="#about"><i class="fas fa-info-circle mr-1"></i> আমাদের সম্পর্কে</a>
            <a href="#notice"><i class="fas fa-bullhorn mr-1"></i> নোটিশ</a>
            <a href="#contact"><i class="fas fa-phone mr-1"></i> যোগাযোগ</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="container">
            <h1>
                ডিজিটাল ইউনিয়ন পরিষদে<br>
                আপনাকে স্বাগতম
            </h1>

            <p>
                নাগরিক সনদ, পারিবারিক সনদ, সামাজিক সেবা, ব্যবসায়িক লাইসেন্স
                এবং অন্যান্য প্রয়োজনীয় সেবা সম্পর্কে তথ্য ও সহায়তা এক জায়গায়।
            </p>

            <a href="#services" class="hero-btn">
                সকল সেবা দেখুন
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    <!-- Services -->
    <section class="section" id="services">
        <div class="container">

            <div class="section-heading">
                <h2>নাগরিক সেবা সমূহ</h2>
                <p>আপনার প্রয়োজনীয় সেবাটি খুঁজে নিন</p>
            </div>

            <div class="service-search">
                <i class="fas fa-search"></i>
                <input type="text" id="serviceSearch" class="form-control" placeholder="সেবার নাম লিখে খুঁজুন...">
            </div>

            @php
            $serviceGroups = [
            [
            'title' => 'নাগরিক ও পরিচয় সংক্রান্ত সেবা',
            'icon' => 'fa-id-card',
            'services' => [
            ['নাগরিকত্ব সনদ (বাংলা)', 'citizenships.index', 'fa-id-card'],
            ['নাগরিকত্ব সনদ (ইংরেজি)', null, 'fa-language'],
            ['জাতীয়তা সনদ', null, 'fa-flag'],
            ['স্থায়ী বাসিন্দা সনদ', null, 'fa-house-user'],
            ['অস্থায়ী বাসিন্দা সনদ', null, 'fa-house'],
            ['একই ব্যক্তি / একই নাম সনদ', null, 'fa-user-check'],
            ],
            ],
            [
            'title' => 'পারিবারিক ও উত্তরাধিকার সংক্রান্ত সেবা',
            'icon' => 'fa-people-roof',
            'services' => [
            ['ওয়ারিশ সনদ', 'warish-certificates.index', 'fa-people-group'],
            ['উত্তরাধিকারী সনদ', null, 'fa-users'],
            ['পারিবারিক সনদ', null, 'fa-house-user'],
            ['বিবাহিত সনদ', null, 'fa-ring'],
            ['অবিবাহিত সনদ', 'unmarried-certificates.index', 'fa-user'],
            ['পুনঃবিবাহ না করার সনদ', null, 'fa-heart'],
            ['এতিম সনদ', null, 'fa-child'],
            ['বিধবা সনদ', null, 'fa-person-dress'],
            ['দ্বিতীয় বিবাহের অনুমতিপত্র', null, 'fa-file-signature'],
            ],
            ],
            [
            'title' => 'ব্যক্তিগত ও সামাজিক সেবা',
            'icon' => 'fa-hand-holding-heart',
            'services' => [
            ['চারিত্রিক সনদ', 'character-certificates.index', 'fa-user-shield'],
            ['ভূমিহীন সনদ', null, 'fa-mountain-sun'],
            ['বেকারত্ব সনদ', null, 'fa-user-clock'],
            ['আর্থিক অস্বচ্ছলতার সনদ', null, 'fa-hand-holding-dollar'],
            ['বার্ষিক আয়ের সনদ', null, 'fa-calendar'],
            ['মাসিক আয়ের সনদ', null, 'fa-money-bill-wave'],
            ['প্রতিবন্ধী সনদ', null, 'fa-wheelchair'],
            ['ধর্মীয় সনদ', null, 'fa-book-open'],
            ['এতিম / অভিভাবকহীন সনদ', null, 'fa-children'],
            ],
            ],
            [
            'title' => 'ব্যবসা ও প্রতিষ্ঠান সংক্রান্ত সেবা',
            'icon' => 'fa-store',
            'services' => [
            ['ট্রেড লাইসেন্স', 'trade-licenses.index', 'fa-store'],
            ['ট্রেড লাইসেন্স নবায়ন', null, 'fa-arrows-rotate'],
            ['প্রতিষ্ঠান / প্রাঙ্গণ লাইসেন্স', null, 'fa-building'],
            ['ব্যবসা প্রতিষ্ঠানের সনদ', null, 'fa-shop'],
            ['অনাপত্তি সনদ (NOC)', null, 'fa-file-circle-check'],
            ],
            ],
            [
            'title' => 'ভোটার ও অন্যান্য সেবা',
            'icon' => 'fa-file-lines',
            'services' => [
            ['নতুন ভোটার সংক্রান্ত সেবা', null, 'fa-user-plus'],
            ['ভোটার স্থানান্তর', null, 'fa-right-left'],
            ['জন্ম নিবন্ধন', 'births.index', 'fa-baby'],
            ['মৃত্যু নিবন্ধন', 'deaths.index', 'fa-book-dead'],
            ['জীবিত সনদ', null, 'fa-heart-pulse'],
            ['পাসপোর্ট সংক্রান্ত সনদ', null, 'fa-passport'],
            ['কৃষি সংক্রান্ত সনদ', null, 'fa-wheat-awn'],
            ['অভিভাবকের সম্মতিপত্র', null, 'fa-user-check'],
            ['পাওয়ার অব অ্যাটর্নি', null, 'fa-file-signature'],
            ['অন্যান্য সনদ', null, 'fa-file-circle-plus'],
            ],
            ],
            ];
            @endphp

            @foreach($serviceGroups as $group)
            <h4 class="category-title">
                <i class="fas {{ $group['icon'] }} mr-2"></i>
                {{ $group['title'] }}
            </h4>

            <div class="row service-group">
                @foreach($group['services'] as $service)
                @php
                $serviceName = $service[0];
                $serviceRoute = $service[1];
                $serviceIcon = $service[2];

                $available = $serviceRoute && \Illuminate\Support\Facades\Route::has($serviceRoute);
                @endphp

                <div class="col-lg-3 col-md-4 col-6 mb-3 service-item">
                    <a href="{{ $available ? route($serviceRoute) : 'javascript:void(0)' }}"
                        class="service-card d-block">

                        <div class="service-icon">
                            <i class="fas {{ $serviceIcon }}"></i>
                        </div>

                        <h6>{{ $serviceName }}</h6>

                        @if($available)
                        <span class="service-status">
                            <i class="fas fa-check-circle mr-1"></i>
                            সেবা দেখুন
                        </span>
                        @else
                        <span class="service-status pending">
                            <i class="fas fa-clock mr-1"></i>
                            সেবা চালু করা হচ্ছে
                        </span>
                        @endif

                    </a>
                </div>
                @endforeach
            </div>
            @endforeach

            <div class="no-result" id="noResult">
                <i class="fas fa-search fa-2x mb-2"></i>
                <p>আপনার অনুসন্ধানের সঙ্গে মিলে এমন কোনো সেবা পাওয়া যায়নি।</p>
            </div>

        </div>
    </section>

    <!-- About -->
    <section class="section notice-section" id="about">
        <div class="container">

            <div class="section-heading">
                <h2>আমাদের সম্পর্কে</h2>
                <p>স্বচ্ছ, সহজ ও জনবান্ধব নাগরিক সেবা</p>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <div class="info-card text-center">
                        <i class="fas fa-laptop"></i>
                        <h5>ডিজিটাল সেবা</h5>
                        <p class="text-muted mb-0">
                            নাগরিক সেবা ও সনদ ব্যবস্থাপনা সহজ করার উদ্যোগ।
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="info-card text-center">
                        <i class="fas fa-shield-halved"></i>
                        <h5>নিরাপদ তথ্য ব্যবস্থাপনা</h5>
                        <p class="text-muted mb-0">
                            দায়িত্বপ্রাপ্ত প্রশাসনিক ব্যবস্থাপনার মাধ্যমে তথ্য সংরক্ষণ।
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="info-card text-center">
                        <i class="fas fa-handshake"></i>
                        <h5>জনবান্ধব সেবা</h5>
                        <p class="text-muted mb-0">
                            নাগরিকদের প্রয়োজনীয় সেবা সম্পর্কে তথ্য ও সহায়তা।
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Notice -->
    <section class="section" id="notice">
        <div class="container">

            <div class="section-heading">
                <h2>নোটিশ বোর্ড</h2>
                <p>গুরুত্বপূর্ণ তথ্য ও নাগরিক নির্দেশনা</p>
            </div>

            <div class="notice-box">
                <i class="fas fa-bullhorn text-success mr-2"></i>
                সনদ গ্রহণের জন্য প্রয়োজনীয় কাগজপত্র ও তথ্য সঠিকভাবে প্রদান করুন।
            </div>

            <div class="notice-box mt-3">
                <i class="fas fa-info-circle text-success mr-2"></i>
                সনদ সংক্রান্ত প্রয়োজনে সংশ্লিষ্ট ইউনিয়ন পরিষদ কার্যালয়ে যোগাযোগ করুন।
            </div>

        </div>
    </section>

    <!-- Contact -->
    <section class="section notice-section" id="contact">
        <div class="container">

            <div class="section-heading">
                <h2>যোগাযোগ</h2>
                <p>নাগরিক সেবা সংক্রান্ত তথ্যের জন্য যোগাযোগ করুন</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="info-card">

                        <h5>
                            <i class="fas fa-landmark mr-2"></i>
                            ইউনিয়ন পরিষদ কার্যালয়
                        </h5>

                        <p class="text-muted mb-2">
                            আপনার ইউনিয়ন পরিষদের ঠিকানা এখানে যুক্ত করুন।
                        </p>

                        <p class="mb-2">
                            <i class="fas fa-location-dot text-success mr-2"></i>
                            গ্রাম: [গ্রামের নাম], ডাকঘর: [ডাকঘর]
                        </p>

                        <p class="mb-2">
                            <i class="fas fa-phone text-success mr-2"></i>
                            ফোন: [যোগাযোগের নম্বর]
                        </p>

                        <p class="mb-0">
                            <i class="fas fa-envelope text-success mr-2"></i>
                            ইমেইল: [ইমেইল ঠিকানা]
                        </p>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <h5>ডিজিটাল ইউনিয়ন পরিষদ</h5>
                    <p>
                        নাগরিক সেবা ও সনদ ব্যবস্থাপনার একটি ডিজিটাল প্ল্যাটফর্ম।
                        নাগরিক সেবাকে সহজ ও সুশৃঙ্খল করাই আমাদের লক্ষ্য।
                    </p>
                </div>

                <div class="col-md-3 mb-3">
                    <h5>গুরুত্বপূর্ণ লিংক</h5>
                    <p><a href="#home">হোম</a></p>
                    <p><a href="#services">সকল সেবা</a></p>
                    <p><a href="#notice">নোটিশ</a></p>
                </div>

                <div class="col-md-3 mb-3">
                    <h5>প্রশাসনিক</h5>
                    <p>
                        <a href="{{ url('/login') }}">
                            <i class="fas fa-lock mr-1"></i>
                            Admin Login
                        </a>
                    </p>
                </div>

            </div>

            <div class="footer-bottom text-center">
                &copy; {{ date('Y') }} ডিজিটাল ইউনিয়ন পরিষদ।
                সর্বস্বত্ব সংরক্ষিত।
            </div>

        </div>
    </footer>

    <script>
    document.getElementById('serviceSearch').addEventListener('input', function() {
        const search = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('.service-item');
        let visibleCount = 0;

        items.forEach(function(item) {
            const name = item.innerText.toLowerCase();
            const matched = name.includes(search);

            item.style.display = matched ? '' : 'none';

            if (matched) {
                visibleCount++;
            }
        });

        document.querySelectorAll('.service-group').forEach(function(group) {
            const visibleItems = group.querySelectorAll(
                '.service-item:not([style*="display: none"])'
            );

            group.previousElementSibling.style.display =
                visibleItems.length ? '' : 'none';

            group.style.display = visibleItems.length ? '' : 'none';
        });

        document.getElementById('noResult').style.display =
            visibleCount === 0 ? 'block' : 'none';
    });
    </script>

</body>

</html>