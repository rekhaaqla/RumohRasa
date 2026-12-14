<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'RUMOH RASA'); ?> | RUMOH RASA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="app-body">

    <div class="app-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <a href="/" class="sidebar-brand">
                <span class="brand-mark">R</span>
                <span>
                    <strong>RUMOH RASA</strong>
                    <small>FLAVORS OF PIDIE</small>
                </span>
            </a>

            <div class="sidebar-label">MENU UTAMA</div>

            <nav class="sidebar-nav">

                <a href="/" class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>">
                    <span class="nav-icon">⌂</span>
                    <span>Beranda</span>
                </a>

                <a href="/konten" class="nav-link <?php echo e(request()->is('konten') || request()->is('konten/*') ? 'active' : ''); ?>">
                    <span class="nav-icon">▤</span>
                    <span>Jelajahi Konten</span>
                </a>

                <a href="/kategori" class="nav-link <?php echo e(request()->is('kategori*') ? 'active' : ''); ?>">
                    <span class="nav-icon">▦</span>
                    <span>Kategori Kuliner</span>
                </a>

                <a href="/konten/create" class="nav-link <?php echo e(request()->is('konten/create') ? 'active' : ''); ?>">
                    <span class="nav-icon">＋</span>
                    <span>Bagikan Resep</span>
                </a>

                <div class="sidebar-label secondary-label">KOMUNITAS</div>

                <a href="<?php echo e(route('notifikasi.index')); ?>"
                class="nav-link <?php echo e(request()->is('notifikasi*') ? 'active' : ''); ?>">

                    <span class="nav-icon">🔔</span>
                    <span>Notifikasi</span>

                    <?php
                        $jumlahNotifikasi = \App\Models\Notifikasi::where(
                            'id_pengguna',
                            auth()->id()
                        )->where('sudah_dibaca', false)->count();
                    ?>

                    <?php if($jumlahNotifikasi > 0): ?>
                        <span class="notification-badge">
                            <?php echo e($jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi); ?>

                        </span>
                    <?php endif; ?>

                </a>

                <a href="/pesan" class="nav-link <?php echo e(request()->is('pesan*') ? 'active' : ''); ?>">
                    <span class="nav-icon">✉</span>
                    <span>Pesan</span>
                </a>

                <a href="/profile" class="nav-link <?php echo e(request()->is('profile*') ? 'active' : ''); ?>">
                    <span class="nav-icon">♙</span>
                    <span>Profil Saya</span>
                </a>

            </nav>
            
            <div class="sidebar-bottom">

                <?php if(auth()->guard()->check()): ?>
                    
                    <div class="sidebar-user">
                        <div class="user-avatar">
                            <?php if(auth()->user()->foto_profil): ?>
                                <img
                                    src="<?php echo e(asset('storage/' . auth()->user()->foto_profil)); ?>"
                                    alt="Foto Profil"
                                >
                            <?php else: ?>
                                <?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?>

                            <?php endif; ?>
                        </div>

                        <div class="user-info">
                            <strong><?php echo e(auth()->user()->name); ?></strong>
                            <small>Anggota Komunitas</small>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-button">
                            ↪ Keluar
                        </button>
                    </form>

                <?php else: ?>
                    
                    <div class="sidebar-guest">
                        <div class="guest-info">
                            <strong>Selamat Datang!</strong>
                            <small>Gabung bersama komunitas kuliner Pidie.</small>
                        </div>

                        <a href="<?php echo e(route('login')); ?>" class="login-button">
                            Masuk
                        </a>

                        <a href="<?php echo e(route('register')); ?>" class="register-button">
                            Daftar Akun
                        </a>
                    </div>
                <?php endif; ?>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <div class="app-main">

            <header class="topbar">

                <button type="button" class="mobile-menu-button"
                    id="mobileMenuButton"
                    aria-label="Buka menu"
                    aria-expanded="false">
                    ☰
                </button>

                <div class="topbar-heading">
                    <span class="topbar-eyebrow">KOMUNITAS KULINER PIDIE</span>
                    <h2>Selamat Datang di Rumoh Rasa</h2>
                </div>

                <div class="topbar-user">
                    <span class="online-indicator"></span>
                    <?php echo e(auth()->user()->name ?? 'Pengguna'); ?>

                </div>
            </header>

            <main class="page-content">
                <?php echo e($slot); ?>

            </main>

            <footer class="app-footer">
                RUMOH RASA &copy; <?php echo e(date('Y')); ?>.
                Melestarikan Rasa, Merawat Budaya.
            </footer>

        </div>

    </div>

    <div class="mobile-sidebar-overlay" id="mobileSidebarOverlay"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menuButton = document.getElementById('mobileMenuButton');
            const overlay = document.getElementById('mobileSidebarOverlay');
            const sidebar = document.querySelector('.sidebar');

            function closeSidebar() {
                document.body.classList.remove('sidebar-open');
                menuButton.setAttribute('aria-expanded', 'false');
            }

            menuButton.addEventListener('click', function () {
                document.body.classList.toggle('sidebar-open');

                const isOpen = document.body.classList.contains('sidebar-open');
                menuButton.setAttribute('aria-expanded', isOpen);
            });

            overlay.addEventListener('click', closeSidebar);

            sidebar.querySelectorAll('.nav-link').forEach(function (link) {
                link.addEventListener('click', closeSidebar);
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });
        });
    </script>

</body>
</html>
<?php /**PATH D:\rumoh-rasa\resources\views/layouts/app.blade.php ENDPATH**/ ?>