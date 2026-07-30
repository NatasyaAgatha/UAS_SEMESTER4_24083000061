@extends('layouts.app')

@section('title', 'BookList')

@section('content')
<style>
    main.content-box {
        background-color: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
    
    .table {
        background-color: transparent !important; 
    }
    .table th, .table td {
        background-color: transparent !important;
    }
</style>


<div class="rounded shadow w-100" style="
    background-image: url('{{ asset('images/Lihats.png') }}'); 
    background-size: cover; 
    background-position: top right; 
    background-repeat: no-repeat;
    min-height: 600px;
">
    
    <div class="p-4 p-md-5" style="position: relative; z-index: 2; height: 100%;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            
            <img src="{{ asset('images/Daftar Posts.png') }}" alt="Daftar Post" style="height: 110px; object-fit: contain; border: none; background: transparent;">
            
            <a href="{{ route('posts.create') }}" class="btn fw-bold rounded-pill px-4 shadow-sm" style="background-color: #ffe2f4; color: #53afdd; border: none;">
    <i class="fa-solid fa-plus me-1"></i> Add List
</a>
</a>
            </a>
            
        </div>

        
        <div class="p-4 border rounded w-100" style="background-color: rgba(255, 255, 255, 0.85); box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="border-bottom: 2px solid #98ccfa;">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $post->title }}</td>
                            <td>
                                @if($post->status == 'published')
                                    <span class="badge bg-success rounded-pill px-3 py-2">Published</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">Draft</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $post->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm text-white px-3 shadow-sm">Lihat</a>
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm text-white px-3 shadow-sm">Edit</a>
                                
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus post ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada list yang ditambahkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection