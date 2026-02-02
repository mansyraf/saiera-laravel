@extends('layouts.template')

@section('title', 'Repair Summary')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white shadow-lg border-0 border-start border-4 border-success">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-dark mb-2">Repair Complete</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-check-circle me-2"></i>
                                Summary of your repair session
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('repairs.index') }}" class="btn bg-gradient-secondary text-white shadow">
                                <i class="fas fa-arrow-left me-2"></i> Back to Repairs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row">
        <div class="col-12">
            {{-- Success Message --}}
            <div class="card shadow-lg border-0 mb-4 bg-gradient-success">
                <div class="card-body p-4 p-md-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle" style="font-size: 4rem; color: white;"></i>
                    </div>
                    <h4 class="text-white mb-2">Repair Session Completed</h4>
                    <p class="text-white mb-0">
                        Thank you for attempting to repair your device with SAiERA guidance
                    </p>
                </div>
            </div>

            {{-- Device & Issue Summary --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="text-dark mb-4">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Device & Issue Summary
                    </h5>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3 mb-3">
                                <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Device</h6>
                                <p class="text-dark fw-bold mb-0">
                                    {{ ucfirst($repair->device_type) }} - {{ $repair->brand }}
                                </p>
                                @if ($repair->model)
                                    <p class="text-muted text-sm mb-0">Model: {{ $repair->model }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3 mb-3">
                                <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Duration</h6>
                                <p class="text-dark fw-bold mb-0">
                                    {{ $repair->started_at->diffForHumans($repair->completed_at ?? now()) }}
                                </p>
                                <p class="text-muted text-sm mb-0">
                                    {{ $repair->started_at->format('M d, Y H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-light p-4 rounded-3">
                        <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Reported Problem</h6>
                        <p class="text-dark mb-0">{{ $repair->problem_description }}</p>
                    </div>
                </div>
            </div>

            {{-- Diagnosis Results --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="text-dark mb-4">
                        <i class="fas fa-stethoscope me-2 text-info"></i>Diagnosis Results
                    </h5>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3">
                                <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Identified Issue</h6>
                                <p class="text-dark fw-bold mb-0">{{ $repair->likely_issue }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3">
                                <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Confidence Level</h6>
                                <div class="d-flex align-items-center">
                                    <span class="text-dark fw-bold me-2">{{ $repair->confidence_percentage }}%</span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-gradient-info" 
                                             style="width: {{ $repair->confidence_percentage }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3">
                                <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Risk Level</h6>
                                @php
                                    $riskConfig = [
                                        'low' => ['color' => '#28a745', 'icon' => 'check-circle', 'label' => 'Low Risk'],
                                        'medium' => ['color' => '#ffc107', 'icon' => 'exclamation-circle', 'label' => 'Medium Risk'],
                                        'high' => ['color' => '#dc3545', 'icon' => 'times-circle', 'label' => 'High Risk'],
                                    ];
                                    $config = $riskConfig[$repair->risk_level] ?? $riskConfig['low'];
                                @endphp
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-{{ $config['icon'] }}" 
                                       style="color: {{ $config['color'] }}; margin-right: 10px; font-size: 1.2rem;"></i>
                                    <span class="fw-bold" style="color: {{ $config['color'] }};">
                                        {{ $config['label'] }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3">
                                <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px;">Recommended Path</h6>
                                <div class="d-flex align-items-center">
                                    @if ($repair->recommended_path === 'diy')
                                        <i class="fas fa-wrench" style="color: #0d6efd; margin-right: 10px; font-size: 1.2rem;"></i>
                                        <span class="fw-bold" style="color: #0d6efd;">DIY Self Repair</span>
                                    @else
                                        <i class="fas fa-user-tie" style="color: #ffc107; margin-right: 10px; font-size: 1.2rem;"></i>
                                        <span class="fw-bold" style="color: #ffc107;">Professional Help</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Repair Outcome --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="text-dark mb-4">
                        <i class="fas fa-tasks me-2 text-warning"></i>Repair Outcome
                    </h5>

                    @if ($repair->current_step > 0)
                        <div class="bg-light p-4 rounded-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Steps Completed</h6>
                                <span class="badge bg-gradient-warning">{{ $repair->current_step }} / {{ count($repairSteps ?? []) }}</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-gradient-warning" 
                                     style="width: {{ (($repair->current_step / (count($repairSteps ?? []) ?: 1) * 100)) }}%">
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Outcome Details --}}
                    <div class="bg-light p-4 rounded-3 mb-4">
                        <h6 class="text-dark mb-3">Outcome Status</h6>
                        @php
                            // Prefer explicit repair_outcome when present.
                            // Otherwise infer outcome from repair status/workflow_stage.
                            if (!empty($repair->repair_outcome)) {
                                $outcomeStatus = $repair->repair_outcome;
                            } elseif ($repair->status === 'completed' || ($repair->workflow_stage ?? '') === 'summary') {
                                $outcomeStatus = 'successful';
                            } else {
                                $outcomeStatus = 'in_progress';
                            }

                            $outcomeConfig = [
                                'successful' => ['color' => '#28a745', 'icon' => 'check-circle', 'label' => 'Successful', 'message' => 'The repair was completed successfully!'],
                                'partial' => ['color' => '#ffc107', 'icon' => 'exclamation-circle', 'label' => 'Partial', 'message' => 'Some steps were completed, but the issue may not be fully resolved.'],
                                'unsuccessful' => ['color' => '#dc3545', 'icon' => 'times-circle', 'label' => 'Unsuccessful', 'message' => 'The repair could not be completed. Professional help is recommended.'],
                                'in_progress' => ['color' => '#0d6efd', 'icon' => 'hourglass-half', 'label' => 'In Progress', 'message' => 'The repair session is still in progress.'],
                            ];

                            $config = $outcomeConfig[$outcomeStatus] ?? $outcomeConfig['in_progress'];
                        @endphp
                        <div class="alert rounded-3 border-0 mb-0" style="background-color: {{ $config['color'] }}20; border-left: 4px solid {{ $config['color'] }};">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-{{ $config['icon'] }}" 
                                   style="color: {{ $config['color'] }}; margin-right: 12px; font-size: 1.5rem;"></i>
                                <div>
                                    <h6 class="mb-1" style="color: {{ $config['color'] }};">{{ $config['label'] }}</h6>
                                    <p class="mb-0 text-dark" style="font-size: 14px;">{{ $config['message'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Steps Summary --}}
                    @if (!empty($repairSteps) && count($repairSteps) > 0)
                        <div class="bg-light p-4 rounded-3">
                            <h6 class="text-dark mb-3">Steps Performed</h6>
                            <div class="list-group list-group-flush">
                                @forelse ($repairSteps as $index => $step)
                                    <div class="list-group-item border-0 px-0 py-3 {{ $index === count($repairSteps) - 1 ? 'border-0' : 'border-bottom' }}">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                @if ($index < $repair->current_step)
                                                    <i class="fas fa-check-circle text-success fa-lg mt-1"></i>
                                                @else
                                                    <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="text-dark mb-1">{{ $step['title'] ?? 'Step ' . ($index + 1) }}</h6>
                                                <p class="text-muted text-sm mb-0">
                                                    {{ substr($step['instruction'] ?? '', 0, 80) }}...
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No steps were recorded</p>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Final Recommendations --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="text-dark mb-4">
                        <i class="fas fa-lightbulb me-2 text-warning"></i>Final Recommendations
                    </h5>

                    <div class="list-group list-group-flush">
                        {{-- Recommendation 1 --}}
                        <div class="list-group-item border-0 px-0 py-3 border-bottom">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-success fa-lg mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-dark mb-1">Test Your Device</h6>
                                    <p class="text-muted text-sm mb-0">
                                        Power on your device and test the functionality to ensure the repair was successful.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Recommendation 2 --}}
                        <div class="list-group-item border-0 px-0 py-3 border-bottom">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-shield-alt text-primary fa-lg mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-dark mb-1">Monitor Performance</h6>
                                    <p class="text-muted text-sm mb-0">
                                        Keep an eye on the device for the next 24-48 hours to ensure stability.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Recommendation 3 --}}
                        <div class="list-group-item border-0 px-0 py-3">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-headset text-info fa-lg mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-dark mb-1">Need More Help?</h6>
                                    <p class="text-muted text-sm mb-0">
                                        If the issue persists, please seek professional help from a certified technician.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <a href="{{ route('repairs.index') }}" class="btn btn-gradient-primary btn-lg d-grid" style="height: 56px;">
                        <span class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-arrow-left me-2"></i> Back to Repairs
                        </span>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('repairs.create') }}" class="btn btn-outline-primary btn-lg d-grid" style="height: 56px;">
                        <span class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-plus me-2"></i> Start New Repair
                        </span>
                    </a>
                </div>
            </div>

            {{-- Feedback Section --}}
            <div class="alert alert-light rounded-3 border-1 border-secondary" role="alert">
                <h6 class="text-dark mb-3">
                    <i class="fas fa-comment me-2"></i>Your Feedback Helps Us Improve
                </h6>
                <p class="text-muted text-sm mb-3">
                    Was this repair guide helpful? Your feedback helps us improve SAiERA's diagnostic and repair guidance.
                </p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-thumbs-up me-1"></i> Helpful
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-thumbs-down me-1"></i> Not Helpful
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Styling --}}
<style>
    .bg-gradient-success {
        background: linear-gradient(45deg, #28a745, #20c997) !important;
    }

    .bg-gradient-info {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0) !important;
    }

    .bg-gradient-warning {
        background: linear-gradient(45deg, #ffc107, #ff9800) !important;
    }

    .btn-gradient-primary {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        border: none;
        color: white;
        font-weight: 600;
    }

    .btn-gradient-primary:hover {
        background: linear-gradient(45deg, #0a58ca, #09b4d4);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }

    .progress-bar {
        background: linear-gradient(90deg, #28a745, #20c997);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Session warning - prevent sidebar navigation
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.sidenav a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Don't intercept links that are meant for repair controls
                if (!this.closest('form')) {
                    e.preventDefault();
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Abandon Repair Session?',
                        html: 'You are currently in a repair session. Navigating away will <strong>abandon</strong> the session and you will lose your progress.',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, Abandon Session',
                        cancelButtonText: 'Stay and Continue'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Proceed to navigate away
                            window.location.href = this.getAttribute('href');
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
