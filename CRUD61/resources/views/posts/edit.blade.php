@extends('layouts.app')

@section('title', 'Edit Post')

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
    min-height: 600px;
">

    <div class="p-4 p-md-5 d-flex justify-content-center align-items-center" style="position: relative; z-index: 2; height: 100%;">

        <div class="w-100" style="max-width: 800px;">
            
            <h2 class="fw-bold mb-4 text-center">Edit List</h2>

            
            <div class="p-4 mb-3 border rounded shadow-sm" style="background-color: rgba(255, 255, 255, 0.85);">
                
                <form action="{{ route('posts.update', $post->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">Judul</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label fw-medium">Isi</label>
                        
                        <textarea class="form-control" id="body" name="body" rows="6" required>{{ old('body', $post->body) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="published" {{ (old('status', $post->status) == 'published') ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ (old('status', $post->status) == 'draft') ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="submit" class="btn text-white px-4 fw-medium shadow-sm" style="background-color: #57a8ff; border: none;">Update</button>
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary px-4 fw-medium shadow-sm">Batal</a>
                    </div>
                </form>

            </div>
        </div>

    </div>

</div>
@endsection