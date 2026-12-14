@extends('layout.main')

@section('title', 'Beranda')

@section('content')
<style>
    .hero-section {
        background: url('https://images.pexels.com/photos/2041540/pexels-photo-2041540.jpeg?auto=compress&cs=tinysrgb&h=750&w=1260') no-repeat center center;
        background-size: cover;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.7);
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }
    .hero-content {
        position: relative;
        background: rgba(255, 255, 255, 0.2);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        max-width: 700px;
        text-align: center;
        animation: fadeIn 1.5s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .cta-button {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 25px;
        background: rgba(255, 255, 255, 0.3);
        border: none;
        border-radius: 30px;
        color: white;
        font-size: 18px;
        text-decoration: none;
        transition: background 0.3s ease-in-out;
    }
    .cta-button:hover {
        background: rgba(255, 255, 255, 0.5);
    }
</style>

<section class="hero-section text-center">
    <div class="container hero-content">
        <h1>Tentang Aplikasi</h1>
        <p class="lead">Selamat datang di website Perpustakaan {{ $settingsData[5]->value }}. Aplikasi ini digunakan untuk mengelola perpustakaan di {{ $settingsData[5]->value }} yang dapat digunakan untuk mencari berbagai jenis buku serta meminjam buku.</p>
        <p class="lead">Alamat Institusi: {{ $settingsData[7]->value }}</p>
        @if (file_exists('storage/logo/logo.png'))
            <img src="{{ asset('storage/logo/logo.png') }}" height="100" class="mt-3 rounded shadow">
        @endif
    </div>
</section>
@endsection
