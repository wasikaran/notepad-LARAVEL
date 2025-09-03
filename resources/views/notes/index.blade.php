@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="mb-4">Your Notes</h1>

<!-- Search Bar -->
<form action="{{ route('notes.index') }}" method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search notes..." value="{{ request('search') }}">
        <button class="btn btn-primary" type="submit">Search</button>
    </div>
</form>

@if($notes->count() == 0)
    <p>No notes found.</p>
@else
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($notes as $note)
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $note->title }}</h5>
                    <p class="card-text text-truncate" style="max-height: 4.5em; overflow: hidden;">{{ $note->body }}</p>
                    <small class="text-muted">Created: {{ $note->created_at->format('d M, Y') }}</small>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('notes.show', $note) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
