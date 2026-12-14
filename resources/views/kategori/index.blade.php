
<x-app-layout>
    <div class="content-page">

        <div class="page-heading">
            <div>
                <span class="section-eyebrow">JELAJAHI KULINER PIDIE</span>
                <h1>Kategori Kuliner</h1>
                <p>Jelajahi berbagai kategori makanan dan kekayaan kuliner tradisional Kabupaten Pidie.</p>
            </div>
        </div>

        <div class="content-list">

            @forelse ($kategori as $item)
                <article class="post-card">
                    <div class="post-body">
                        <span class="post-category">KATEGORI KULINER</span>

                        <h3>{{ $item->nama_kategori }}</h3>

                        <p>
                            {{ $item->deskripsi ?? 'Jelajahi berbagai resep dan cerita kuliner dalam kategori ini.' }}
                        </p>

                        <p class="post-meta">
                            {{ $item->konten_count }} konten kuliner
                        </p>

                        <a href="{{ route('konten.index', ['kategori' => $item->id_kategori]) }}"
                           class="read-more">
                            Jelajahi Kategori →
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty-content">
                    <div class="empty-icon">🍲</div>
                    <h3>Belum Ada Kategori</h3>
                    <p>Belum tersedia kategori kuliner untuk ditampilkan.</p>
                </div>
            @endforelse

        </div>

    </div>
</x-app-layout>
