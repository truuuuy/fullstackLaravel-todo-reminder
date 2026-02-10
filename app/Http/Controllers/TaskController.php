<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    // Tampilkan semua tasks
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $query = $user->tasks()->with('user');
        
        // Filter berdasarkan status
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'today':
                    $query->whereDate('deadline', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('deadline', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ]);
                    break;
                case 'completed':
                    $query->where('is_completed', true);
                    break;
                case 'pending':
                    $query->where('is_completed', false);
                    break;
                case 'overdue':
                    $query->where('deadline', '<', Carbon::today())
                          ->where('is_completed', false);
                    break;
            }
        }
        
        // Filter berdasarkan priority
        if ($request->has('priority') && $request->priority != 'all') {
            $query->where('priority', $request->priority);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $tasks = $query->paginate(10);
        
        return response()->json($tasks);
    }
    
    // Tampilkan task untuk dashboard
    public function dashboardTasks()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $stats = [
            'total' => $user->tasks()->count(),
            'completed' => $user->tasks()->where('is_completed', true)->count(),
            'pending' => $user->tasks()->where('is_completed', false)->count(),
            'today' => $user->tasks()->whereDate('deadline', Carbon::today())->count(),
            'overdue' => $user->tasks()->where('deadline', '<', Carbon::today())
                ->where('is_completed', false)->count(),
        ];
        
        $todayTasks = $user->tasks()
            ->whereDate('deadline', Carbon::today())
            ->where('is_completed', false)
            ->orderBy('priority', 'desc')
            ->limit(5)
            ->get();
            
        $upcomingTasks = $user->tasks()
            ->where('deadline', '>=', Carbon::today())
            ->where('is_completed', false)
            ->orderBy('deadline', 'asc')
            ->limit(5)
            ->get();
        
        return response()->json([
            'stats' => $stats,
            'today_tasks' => $todayTasks,
            'upcoming_tasks' => $upcomingTasks
        ]);
    }
    
    // Simpan task baru
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'required|date|after_or_equal:today',
        ]);
        
        $task = $user->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Task berhasil ditambahkan',
            'task' => $task
        ]);
    }
    
    // Tampilkan detail task
    public function show(Task $task)
    {
        $this->authorize('view', $task);
        
        return response()->json($task);
    }
    
    // Update task
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'required|date',
        ]);
        
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Task berhasil diperbarui',
            'task' => $task
        ]);
    }
    
    // Hapus task
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $task->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Task berhasil dihapus'
        ]);
    }
    
    // Toggle status selesai
    public function toggleComplete(Task $task)
    {
        $this->authorize('update', $task);
        
        $task->update([
            'is_completed' => !$task->is_completed,
            'completed_at' => $task->is_completed ? null : now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => $task->is_completed ? 'Task ditandai selesai' : 'Task dibuka kembali',
            'task' => $task
        ]);
    }
    
    // Update deadline
    public function updateDeadline(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        
        $request->validate([
            'deadline' => 'required|date',
        ]);
        
        $task->update([
            'deadline' => $request->deadline,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Deadline berhasil diperbarui',
            'task' => $task
        ]);
    }
}