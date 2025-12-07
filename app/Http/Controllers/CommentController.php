<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'body' => 'required|string',
            'discussion_id' => 'required|exists:discussions,id',
            'parent_id' => 'nullable|exists:comments,id',
        ]);
        Comment::create([
            'user_id' => Auth::id(),
            'discussion_id' => $request->discussion_id,
            'body' => $request->body,
            'parent_id' =>$request->filled('parent_id') ? $request->parent_id : null,
        ]);

        return redirect()->route('discussions.show', $request->discussion_id)->with('success', 'komentar sudah terkirim!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if (Auth::id() !== $comment->user_id && Auth::user()->role !== 'admin') {
            return back()->with('error', 'Kamu tidak punya izin untuk menghapus komentar ini.');
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    public function reply($id)
    {
        $comment = Comment::findOrFail($id);
        // Tampilkan reply
        return view('comments.reply', compact('comment'));
    }
}
