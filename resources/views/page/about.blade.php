@extends('layouts.app')

@section('title', 'About Me')

@section('content')
<section class="text-center" data-aos="fade-down">
    <h2 class="mb-4 fw-bold">Tentang Saya</h2>
    <p class="text-muted mb-5">
        Halo! Saya <strong>Restu Madhininggar</strong>, seorang pengembang web yang berfokus pada pembuatan
        website modern, cepat, dan responsif menggunakan <strong>Laravel</strong>, <strong>HTML5</strong>,
        <strong>CSS3</strong>, dan <strong>JavaScript</strong>.  
        Saya percaya bahwa desain yang baik dan performa yang tinggi adalah kunci dari pengalaman pengguna yang luar biasa.
    </p>

    <div class="row justify-content-center align-items-center">
        <div class="col-md-5 mb-4" data-aos="fade-right">
            <img src="IMG/me.jpeg"
                 alt="About Me" class="img-fluid rounded shadow-lg"
                 style="width: 300px; height: 400px;">
        </div>
        <div class="col-md-6 text-start" data-aos="fade-left">
            <h4 class="fw-semibold mb-3">Profil Singkat</h4>
            <ul class="list-unstyled lh-lg">
                <li><i class="bi bi-person-fill text-primary"></i> Nama: <strong>Muhammad Restu Madhininggar</strong></li>
                <li><i class="bi bi-mortarboard text-primary"></i> Mahasiswa Politeknik ATMI Surakarta</li>
                <li><i class="bi bi-geo-alt-fill text-primary"></i> Lokasi: Indonesia</li>
                <li><i class="bi bi-laptop text-primary"></i> Bidang: Engineering</li>
                <li><i class="bi bi-envelope text-primary"></i> Email: <a href="mailto:muhrestumadhininggar@gmail.com">muhrestumadhininggar@gmail.com</a></li>
            </ul>

            <a href="{{ url('/contact') }}" class="btn btn-outline-primary mt-3">Hubungi Saya</a>
        </div>
    </div>
</section>

<hr class="my-5">

<section class="text-center" data-aos="fade-up">
    <h3 class="fw-bold mb-4">Kemampuan Saya</h3>
    <div class="row justify-content-center g-4">
        <div class="col-md-3 col-6">
            <div class="card shadow-sm p-3 border-0">
                <i class="bi bi-code-slash display-5 text-primary mb-2"></i>
                <h5>Frontend</h5>
                <p class="text-muted">HTML, CSS, Bootstrap, JavaScript</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card shadow-sm p-3 border-0">
                <i class="bi bi-server display-5 text-success mb-2"></i>
                <h5>Backend</h5>
                <p class="text-muted">Laravel, PHP, MySQL</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card shadow-sm p-3 border-0">
                <i class="bi bi-brush display-5 text-danger mb-2"></i>
                <h5>PLC</h5>
                <p class="text-muted">Mitsubishi, Seamens, Omron</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card shadow-sm p-3 border-0">
                <i class="bi bi-rocket-takeoff display-5 text-warning mb-2"></i>
                <h5>Mancing</h5>
                <p class="text-muted">Nila, Baramundi, glatama lele, bawal</p>
            </div>
        </div>
    </div>
</section>

<hr class="my-5">

<section class="text-center" data-aos="zoom-in">
    <h3 class="fw-bold mb-3">Visi & Misi</h3>
    <p class="text-muted">
        Visi saya adalah menjadi enginer profesional yang tidak hanya fokus pada teknologi,
        tetapi juga pada pengalaman hidup yang bermakna.  
        Misi saya adalah terus belajar, berinovasi, dan menciptakan solusi digital yang bermanfaat bagi banyak orang.
    </p>
</section>
@endsection
