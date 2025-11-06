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
                
                <!-- Stats Cards -->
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
        </script>
    @endif
@endsection