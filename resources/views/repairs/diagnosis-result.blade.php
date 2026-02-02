@extends('layouts.template')

@section('title', 'Diagnosis Result')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white shadow-lg border-0 border-start border-4 border-success">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-dark mb-2">Diagnosis Result</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-clipboard-check me-2"></i>
                                Analysis complete - Here's what we found
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('repairs.index') }}" class="btn bg-gradient-secondary text-white shadow">
                                <i class="fas fa-times me-2"></i> End Session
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
            {{-- Likely Issue Card --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-lg" style="background: linear-gradient(45deg, #28a745, #20c997);">
                                <i class="fas fa-check text-white fa-xl"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="text-dark mb-2">Most Likely Issue</h5>
                            <p class="text-dark fw-500 mb-0" style="font-size: 18px;">
                                {{ $repair->likely_issue }}
                            </p>
                        </div>
                    </div>

                    {{-- Confidence and Risk --}}
                    <div class="row mt-5">
                        {{-- Confidence --}}
                        <div class="col-md-6 mb-4 mb-md-0">
                            <div class="bg-light p-4 rounded-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 text-dark">Confidence Level</h6>
                                    <span class="badge bg-gradient-success">{{ $repair->confidence_percentage }}%</span>
                                </div>
                                <div class="progress" style="height: 12px;">
                                    <div class="progress-bar bg-gradient-success" 
                                         role="progressbar" 
                                         style="width: {{ $repair->confidence_percentage }}%"
                                         aria-valuenow="{{ $repair->confidence_percentage }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-2">Based on your diagnosis answers</small>
                            </div>
                        </div>

                        {{-- Risk Level --}}
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3">
                                <h6 class="mb-3 text-dark">DIY Repair Risk Level</h6>
                                <div class="d-flex align-items-center">
                                    @php
                                        $riskConfig = [
                                            'low' => ['color' => '#28a745', 'icon' => 'check-circle', 'label' => 'Low Risk'],
                                            'medium' => ['color' => '#ffc107', 'icon' => 'exclamation-circle', 'label' => 'Medium Risk'],
                                            'high' => ['color' => '#dc3545', 'icon' => 'times-circle', 'label' => 'High Risk'],
                                        ];
                                        $config = $riskConfig[$repair->risk_level] ?? $riskConfig['low'];
                                    @endphp
                                    <i class="fas fa-{{ $config['icon'] }} fa-2x" 
                                       style="color: {{ $config['color'] }}; margin-right: 12px;"></i>
                                    <span class="fw-bold" style="color: {{ $config['color'] }}; font-size: 16px;">
                                        {{ $config['label'] }}
                                    </span>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    @if ($repair->risk_level === 'low')
                                        Low risk of damage if instructions are followed
                                    @elseif ($repair->risk_level === 'medium')
                                        Some risk - careful attention to instructions needed
                                    @else
                                        Significant risk - professional service recommended
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recommended Path Card --}}
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="text-dark mb-4">Recommended Path</h5>
                    
                    <div class="row g-3">
                        {{-- DIY Option --}}
                        <div class="col-md-6">
                            <div class="card border-1 border-secondary h-100 {{ $repair->recommended_path === 'diy' ? 'border-info bg-light' : '' }}" 
                                 style="cursor: pointer; transition: all 0.3s;">
                                <div class="card-body p-4 text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-wrench fa-3x" 
                                           style="color: #0d6efd;"></i>
                                    </div>
                                    <h6 class="text-dark mb-2">DIY Self Repair</h6>
                                    <p class="text-sm text-muted mb-3">
                                        Follow step-by-step instructions and repair your device yourself
                                    </p>
                                    @if ($repair->recommended_path === 'diy')
                                        <span class="badge bg-gradient-info">Recommended</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Technician Option --}}
                        <div class="col-md-6">
                            <div class="card border-1 border-secondary h-100 {{ $repair->recommended_path === 'technician' ? 'border-warning bg-light' : '' }}" 
                                 style="cursor: pointer; transition: all 0.3s;">
                                <div class="card-body p-4 text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-user-tie fa-3x" 
                                           style="color: #ffc107;"></i>
                                    </div>
                                    <h6 class="text-dark mb-2">Seek Professional Help</h6>
                                    <p class="text-sm text-muted mb-3">
                                        Get help from a certified technician or repair shop
                                    </p>
                                    @if ($repair->recommended_path === 'technician')
                                        <span class="badge bg-warning">Recommended</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Additional Notes --}}
            @if (!empty($repair->diagnosis_results) && is_array($repair->diagnosis_results))
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="text-dark mb-4">Diagnosis Summary</h5>
                        <div class="bg-light p-4 rounded-3">
                            @forelse ($repair->diagnosis_results as $result)
                                <div class="mb-3 pb-3 border-bottom" style="border-color: #e9ecef;">
                                    <p class="mb-1">
                                        <strong class="text-dark">{{ $result['question'] ?? 'Question' }}:</strong>
                                    </p>
                                    <p class="text-muted mb-0">{{ $result['answer'] ?? '-' }}</p>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No additional notes available</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif

            {{-- Action Buttons --}}
            <div class="row g-3 mb-4">
                {{-- DIY Button --}}
                <div class="col-md-6">
                    <form action="{{ route('repairs.start-repair', $repair) }}" method="POST" class="d-grid">
                        @csrf
                        <button type="submit" class="btn btn-gradient-primary btn-lg" style="height: 56px;">
                            <i class="fas fa-tools me-2"></i> Start DIY Repair
                        </button>
                    </form>
                </div>

                {{-- End Session Button --}}
                <div class="col-md-6">
                    <form action="{{ route('repairs.end-session', $repair) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to end this diagnosis session?');" 
                          class="d-grid">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-lg" style="height: 56px;">
                            <i class="fas fa-times me-2"></i> End Session
                        </button>
                    </form>
                </div>
            </div>

            {{-- Info Box --}}
<div class="bg-light rounded p-3 mb-0">
    <div class="d-flex align-items-start">
        <div class="flex-shrink-0 me-3">
            <i class="fas fa-exclamation-circle text-warning"></i>
        </div>
        <div class="flex-grow-1">
            <p class="text-sm text-muted mb-0">
                <strong>Important:</strong> This diagnosis is based on AI analysis of your answers. 
                Always follow safety guidelines and instructions carefully. If you're unsure at any point, 
                stop the repair and seek professional help.
            </p>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

{{-- Styling --}}
<style>
    /* Updated to match the approved "Tip" box style - removing gradients */
    .bg-gradient-success {
        background-color: #28a745 !important;
    }

    .bg-gradient-primary {
        background-color: #0d6efd !important;
    }

    .btn-gradient-primary {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        border: none;
        color: white;
    }

    .btn-gradient-primary:hover {
        background: linear-gradient(45deg, #0a58ca, #09b4d4);
        color: white;
    }

    .progress-bar {
        background-color: #0d6efd !important; /* Changed from gradient to solid */
    }

    /* Keep the approved styles from the "Tip" box */
    .diagnosis-option:checked + .form-check-label {
        background: #e7f3ff !important;
        border-color: #0d6efd !important;
        border-width: 2px !important;
    }

    .form-check-label {
        cursor: pointer;
    }

    .form-check-label:hover {
        background: #f0f0f0 !important;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .bg-gradient-info {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Session warning - prevent sidebar navigation
    document.addEventListener('DOMContentLoaded', function() {
        const repairId = '{{ $repair->id }}';
        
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
                            const targetHref = this.getAttribute('href');
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                            const body = new URLSearchParams();
                            body.append('_token', csrfToken);

                            fetch(`/repairs/${repairId}/end-session`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                },
                                body: body
                            }).then(() => {
                                window.location.href = targetHref;
                            }).catch(() => {
                                Swal.fire('Error', 'Failed to end session. Please try again.', 'error');
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
