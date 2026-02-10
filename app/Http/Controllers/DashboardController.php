<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Menampilkan dashboard dengan tasks
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Hitung statistik
        $stats = [
            'total' => $user->tasks()->count(),
            'completed' => $user->tasks()->where('is_completed', true)->count(),
            'pending' => $user->tasks()->where('is_completed', false)->count(),
            'today' => $user->tasks()->whereDate('deadline', Carbon::today())->count(),
            'overdue' => $user->tasks()->where('deadline', '<', Carbon::today())
                ->where('is_completed', false)->count(),
        ];
        
        // Ambil filter dari request
        $filter = $request->get('filter', 'all');
        $priority = $request->get('priority', 'all');
        
        // Query tasks dengan filter
        $query = $user->tasks();
        
        if ($filter === 'today') {
            $query->whereDate('deadline', Carbon::today());
        } elseif ($filter === 'week') {
            $query->whereBetween('deadline', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        } elseif ($filter === 'completed') {
            $query->where('is_completed', true);
        } elseif ($filter === 'pending') {
            $query->where('is_completed', false);
        } elseif ($filter === 'overdue') {
            $query->where('deadline', '<', Carbon::today())
                  ->where('is_completed', false);
        }
        
        if ($priority !== 'all') {
            $query->where('priority', $priority);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'deadline');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);
        
        $tasks = $query->paginate(10);
        
        return view('dashboard.index', [
            'user' => $user,
            'stats' => $stats,
            'tasks' => $tasks,
            'filter' => $filter,
            'priority' => $priority,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        ]);
    }
}