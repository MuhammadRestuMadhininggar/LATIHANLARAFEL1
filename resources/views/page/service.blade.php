@extends('layouts.app')

@section('title', 'Service')

@section('content')
<h2 class="text-center mb-5" data-aos="fade-down">Layanan Saya</h2>
<div class="row text-center g-4">
    <div class="col-md-4" data-aos="fade-up">
        <div class="card p-4 shadow-sm text-center">
        <img src="{{ asset('IMG/CNC.jpeg') }}" 
             alt="Maintenance" 
             class="img-fluid mb-3" 
             style="width: 400px; height: 400px;">
            <h4>CNC maintenance & Programer</h4>
            <p>Mampu mengoprasikan mesin CNC dan membuat program serta bisa melakukan perawatan mesin.</p>
        </div>
    </div>
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
        <div class="card p-4 shadow-sm text-center">
        <img src="{{ asset('IMG/PLC.jpeg') }}" 
             alt="Maintenance" 
             class="img-fluid mb-3" 
             style="width: 400px; height: 400px;">
            <h4>PLC maintenance & program</h4>
            <p>Membuat logika kerja plc dan melakukan perawatan komponen hardware plc.</p>
        </div>
    </div>
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card p-4 shadow-sm text-center">
        <img src="{{ asset('IMG/mancing.jpeg') }}" 
             alt="Maintenance" 
             class="img-fluid mb-3" 
             style="width: 400px; height: 400px;">
            <h4>Mancing</h4>
            <p>Siap membantai semua populasi ikan dan siap menirima inpo macing .</p>
        </div>
    </div>
</div>
@endsection
