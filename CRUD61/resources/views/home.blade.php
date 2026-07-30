@extends('layouts.app')

@section('title', 'Home - BookList')

@section('content')

<div class="text-center mx-auto mt-4" style="max-width: 800px;">
    <h1 class="fw-bold mb-3">Selamat Datang! <i class="fa-solid fa-heart text-danger"></i></h1>
    
    <p class="fs-5 text-muted">Selamat datang di BookList!<br>List buku yang sudah kamu baca!!</p>
    
    <a href="{{ route('posts.index') }}" class="btn btn-primary mt-4 px-4 py-2 fw-bold rounded-pill">
        <i class="fa-solid fa-list me-2"></i> Lihat Daftar Buku
    </a>
</div>
@endsection