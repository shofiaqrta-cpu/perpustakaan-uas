@extends('admin.layout')

@section('title', 'Edit Buku')

@section('content')

<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1 fw-bold">Edit Buku</h3>
            <p class="text-muted mb-0">
                Perbarui informasi dan cover buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('admin.books.index') }}"
           class="btn btn-outline-secondary">
            ← Kembali
        </a>
    </div>

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang kamu masukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('admin.books.update', $book) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Judul dan penulis --}}
                <div class="row g-3 mb-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Judul Buku
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title', $book->title) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Penulis
                        </label>

                        <input type="text"
                               name="author"
                               class="form-control"
                               value="{{ old('author', $book->author) }}"
                               required>
                    </div>

                </div>

                {{-- Kategori dan stok --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Kategori
                        </label>

                        <select name="category_id"
                                class="form-select"
                                required>

                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Stok Buku
                        </label>

                        <input type="number"
                               name="stock"
                               class="form-control"
                               min="0"
                               value="{{ old('stock', $book->stock) }}"
                               required>
                    </div>

                </div>

                <hr class="my-4">

                {{-- Bagian cover --}}
                <h5 class="fw-bold mb-3">Cover Buku</h5>

                <div class="row g-4 align-items-start">

                    {{-- Cover saat ini --}}
                    <div class="col-md-4 col-lg-3">
                        <label class="form-label fw-semibold">
                            Cover Saat Ini
                        </label>

                        <div class="border rounded-3 p-3 text-center bg-light">

                            @if ($book->cover)
                                <img
                                    src="{{ asset('storage/' . $book->cover) }}"
                                    alt="Cover {{ $book->title }}"
                                    id="currentCover"
                                    class="img-fluid rounded shadow-sm"
                                    style="width: 150px; height: 210px; object-fit: contain; background: white;">
                            @else
                                <div class="py-5 text-muted">
                                    Belum ada cover.
                                </div>
                            @endif

                        </div>
                    </div>

                    {{-- Upload cover baru --}}
                    <div class="col-md-8 col-lg-9">

                        <label class="form-label fw-semibold">
                            Pilih Cover Baru
                        </label>

                        <input
                            type="file"
                            name="cover"
                            id="coverInput"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted d-block mt-2">
                            Format JPG, JPEG, PNG, atau WebP.
                            Ukuran maksimal 2 MB.
                        </small>

                        <small class="text-muted d-block">
                            Kosongkan jika tidak ingin mengganti cover lama.
                        </small>

                        {{-- Preview cover baru --}}
                        <div id="previewContainer"
                             class="mt-3"
                             style="display: none;">

                            <p class="fw-semibold mb-2">
                                Preview Cover Baru:
                            </p>

                            <img
                                id="coverPreview"
                                src=""
                                alt="Preview cover baru"
                                class="img-thumbnail"
                                style="width: 150px; height: 210px; object-fit: contain; background: white;">

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi Singkat
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="form-control"
                        placeholder="Masukkan deskripsi singkat buku...">{{ old('description', $book->description) }}</textarea>
                </div>

                {{-- Tombol --}}
                <div class="d-flex flex-wrap gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.books.index') }}"
                       class="btn btn-light border px-4">
                        Batal
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    const coverInput = document.getElementById('coverInput');
    const previewContainer = document.getElementById('previewContainer');
    const coverPreview = document.getElementById('coverPreview');

    coverInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            previewContainer.style.display = 'none';
            coverPreview.src = '';
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Pilih gambar JPG, JPEG, PNG, atau WebP.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            coverPreview.src = event.target.result;
            previewContainer.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });
</script>
@endpush