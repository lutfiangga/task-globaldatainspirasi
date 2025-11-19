<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $tasksQuery = $user->isAdmin() 
            ? Task::query() 
            : $user->tasks();

        $stats = [
            'total' => $tasksQuery->count(),
            'pending' => (clone $tasksQuery)->where('status', 'pending')->count(),
            'in_progress' => (clone $tasksQuery)->where('status', 'in_progress')->count(),
            'completed' => (clone $tasksQuery)->where('status', 'completed')->count(),
        ];

        $recentTasks = (clone $tasksQuery)
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentTasks'));
    }
}
