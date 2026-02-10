@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    .dashboard-header {
        background: linear-gradient(90deg, #667eea, #764ba2);
        color: white;
        padding: 40px 0;
        margin-bottom: 30px;
        border-radius: 15px;
    }
    
    .user-avatar {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin: 0 auto 20px;
    }
    
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s;
        border-left: 5px solid #667eea;
        height: 100%;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
    }
    
    .stats-icon {
        font-size: 35px;
        color: #667eea;
        margin-bottom: 10px;
    }
    
    .task-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }
    
    .task-card:hover {
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }
    
    .task-card.completed {
        opacity: 0.7;
        border-left-color: #28a745;
    }
    
    .task-card.overdue {
        border-left-color: #dc3545;
    }
    
    .priority-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .priority-low {
        background-color: #d4edda;
        color: #155724;
    }
    
    .priority-medium {
        background-color: #fff3cd;
        color: #856404;
    }
    
    .priority-high {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .filter-btn.active {
        background-color: #667eea;
        color: white;
    }
    
    .date-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .date-today {
        background-color: #ffc107;
        color: #212529;
    }
    
    .date-overdue {
        background-color: #dc3545;
        color: white;
    }
    
    .date-upcoming {
        background-color: #17a2b8;
        color: white;
    }
    
    .task-actions {
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .task-card:hover .task-actions {
        opacity: 1;
    }
    
    .custom-checkbox .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #6c757d;
    }
    
    .empty-state i {
        font-size: 60px;
        margin-bottom: 20px;
        color: #dee2e6;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Dashboard Header -->
    <div class="dashboard-header text-center">
        <div class="user-avatar">
            <i class="fas fa-user"></i>
        </div>
        <h1 class="fw-bold">Selamat Datang, {{ $user->name }}!</h1>
        <p class="lead">{{ $user->email }}</p>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="stats-card text-center">
                <div class="stats-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="fw-bold">{{ $stats['total'] }}</h3>
                <p class="text-muted mb-0">Total Task</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="stats-card text-center">
                <div class="stats-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="fw-bold">{{ $stats['completed'] }}</h3>
                <p class="text-muted mb-0">Selesai</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="stats-card text-center">
                <div class="stats-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="fw-bold">{{ $stats['pending'] }}</h3>
                <p class="text-muted mb-0">Pending</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="stats-card text-center">
                <div class="stats-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h3 class="fw-bold">{{ $stats['today'] }}</h3>
                <p class="text-muted mb-0">Hari Ini</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="stats-card text-center">
                <div class="stats-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="fw-bold">{{ $stats['overdue'] }}</h3>
                <p class="text-muted mb-0">Terlambat</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="stats-card text-center">
                <div class="stats-icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <h3 class="fw-bold">{{ \Carbon\Carbon::parse($user->created_at)->diffInDays() }}</h3>
                <p class="text-muted mb-0">Hari Bergabung</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Task Form & Filters -->
        <div class="col-lg-4 mb-4">
            <!-- Add Task Form -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Tambah Task Baru</h5>
                </div>
                <div class="card-body">
                    <form id="addTaskForm">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Task *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label">Prioritas</label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="low">Rendah</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">Tinggi</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="deadline" class="form-label">Deadline</label>
                                <input type="date" class="form-control" id="deadline" name="deadline" required 
                                       min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i> Simpan Task
                        </button>
                    </form>
                </div>
            </div>

            <!-- Filters -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i> Filter Tasks</h5>
                </div>
                <div class="card-body">
                    <!-- Status Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Status</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('dashboard', ['filter' => 'all', 'priority' => $priority]) }}" 
                               class="btn btn-sm btn-outline-secondary {{ $filter == 'all' ? 'active' : '' }}">
                                Semua
                            </a>
                            <a href="{{ route('dashboard', ['filter' => 'pending', 'priority' => $priority]) }}" 
                               class="btn btn-sm btn-outline-warning {{ $filter == 'pending' ? 'active' : '' }}">
                                Pending
                            </a>
                            <a href="{{ route('dashboard', ['filter' => 'completed', 'priority' => $priority]) }}" 
                               class="btn btn-sm btn-outline-success {{ $filter == 'completed' ? 'active' : '' }}">
                                Selesai
                            </a>
                        </div>
                    </div>

                    <!-- Time Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Waktu</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('dashboard', ['filter' => 'today', 'priority' => $priority]) }}" 
                               class="btn btn-sm btn-outline-info {{ $filter == 'today' ? 'active' : '' }}">
                                Hari Ini
                            </a>
                            <a href="{{ route('dashboard', ['filter' => 'week', 'priority' => $priority]) }}" 
                               class="btn btn-sm btn-outline-primary {{ $filter == 'week' ? 'active' : '' }}">
                                Minggu Ini
                            </a>
                            <a href="{{ route('dashboard', ['filter' => 'overdue', 'priority' => $priority]) }}" 
                               class="btn btn-sm btn-outline-danger {{ $filter == 'overdue' ? 'active' : '' }}">
                                Terlambat
                            </a>
                        </div>
                    </div>

                    <!-- Priority Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Prioritas</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('dashboard', ['filter' => $filter, 'priority' => 'all']) }}" 
                               class="btn btn-sm btn-outline-secondary {{ $priority == 'all' ? 'active' : '' }}">
                                Semua
                            </a>
                            <a href="{{ route('dashboard', ['filter' => $filter, 'priority' => 'high']) }}" 
                               class="btn btn-sm btn-outline-danger {{ $priority == 'high' ? 'active' : '' }}">
                                Tinggi
                            </a>
                            <a href="{{ route('dashboard', ['filter' => $filter, 'priority' => 'medium']) }}" 
                               class="btn btn-sm btn-outline-warning {{ $priority == 'medium' ? 'active' : '' }}">
                                Medium
                            </a>
                            <a href="{{ route('dashboard', ['filter' => $filter, 'priority' => 'low']) }}" 
                               class="btn btn-sm btn-outline-success {{ $priority == 'low' ? 'active' : '' }}">
                                Rendah
                            </a>
                        </div>
                    </div>

                    <!-- Sorting -->
                    <div>
                        <h6 class="fw-bold mb-3">Urutkan</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('dashboard', array_merge(request()->except(['sort_by', 'sort_order']), ['sort_by' => 'deadline', 'sort_order' => $sortOrder == 'asc' ? 'desc' : 'asc'])) }}" 
                               class="btn btn-sm btn-outline-dark">
                                Deadline <i class="fas fa-sort ms-1"></i>
                            </a>
                            <a href="{{ route('dashboard', array_merge(request()->except(['sort_by', 'sort_order']), ['sort_by' => 'priority', 'sort_order' => $sortOrder == 'asc' ? 'desc' : 'asc'])) }}" 
                               class="btn btn-sm btn-outline-dark">
                                Prioritas <i class="fas fa-sort ms-1"></i>
                            </a>
                            <a href="{{ route('dashboard', array_merge(request()->except(['sort_by', 'sort_order']), ['sort_by' => 'created_at', 'sort_order' => $sortOrder == 'asc' ? 'desc' : 'asc'])) }}" 
                               class="btn btn-sm btn-outline-dark">
                                Tanggal <i class="fas fa-sort ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Task List -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list-check me-2"></i> Daftar Tasks</h5>
                    <span class="badge bg-primary">Total: {{ $tasks->total() }}</span>
                </div>
                <div class="card-body">
                    <!-- Task List -->
                    <div id="taskList">
                        @if($tasks->count() > 0)
                            @foreach($tasks as $task)
                                <div class="task-card {{ $task->is_completed ? 'completed' : '' }} {{ $task->is_overdue ? 'overdue' : '' }}" 
                                     id="task-{{ $task->id }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input task-checkbox" 
                                                           type="checkbox" 
                                                           data-task-id="{{ $task->id }}"
                                                           {{ $task->is_completed ? 'checked' : '' }}
                                                           style="width: 18px; height: 18px;">
                                                </div>
                                                <h5 class="mb-0 {{ $task->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                                                    {{ $task->title }}
                                                </h5>
                                                <span class="priority-badge priority-{{ $task->priority }} ms-3">
                                                    {{ ucfirst($task->priority) }}
                                                </span>
                                                @if($task->is_overdue)
                                                    <span class="date-badge date-overdue ms-2">
                                                        <i class="fas fa-exclamation-circle me-1"></i> Terlambat
                                                    </span>
                                                @elseif($task->deadline->isToday())
                                                    <span class="date-badge date-today ms-2">
                                                        <i class="fas fa-calendar-day me-1"></i> Hari Ini
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($task->description)
                                                <p class="text-muted mb-2">{{ $task->description }}</p>
                                            @endif
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <small class="text-muted">
                                                        <i class="far fa-calendar me-1"></i> 
                                                        Deadline: {{ $task->deadline->format('d M Y') }}
                                                        ({{ $task->days_left }})
                                                    </small>
                                                    <small class="text-muted ms-3">
                                                        <i class="far fa-clock me-1"></i> 
                                                        Dibuat: {{ $task->created_at->diffForHumans() }}
                                                    </small>
                                                    @if($task->is_completed && $task->completed_at)
                                                        <small class="text-success ms-3">
                                                            <i class="fas fa-check-circle me-1"></i> 
                                                            Selesai: {{ $task->completed_at->diffForHumans() }}
                                                        </small>
                                                    @endif
                                                </div>
                                                
                                                <div class="task-actions">
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-primary edit-task" 
                                                                data-task-id="{{ $task->id }}"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#editTaskModal">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger delete-task" 
                                                                data-task-id="{{ $task->id }}">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            
                            <!-- Pagination -->
                            @if($tasks->hasPages())
                                <div class="mt-4">
                                    {{ $tasks->appends(request()->query())->links() }}
                                </div>
                            @endif
                        @else
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list"></i>
                                <h4>Tidak ada task ditemukan</h4>
                                <p>Mulai dengan menambahkan task baru di form sebelah kiri</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Button -->
    <div class="text-center mt-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- Edit Task Modal -->
<div class="modal fade" id="editTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editTaskForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_task_id" name="id">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Judul Task *</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_priority" class="form-label">Prioritas</label>
                            <select class="form-select" id="edit_priority" name="priority" required>
                                <option value="low">Rendah</option>
                                <option value="medium">Medium</option>
                                <option value="high">Tinggi</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_deadline" class="form-label">Deadline</label>
                            <input type="date" class="form-control" id="edit_deadline" name="deadline" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="editTaskForm" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // CSRF Token setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content
        }
    });

    // Add new task
    $('#addTaskForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("tasks.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 1500
                    });
                    $('#addTaskForm')[0].reset();
                    location.reload(); // Reload page to show new task
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = '';
                for (let field in errors) {
                    errorMessage += errors[field][0] + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: errorMessage
                });
            }
        });
    });

    // Toggle task completion
    $('.task-checkbox').change(function() {
        let taskId = $(this).data('task-id');
        let isChecked = $(this).is(':checked');
        
        $.ajax({
            url: `/tasks/${taskId}/toggle`,
            method: 'POST',
            success: function(response) {
                if (response.success) {
                    let taskCard = $(`#task-${taskId}`);
                    if (response.task.is_completed) {
                        taskCard.addClass('completed');
                        taskCard.find('h5').addClass('text-decoration-line-through text-muted');
                    } else {
                        taskCard.removeClass('completed');
                        taskCard.find('h5').removeClass('text-decoration-line-through text-muted');
                    }
                    
                    // Update badge if overdue status changed
                    if (response.task.is_overdue) {
                        taskCard.addClass('overdue');
                    } else {
                        taskCard.removeClass('overdue');
                    }
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat mengupdate task'
                });
            }
        });
    });

    // Load task data for editing
    $('.edit-task').click(function() {
        let taskId = $(this).data('task-id');
        
        $.ajax({
            url: `/tasks/${taskId}`,
            method: 'GET',
            success: function(task) {
                $('#edit_task_id').val(task.id);
                $('#edit_title').val(task.title);
                $('#edit_description').val(task.description);
                $('#edit_priority').val(task.priority);
                $('#edit_deadline').val(task.deadline);
            }
        });
    });

    // Update task
    $('#editTaskForm').submit(function(e) {
        e.preventDefault();
        let taskId = $('#edit_task_id').val();
        
        $.ajax({
            url: `/tasks/${taskId}`,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 1500
                    }).then(() => {
                        $('#editTaskModal').modal('hide');
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = '';
                for (let field in errors) {
                    errorMessage += errors[field][0] + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: errorMessage
                });
            }
        });
    });

    // Delete task
    $('.delete-task').click(function() {
        let taskId = $(this).data('task-id');
        
        Swal.fire({
            title: 'Hapus Task?',
            text: "Task yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/tasks/${taskId}`,
                    method: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: response.message,
                                timer: 1500
                            }).then(() => {
                                $(`#task-${taskId}`).remove();
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Terjadi kesalahan saat menghapus task'
                        });
                    }
                });
            }
        });
    });

    // Set minimum date for deadline to today
    let today = new Date().toISOString().split('T')[0];
    $('#deadline').attr('min', today);
    $('#edit_deadline').attr('min', today);

    // Auto refresh page every 30 seconds to update deadlines
    setInterval(function() {
        let currentFilter = '{{ $filter }}';
        let currentPriority = '{{ $priority }}';
        // Only reload if not in the middle of an action
        if (!$('.modal').hasClass('show') && !Swal.isVisible()) {
            window.location.href = '{{ route("dashboard") }}?filter=' + currentFilter + '&priority=' + currentPriority;
        }
    }, 30000);
});
</script>
@endsection