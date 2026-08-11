<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>PayFlow</title>
    <link rel="icon" href="<?php echo e(asset('favicon.png')); ?>" type="image/x-icon">

    <!-- Tabler CSS -->
    <link href="<?php echo e(asset('dist/css/tabler.min.css')); ?>" rel="stylesheet"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=Nunito:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange:        #4ba600;
            --orange-light:  #68c51c;
            --orange-glow:   rgba(75,166,0,0.24);
            --blue:          #2563eb;
            --blue-soft:     rgba(37,99,235,0.18);
            --white:         #ffffff;
            --glass-bg:      rgba(255,255,255,0.52);
            --glass-border:  rgba(255,255,255,0.78);
            --text-dark:     #1a2b4a;
            --text-mid:      #4a5f82;
            --text-light:    #94a9c8;
        }

        html, body { height: 100%; font-family: 'Nunito', sans-serif; }

        /* ── Your original background image, untouched ── */
        body {
            background: url('<?php echo e(asset('assets/img/bg.png')); ?>') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
        }

        /* ── Very light warm tint overlay so the card reads cleanly ── */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background: linear-gradient(
                150deg,
                rgba(255,255,255,0.12) 0%,
                rgba(249,115,22,0.05) 55%,
                rgba(37,99,235,0.08) 100%
            );
            pointer-events: none;
            z-index: 0;
        }

        /* ── Center layout ── */
        .page-wrap {
            position: relative; z-index: 10;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 2rem;
        }

        /* ── Main glass card ── */
        .glass-card {
            width: 100%; max-width: 430px;
            background: var(--glass-bg);
            border: 1.5px solid var(--glass-border);
            border-radius: 30px;
            padding: 2.8rem 2.6rem 2.4rem;
            backdrop-filter: blur(30px) saturate(190%);
            -webkit-backdrop-filter: blur(30px) saturate(190%);
            box-shadow:
                0 2px 0 rgba(255,255,255,0.95) inset,          /* top shine */
                0 -1px 0 rgba(0,0,0,0.03) inset,               /* bottom depth */
                0 28px 64px rgba(20,40,80,0.20),
                0 8px 24px rgba(20,40,80,0.10);
            text-align: center;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) both;
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(30px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0)    scale(1);    }
        }

        /* ── Logo ── */
        .logo-wrap {
            margin-bottom: 1.7rem;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.08s both;
        }
        .logo-wrap img {
            width: 205px; height: auto;
            filter: drop-shadow(0 2px 6px rgba(20,40,80,0.14));
        }

        /* ── Secure badge ── */
        .badge-secure {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,0.60);
            border: 1px solid rgba(37,99,235,0.14);
            border-radius: 20px;
            padding: 4px 13px;
            font-size: 0.69rem;
            font-weight: 600;
            color: var(--text-mid);
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 1.3rem;
            backdrop-filter: blur(8px);
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.12s both;
        }
        .badge-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 7px rgba(34,197,94,0.75);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.35} }

        /* ── Orange accent divider ── */
        .accent-row {
            display: flex; align-items: center; justify-content: center; gap: 9px;
            margin-bottom: 1.4rem;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.16s both;
        }
        .accent-line {
            width: 38px; height: 1.5px; border-radius: 2px;
            background: linear-gradient(90deg, transparent, var(--orange));
        }
        .accent-line.right { background: linear-gradient(90deg, var(--orange), transparent); }
        .accent-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--orange);
            box-shadow: 0 0 8px var(--orange-glow), 0 0 20px var(--orange-glow);
            animation: glow 2.5s ease-in-out infinite;
        }
        @keyframes glow {
            0%,100% { box-shadow: 0 0 6px var(--orange-glow), 0 0 14px var(--orange-glow); }
            50%      { box-shadow: 0 0 12px var(--orange-glow), 0 0 26px var(--orange-glow); }
        }

        /* ── Headline ── */
        .headline {
            font-family: 'Sora', sans-serif;
            font-size: 1.72rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.03em;
            line-height: 1.2;
            margin-bottom: 0.65rem;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.22s both;
        }
        .headline .brand { color: var(--orange); }

        .subtext {
            color: var(--text-mid);
            font-size: 0.91rem;
            font-weight: 400;
            line-height: 1.65;
            margin-bottom: 2.1rem;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.28s both;
        }

        /* ── Buttons ── */
        .btn-row {
            display: flex; gap: 0.9rem; justify-content: center;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.36s both;
        }

        .btn-fp {
            position: relative; overflow: hidden;
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.72rem 2.1rem;
            border-radius: 14px;
            font-family: 'Sora', sans-serif;
            font-size: 0.9rem; font-weight: 600;
            letter-spacing: 0.01em;
            text-decoration: none; cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-fp:hover  { transform: translateY(-2px); }
        .btn-fp:active { transform: translateY(0); }

        /* Orange — primary Login */
        .btn-login {
            background: linear-gradient(135deg, #68c51c 0%, #4ba600 55%, #ea6c0a 100%);
            color: #fff; border: none;
            box-shadow: 0 4px 18px var(--orange-glow),
                        inset 0 1px 0 rgba(255,255,255,0.24);
        }
        .btn-login:hover {
            box-shadow: 0 8px 28px rgba(249,115,22,0.42),
                        inset 0 1px 0 rgba(255,255,255,0.24);
            color: #fff;
        }

        /* White glass — Register */
        .btn-register {
            background: rgba(255,255,255,0.65);
            color: var(--blue);
            border: 1.5px solid rgba(37,99,235,0.22);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.9),
                        0 2px 8px rgba(20,40,80,0.08);
            backdrop-filter: blur(10px);
        }
        .btn-register:hover {
            background: rgba(255,255,255,0.85);
            border-color: rgba(37,99,235,0.40);
            color: var(--blue);
        }

        /* ── Footer ── */
        .footer-note {
            margin-top: 1.9rem;
            color: var(--text-light);
            font-size: 0.72rem;
            letter-spacing: 0.03em;
            animation: riseIn 0.72s cubic-bezier(.22,1,.36,1) 0.46s both;
        }
    </style>
</head>
<body>

<div class="page-wrap">
    <div class="glass-card">

        <!-- Logo -->
        <div class="logo-wrap">
            <img src="<?php echo e(asset('assets/img/logo.png')); ?>" alt="PayFlow">
        </div>

        <!-- Secure badge -->
        <div class="badge-secure">

            Secure &amp; Easy
        </div>

        <!-- Orange accent divider -->
        <div class="accent-row">
            <span class="accent-line"></span>
            <span class="accent-dot"></span>
            <span class="accent-line right"></span>
        </div>

        <!-- Headline -->
        <h1 class="headline">Welcome to <span class="brand">PayFlow</span></h1>
        <p class="subtext">A secure and efficient platform for<br>managing employee payrolls with ease.</p>

        <!-- Buttons -->
        <div class="btn-row">
            <a href="<?php echo e(route('login')); ?>"    class="btn-fp btn-login">Login</a>
            <a href="<?php echo e(route('register')); ?>" class="btn-fp btn-register">Register</a>
        </div>

        <p class="footer-note">© <?php echo e(date('Y')); ?> PayFlow &nbsp;·&nbsp; Powered by Romansofts</p>
    </div>
</div>

<script src="<?php echo e(asset('dist/js/tabler.min.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\front\about_master.blade.php ENDPATH**/ ?>