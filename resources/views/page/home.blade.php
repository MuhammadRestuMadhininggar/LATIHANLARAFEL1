@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero text-center">
    <div class="hero-content" data-aos="zoom-in">
        <h1 class="display-4 fw-bold">Selamat Datang di Portofolio Saya</h1>
        <p class="lead">Membangun pengalaman web modern dengan Laravel, Bootstrap, dan sentuhan elegan.</p>
        <a href="{{ url('/service') }}" class="btn btn-warning btn-lg mt-3 shadow">Lihat Layanan</a>
    </div>
</div>

<section class="mt-5 text-center">
    <h3 data-aos="fade-up">Tentang Saya</h3>
    <p class="text-muted" data-aos="fade-up" data-aos-delay="200">
        Saya pengembang web yang berfokus pada pembuatan aplikasi cepat, responsif, dan user-friendly.
    </p>
    <img src="https://images.unsplash.com/photo-1581091012184-7ab44fbf7f36" 
         alt="Developer" class="img-fluid rounded shadow mt-3" width="450" data-aos="zoom-in">
</section>
@endsection
