@extends('layouts.app')

@section('title', 'View Note')

@section('content')

<h1>{{ $note->title }}</h1>

<p>{{ $note->body }}</p>

<p><small class="text-muted">Created at: {{ $note->created_at->format('d M, Y H:i') }}</small></p>

<a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">Edit</a>
<a href="{{ route('notes.index') }}" class="btn btn-secondary ms-2">Back to Notes</a>

<form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this note?');">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Delete</button>
</form>

@endsection
