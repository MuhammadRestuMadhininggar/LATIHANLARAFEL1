@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h2 class="text-center mb-4" data-aos="fade-down">Hubungi Saya</h2>

<div class="row justify-content-center">
    <div class="col-md-6" data-aos="zoom-in">
        <form class="shadow p-4 rounded bg-white">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" class="form-control" placeholder="Nama lengkap">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Email aktif">
            </div>
            <div class="mb-3">
                <label>Pesan</label>
                <textarea class="form-control" rows="4" placeholder="Tulis pesan..."></textarea>
            </div>
            <button class="btn btn-success w-100">Kirim</button>
        </form>
    </div>git init

</div>
@endsection
