@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>{{ $discussion->title }}</h2>

        @if ($discussion->image)
            <img src="{{ asset('storage/' . $discussion->image) }}" class="img-fluid mb-3" alt="Diskusi Image">
        @endif

        <p>{{ $discussion->body }}</p>
        <hr>

        <h4>Komentar</h4>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.discussions.edit', $discussion->id) }}" class="btn btn-sm btn-warning mb-3">Edit Diskusi</a>
        @endif

        {{-- Feedback & Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form komentar --}}
        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="discussion_id" value="{{ $discussion->id }}">
            <textarea name="body" class="form-control" rows="3" placeholder="Tulis pendapatmu..."></textarea>
            <button type="submit" class="btn btn-success mt-2">Kirim</button>
        </form>

        {{-- Daftar komentar --}}
        <div class="mt-4">
            @forelse ($discussion->comments->whereNull('parent_id') as $comment)
                <div class="border rounded p-3 mb-2 bg-light">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $comment->user->name }}</strong>
                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mt-2">{{ $comment->body }}</p>

                    {{-- Tampilkan reply jika ada --}}
                    @if ($comment->replies->count())
                        <div class="mt-3 ps-4 border-start">
                            @foreach ($comment->replies as $reply)
                                <div class="border rounded p-2 mb-2 bg-white">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $reply->user->name }}</strong>
                                        <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mt-2">{{ $reply->body }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Form reply (hanya sekali, di bawah komentar utama) --}}
                    <form action="{{ route('comments.store') }}" method="POST" class="mt-2">
                        @csrf
                        <input type="hidden" name="discussion_id" value="{{ $discussion->id }}">
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <textarea name="body" class="form-control" rows="2" placeholder="Balas komentar ini..."></textarea>
                        <button type="submit" class="btn btn-sm btn-primary mt-2">Kirim Balasan</button>
                    </form>

                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <!-- Tombol Balas -->
                        <a href="{{ route('comments.reply', $comment->id) }}"
                            class="btn btn-sm btn-outline-primary">Balas</a>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                            onsubmit="return confirm('Yakin mau hapus komentar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada komentar.</p>
            @endforelse
        </div>
    </div>
@endsection