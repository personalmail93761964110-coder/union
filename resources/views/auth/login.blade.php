<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>প্রশাসনিক লগইন | ডিজিটাল ইউনিয়ন পরিষদ</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Hind Siliguri', sans-serif;
        background: #edf4ef;
        color: #26382d;
    }

    .topbar {
        background: #075b37;
        color: #fff;
        padding: 9px 0;
        font-size: 13px;
    }

    .header {
        background: #fff;
        padding: 17px 0;
        border-bottom: 3px solid #087443;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .brand img {
        width: 58px;
        height: 58px;
        object-fit: contain;
    }

    .brand h4 {
        color: #075b37;
        font-weight: 700;
        margin: 0;
    }

    .brand small {
        color: #64748b;
    }

    .home-link {
        color: #087443;
        font-weight: 600;
    }

    .main-area {
        min-height: calc(100vh - 170px);
        padding: 45px 0;
    }

    .intro-panel {
        background: linear-gradient(140deg, #075b37, #0a8750);
        color: #fff;
        border-radius: 12px;
        padding: 35px;
        height: 100%;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    }

    .intro-panel h2 {
        font-weight: 700;
        line-height: 1.5;
    }

    .intro-panel p {
        color: #e2f3e8;
        line-height: 1.9;
    }

    .service-list {
        margin-top: 25px;
    }

    .service-list div {
        margin-bottom: 12px;
        font-size: 14px;
    }

    .service-list i {
        color: #f3d16b;
        margin-right: 8px;
    }

    .login-card {
        background: #fff;
        border: 0;
        border-radius: 12px;
        padding: 27px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .07);
    }

    .login-icon {
        width: 65px;
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #eaf6ef;
        color: #087443;
        font-size: 27px;
    }

    .login-title {
        text-align: center;
        color: #075b37;
        font-weight: 700;
    }

    .login-subtitle {
        text-align: center;
        color: #7b8790;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .form-control {
        height: 46px;
        border-radius: 5px;
    }

    .input-group-text {
        background: #f0f7f2;
        color: #087443;
        border-radius: 5px;
    }

    .btn-login {
        background: #087443;
        color: #fff;
        border: 0;
        height: 46px;
        font-weight: 600;
        border-radius: 5px;
    }

    .btn-login:hover {
        background: #075b37;
        color: #fff;
    }

    .security-note {
        background: #f0f7f2;
        padding: 12px;
        border-radius: 5px;
        color: #42624d;
        font-size: 12px;
        margin-top: 20px;
    }

    .footer {
        background: #073e29;
        color: #dcebe1;
        text-align: center;
        padding: 16px;
        font-size: 13px;
    }

    @media(max-width: 767px) {
        .main-area {
            padding: 25px 12px;
        }

        .intro-panel {
            padding: 25px;
            margin-bottom: 20px;
        }

        .brand h4 {
            font-size: 17px;
        }
    }
    </style>
</head>

<body>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container d-flex justify-content-between">
            <span>
                <i class="fas fa-landmark mr-1"></i>
                গণপ্রজাতন্ত্রী বাংলাদেশ সরকার
            </span>

            <span>ডিজিটাল নাগরিক সেবা পোর্টাল</span>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container d-flex justify-content-between align-items-center">

            <div class="brand">
                <img src="{{ asset('assets/images/logo.png') }}" alt="ইউনিয়ন পরিষদ লোগো"
                    onerror="this.style.display='none'">

                <div>
                    <h4>ডিজিটাল ইউনিয়ন পরিষদ</h4>
                    <small>নাগরিক সেবা ও সনদ ব্যবস্থাপনা</small>
                </div>
            </div>

            <a href="{{ route('home') }}" class="home-link">
                <i class="fas fa-home mr-1"></i>
                মূল পৃষ্ঠা
            </a>

        </div>
    </header>

    <!-- Main -->
    <main class="main-area">
        <div class="container">
            <div class="row align-items-stretch">

                <!-- Left Panel -->
                <div class="col-lg-7 mb-4 mb-lg-0">

                    <div class="intro-panel">

                        <h2>
                            নাগরিক সেবায়<br>
                            প্রযুক্তির আধুনিক সংযোজন
                        </h2>

                        <p class="mt-3">
                            ইউনিয়ন পরিষদের নাগরিক সেবা, সনদ নিবন্ধন,
                            তথ্য ব্যবস্থাপনা এবং প্রশাসনিক কার্যক্রম
                            পরিচালনার জন্য একটি সমন্বিত ডিজিটাল প্ল্যাটফর্ম।
                        </p>

                        <h5 class="font-weight-bold mt-4">
                            আমাদের সেবাসমূহ
                        </h5>

                        <div class="service-list row">

                            <div class="col-md-6">
                                <div><i class="fas fa-check-circle"></i> নাগরিক ও পরিচয় সনদ</div>
                                <div><i class="fas fa-check-circle"></i> পারিবারিক ও ওয়ারিশ সনদ</div>
                                <div><i class="fas fa-check-circle"></i> চারিত্রিক সনদ</div>
                                <div><i class="fas fa-check-circle"></i> অবিবাহিত সনদ</div>
                                <div><i class="fas fa-check-circle"></i> বিধবা ও এতিম সনদ</div>
                            </div>

                            <div class="col-md-6">
                                <div><i class="fas fa-check-circle"></i> জন্ম নিবন্ধন</div>
                                <div><i class="fas fa-check-circle"></i> মৃত্যু নিবন্ধন</div>
                                <div><i class="fas fa-check-circle"></i> ট্রেড লাইসেন্স</div>
                                <div><i class="fas fa-check-circle"></i> আয় ও সামাজিক সনদ</div>
                                <div><i class="fas fa-check-circle"></i> অন্যান্য নাগরিক সেবা</div>
                            </div>

                        </div>

                        <div class="mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.2)">

                            <i class="fas fa-shield-halved mr-2"></i>
                            নিরাপদ প্রশাসনিক প্রবেশাধিকার

                        </div>

                    </div>

                </div>

                <!-- Right Login Panel -->
                <div class="col-lg-5">

                    <div class="login-card">

                        <div class="login-icon">
                            <i class="fas fa-user-lock"></i>
                        </div>

                        <h4 class="login-title">প্রশাসনিক লগইন</h4>

                        <p class="login-subtitle">
                            Admin Panel-এ প্রবেশ করতে লগইন করুন
                        </p>

                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            লগইন তথ্য সঠিকভাবে প্রদান করুন।
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login.store') }}">
                            @csrf

                            <div class="form-group">
                                <label for="email">ইমেইল ঠিকানা</label>

                                <div class="input-group">
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="আপনার ইমেইল লিখুন" required autofocus autocomplete="username">

                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                    </div>
                                </div>

                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">পাসওয়ার্ড</label>

                                <div class="input-group">
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="আপনার পাসওয়ার্ড লিখুন" required autocomplete="current-password">

                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                    </div>
                                </div>

                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <div class="icheck-primary">
                                    <input type="checkbox" name="remember" id="remember" value="1">

                                    <label for="remember" class="mb-0">
                                        মনে রাখুন
                                    </label>
                                </div>

                            </div>

                            <button type="submit" class="btn btn-login btn-block">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                নিরাপদে লগইন করুন
                            </button>

                        </form>

                        <div class="security-note">
                            <i class="fas fa-info-circle mr-1"></i>
                            এই অংশটি শুধুমাত্র অনুমোদিত প্রশাসনিক ব্যবহারকারীদের জন্য।
                            আপনার লগইন তথ্য গোপন রাখুন।
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} ডিজিটাল ইউনিয়ন পরিষদ।
        সর্বস্বত্ব সংরক্ষিত।
        <br>
        নাগরিক সেবায় ডিজিটাল প্রযুক্তি
    </footer>

</body>

</html>