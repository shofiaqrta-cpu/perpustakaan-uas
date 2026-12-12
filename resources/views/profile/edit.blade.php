@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')

<section class="padding-large">
    <div class="container">

        <!-- HEADER PROFIL -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="section-title mb-2">
                    Profil Saya
                </h2>

                <p style="color: #6c6265;">
                    Kelola informasi akun dan data pribadi kamu.
                </p>
            </div>
        </div>


        <div class="row justify-content-center">

            <div class="col-lg-8 col-md-10">

                <div class="border rounded-3 p-4 p-md-5">

                    <!-- INFORMASI AKUN -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                        <div>
                            <h4 class="mb-1">
                                Informasi Akun
                            </h4>

                            <p class="small mb-0"
                                style="color: #6c6265;">
                                Perbarui data akun perpustakaan kamu.
                            </p>
                        </div>

                        <span class="badge rounded-pill px-3 py-2 mt-2 mt-md-0"
                            style="background-color: #FCE8EC; color: #B83E59;">
                            {{ $user->role }}
                        </span>

                    </div>


                    <!-- NOTIFIKASI BERHASIL -->
                    @if (session('success'))
                        <div class="alert alert-success rounded-3">
                            {{ session('success') }}
                        </div>
                    @endif


                    <!-- NOTIFIKASI VALIDASI -->
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">

                            <strong>
                                Periksa kembali data yang kamu masukkan.
                            </strong>

                            <ul class="mb-0 mt-2 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif


                    <!-- FORM EDIT PROFIL -->
                    <form action="{{ route('profile.update') }}" method="POST">

                        @csrf
                        @method('PUT')


                        <!-- NAMA LENGKAP -->
                        <div class="mb-3">

                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                        </div>


                        <!-- NIM DAN NO HP -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="nim" class="form-label fw-semibold">
                                    NIM
                                </label>

                                <input
                                    type="text"
                                    id="nim"
                                    name="nim"
                                    class="form-control"
                                    value="{{ old('nim', $user->nim) }}"
                                    placeholder="Masukkan NIM"
                                    required
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label for="phone" class="form-label fw-semibold">
                                    No. HP
                                </label>

                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone', $user->phone) }}"
                                    placeholder="Masukkan nomor HP"
                                    required
                                >

                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div class="mb-4">

                            <label for="email" class="form-label fw-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                placeholder="Masukkan email"
                                required
                            >

                        </div>


                        <!-- PEMBATAS PASSWORD -->
                        <div class="border-top pt-4 mt-2 mb-3">

                            <h5 class="mb-2">
                                Ubah Password
                            </h5>

                            <p class="small mb-0"
                                style="color: #6c6265;">
                                Kosongkan kedua kolom jika tidak ingin mengganti password.
                            </p>

                        </div>


                        <!-- PASSWORD BARU -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="password" class="form-label fw-semibold">
                                    Password Baru
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan password baru"
                                    autocomplete="new-password"
                                >

                            </div>


                            <div class="col-md-6 mb-4">

                                <label for="password_confirmation" class="form-label fw-semibold">
                                    Konfirmasi Password Baru
                                </label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password baru"
                                    autocomplete="new-password"
                                >

                            </div>

                        </div>


                        <!-- TOMBOL SIMPAN -->
                        <div class="d-grid">

                            <button type="submit" class="btn btn-dark py-3">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>


                    <!-- AKSI BAGIAN BAWAH -->
                    <div class="border-top mt-4 pt-4">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <a href="{{ route('home') }}"
                                class="text-decoration-none"
                                style="color: #6c6265;">
                                ← Kembali ke Beranda
                            </a>


                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button type="submit"
                                    class="btn btn-outline-danger btn-sm">
                                    Logout
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection