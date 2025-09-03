@extends('layouts.app')

@section('title', 'Edit Note')

@section('content')

<h1>Edit Note</h1>

<form method="POST" action="{{ route('notes.update', $note) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input 
            type="text" 
            name="title" 
            id="title" 
            class="form-control @error('title') is-invalid @enderror" 
            value="{{ old('title', $note->title) }}"
            required
        >
        @error('title')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="body" class="form-label">Content</label>
        <textarea 
            name="body" 
            id="body" 
            rows="5" 
            class="form-control @error('body') is-invalid @enderror" 
            required
        >{{ old('body', $note->body) }}</textarea>
        @error('body')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update Note</button>
    <a href="{{ route('notes.index') }}" class="btn btn-secondary ms-2">Cancel</a>
</form>

@endsection
