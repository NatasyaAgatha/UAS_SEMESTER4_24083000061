@extends('layouts.app')

@section('title', 'Detail List')

@section('content')

<style>
    main.content-box {
        background-color: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
</style>

<div class="rounded shadow w-100" style="
    background-image: url('{{ asset('images/Lihats.png') }}'); 
    background-size: cover; 
    background-position: top right; 
    background-repeat: no-repeat;
    min-height: 500px;
">
    
    <div class="p-4 p-md-5" style="position: relative; z-index: 2;">
        <h2 class="fw-bold">{{ $post->title }}</h2>
        <p class="text-muted">
            Status: {{ $post->status }} | Dibuat: {{ $post->created_at->format('d-m-Y H:i') }}
        </p>

        
        <div class="p-3 mb-4 border rounded me-md-5" style="background-color: rgba(255, 255, 255, 0.85); box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <p style="white-space: pre-line; margin-bottom: 0;">{{ $post->body }}</p>
        </div>

        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

</div>
@endsection