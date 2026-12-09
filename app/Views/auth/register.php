<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Daftar Akun') ?></title>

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
            overflow: visible;
            padding: 35px 48px;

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
           JUDUL REGISTRASI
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
           NOTIFIKASI
        ========================================= */

        .notice {
            display: none;
            padding: 10px 13px;
            margin-bottom: 13px;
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

        .notice ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .notice li + li {
            margin-top: 3px;
        }

        /* =========================================
           FORM DAN INPUT
        ========================================= */

        .field {
            min-width: 0;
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

        .field input,
        .field select {
            display: block;
            width: 100%;
            height: 50px;
            padding: 0 14px;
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

        .field select:invalid {
            color: #9aa9bd;
        }

        .field input:focus,
        .field select:focus {
            border-color: #4384ee;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .09);
        }

        .field small {
            display: block;
            margin-top: 6px;
            color: #8491a5;
            font-size: 10px;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 12px;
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
            right: 10px;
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
           PERSETUJUAN
        ========================================= */

        .form-options {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin: 3px 0 17px;
            color: #65748b;
            font-size: 11px;
        }

        .checkline {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.6;
            cursor: pointer;
        }

        .checkline input {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin: 1px 0 0;
            accent-color: var(--blue);
            cursor: pointer;
        }

        /* =========================================
           TOMBOL DAFTAR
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
           LINK LOGIN DAN FOOTER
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

        .text-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .text-link:hover {
            text-decoration: underline;
        }

        .secure-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 19px;
            color: #8996a8;
            font-size: 10px;
            text-align: center;
        }

        .secure-note svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            fill: #647b9b;
            stroke: #647b9b;
            stroke-width: 1.5;
        }

        .form-footer {
            margin-top: 12px;
            color: #a0aaba;
            font-size: 10px;
            text-align: center;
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
                padding: 28px;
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
                padding-top: 22px;
                padding-bottom: 22px;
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
                overflow: visible;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                padding: 30px 22px;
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

            .field-grid {
                grid-template-columns: 1fr;
                column-gap: 0;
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
                Pendaftaran akun lembaga
            </div>

            <h1>
                Mulai kelola data aset<br>
                dengan lebih mudah.
                <span class="headline-underline"></span>
            </h1>

            <p>
                Lengkapi informasi lembaga dan buat akun agar Anda
                dapat menggunakan portal Sistem Informasi Aset PAUD-PNF.
            </p>

            <div class="feature-list">

                <!-- FITUR 1 -->

                <div class="feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 5h16v14H4z"></path>
                            <path d="M8 9h8M8 13h8M8 17h4"></path>
                        </svg>
                    </span>
                    <span>
                        Data lembaga tersimpan dengan rapi
                    </span>
                </div>

                <!-- FITUR 2 -->

                <div class="feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z"></path>
                        </svg>
                    </span>
                    <span>
                        Pendaftaran akun lebih praktis
                    </span>
                </div>

                <!-- FITUR 3 -->

                <div class="feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </span>
                    <span>
                        Informasi akun terlindungi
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

            <!-- JUDUL REGISTRASI -->

            <div class="form-heading">

                <span class="tag">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2v20M2 12h20"></path>
                    </svg>
                    REGISTRASI LEMBAGA
                </span>

                <h2>Buat akun baru</h2>

                <p>
                    Lengkapi formulir berikut untuk mendaftarkan
                    lembaga Anda.
                </p>

            </div>

            <!-- NOTIFIKASI SESSION -->

            <?php if (session()->has('success')): ?>
                <div class="notice success show" role="status">
                    <?= esc(session('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->has('errors')): ?>
                <div class="notice error show" role="alert">
                    <strong>Periksa kembali data pendaftaran:</strong>

                    <ul>
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="notice error" id="formNotice" role="alert"></div>

            <!-- FORM REGISTRASI -->

            <form
                id="registerForm"
                action="<?= site_url('daftar/simpan') ?>"
                method="post"
                autocomplete="on"
            >

                <?= csrf_field() ?>

                <!-- DATA IDENTITAS LEMBAGA -->

                <div class="field-grid">

                    <div class="field">
                        <label for="npsn">NPSN</label>

                        <input
                            id="npsn"
                            name="npsn"
                            type="text"
                            inputmode="numeric"
                            maxlength="8"
                            value="<?= esc(old('npsn')) ?>"
                            placeholder="8 digit NPSN"
                            autocomplete="off"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="whatsapp">No. WhatsApp</label>

                        <input
                            id="whatsapp"
                            name="no_whatsapp"
                            type="tel"
                            value="<?= esc(old('no_whatsapp')) ?>"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="nama">Nama Lembaga</label>

                        <input
                            id="nama"
                            name="nama_lembaga"
                            type="text"
                            value="<?= esc(old('nama_lembaga')) ?>"
                            placeholder="Nama resmi lembaga"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="email">Email Lembaga</label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="<?= esc(old('email')) ?>"
                            placeholder="nama@lembaga.sch.id"
                            autocomplete="email"
                            required
                        >
                    </div>

                </div>

                <!-- ALAMAT LEMBAGA -->
   
                <div class="field">
                    <label for="provinsi">Alamat Lembaga</label>

                    <div class="field-grid">
                        <div class="field">
                            <select id="provinsi" name="provinsi" required>
                                <option value="">Memuat provinsi...</option>
                            </select>
                        </div>

                        <div class="field">
                            <select id="kabupaten" name="kabupaten" required disabled>
                                <option value="">Pilih Kabupaten / Kota</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-grid">
                        <div class="field">
                            <select id="kecamatan" name="kecamatan" required disabled>
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>

                        <div class="field">
                            <select id="kelurahan" name="kelurahan" required disabled>
                                <option value="">Pilih Kelurahan / Nagari</option>
                            </select>
                        </div>
                    </div>

                    <input
                        id="alamat"
                        name="alamat"
                        type="text"
                        value="<?= esc(old('alamat')) ?>"
                        placeholder="Jalan, nomor, RT/RW"
                        required
                    >
                </div>

                <!-- PERTANYAAN KEAMANAN -->

                <div class="field-grid">

                    <div class="field">
                        <label for="question">Pertanyaan Keamanan</label>

                        <select
                            id="question"
                            name="pertanyaan_keamanan"
                            required
                        >
                            <option value="" disabled <?= old('pertanyaan_keamanan') ? '' : 'selected' ?>>
                                Pilih pertanyaan
                            </option>

                            <?php
                            $daftarPertanyaan = [
                                'Siapa nama panggilan Anda?',
                                'Di kota mana lembaga didirikan?',
                                'Siapa nama kepala lembaga?'
                            ];
                            ?>

                            <?php foreach ($daftarPertanyaan as $pertanyaan): ?>
                                <option
                                    value="<?= esc($pertanyaan) ?>"
                                    <?= old('pertanyaan_keamanan') === $pertanyaan ? 'selected' : '' ?>
                                >
                                    <?= esc($pertanyaan) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="field">
                        <label for="answer">Jawaban Keamanan</label>

                        <input
                            id="answer"
                            name="jawaban_keamanan"
                            type="text"
                            value="<?= esc(old('jawaban_keamanan')) ?>"
                            placeholder="Masukkan jawaban"
                            required
                        >
                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="field-grid">

                    <div class="field">
                        <label for="password">Password</label>

                        <div class="password-wrap">

                            <input
                                id="password"
                                name="password"
                                type="password"
                                minlength="8"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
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

                    <div class="field">
                        <label for="confirm">Konfirmasi Password</label>

                        <div class="password-wrap">

                            <input
                                id="confirm"
                                name="konfirmasi_password"
                                type="password"
                                minlength="8"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                class="toggle-password"
                                type="button"
                                data-target="confirm"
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

                </div>

                <!-- PERSETUJUAN -->

                <div class="form-options">

                    <label class="checkline">
                        <input
                            id="agree"
                            type="checkbox"
                            required
                        >

                        <span>
                            Saya memastikan data yang dimasukkan benar
                            dan dapat dipertanggungjawabkan.
                        </span>
                    </label>

                </div>

                <!-- TOMBOL DAFTAR -->

                <button class="primary-btn" type="submit">
                    Buat Akun

                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14"></path>
                        <path d="m13 5 7 7-7 7"></path>
                    </svg>
                </button>

            </form>

            <!-- PEMISAH LOGIN -->

            <div class="divider">
                SUDAH TERDAFTAR?
            </div>

            <div class="switch-copy">
                Sudah memiliki akun?
                <a class="text-link" href="<?= site_url('login') ?>">
                    Masuk di sini
                </a>
            </div>

            <!-- CATATAN KEAMANAN -->

            <div class="secure-note">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>

                Data lembaga harus sesuai dengan informasi resmi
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

    // Validasi kecocokan password
    document.getElementById('registerForm').addEventListener('submit', (event) => {

        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('confirm').value;
        const notice = document.getElementById('formNotice');

        notice.classList.remove('show');

        if (password !== confirmation) {

            event.preventDefault();

            notice.className = 'notice error show';
            notice.textContent =
                'Konfirmasi password belum sama dengan password.';

            document.getElementById('confirm').focus();

        }

    });
</script>

<script>
    const API_WILAYAH =
        'https://www.emsifa.com/api-wilayah-indonesia/v2';

    const provinsi = document.getElementById('provinsi');
    const kabupaten = document.getElementById('kabupaten');
    const kecamatan = document.getElementById('kecamatan');
    const kelurahan = document.getElementById('kelurahan');

    // Mengisi pilihan dropdown
    function isiDropdown(select, data, placeholder) {

        select.innerHTML = '';

        const pilihanAwal = document.createElement('option');
        pilihanAwal.value = '';
        pilihanAwal.textContent = placeholder;
        select.appendChild(pilihanAwal);

        data.forEach((wilayah) => {

            const option = document.createElement('option');

            // Value berupa nama agar yang dikirim ke CI4 tetap nama wilayah.
            option.value = wilayah.name;

            // ID disimpan untuk mengambil wilayah berikutnya.
            option.dataset.id = wilayah.id;

            option.textContent = wilayah.name;

            select.appendChild(option);

        });

        select.disabled = false;
    }

    // Mengatur dropdown menjadi kosong
    function resetDropdown(select, placeholder) {

        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        select.appendChild(option);
        select.disabled = true;
    }

    // Mengambil data dari API
    async function ambilWilayah(url) {

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error('Gagal mengambil data wilayah.');
        }

        const hasil = await response.json();

        if (!Array.isArray(hasil.data)) {
            throw new Error('Format data wilayah tidak sesuai.');
        }

        return hasil.data;
    }

    // ==========================================
    // 1. MEMUAT PROVINSI
    // ==========================================

    async function muatProvinsi() {

        try {

            provinsi.disabled = true;
            resetDropdown(
                provinsi,
                'Memuat provinsi...'
            );

            const data = await ambilWilayah(
                `${API_WILAYAH}/provinces.json`
            );

            isiDropdown(
                provinsi,
                data,
                'Pilih Provinsi'
            );

        } catch (error) {

            console.error(error);

            resetDropdown(
                provinsi,
                'Gagal memuat provinsi'
            );

        }

    }

    // ==========================================
    // 2. MEMUAT KABUPATEN / KOTA
    // ==========================================

    provinsi.addEventListener('change', async function () {

        const idProvinsi =
            this.selectedOptions[0]?.dataset.id;

        resetDropdown(kabupaten, 'Memuat Kabupaten / Kota...');
        resetDropdown(kecamatan, 'Pilih Kecamatan');
        resetDropdown(kelurahan, 'Pilih Kelurahan / Nagari');

        if (!idProvinsi) {

            resetDropdown(kabupaten, 'Pilih Kabupaten / Kota');
            return;

        }

        try {

            const data = await ambilWilayah(
                `${API_WILAYAH}/regencies/${idProvinsi}.json`
            );

            isiDropdown(
                kabupaten,
                data,
                'Pilih Kabupaten / Kota'
            );

        } catch (error) {

            console.error(error);

            resetDropdown(
                kabupaten,
                'Gagal memuat Kabupaten / Kota'
            );

        }

    });

    // ==========================================
    // 3. MEMUAT KECAMATAN
    // ==========================================

    kabupaten.addEventListener('change', async function () {

        const idKabupaten =
            this.selectedOptions[0]?.dataset.id;

        resetDropdown(kecamatan, 'Memuat Kecamatan...');
        resetDropdown(kelurahan, 'Pilih Kelurahan / Nagari');

        if (!idKabupaten) {

            resetDropdown(kecamatan, 'Pilih Kecamatan');
            return;

        }

        try {

            const data = await ambilWilayah(
                `${API_WILAYAH}/districts/${idKabupaten}.json`
            );

            isiDropdown(
                kecamatan,
                data,
                'Pilih Kecamatan'
            );

        } catch (error) {

            console.error(error);

            resetDropdown(
                kecamatan,
                'Gagal memuat Kecamatan'
            );

        }

    });

    // ==========================================
    // 4. MEMUAT KELURAHAN / NAGARI
    // ==========================================

    kecamatan.addEventListener('change', async function () {

        const idKecamatan =
            this.selectedOptions[0]?.dataset.id;

        resetDropdown(kelurahan, 'Memuat Kelurahan / Nagari...');

        if (!idKecamatan) {

            resetDropdown(
                kelurahan,
                'Pilih Kelurahan / Nagari'
            );

            return;

        }

        try {

            const data = await ambilWilayah(
                `${API_WILAYAH}/villages/${idKecamatan}.json`
            );

            isiDropdown(
                kelurahan,
                data,
                'Pilih Kelurahan / Nagari'
            );

        } catch (error) {

            console.error(error);

            resetDropdown(
                kelurahan,
                'Gagal memuat Kelurahan / Nagari'
            );

        }

    });

    // ==========================================
    // JALANKAN SAAT HALAMAN DIBUKA
    // ==========================================

    muatProvinsi();
</script>

</body>
</html>