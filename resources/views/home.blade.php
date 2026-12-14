
<x-app-layout>
    <div class="home-page">

        <!-- WELCOME HERO -->
        <section class="welcome-banner">
            <div class="welcome-content">
                <span class="welcome-tag">WELCOME TO RUMOH RASA</span>

                <h1>Setiap Rasa Punya Cerita,<br>Setiap Resep Punya Warisan.</h1>

                <p>
                    Temukan, bagikan, dan lestarikan kekayaan kuliner
                    tradisional Kabupaten Pidie bersama komunitas.
                </p>

                <a href="/konten/create" class="welcome-button">
                    + Bagikan Cerita Kuliner
                </a>
            </div>

            <div class="welcome-decoration">🍃</div>
        </section>

        <!-- CATEGORY SECTION -->
        <section class="home-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">JELAJAHI RASA</span>
                    <h2>Kategori Kuliner</h2>
                </div>

                <a href="/kategori" class="see-all">Lihat Semua →</a>
            </div>

            <div class="category-grid">
                @forelse ($kategori as $item)
                    <a href="{{ url('/kategori/' . $item->id_kategori) }}"
                       class="category-card">
                        <span class="category-symbol">🍲</span>
                        <strong>{{ $item->nama_kategori }}</strong>
                        <small>{{ $item->konten_count }} konten</small>
                    </a>
                @empty
                    <p class="empty-message">
                        Belum ada kategori kuliner.
                    </p>
                @endforelse
            </div>
        </section>

        <!-- LATEST POSTS -->
        <section class="home-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">DARI KOMUNITAS</span>
                    <h2>Cerita Kuliner Terbaru</h2>
                    <p class="section-description">
                        Resep dan dokumentasi kuliner yang dibagikan anggota komunitas.
                    </p>
                </div>

                <a href="/konten" class="see-all">Jelajahi Semua →</a>
            </div>

            <div class="post-grid">
                @forelse ($kontenTerbaru as $konten)
                    <article class="post-card">

                        <a href="{{ url('/konten/' . $konten->id_konten) }}"
                           class="post-image">

                            @if ($konten->media)
                                @php
                                    $extension = strtolower(
                                        pathinfo($konten->media, PATHINFO_EXTENSION)
                                    );
                                @endphp

                                @if (in_array($extension, ['mp4', 'mov']))
                                    <video
                                        src="{{ asset('storage/' . $konten->media) }}"
                                        muted
                                        preload="metadata">
                                    </video>
                                    <span class="media-label">▶ VIDEO</span>
                                @else
                                    <img
                                        src="{{ asset('storage/' . $konten->media) }}"
                                        alt="{{ $konten->judul }}">
                                @endif
                            @else
                                <div class="post-image-placeholder">🍛</div>
                            @endif

                        </a>

                        <div class="post-content">

                            <span class="post-category">
                                {{ $konten->kategori->nama_kategori ?? 'Kuliner Pidie' }}
                            </span>

                            <h3>
                                <a href="{{ url('/konten/' . $konten->id_konten) }}">
                                    {{ $konten->judul }}
                                </a>
                            </h3>

                            <p class="post-description">
                                {{ \Illuminate\Support\Str::limit($konten->deskripsi, 100) }}
                            </p>

                            <div class="post-author">
                                <div class="author-avatar">
                                    {{ strtoupper(substr($konten->pengguna->name ?? 'U', 0, 1)) }}
                                </div>

                                <div>
                                    <strong>
                                        {{ $konten->pengguna->name ?? 'Pengguna' }}
                                    </strong>
                                    <small>
                                        {{ $konten->tanggal_upload
                                            ? \Carbon\Carbon::parse($konten->tanggal_upload)->translatedFormat('d M Y')
                                            : '' }}
                                    </small>
                                </div>
                            </div>

                        </div>
                    </article>
                @empty
                    <div class="empty-post">
                        <span>🍃</span>
                        <h3>Belum Ada Cerita Kuliner</h3>
                        <p>
                            Jadilah orang pertama yang membagikan resep
                            atau cerita kuliner tradisional Pidie.
                        </p>
                        <a href="/konten/create" class="primary-button">
                            Bagikan Konten Pertama
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- COMMUNITY BANNER -->
        <section class="community-banner">
            <div>
                <span>BERSAMA MELESTARIKAN BUDAYA</span>
                <h2>Warisan Kuliner Pidie,<br>Cerita Kita Bersama.</h2>
                <p>
                    Satu resep, satu cerita, dan satu langkah
                    untuk menjaga kekayaan kuliner daerah.
                </p>
            </div>

            <div class="community-icon">🌾</div>
        </section>

    </div>
</x-app-layout>
