<x-app-layout>
    <div class="content-page upload-page">

        <div class="page-heading">
            <span class="section-eyebrow">KOMUNITAS RUMOH RASA</span>
            <h1>Bagikan Cerita Kulinermu</h1>
            <p>
                Setiap resep punya cerita. Bagikan kelezatan dan warisan
                kuliner tradisional Kabupaten Pidie bersama komunitas.
            </p>
        </div>

        <div class="upload-layout">

            <div class="form-card upload-form-card">
                <div class="upload-card-heading">
                    <div>
                        <span class="section-eyebrow">KONTEN BARU</span>
                        <h2>Informasi Kuliner</h2>
                        <p>Lengkapi informasi berikut untuk membagikan konten.</p>
                    </div>
                    <span class="upload-heading-icon">🍲</span>
                </div>

                <form action="{{ route('konten.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="form-group">
                        <label for="judul">Nama Kuliner / Judul Resep</label>
                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            value="{{ old('judul') }}"
                            placeholder="Contoh: Kuah Beulangong"
                            required
                        >
                        @error('judul')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_kategori">Kategori Kuliner</label>
                        <select id="id_kategori" name="id_kategori" required>
                            <option value="">Pilih kategori kuliner</option>

                            @foreach ($kategori as $item)
                                <option
                                    value="{{ $item->id_kategori }}"
                                    {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}
                                >
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('id_kategori')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Cerita dan Cara Membuat</label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="8"
                            placeholder="Ceritakan bahan-bahan, langkah memasak, sejarah, atau keunikan kuliner ini..."
                            required
                        >{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="media">Foto atau Video Kuliner</label>

                        <div class="upload-file-area">
                            <span class="upload-file-icon">📷</span>
                            <strong>Pilih foto atau video kulinermu</strong>
                            <p>JPG, JPEG, PNG, MP4, atau MOV · Maksimal 20 MB</p>

                            <input
                                type="file"
                                id="media"
                                name="media"
                                accept=".jpg,.jpeg,.png,.mp4,.mov"
                                required
                            >

                            <label for="media" class="choose-file-button">
                                Pilih File
                            </label>

                            <span id="file-name" class="selected-file-name">
                                Belum ada file dipilih
                            </span>
                        </div>

                        @error('media')
                            <small class="error-message">{{ $message }}</small>
                        @enderror

                        <div id="media-preview" class="media-preview"></div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('konten.index') }}" class="btn-secondary">
                            Batal
                        </a>

                        <button type="submit" class="btn-primary">
                            Publikasikan Konten →
                        </button>
                    </div>

                </form>
            </div>

            <aside class="upload-information">
                <div class="upload-info-card">
                    <span class="upload-info-icon">🌿</span>
                    <h3>Bagikan Warisan Rasa</h3>
                    <p>
                        Resep tradisional adalah bagian dari identitas
                        budaya yang perlu dijaga dan diwariskan.
                    </p>
                </div>

                <div class="upload-tips-card">
                    <h3>Tips Membagikan Konten</h3>

                    <div class="upload-tip">
                        <span>01</span>
                        <p>Gunakan judul yang jelas dan mudah dikenali.</p>
                    </div>

                    <div class="upload-tip">
                        <span>02</span>
                        <p>Ceritakan bahan dan proses memasak secara lengkap.</p>
                    </div>

                    <div class="upload-tip">
                        <span>03</span>
                        <p>Gunakan foto atau video kuliner yang menarik.</p>
                    </div>

                    <div class="upload-tip">
                        <span>04</span>
                        <p>Bagikan cerita asli tentang kuliner tersebut.</p>
                    </div>
                </div>
            </aside>

        </div>
    </div>

    <script>
        const mediaInput = document.getElementById('media');
        const fileName = document.getElementById('file-name');
        const preview = document.getElementById('media-preview');

        mediaInput.addEventListener('change', function () {
            preview.innerHTML = '';

            if (!this.files.length) {
                fileName.textContent = 'Belum ada file dipilih';
                return;
            }

            const file = this.files[0];
            fileName.textContent = file.name;

            const url = URL.createObjectURL(file);

            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = url;
                img.alt = 'Preview foto kuliner';
                preview.appendChild(img);
            } else if (file.type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = url;
                video.controls = true;
                preview.appendChild(video);
            } else {
                URL.revokeObjectURL(url);
                fileName.textContent = 'Format file tidak didukung';
            }
        });
    </script>
</x-app-layout>
