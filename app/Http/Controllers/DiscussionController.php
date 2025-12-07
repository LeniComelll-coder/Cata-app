<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    // menampilkan semua diskusi
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $discussions = Discussion::with('user', 'comments')->latest()->paginate(9);

            $adminDashboardData = [
                'totalUsers' => \App\Models\User::count(),
                'totalDiscussions' => Discussion::count(),
                'pendingReports' => 0,
            ];
            $latestDiscussions = Discussion::with('user')->latest()->take(3)->get();
            return view('dashboard.index', compact('discussions', 'adminDashboardData', 'latestDiscussions'));
        } else {
            $discussions = Auth::user()->discussions()->with('comments')->latest()->paginate(9);
        }
        return view('dashboard.index', compact('discussions'));
    }

    // form untuk buat diskusi baru
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'kamu tak punya akses');
        }
        return view('discussions.create');
    }

    // simpan diskusi baru
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required',
            'image_url' => 'nullable|url'
        ]);
        Discussion::create([
            'title' => $request->title,
            'body' => $request->body,
            'image_url' => $request->image_url,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard.index')
            ->with('success', 'Diskusi baru sudah ditambahkan.');
    }

    // detail dari diskusi tertentu
    public function show(Discussion $discussion)
    {
        $discussion->load([
            'comments.replies.user', // untuk nested reply dan nama user
            'comments.user'          // untuk nama user komentar utama
        ]);
        return view('discussions.show', compact('discussion'));
    }

    // form edit diskusi
    public function edit(Discussion $discussion)
    {
        if (Auth::id() !== $discussion->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'kamu tidak punya akses untuk edit diskusi ini.');
        }
        return view('admin.discussions.edit', compact('discussion'));
    }

    // update data diskusi
    public function update(Request $request, Discussion $discussion)
    {
        if (Auth::id() !== $discussion->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'kamu tidak punya akses untuk update diskusi ini.');
        }
        $request->validate([
            'title' => 'required|max:255',
            'body'  => 'required|string',
            'image' => 'nullable|image|mimes:jpg, jpeg, png|max::2048',
        ]);

        $discussion->update([
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect()->route('admin.discussions.show', $discussion->id)
            ->with('success', 'Diskusi sudah diupdate.');
    }

    // hapus diskusi
    public function destroy(Discussion $discussion)
    {
        if (Auth::id() !== $discussion->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'kamu tidak punya akses untuk menghapus diskusi ini.');
        }
        $discussion->delete();
        return back()->with('success', 'Diskusi sudah dihapus.');
    }
}
