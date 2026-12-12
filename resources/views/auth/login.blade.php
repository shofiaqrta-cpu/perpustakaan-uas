@extends('layouts.user')

@section('title', 'Login')

@section('content')

<section class="padding-large">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">

                <div class="bg-white shadow-sm rounded-4 p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="mb-2">Login Perpustakaan</h2>
                        <p class="text-muted">
                            Masuk menggunakan akun Admin atau Mahasiswa
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="mb-2">Email *</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control w-100 rounded-3 p-3"
                                value="{{ old('email') }}"
                                placeholder="contoh@perpustakaan.test"
                                required
                                autofocus
                            >
                        </div>

                        <div class="form-group mb-4">
                            <label class="mb-2">Password *</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control w-100 rounded-3 p-3"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-dark w-100 py-3">
                            Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-2">
                            Belum punya akun mahasiswa?
                            <a href="{{ route('register') }}">
                                Daftar di sini
                            </a>
                        </p>

                        <a href="{{ route('home') }}">
                            Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection
