<x-app-layout>
    <div class="content-page dashboard-page">

        {{-- Sambutan --}}
        <section class="dashboard-welcome">
            <div class="welcome-text">
                <span class="section-eyebrow">DASHBOARD KOMUNITAS</span>
                <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p>
                    Senang melihatmu kembali di RUMOH RASA.
                    Mari berbagi cerita dan melestarikan kuliner tradisional Kabupaten Pidie.
                </p>

                <a href="{{ route('konten.create') }}" class="dashboard-primary-button">
                    + Bagikan Resep
                </a>
            </div>

            <div class="welcome-decoration">
                <span>🍲</span>
                <small>Rasa Tradisi, Cerita Kita</small>
            </div>
        </section>

        {{-- Statistik --}}
        <section class="dashboard-stats">
            <div class="dashboard-stat-card">
                <span class="stat-icon">📝</span>
                <div>
                    <p>Konten Saya</p>
                    <h2>{{ $jumlahKonten ?? 0 }}</h2>
                </div>
            </div>

            <div class="dashboard-stat-card">
                <span class="stat-icon">❤️</span>
                <div>
                    <p>Total Disukai</p>
                    <h2>{{ $jumlahLike ?? 0 }}</h2>
                </div>
            </div>

            <div class="dashboard-stat-card">
                <span class="stat-icon">💬</span>
                <div>
                    <p>Total Komentar</p>
                    <h2>{{ $jumlahKomentar ?? 0 }}</h2>
                </div>
            </div>
        </section>

        {{-- Akses Cepat --}}
        <section class="dashboard-section">
            <div class="dashboard-section-heading">
                <div>
                    <span class="section-eyebrow">MENU UTAMA</span>
                    <h2>Jelajahi Aktivitasmu</h2>
                </div>
            </div>

            <div class="dashboard-menu-grid">
                <a href="{{ route('konten.create') }}" class="dashboard-menu-card">
                    <span>🍳</span>
                    <h3>Bagikan Resep</h3>
                    <p>Bagikan resep dan cerita kuliner tradisional.</p>
                </a>

                <a href="{{ route('konten.index') }}" class="dashboard-menu-card">
                    <span>📚</span>
                    <h3>Konten Saya</h3>
                    <p>Lihat dan kelola konten yang telah kamu bagikan.</p>
                </a>

                <a href="{{ route('pesan.index') }}" class="dashboard-menu-card">
                    <span>💌</span>
                    <h3>Pesan</h3>
                    <p>Terhubung dan berbincang dengan anggota komunitas.</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="dashboard-menu-card">
                    <span>👤</span>
                    <h3>Profil Saya</h3>
                    <p>Perbarui informasi dan foto profilmu.</p>
                </a>
            </div>
        </section>

        {{-- Konten Terbaru --}}
        <section class="dashboard-section">
            <div class="dashboard-section-heading">
                <div>
                    <span class="section-eyebrow">KOMUNITAS</span>
                    <h2>Konten Terbaru Saya</h2>
                </div>

                <a href="{{ route('konten.index') }}" class="dashboard-view-all">
                    Lihat Semua →
                </a>
            </div>

            @if(isset($kontenTerbaru) && $kontenTerbaru->count() > 0)
                <div class="dashboard-content-grid">
                    @foreach($kontenTerbaru as $konten)
                        <a href="{{ route('konten.show', $konten->id_konten) }}"
                           class="dashboard-content-card">

                            @if($konten->media)
                                <img
                                    src="{{ asset('storage/' . $konten->media) }}"
                                    alt="{{ $konten->judul }}"
                                >
                            @else
                                <div class="dashboard-content-placeholder">🍲</div>
                            @endif

                            <div class="dashboard-content-info">
                                <span>
                                    {{ $konten->kategori->nama_kategori ?? 'Kuliner' }}
                                </span>

                                <h3>{{ $konten->judul }}</h3>

                                <p>
                                    {{ Str::limit($konten->deskripsi, 85) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty">
                    <span>🥘</span>
                    <h3>Belum Ada Konten</h3>
                    <p>
                        Kamu belum membagikan resep atau cerita kuliner.
                        Yuk, mulai berbagi!
                    </p>
                    <a href="{{ route('konten.create') }}">
                        Buat Konten Pertama
                    </a>
                </div>
            @endif
        </section>

    </div>
</x-app-layout>
