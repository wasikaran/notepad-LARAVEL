<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class NoteController extends Controller
{
        use AuthorizesRequests;

    // Display index with notes and search
    public function index(Request $request)
    {
        $search = $request->input('search');

        $notesQuery = Note::where('user_id', Auth::id());

        if ($search) {
            $notesQuery->where('title', 'LIKE', "%$search%")
                       ->orWhere('body', 'LIKE', "%$search%");
        }

        $notes = $notesQuery->orderBy('created_at', 'desc')->get();

        return view('notes.index', compact('notes', 'search'));
    }

    // Show create note form
    public function create()
    {
        return view('notes.create');
    }

    // Store note
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'body' => 'required',
        ]);

        Note::create([
            'title'   => $request->title,
            'body' => $request->body,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('notes.index')->with('success', 'Note created successfully!');
    }

    // Show single note
    public function show(Note $note)
    {
        $this->authorize('view', $note);
        return view('notes.show', compact('note'));
    }

    // Show edit form
    public function edit(Note $note)
    {
        $this->authorize('update', $note);
        return view('notes.edit', compact('note'));
    }

    // Update note
    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $request->validate([
            'title'   => 'required|max:255',
            'body' => 'required',
        ]);

        $note->update($request->only('title', 'body'));

        return redirect()->route('notes.index')->with('success', 'Note updated successfully!');
    }

    // Delete note
    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully!');
    }
}
