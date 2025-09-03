<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    // Check if user can view note
    public function view(User $user, Note $note)
    {
        return $user->id === $note->user_id;
    }

    // Check if user can update note
    public function update(User $user, Note $note)
    {
        return $user->id === $note->user_id;
    }

    // Check if user can delete note
    public function delete(User $user, Note $note)
    {
        return $user->id === $note->user_id;
    }
}
