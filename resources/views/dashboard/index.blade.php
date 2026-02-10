@extends('layout.master')

@section('title', __('messages.dashboard'))
@section('heading', __('messages.dashboard'))

@section('css')
    <link href="{{ asset('assets/vendor/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css">
    <style>
        .dashboard-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .card-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .stat-label {
            font-size: 1rem;
            opacity: 0.8;
        }
        
        .welcome-section {
            background-color: rgba(var(--primary), 1);
            color: rgba(var(--white), 1);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .quick-links a {
            text-decoration: none;
            color: inherit;
        }
        
        .quick-link-card {
            transition: all 0.3s ease;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .quick-link-card:hover {
            background-color: #f8f9fa;
            transform: scale(1.05);
        }
        
        .quick-link-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        /* Task card styles */
        /* .task-container {
            max-height: 500px;
            overflow-y: auto;
        } */
        
        .task-card {
            margin-bottom: 15px;
        }
        
        .txt-ellipsis-1 {
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }
        
        .no-tasks-message {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
        
        .task-count-badge {
            background-color: rgba(var(--primary), 1);
            color: white;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        
        /* .mashwara-task {
            background-color: #fab5ee !important;
            margin-bottom: 15px;
        } */
        
        .mashwara-task .card-body {
            padding: 1rem;
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="row">
                <!-- Welcome Section -->
                <div class="col-12">
                    <div class="welcome-section">
                        <h2 class="text-white">Welcome, {{ Auth::user()->username ?? 'User' }}!</h2>
                        <p>Here's what's happening with your schedule today.</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Main Content Section -->
                <div class="col-md-8">
                    <!-- Stats Cards -->
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="card-icon text-primary mb-3">
                                        <i class="ti ti-users"></i>
                                    </div>
                                    <div class="stat-number text-primary">{{ $userCount ?? 0 }}</div>
                                    <div class="stat-label">Total Users</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="card-icon text-success mb-3">
                                        <i class="ti ti-users"></i>
                                    </div>
                                    <div class="stat-number text-success">{{ $usersWithRolesCount ?? 0 }}</div>
                                    <div class="stat-label">Users with Roles</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-4">
                            <div class="card dashboard-card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <div class="card-icon text-info mb-3">
                                        <i class="ti ti-file-text"></i>
                                    </div>
                                    <div class="stat-number text-info">{{ $scheduleDocumentCount ?? 0 }}</div>
                                    <div class="stat-label">Schedule Documents</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Links Section -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Quick Links</h5>
                            </div>
                            <div class="card-body">
                                <div class="row quick-links">
                                    <div class="col-md-3 col-6 mb-3">
                                        <a href="{{ route('advance.jadwal.entry') }}">
                                            <div class="quick-link-card border">
                                                <div class="quick-link-icon text-primary">
                                                    <i class="ti ti-calendar-plus"></i>
                                                </div>
                                                <div>Advance Schedule</div>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-3 col-6 mb-3">
                                        <a href="{{ route('practical.jadwal') }}">
                                            <div class="quick-link-card border">
                                                <div class="quick-link-icon text-success">
                                                    <i class="ti ti-calendar-plus"></i>
                                                </div>
                                                <div>Practical Schedule</div>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-3 col-6 mb-3">
                                        <a href="{{ route('jd.check_jd') }}">
                                            <div class="quick-link-card border">
                                                <div class="quick-link-icon text-info">
                                                    <i class="ti ti-file-search"></i>
                                                </div>
                                                <div>Check Schedule</div>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-3 col-6 mb-3">
                                        <a href="{{ route('jadwal-permission.index') }}">
                                            <div class="quick-link-card border">
                                                <div class="quick-link-icon text-warning">
                                                    <i class="ti ti-lock-access"></i>
                                                </div>
                                                <div>Schedule Permission</div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity Section -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <p>Your recent schedule activities will appear here.</p>
                                <div class="text-center py-5">
                                    <i class="ti ti-calendar-off" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-3 mb-0">No recent activities</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Today Tasks Section (Right Side) -->
                <div class="col-md-4">
                    <div class="p-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Today Tasks</h5>
                        @if(isset($todayTasks))
                            <span class="task-count-badge">{{ count($todayTasks) }}</span>
                        @endif
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="task-container slider">
                                @if(isset($todayTasks) && count($todayTasks) > 0)
                                    @foreach($todayTasks as $task)
                                        @if(!empty($task['madni_mashwara_id']))
                                            <!-- Mashwara Task -->
                                            <div class="card task-card bg-success-300">
                                                <div class="card-body ">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="text-info-dark txt-ellipsis-1 mb-0">{{ $task['mashwara_subject'] ?? 'Mashwara Task' }}</h6>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div>
                                                                @if(($task['event_attendance_status'] ?? '') === '1')
                                                                    <span class="badge bg-success">Attended</span>
                                                                @elseif(($task['event_attendance_status'] ?? '') === '0')
                                                                    <span class="badge bg-danger">Not Attended</span>
                                                                @else
                                                                    <span class="badge bg-warning">Pending</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    {{-- @if(!empty($task['place']) || !empty($task['start_time']))
                                                        <ul class="avatar-group justify-content-start my-3">
                                                            @if(!empty($task['place']))
                                                                <li class="h-35 w-35 d-flex-center b-r-50 overflow-hidden bg-primary" 
                                                                    data-bs-title="Place: {{ $task['place'] }}" data-bs-toggle="tooltip">
                                                                    <span class="text-white">{{ substr($task['place'], 0, 1) }}</span>
                                                                </li>
                                                            @endif
                                                            
                                                            @if(!empty($task['start_time']))
                                                                <li class="h-35 w-35 d-flex-center b-r-50 overflow-hidden bg-info"
                                                                    data-bs-title="Start: {{ $task['start_time'] }}" data-bs-toggle="tooltip">
                                                                    <i class="ti ti-clock"></i>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    @endif --}}
                                                </div>
                                            </div>
                                        @else
                                            <!-- Regular Task -->
                                            <div class="card task-card bg-info-300">
                                                <div class="card-body">
                                                    <h6 class="text-info-dark txt-ellipsis-1">{{ $task['work'] ?? 'Task' }}</h6>
                                                    
                                                    {{-- @if(!empty($task['place']) || !empty($task['start_time']) || !empty($task['end_time']))
                                                        <ul class="avatar-group justify-content-start my-3">
                                                            @if(!empty($task['place']))
                                                                <li class="h-35 w-35 d-flex-center b-r-50 overflow-hidden bg-primary" 
                                                                    data-bs-title="Place: {{ $task['place'] }}" data-bs-toggle="tooltip">
                                                                    <span class="text-white">{{ substr($task['place'], 0, 1) }}</span>
                                                                </li>
                                                            @endif
                                                            
                                                            @if(!empty($task['start_time']))
                                                                <li class="h-35 w-35 d-flex-center b-r-50 overflow-hidden bg-info"
                                                                    data-bs-title="Start: {{ $task['start_time'] }}" data-bs-toggle="tooltip">
                                                                    <i class="ti ti-clock"></i>
                                                                </li>
                                                            @endif
                                                            
                                                            @if(!empty($task['end_time']))
                                                                <li class="h-35 w-35 d-flex-center b-r-50 overflow-hidden bg-warning"
                                                                    data-bs-title="End: {{ $task['end_time'] }}" data-bs-toggle="tooltip">
                                                                    <i class="ti ti-clock-stop"></i>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    @endif --}}
                                                     
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="0" 
                                                             class="progress w-100" role="progressbar">
                                                            <div class="progress-bar bg-info-dark progress-bar-striped progress-bar-animated" 
                                                                 style="width: {{ $task['reply_value'] === '1' ? '100' : ($task['reply_value'] === '0' ? '0' : ($task['is_practical'] == 1 ? '100' : '50')) }}%"></div>
                                                        </div>
                                                        <span class="badge bg-white-400 text-secondary-dark ms-2">
                                                            @if($task['is_practical'] == 1)
                                                                + Completed
                                                            @else
                                                                + In Progress
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="no-tasks-message">
                                        <i class="ti ti-calendar-off" style="font-size: 3rem; opacity: 0.3;"></i>
                                        <p class="mt-3 mb-0">No tasks scheduled for today</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Welcome Modal -->
            <div aria-hidden="true" aria-labelledby="welcomeCardLabel" class="modal fade" id="welcomeCardLg" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered ">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="welcomeCardLabel">{{ __('messages.important_message') }}</h5>
                            <button aria-label="Close" class="btn-close m-0 fs-5" data-bs-dismiss="modal" type="button"></button>
                        </div>
                        <div class="modal-body">
                            @if ($welcomeModal && !empty($welcomeModal->message))
                                <p class="text-secondary fw-semibold">{{ $welcomeModal->message }}</p>
                            @endif
                            @if ($welcomeModal && !empty($welcomeModal->image_path))
                                <div class="text-center">
                                    <img alt="Important message image" class="img-fluid rounded" src="{{ asset($welcomeModal->image_path) }}" style=" ">
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal" type="button">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    @if (isset($showWelcomeModal))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var showWelcomeModal = "{{ json_encode($showWelcomeModal) }}" === "true";
                console.log(showWelcomeModal);

                if (showWelcomeModal === true) {
                    try {
                        var modalElement = document.getElementById('welcomeCardLg');
                        if (modalElement) {
                            var welcomeModal = new bootstrap.Modal(modalElement, {
                                backdrop: true,
                                keyboard: true
                            });
                            welcomeModal.show();
                            console.log('Welcome modal shown successfully');
                        } else {
                            console.error('Welcome modal element not found');
                        }
                    } catch (error) {
                        console.error('Error showing welcome modal:', error);
                    }
                }
            });

            $(document).ready(function(){
                // Initialize tooltips
                $('[data-bs-toggle="tooltip"]').tooltip();
                
                // Initialize the task slider
                $('.task-container').slick({
                    dots: true,
                    speed: 1000,
                    slidesToShow: 5,
                    arrows: false,
                    vertical: true,
                    verticalSwiping: true,
                    focusOnSelect: true,
                    autoplay: true,
                    autoplaySpeed: 1000,
                });
            });
        </script>
    @endif
@endsection