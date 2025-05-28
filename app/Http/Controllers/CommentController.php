<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Menampilkan semua komentar untuk suatu thread
    public function show($threadId)
    {
        // Mengambil semua komentar utama dari thread tertentu, termasuk balasan
        $comments = Comment::where('thread_id', $threadId)
            ->whereNull('parent_id')  // Hanya mengambil komentar utama
            ->with('replies')  // Memuat relasi balasan
            ->get();

        return view('comments.show', compact('comments'));
    }

    // Menyimpan komentar baru (baik komentar utama maupun balasan)
    public function store(Request $request)
    {
        $request->validate([
            'comment' => 'required',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'thread_id' => $request->thread_id,
            'parent_id' => $request->parent_id, // bisa null
            'comment' => $request->comment,
        ]);

        // Jika request-nya AJAX, kirim data JSON
        if ($request->ajax()) {
            return response()->json([
                'user' => $comment->user->username,
                // 'photo' => $comment->user->photo,
                'photo' => base64_encode($comment->user->photo),
                'comment' => $comment->comment,
                'comment_id' => $comment->id,
            ]);
        }

        return back();
    }

}

