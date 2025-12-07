@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">membalas komen</div>
                <div class="card-body">
                    <div class="mb-3 p-3 bg-light rounded">
                        <strong>Original Comment:</strong>
                        <p class="mb-0 mt-2">{{ $comment->body }}</p>
                        <small class="text-muted">by {{ $comment->user->name }}</small>
                    </div>
                    
                    <form action="{{ route('comments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="discussion_id" value="{{ $comment->discussion_id }}">
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        
                        <div class="mb-3">
                            <label for="body" class="form-label">Balasan mu</label>
                            <textarea class="form-control" id="body" name="body" rows="4" required></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('discussions.show', $comment->discussion_id) }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">kirim balasan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection