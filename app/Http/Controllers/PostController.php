<?php

namespace App\Http\Controllers;

use App\Models\Post;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // pakai view 'event' sesuai nama file yang kamu kirim tadi
        return view('user-role.event.event', compact('posts'));
    }

    public function adminIndex()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();

        return view('admin-role.event', compact('posts'));
    }
}
