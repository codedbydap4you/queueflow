@extends('layouts.app')

@section('title', 'Login Admin - QueueFlow')

@section('nav-actions')
    <a href="{{ route('home') }}" class="nav-link">Halaman Antrian</a>
@endsection

@section('content')
    <div class="login-wrapper">
        <div class="card">
            <h1 class="card-title">Login Admin QueueFlow</h1>
            <p class="page-desc" style="margin-bottom: 16px;">Masuk untuk mengelola pemanggilan antrian pasien.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="admin@queueflow.test"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
            </form>

            <div class="text-center mt-12">
                <a href="{{ route('home') }}" class="back-link">Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>
@endsection
