

<?php $__env->startSection('title', 'Login — Sistem Informasi Akademik SMKS AL-Muhajirin'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --indigo: #6366f1;
            --indigo-d: #4338ca;
            --indigo-l: #eef2ff;
            --blue: #3b82f6;
            --ink: #1e1b4b;
            --ink-2: #4b5563;
            --ink-3: #9ca3af;
            --surface: #f0f4ff;
            --white: #ffffff;
            --border: #e0e7ff;
            --error: #ef4444;
            --error-bg: #fef2f2;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --shadow-sm: 0 2px 8px rgba(99, 102, 241, .10);
            --shadow-md: 0 8px 32px rgba(99, 102, 241, .15);
        }

        html,
        body {
            height: 100%;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;

            /* ── Background image ── */
            background-image: url("<?php echo e(asset('images/baground_smk.jpg')); ?>");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* ── Dark overlay atas gambar ── */
        .login-page::before {
            content: '';
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg,
                    rgba(30, 27, 75, 0.72) 0%,
                    rgba(67, 56, 202, 0.60) 40%,
                    rgba(59, 130, 246, 0.50) 100%);
            z-index: 0;
        }

        /* ── Decorative blobs (di atas overlay) ── */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 1;
        }

        .blob-1 {
            width: 480px;
            height: 480px;
            background: rgba(99, 102, 241, .18);
            top: -140px;
            left: -140px;
        }

        .blob-2 {
            width: 360px;
            height: 360px;
            background: rgba(59, 130, 246, .14);
            bottom: -100px;
            right: -80px;
        }

        .blob-3 {
            width: 200px;
            height: 200px;
            background: rgba(139, 92, 246, .12);
            top: 50%;
            right: 25%;
        }

        /* ── Wrapper ── */
        .login-wrap {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 680px;
            animation: slideUp .6s cubic-bezier(.16, 1, .3, 1) both;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Card ── */
        .login-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow:
                0 0 0 1px rgba(99, 102, 241, .08),
                0 4px 16px rgba(0, 0, 0, .20),
                0 24px 64px rgba(0, 0, 0, .25);
            overflow: hidden;
        }

        /* ── Top accent bar ── */
        .card-accent {
            height: 5px;
            background: linear-gradient(90deg, #6366f1, #3b82f6, #06b6d4);
            background-size: 200%;
            animation: shimmer 3s ease infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .card-body {
            padding: 44px 52px 48px;
        }

        /* ── School header ── */
        .school-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
            padding-bottom: 32px;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .school-header::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            width: 80px;
            height: 80px;
            background-image: radial-gradient(circle, rgba(99, 102, 241, .2) 1.5px, transparent 1.5px);
            background-size: 10px 10px;
            border-radius: 8px;
            opacity: .6;
        }

        .school-logo-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .school-logo {
            width: 80px;
            height: 80px;
            border-radius: 18px;
            background: var(--indigo-l);
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .school-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .school-logo-wrap::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 22px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            opacity: .15;
            z-index: -1;
        }

        .school-name {
            flex: 1;
        }

        .school-name .sub {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--indigo);
            background: var(--indigo-l);
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .school-name h1 {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        /* ── Heading ── */
        .login-heading {
            margin-bottom: 32px;
        }

        .login-heading h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 4px;
        }

        .login-heading p {
            font-size: 0.81rem;
            color: var(--ink-3);
        }

        /* ── Alerts ── */
        .lg-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 24px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .lg-alert svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            margin-top: 1px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .lg-alert-error {
            background: var(--error-bg);
            border: 1px solid #fca5a5;
            color: var(--error);
        }

        .lg-alert-success {
            background: var(--success-bg);
            border: 1px solid #6ee7b7;
            color: var(--success);
        }

        /* ── Form grid ── */
        .form-grid {
            display: grid;
            grid-template-columns: 110px 1fr;
            align-items: start;
            row-gap: 4px;
        }

        .form-label {
            padding-top: 14px;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--ink-2);
            letter-spacing: 0.01em;
        }

        .field-col {
            margin-bottom: 18px;
        }

        .input-wrap {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 13px 46px 13px 20px;
            border: 1.5px solid #d1d5db;
            border-radius: 100px;
            font-size: 0.88rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            color: var(--ink);
            background: #f9fafb;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
            -webkit-appearance: none;
        }

        .form-input::placeholder {
            color: var(--ink-3);
            font-weight: 400;
        }

        .form-input:focus {
            border-color: var(--indigo);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .12);
        }

        .form-input.is-error {
            border-color: var(--error);
            background: var(--error-bg);
        }

        .field-error {
            display: block;
            font-size: 0.72rem;
            color: var(--error);
            margin-top: 6px;
            padding-left: 20px;
        }

        .eye-btn {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--ink-3);
            display: flex;
            align-items: center;
            padding: 4px;
            transition: color .2s;
        }

        .eye-btn:hover {
            color: var(--indigo);
        }

        .eye-btn svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Action row ── */
        .action-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 16px;
            margin-top: 6px;
        }

        .row-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        .check-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--indigo);
            cursor: pointer;
        }

        .check-label span {
            font-size: 0.8rem;
            color: var(--ink-2);
            font-weight: 500;
        }

        .forgot-link {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--indigo);
            text-decoration: none;
            transition: opacity .2s;
        }

        .forgot-link:hover {
            opacity: .75;
        }

        /* ── Login button ── */
        .btn-login {
            position: relative;
            padding: 13px 48px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            border: none;
            border-radius: 100px;
            color: white;
            font-size: 0.88rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(99, 102, 241, .35);
            transition: transform .2s, box-shadow .2s;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #818cf8, #60a5fa);
            opacity: 0;
            transition: opacity .2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(99, 102, 241, .45);
        }

        .btn-login:hover::before {
            opacity: 1;
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .btn-login span {
            position: relative;
            z-index: 1;
        }

        /* ── Footer ── */
        .login-footer {
            margin-top: 36px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.71rem;
            color: var(--ink-3);
        }

        .login-footer a {
            color: var(--indigo);
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* ── Responsive ── */
        @media (max-width: 580px) {
            .card-body {
                padding: 32px 24px 36px;
            }

            .school-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .school-header::after {
                display: none;
            }

            .school-name h1 {
                font-size: 1.25rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-label {
                padding-top: 0;
                margin-bottom: 6px;
            }

            .field-col {
                margin-bottom: 14px;
            }

            .action-spacer {
                display: none;
            }

            .action-col {
                align-items: stretch;
            }

            .btn-login {
                text-align: center;
            }
        }
    </style>

    <div class="login-page">
        
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div class="login-wrap">
            <div class="login-card">

                
                <div class="card-accent"></div>

                <div class="card-body">

                    
                    <div class="school-header">
                        <div class="school-logo-wrap">
                            <div class="school-logo">
                                <img src="<?php echo e(asset('images/logosmk.png')); ?>" alt="Logo SMKS AL-Muhajirin">
                            </div>
                        </div>
                        <div class="school-name">
                            <span class="sub">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                </svg>
                                Sistem Informasi Akademik
                            </span>
                            <h1>SMKS AL-Muhajirin</h1>
                        </div>
                    </div>

                    
                    <div class="login-heading">
                        <h2>Selamat datang kembali 👋</h2>
                        <p>Masuk untuk mengakses portal akademik Anda</p>
                    </div>

                    
                    <?php if($errors->any()): ?>
                        <div class="lg-alert lg-alert-error">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="lg-alert lg-alert-error">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('success')): ?>
                        <div class="lg-alert lg-alert-success">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    
                    <form method="POST" action="<?php echo e(route('login.post')); ?>" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="form-grid">

                            
                            <label class="form-label" for="email">email :</label>
                            <div class="field-col">
                                <div class="input-wrap">
                                    <input type="email" id="email" name="email"
                                        class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="nama@smks-almuhajirin.sch.id" value="<?php echo e(old('email')); ?>" required
                                        autofocus autocomplete="email">
                                </div>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="field-error"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            
                            <label class="form-label" for="password">password :</label>
                            <div class="field-col">
                                <div class="input-wrap">
                                    <input type="password" id="password" name="password"
                                        class="form-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="••••••••"
                                        required autocomplete="current-password">
                                    <button type="button" class="eye-btn" onclick="togglePass()"
                                        aria-label="Tampilkan sandi">
                                        <svg id="eyeIcon" viewBox="0 0 24 24">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                </div>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="field-error"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            
                            <div class="action-spacer"></div>
                            <div class="action-col">
                                <div class="row-meta">
                                    <label class="check-label">
                                        <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                        <span>Ingat saya</span>
                                    </label>
                                    <?php if(Route::has('password.request')): ?>
                                        <a href="<?php echo e(route('password.request')); ?>" class="forgot-link">lupa password?</a>
                                    <?php endif; ?>
                                </div>
                                <button type="submit" class="btn-login">
                                    <span>Masuk ke Sistem</span>
                                </button>
                            </div>

                        </div>
                    </form>

                    


                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML =
                    `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;
            } else {
                input.type = 'password';
                icon.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\siakad\resources\views/auth/login.blade.php ENDPATH**/ ?>