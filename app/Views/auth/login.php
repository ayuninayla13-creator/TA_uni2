<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Masuk') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #123b70;
            --blue: #1764c5;
            --bright-blue: #2678ed;
            --sky: #eaf3ff;
            --ink: #17345a;
            --muted: #718096;
            --line: #cbdcf1;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: 'Inter', sans-serif;
            color: var(--ink);
        }

        body {
            min-height: 100vh;
            padding: 12px;
            background: linear-gradient(135deg, #edf5ff, #f8fbff);
        }

        /* =========================================
        LAYOUT UTAMA
        ========================================= */

        .auth-shell {
            width: 100%;
            max-width: 1600px;
            min-height: calc(100vh - 24px);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 55% 45%;
            background: var(--white);
            border: 1px solid rgba(210, 225, 243, .8);
            border-radius: 27px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(27, 75, 130, .10);
        }

        /* =========================================
        PANEL KIRI
        ========================================= */

        .visual-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 28px 42px 22px;
            color: var(--white);

            background:
                radial-gradient(
                    circle at 85% 80%,
                    rgba(64, 160, 255, .45),
                    transparent 38%
                ),
                linear-gradient(
                    120deg,
                    #103c7b 0%,
                    #0754ac 58%,
                    #1678c5 100%
                );
        }

        .visual-panel::before,
        .visual-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            pointer-events: none;
        }

        .visual-panel::before {
            width: 570px;
            height: 570px;
            right: -260px;
            top: 12%;
        }

        .visual-panel::after {
            width: 420px;
            height: 420px;
            right: -185px;
            top: 24%;
        }

        /* Dekorasi titik */

        .dot-decoration {
            position: absolute;
            top: 65px;
            right: 45px;
            width: 85px;
            height: 75px;
            background-image: radial-gradient(
                circle,
                rgba(137, 211, 255, .85) 3px,
                transparent 3.5px
            );
            background-size: 22px 22px;
            z-index: 1;
        }

        /* =========================================
        IDENTITAS DAN LOGO
        ========================================= */

        .brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .brand-mark {
            width: 150px;
            height: 150px;
            min-width: 150px;
            min-height: 150px;
            flex: 0 0 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 50%;
            background: transparent;
        }

        .brand-mark img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transform: scale(1.08) translateY(3px);
        }

        .brand-divider {
            width: 2px;
            height: 105px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .9);
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-name {
            font-size: 25px;
            line-height: 1.18;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-sub {
            margin-top: 6px;
            font-size: 12px;
            letter-spacing: 1.5px;
            opacity: .9;
        }

        /* =========================================
        KONTEN PANEL KIRI
        ========================================= */

        .visual-copy {
            position: relative;
            z-index: 2;
            max-width: 610px;
            margin: 15px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            padding: 8px 15px;
            border-radius: 30px;
            background: #42a9ec;
            color: white;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .visual-copy h1 {
            max-width: 610px;
            margin: 15px 0;
            font-size: clamp(29px, 2.6vw, 37px);
            line-height: 1.15;
            letter-spacing: -1px;
            font-weight: 800;
            font-style: italic;
        }

        .headline-underline {
            display: block;
            width: 120px;
            height: 5px;
            margin: 8px 0 0 30%;
            border-radius: 100%;
            background: #ffbd27;
            transform: rotate(-5deg);
        }

        .visual-copy p {
            max-width: 540px;
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: rgba(255, 255, 255, .9);
        }

        /* =========================================
        FITUR PANEL KIRI
        ========================================= */

        .feature-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 22px;
        }

        .feature {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 11px;
            line-height: 1.45;
            color: rgba(255, 255, 255, .96);
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(255, 255, 255, .24);
        }

        .feature-icon svg {
            width: 22px;
            height: 22px;
            stroke: white;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .visual-footer {
            position: relative;
            z-index: 2;
            font-size: 11px;
            color: rgba(255, 255, 255, .95);
        }

        /* =========================================
        PANEL KANAN
        ========================================= */

        .form-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 25px 48px;

            background:
                radial-gradient(
                    circle at 100% 0%,
                    #eaf4ff 0,
                    #eaf4ff 13%,
                    transparent 13.2%
                ),
                radial-gradient(
                    circle at 100% 100%,
                    #eaf4ff 0,
                    #eaf4ff 12%,
                    transparent 12.2%
                ),
                #fff;
        }

        .form-wrap {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 490px;
        }

        .mobile-brand {
            display: none;
        }

        /* =========================================
        JUDUL LOGIN
        ========================================= */

        .form-heading .tag {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 14px;
            border-radius: 30px;
            background: #e8f2ff;
            color: #1764c5;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .03em;
        }

        .form-heading .tag svg {
            width: 17px;
            height: 17px;
            fill: #1764c5;
            stroke: #1764c5;
            stroke-width: 1.8;
        }

        .form-heading h2 {
            margin: 15px 0 8px;
            color: #123b70;
            font-size: 34px;
            line-height: 1.15;
            letter-spacing: -1.2px;
            font-weight: 800;
        }

        .form-heading p {
            margin: 0 0 20px;
            color: #65748b;
            font-size: 14px;
            line-height: 1.55;
        }

        /* =========================================
        INPUT FORM
        ========================================= */

        .field {
            margin-bottom: 13px;
        }

        .field label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 7px;
            color: #173b6a;
            font-size: 12px;
            font-weight: 700;
        }

        .field-label-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke: #174e91;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            width: 19px;
            height: 19px;
            transform: translateY(-50%);
            pointer-events: none;
            stroke: #91a7c3;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .field input,
        .field select {
            width: 100%;
            height: 50px;
            padding: 0 45px 0 48px;
            border: 1.5px solid #cbdcf1;
            border-radius: 11px;
            outline: none;
            background: #f8fbff;
            color: #243954;
            font-family: inherit;
            font-size: 13px;
            transition: .2s;
        }

        .field input::placeholder {
            color: #9aa9bd;
        }

        .field input:focus,
        .field select:focus {
            border-color: #4384ee;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .09);
        }

        /* =========================================
        PASSWORD
        ========================================= */

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 13px;
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: none;
            background: transparent;
            color: #647b9b;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .toggle-password svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .toggle-password:hover {
            color: #1764c5;
        }

        /* =========================================
        OPSI LOGIN
        ========================================= */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 3px 0 17px;
            color: #65748b;
            font-size: 11px;
        }

        .checkline {
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.5;
            cursor: pointer;
        }

        .checkline input {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: var(--blue);
            cursor: pointer;
        }

        .text-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .text-link:hover {
            text-decoration: underline;
        }

        /* =========================================
        TOMBOL MASUK
        ========================================= */

        .primary-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(100deg, #1769e8, #3290f5);
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .01em;
            cursor: pointer;
            box-shadow: 0 9px 20px rgba(37, 99, 235, .2);
            transition: transform .2s, box-shadow .2s;
        }

        .primary-btn svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .primary-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, .27);
        }

        /* =========================================
        DAFTAR DAN FOOTER
        ========================================= */

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 19px 0 15px;
            color: #66758d;
            font-size: 11px;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e5ebf3;
        }

        .switch-copy {
            margin-top: 12px;
            color: #758197;
            font-size: 12px;
            text-align: center;
        }

        .secure-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 19px;
            color: #8996a8;
            font-size: 10px;
        }

        .secure-note svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            fill: #647b9b;
            stroke: #647b9b;
            stroke-width: 1.5;
        }

        /* =========================================
        NOTIFIKASI
        ========================================= */

        .notice {
            display: none;
            padding: 9px 12px;
            margin-bottom: 12px;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.5;
        }

        .notice.show {
            display: block;
        }

        .notice.success {
            background: #ecfdf5;
            color: #047857;
        }

        .notice.error {
            background: #fef2f2;
            color: #b91c1c;
        }

        /* =========================================
        LAPTOP UKURAN SEDANG
        ========================================= */

        @media (min-width: 851px) and (max-width: 1200px) {

            .auth-shell {
                grid-template-columns: 52% 48%;
            }

            .visual-panel {
                padding: 25px 25px 20px;
            }

            .brand {
                gap: 14px;
            }

            .brand-mark {
                width: 120px;
                height: 120px;
                min-width: 120px;
                min-height: 120px;
                flex-basis: 120px;
            }

            .brand-divider {
                height: 85px;
            }

            .brand-name {
                font-size: 21px;
            }

            .brand-sub {
                font-size: 10px;
            }

            .visual-copy h1 {
                font-size: clamp(27px, 3vw, 32px);
            }

            .feature-list {
                gap: 7px;
            }

            .feature {
                font-size: 10px;
            }

            .feature-icon {
                width: 36px;
                height: 36px;
                min-width: 36px;
            }

            .feature-icon svg {
                width: 19px;
                height: 19px;
            }

            .form-panel {
                padding: 22px 28px;
            }

            .form-wrap {
                max-width: 440px;
            }

            .form-heading h2 {
                font-size: 31px;
            }
        }

        /* =========================================
        LAPTOP DENGAN TINGGI LAYAR TERBATAS
        ========================================= */

        @media (min-width: 851px) and (max-height: 800px) {

            .visual-panel {
                padding-top: 20px;
                padding-bottom: 18px;
            }

            .brand-mark {
                width: 125px;
                height: 125px;
                min-width: 125px;
                min-height: 125px;
                flex-basis: 125px;
            }

            .brand-divider {
                height: 90px;
            }

            .brand-name {
                font-size: 23px;
            }

            .visual-copy {
                margin: 10px 0;
            }

            .visual-copy h1 {
                font-size: 30px;
                margin: 12px 0;
            }

            .visual-copy p {
                font-size: 12px;
            }

            .feature-list {
                margin-top: 17px;
            }

            .feature {
                font-size: 10px;
            }

            .feature-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
            }

            .form-panel {
                padding-top: 18px;
                padding-bottom: 18px;
            }

            .form-heading h2 {
                font-size: 31px;
                margin: 12px 0 7px;
            }

            .form-heading p {
                font-size: 13px;
                margin-bottom: 15px;
            }

            .field {
                margin-bottom: 10px;
            }

            .field input,
            .field select {
                height: 46px;
            }

            .form-options {
                margin-bottom: 14px;
            }

            .primary-btn {
                height: 48px;
            }

            .divider {
                margin: 15px 0 12px;
            }

            .switch-copy {
                margin-top: 10px;
            }

            .secure-note {
                margin-top: 15px;
            }
        }

        /* =========================================
        TABLET DAN MOBILE
        ========================================= */

        @media (max-width: 850px) {

            body {
                padding: 0;
                background: #fff;
            }

            .auth-shell {
                min-height: 100vh;
                display: grid;
                grid-template-columns: 1fr;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                padding: 25px 22px;
            }

            .form-wrap {
                max-width: 480px;
            }

            .mobile-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 30px;
            }

            .mobile-brand .brand-mark {
                width: 60px;
                height: 60px;
                min-width: 60px;
                min-height: 60px;
                flex: 0 0 60px;
                border: 1px solid #e2eaf4;
                border-radius: 50%;
                background: white;
                box-shadow: 0 3px 10px rgba(20, 50, 90, .08);
            }

            .mobile-brand .brand-mark img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                transform: none;
            }

            .mobile-brand .brand-name {
                color: #183253;
                font-size: 16px;
            }

            .mobile-brand .brand-sub {
                margin-top: 5px;
                color: #8290a5;
                font-size: 10px;
            }
        }

        /* =========================================
        MOBILE KECIL
        ========================================= */

        @media (max-width: 520px) {

            .form-panel {
                padding: 25px 20px;
            }

            .mobile-brand {
                margin-bottom: 25px;
            }

            .form-heading h2 {
                font-size: 30px;
            }

            .form-heading p {
                font-size: 13px;
            }

            .field input,
            .field select {
                height: 48px;
                font-size: 13px;
            }

            .primary-btn {
                height: 50px;
                font-size: 14px;
            }

            .secure-note {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<div class="auth-shell">

    <!-- ==================================
         PANEL KIRI
    ================================== -->

    <aside class="visual-panel">

        <div class="dot-decoration"></div>

        <div class="brand">

            <div class="brand-mark">
                <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo SIAPP">
            </div>

            <div class="brand-divider"></div>

            <div class="brand-copy">
                <div class="brand-name">
                    SIP ASET<br>PAUD-PNF
                </div>
                <div class="brand-sub">
                    SISTEM INFORMASI ASET
                </div>
            </div>

        </div>

        <div class="visual-copy">

            <div class="eyebrow">
                Satu sistem, pengelolaan lebih mudah
            </div>

            <h1>
                Kelola aset pendidikan<br>
                dengan lebih terarah.
                <span class="headline-underline"></span>
            </h1>

            <p>
                Platform informasi untuk membantu pengelolaan
                data aset PAUD-PNF secara tertib, praktis,
                dan terintegrasi.
            </p>

            <div class="feature-list">

                <!-- FITUR 1: DATABASE -->

                <div class="feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <ellipse cx="12" cy="5" rx="8" ry="3"></ellipse>
                            <path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"></path>
                            <path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"></path>
                        </svg>
                    </span>
                    <span>
                        Data aset tersusun rapi dan mudah ditelusuri
                    </span>
                </div>

                <!-- FITUR 2: PETIR -->

                <div class="feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z"></path>
                        </svg>
                    </span>
                    <span>
                        Akses informasi dari satu tempat
                    </span>
                </div>

                <!-- FITUR 3: SHIELD CHECK -->

                <div class="feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </span>
                    <span>
                        Antarmuka sederhana dan nyaman digunakan
                    </span>
                </div>

            </div>

        </div>

        <div class="visual-footer">
            © <?= date('Y') ?> Sistem Informasi Aset PAUD-PNF
        </div>

    </aside>

    <!-- ==================================
         PANEL KANAN
    ================================== -->

    <main class="form-panel">
        <div class="form-wrap">

            <!-- BRAND MOBILE -->
            <div class="mobile-brand">
                <div class="brand-mark">
                    <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo SIAPP">
                </div>

                <div>
                    <div class="brand-name">
                        SIP ASET PAUD-PNF
                    </div>
                    <div class="brand-sub">
                        SISTEM INFORMASI ASET
                    </div>
                </div>
            </div>

            <!-- JUDUL LOGIN -->
            <div class="form-heading">
                <span class="tag">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                        <circle cx="12" cy="15" r="1"></circle>
                    </svg>
                    PORTAL PENGGUNA
                </span>

                <h2>Selamat datang!</h2>

                <p>
                    Masuk ke akun Anda untuk melanjutkan ke
                    Sistem Informasi Aset PAUD-PNF.
                </p>
            </div>

            <!-- NOTIFIKASI SESSION -->
            <?php if (session()->has('success')): ?>
                <div class="notice success show" role="status">
                    <?= esc(session('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->has('error')): ?>
                <div class="notice error show" role="alert">
                    <?= esc(session('error')) ?>
                </div>
            <?php endif; ?>

            <div class="notice" id="formNotice" role="status"></div>

            <!-- FORM LOGIN -->
            <form id="loginForm"
                  action="<?= site_url('login/proses') ?>"
                  method="post"
                  autocomplete="on">

                <?= csrf_field() ?>

                <!-- USERNAME / NPSN -->

                <div class="field">
                    <label for="npsn">
                        <svg class="field-label-icon" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21a8 8 0 0 1 16 0"></path>
                        </svg>
                        Username / NPSN
                    </label>

                    <div class="input-icon-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21a8 8 0 0 1 16 0"></path>
                        </svg>

                        <input
                            id="npsn"
                            name="npsn"
                            type="text"
                            value="<?= esc(old('npsn') ?? '') ?>"
                            placeholder="Masukkan username atau NPSN"
                            autocomplete="username"
                            inputmode="numeric"
                            maxlength="8"
                            required
                        >
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="field">
                    <label for="password">
                        <svg class="field-label-icon" viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            <circle cx="12" cy="15" r="1"></circle>
                        </svg>
                        Password
                    </label>

                    <div class="input-icon-wrap password-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            <circle cx="12" cy="15" r="1"></circle>
                        </svg>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            class="toggle-password"
                            type="button"
                            data-target="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg viewBox="0 0 24 24">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- OPSI LOGIN -->
                <div class="form-options">
                    <label class="checkline">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>

                    <a class="text-link" href="#" id="forgotLink">
                        Lupa password?
                    </a>
                </div>

                <!-- TOMBOL MASUK -->
                <button class="primary-btn" type="submit">
                    Masuk ke Akun
                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14"></path>
                        <path d="m13 5 7 7-7 7"></path>
                    </svg>
                </button>
            </form>

            <!-- PEMISAH DAFTAR -->
            <div class="divider">
                PENGGUNA BARU?
            </div>

            <div class="switch-copy">
                Belum memiliki akun?
                <a class="text-link" href="<?= site_url('daftar') ?>">
                    Daftar sekarang
                </a>
            </div>

            <!-- CATATAN KEAMANAN -->
            <div class="secure-note">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                Akses aman · Gunakan akun resmi lembaga Anda
            </div>
        </div>
    </main>
</div>

<script>
    // Tampilkan / sembunyikan password
    document.querySelectorAll('.toggle-password').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.innerHTML = isPassword
                ? `<svg viewBox="0 0 24 24">
                       <path d="M3 3l18 18"></path>
                       <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                       <path d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-4 4.7"></path>
                       <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"></path>
                   </svg>`
                : `<svg viewBox="0 0 24 24">
                       <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                       <circle cx="12" cy="12" r="3"></circle>
                   </svg>`;

            button.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            button.setAttribute(
                'aria-pressed',
                isPassword ? 'true' : 'false'
            );
        });
    });

    // Informasi lupa password
    document.getElementById('forgotLink').addEventListener('click', (event) => {
        event.preventDefault();
        const notice = document.getElementById('formNotice');
        notice.className = 'notice error show';
        notice.textContent =
            'Silakan hubungi administrator sistem untuk bantuan pemulihan password.';
    });
</script>

</body>
</html>
