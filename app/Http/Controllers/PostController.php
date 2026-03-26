<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Menampilkan daftar postingan milik user yang sedang login.
     */
  public function index(Request $request)
{
    $user = Auth::user();
    $query = Post::where('user_id', $user->id);

    // Filter Platform
    if ($request->platform) {
        $query->where('platform', $request->platform);
    }

    $posts = $query->orderBy('upload_date', 'desc')->get();
    
    // Ambil daftar unik platform yang pernah diposting untuk dropdown
    $availablePlatforms = Post::where('user_id', $user->id)->distinct()->pluck('platform');

    return view('user.posts.index', compact('posts', 'availablePlatforms'));
}
}