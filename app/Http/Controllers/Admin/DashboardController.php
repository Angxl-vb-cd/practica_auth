<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Estadísticas globales para las tarjetas del panel
        $stats = [
            'total_posts'    => Post::count(),
            'total_users'    => User::count(),
            'total_comments' => Comment::count(),
        ];

        // 2. Registro de Auditoría: jalamos los posts más recientes con su autor original
        $auditLogs = Post::with('author')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'auditLogs'));
    }
}