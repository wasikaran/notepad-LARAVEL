@extends('layouts.app')

@section('title', 'Create Note')

@section('content')

<h1>Create a New Note</h1>

<form method="POST" action="{{ route('notes.store') }}">
    @csrf

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input 
            type="text" 
            name="title" 
            id="title" 
            class="form-control @error('title') is-invalid @enderror" 
            value="{{ old('title') }}"
            required
        >
        @error('title')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea 
            name="body" 
            id="body" 
            rows="5" 
            class="form-control @error('content') is-invalid @enderror" 
            required
        >{{ old('content') }}</textarea>
        @error('content')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Save Note</button>
    <a href="{{ route('notes.index') }}" class="btn btn-secondary ms-2">Cancel</a>
</form>

@endsection
