<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = auth()->user()->notes()->latest()->get();
        return view('notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Creates note and automatically sets user_id to logged-in user
        auth()->user()->notes()->create($request->only('title', 'content'));

        return back();
    }

    public function update(Request $request, Note $note)
    {
        // Block if note doesn't belong to logged-in user
        abort_if($note->user_id !== auth()->id(), 403);

        $request->validate([
            'title'   => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        $note->update($request->only('title', 'content'));

        return back();
    }

    public function destroy(Note $note)
    {
        // Block if note doesn't belong to logged-in user
        abort_if($note->user_id !== auth()->id(), 403);

        $note->delete();
        return back();
    }

    public function showNote()
    {
        return view('notes.showNote');
    }

    public function dashboard()
    {
        
        $notes = auth()->user()->notes()->latest()->get();
        return view('dashboard', compact('notes'));
    }
}