@extends('layouts.template')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-4">
    {{-- Welcome Banner --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-white shadow-lg border-0 border-start border-4 border-warning" >
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="text-dark mb-2">
                            Welcome back, {{ auth()->user()->name }}! 👋
                        </h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            {{ now()->format('l, F j, Y') }}
                        </p>
                    </div>

                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="d-flex align-items-center justify-content-md-end">
                            <div class="me-3">
                                <div class="avatar avatar-xl position-relative">
                                    <img src="{{ auth()->user()->profile_image 
                                            ? asset('storage/' . auth()->user()->profile_image) 
                                            : asset('argon/assets/img/team-2.jpg') }}"
                                         class="w-100 border-radius-lg shadow-sm">
                                </div>
                            </div>
                            <div>
                                <div class="small text-muted">Technician</div>
                                <div class="fw-bold text-dark">
                                    {{ auth()->user()->name }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


    {{-- Key Metrics --}}
    <div class="row mb-4">
        {{-- Total Repairs --}}
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow-lg border-0">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Repairs</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{ $totalRepairs }}
                            <span class="text-primary text-sm font-weight-bolder">All time</span>
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-end">
                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-primary shadow border-radius-md" style="width: 48px; height: 48px;">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Ongoing Repairs --}}
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow-lg border-0">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">Ongoing Repairs</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{ $ongoingRepairs }}
                            <span class="text-warning text-sm font-weight-bolder">In Progress</span>
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-end">
                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-warning shadow border-radius-md" style="width: 48px; height: 48px;">
                        <i class="fas fa-clock text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Fixed Devices --}}
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow-lg border-0">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">Fixed Devices</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{ $completedRepairs }}
                            <span class="text-success text-sm font-weight-bolder">
                                {{ $totalRepairs > 0 ? number_format(($completedRepairs / $totalRepairs) * 100, 1) : 0 }}%
                            </span>
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-end">
                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-success shadow border-radius-md" style="width: 48px; height: 48px;">
                        <i class="fas fa-check-circle text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Failed Repairs --}}
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow-lg border-0">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">Failed Repairs</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{ $failedRepairs }}
                            <span class="text-danger text-sm font-weight-bolder">
                                {{ $totalRepairs > 0 ? number_format(($failedRepairs / $totalRepairs) * 100, 1) : 0 }}%
                            </span>
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-end">
                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-danger shadow border-radius-md" style="width: 48px; height: 48px;">
                        <i class="fas fa-times-circle text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>

    {{-- Analytics Section --}}
    <div class="row mb-4">
        {{-- Outcome Analytics --}}
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header pb-0 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Repair Outcomes</h6>
                            <div class="dropdown">
                                <a href="javascript:;" class="text-secondary" id="dropdownOutcomes" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-filter text-dark"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end px-2 py-3" aria-labelledby="dropdownOutcomes">
                                <li><a class="dropdown-item border-radius-md" href="javascript:;">All Time</a></li>
                                <li><a class="dropdown-item border-radius-md" href="javascript:;">This Month</a></li>
                                <li><a class="dropdown-item border-radius-md" href="javascript:;">This Year</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-center mb-4">
                        <div class="chart-container" style="position: relative; width: 180px; height: 180px;">
                            <canvas id="outcomeChart"></canvas>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon icon-xs me-2 bg-gradient-success shadow text-center">
                                    <i class="fas fa-check text-white opacity-10"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $completedRepairs }}</h6>
                                    <p class="text-xs text-secondary mb-0">Fixed</p>
                                </div>
                            </div>
                            <p class="text-xs text-muted mb-0">
                                {{ $totalRepairs > 0 ? number_format(($completedRepairs / $totalRepairs) * 100, 1) : 0 }}% success rate
                            </p>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon icon-xs me-2 bg-gradient-danger shadow text-center">
                                    <i class="fas fa-times text-white opacity-10"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $failedRepairs }}</h6>
                                    <p class="text-xs text-secondary mb-0">Failed</p>
                                </div>
                            </div>
                            <p class="text-xs text-muted mb-0">
                                {{ $totalRepairs > 0 ? number_format(($failedRepairs / $totalRepairs) * 100, 1) : 0 }}% failure rate
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Risk Distribution --}}
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header pb-0 p-3">
                    <h6 class="mb-0">Risk Level Distribution</h6>
                </div>
                <div class="card-body p-3">
                    <div class="risk-distribution">
                        @foreach($riskDistribution as $risk)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-sm text-muted">{{ ucfirst($risk['level']) }} Risk</span>
                                <span class="text-sm font-weight-bold">{{ $risk['count'] }} repairs</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-{{ $risk['level'] == 'high' ? 'danger' : ($risk['level'] == 'medium' ? 'warning' : 'success') }}" 
                                     role="progressbar" 
                                     style="width: {{ $risk['percentage'] }}%"
                                     aria-valuenow="{{ $risk['percentage'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                            <p class="text-xs text-muted mb-0 mt-1">{{ number_format($risk['percentage'], 1) }}% of total</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-top pt-3 mt-4">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="d-flex flex-column">
                                    <h6 class="mb-1">{{ $highRiskCount ?? 0 }}</h6>
                                    <span class="text-xs text-danger">High</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="d-flex flex-column">
                                    <h6 class="mb-1">{{ $mediumRiskCount ?? 0 }}</h6>
                                    <span class="text-xs text-warning">Medium</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="d-flex flex-column">
                                    <h6 class="mb-1">{{ $lowRiskCount ?? 0 }}</h6>
                                    <span class="text-xs text-success">Low</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Last Repair --}}
        <div class="col-xl-4 col-lg-12 mb-4">
    <div class="card shadow-lg border-0 h-100">
        <div class="card-header pb-0 p-3">
            <h6 class="mb-0">Last Repair Completed</h6>
        </div>
        <div class="card-body p-3">
            @if($lastRepairedDevice)
            <div class="d-flex align-items-center mb-4">
                <div class="me-3">
                    @switch($lastRepairedDevice->device_type)
                        @case('laptop')
                            <div class="d-flex align-items-center justify-content-center bg-gradient-primary shadow border-radius-md" style="width: 48px; height: 48px;">
                                <i class="fas fa-laptop text-white"></i>
                            </div>
                            @break
                        @case('phone')
                            <div class="d-flex align-items-center justify-content-center bg-gradient-info shadow border-radius-md" style="width: 48px; height: 48px;">
                                <i class="fas fa-mobile-alt text-white"></i>
                            </div>
                            @break
                        @case('tablet')
                            <div class="d-flex align-items-center justify-content-center bg-gradient-warning shadow border-radius-md" style="width: 48px; height: 48px;">
                                <i class="fas fa-tablet-alt text-white"></i>
                            </div>
                            @break
                        @default
                            <div class="d-flex align-items-center justify-content-center bg-gradient-secondary shadow border-radius-md" style="width: 48px; height: 48px;">
                                <i class="fas fa-desktop text-white"></i>
                            </div>
                    @endswitch
                </div>
                <div>
                    <h6 class="mb-1">{{ ucfirst($lastRepairedDevice->device_type) }}</h6>
                    <p class="text-sm text-muted mb-0">Repair #{{ $lastRepairedDevice->id }}</p>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-sm text-muted">Model:</span>
                    <span class="text-sm font-weight-bold">{{ $lastRepairedDevice->model ?? 'Not specified' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-sm text-muted">Status:</span>
                    <span class="badge badge-sm bg-gradient-{{ $lastRepairedDevice->status == 'completed' ? 'success' : 'warning' }}">
                        {{ ucfirst(str_replace('_', ' ', $lastRepairedDevice->status)) }}
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-sm text-muted">Completed:</span>
                    <span class="text-sm font-weight-bold">{{ $lastRepairedDevice->updated_at->format('M d, Y') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-sm text-muted">Duration:</span>
                    <span class="text-sm font-weight-bold">{{ $lastRepairedDevice->created_at->diffInDays($lastRepairedDevice->updated_at) }} days</span>
                </div>
            </div>
            
            @if ($lastRepairedDevice->workflow_stage === 'diagnosis' || $lastRepairedDevice->workflow_stage === 'diagnosis_result')
            <a href="{{ route('repairs.diagnosis-result', $lastRepairedDevice->id) }}" class="btn bg-gradient-primary w-100 mb-0">
                <i class="fas fa-eye me-2"></i> View Details
            </a>
            @else
            <a href="{{ route('repairs.summary', $lastRepairedDevice->id) }}" class="btn bg-gradient-primary w-100 mb-0">
                <i class="fas fa-eye me-2"></i> View Details
            </a>
            @endif
            @else
            <div class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-gradient-secondary shadow border-radius-lg mb-3" style="width: 64px; height: 64px;">
                    <i class="fas fa-tools text-white"></i>
                </div>
                <h6 class="mb-2">No repairs completed yet</h6>
                <p class="text-sm text-muted mb-4">Start your first repair to see details here</p>
                <a href="{{ route('repairs.create') }}" class="btn bg-gradient-warning">
                    <i class="fas fa-plus me-2"></i> Start First Repair
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
    </div>

    {{-- Quick Actions & Recent Activity --}}
    <div class="row">
        {{-- Quick Actions --}}
        <div class="col-xl-4 mb-4">
    <div class="card shadow-lg border-0 h-100">
        <div class="card-header pb-0 p-3">
            <h6 class="mb-0">Quick Actions</h6>
        </div>
        <div class="card-body p-3">
            <div class="row">
                <div class="col-12 mb-3">
                    <a href="{{ route('repairs.create') }}" class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center justify-content-center bg-gradient-primary shadow border-radius-md me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-plus-circle text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Start New Repair</h6>
                                    <p class="text-xs text-secondary mb-0">Begin a new repair job</p>
                                </div>
                                <div>
                                    <i class="fas fa-chevron-right text-dark opacity-8"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12 mb-3">
                    <a href="{{ route('repairs.index') }}" class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center justify-content-center bg-gradient-info shadow border-radius-md me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-list-check text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">View My Repairs</h6>
                                    <p class="text-xs text-secondary mb-0">Check all repair jobs</p>
                                </div>
                                <div>
                                    <i class="fas fa-chevron-right text-dark opacity-8"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-12">
                    <a href="{{ route('technician.profile') }}" class="card border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center justify-content-center bg-gradient-success shadow border-radius-md me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">My Profile</h6>
                                    <p class="text-xs text-secondary mb-0">View and edit profile</p>
                                </div>
                                <div>
                                    <i class="fas fa-chevron-right text-dark opacity-8"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

        {{-- Recent Repairs --}}
        <div class="col-xl-8 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-header pb-0 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Recent Repairs</h6>
                        <a href="{{ route('repairs.index') }}" class="btn btn-sm bg-gradient-warning mb-0">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-3">
                    @if($recentRepairs && $recentRepairs->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Repair ID</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Device</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Risk</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date</th>
                                    <th class="text-secondary opacity-7"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRepairs as $repair)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div>
                                                <h6 class="mb-0 text-sm">#{{ $repair->id }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @switch($repair->device_type)
                                                @case('laptop')
                                                    <div class="icon icon-xs me-2 bg-gradient-primary shadow text-center border-radius-sm">
                                                        <i class="fas fa-laptop text-white opacity-10"></i>
                                                    </div>
                                                    @break
                                                @case('phone')
                                                    <div class="icon icon-xs me-2 bg-gradient-info shadow text-center border-radius-sm">
                                                        <i class="fas fa-mobile-alt text-white opacity-10"></i>
                                                    </div>
                                                    @break
                                                @case('tablet')
                                                    <div class="icon icon-xs me-2 bg-gradient-warning shadow text-center border-radius-sm">
                                                        <i class="fas fa-tablet-alt text-white opacity-10"></i>
                                                    </div>
                                                    @break
                                                @default
                                                    <div class="icon icon-xs me-2 bg-gradient-secondary shadow text-center border-radius-sm">
                                                        <i class="fas fa-desktop text-white opacity-10"></i>
                                                    </div>
                                            @endswitch
                                            <span class="text-xs font-weight-bold">{{ ucfirst($repair->device_type) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-gradient-{{ $repair->risk_level == 'high' ? 'danger' : ($repair->risk_level == 'medium' ? 'warning' : 'success') }}">
                                            {{ ucfirst($repair->risk_level) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($repair->status == 'completed')
                                            <span class="badge badge-sm bg-gradient-success">Fixed</span>
                                        @elseif($repair->status == 'abandoned')
                                            <span class="badge badge-sm bg-gradient-danger">Failed</span>
                                        @elseif($repair->status == 'in_progress')
                                            <span class="badge badge-sm bg-gradient-warning">In Progress</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-info">{{ ucfirst($repair->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-xs text-secondary">{{ $repair->created_at->format('M d, Y') }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('repairs.show', $repair->id) }}" class="btn btn-sm btn-link text-dark px-3 mb-0">
                                            <i class="fas fa-eye text-dark me-2"></i>View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="text-center py-5">
                            <!-- Use d-inline-flex like the working example -->
                            <div class="d-inline-flex align-items-center justify-content-center bg-gradient-secondary shadow border-radius-lg mb-3" style="width: 64px; height: 64px;">
                                <i class="fas fa-clipboard-list text-white opacity-10"></i>
                            </div>
                            <h6 class="mb-2">No repairs yet</h6>
                            <p class="text-sm text-muted mb-4">Start your first repair job to see activity here</p>
                            <a href="{{ route('repairs.create') }}" class="btn bg-gradient-warning">
                                <i class="fas fa-plus me-2"></i> Start Repair
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js Library --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Repairs by Outcome Chart
    const outcomeCtx = document.getElementById('outcomeChart').getContext('2d');
    const outcomeChart = new Chart(outcomeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Fixed', 'Failed'],
            datasets: [{
                data: [{{ $completedRepairs }}, {{ $failedRepairs }}],
                backgroundColor: [
                    'rgba(45, 206, 137, 0.9)',
                    'rgba(245, 54, 92, 0.9)'
                ],
                borderColor: [
                    'rgba(45, 206, 137, 1)',
                    'rgba(245, 54, 92, 1)'
                ],
                borderWidth: 2,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 6,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>

<style>
.card {
    border-radius: 1rem;
}

.icon.icon-shape {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon.icon-xs {
    width: 32px;
    height: 32px;
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ff6b35 0%, #ff8a50 100%);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #1171ef 0%, #5d9dfc 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #2dce89 0%, #5cd9a6 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #f5365c 0%, #f56036 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #11cdef 0%, #5dc9fc 100%);
}

.bg-gradient-secondary {
    background: linear-gradient(135deg, #8898aa 0%, #aab8c5 100%);
}

.shadow-lg {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.progress {
    height: 6px;
    border-radius: 10px;
}

.table thead th {
    border-bottom: 1px solid #e9ecef;
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.avatar img {
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.card.border-0:hover {
    transform: translateY(-2px);
    transition: transform 0.2s ease;
}

/* Orange theme compatibility */
.card {
    background: white;
    border: 0;
}

.text-warning {
    color: #fb6340 !important;
}

.btn.bg-gradient-warning {
    color: white !important;
}

.btn.bg-gradient-warning:hover {
    background: linear-gradient(135deg, #e55a31 0%, #e57c41 100%);
}
</style>
@endsection