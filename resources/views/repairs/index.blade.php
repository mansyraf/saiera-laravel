@extends('layouts.template')

@section('title', 'My Repairs')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white shadow-lg border-0 border-start border-4 border-warning">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-dark mb-2">My Repair Sessions</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-tools me-2"></i>
                                Manage and track all your repair jobs
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('repairs.create') }}" class="btn bg-gradient-warning text-white shadow">
                                <i class="fas fa-plus-circle me-2"></i> New Repair
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Summary --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Repairs</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $repairs->count() }}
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Active Repairs</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $repairs->where('status', 'active')->count() }}
                                    <span class="text-success text-sm font-weight-bolder">In Progress</span>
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Paused</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $repairs->where('status', 'paused')->count() }}
                                    <span class="text-info text-sm font-weight-bolder">Recoverable</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="d-inline-flex align-items-center justify-content-center bg-gradient-info shadow border-radius-md" style="width: 48px; height: 48px;">
                                <i class="fas fa-pause-circle text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Completed</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $repairs->where('status', 'completed')->count() }}
                                    <span class="text-primary text-sm font-weight-bolder">Fixed</span>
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Abandoned</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $repairs->where('status', 'abandoned')->count() }}
                                    <span class="text-danger text-sm font-weight-bolder">Failed</span>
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

    {{-- Filters and Search --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-md-5 mb-3 mb-md-0">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search repairs..." id="searchInput">
                                <button class="btn bg-gradient-primary mb-0 px-3" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex flex-column gap-2">
                                {{-- Status Filter --}}
                                <div>
                                    <div class="btn-group btn-group-sm w-100" role="group">
                                        @php
                                            $status = request('status', 'all');
                                        @endphp
                                        <a href="{{ route('repairs.index', ['sort' => request('sort'), 'q' => request('q')]) }}" 
                                        class="btn {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                                            All
                                        </a>
                                        <a href="{{ route('repairs.index', ['status' => 'active', 'sort' => request('sort'), 'q' => request('q')]) }}" 
                                        class="btn {{ $status === 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
                                            Active
                                        </a>
                                        <a href="{{ route('repairs.index', ['status' => 'completed', 'sort' => request('sort'), 'q' => request('q')]) }}" 
                                        class="btn {{ $status === 'completed' ? 'btn-primary' : 'btn-outline-primary' }}">
                                            Done
                                        </a>
                                        <a href="{{ route('repairs.index', ['status' => 'abandoned', 'sort' => request('sort'), 'q' => request('q')]) }}" 
                                        class="btn {{ $status === 'abandoned' ? 'btn-primary' : 'btn-outline-primary' }}">
                                            Failed
                                        </a>
                                    </div>
                                </div>

                                {{-- Sort Options --}}
                                <div>
                                    <div class="btn-group btn-group-sm w-100" role="group">
                                        @php
                                            $sort = request('sort', 'newest');
                                        @endphp
                                        <a href="{{ route('repairs.index', ['sort' => 'newest', 'status' => request('status'), 'q' => request('q')]) }}" 
                                        class="btn {{ $sort === 'newest' ? 'btn-primary' : 'btn-outline-primary' }}">
                                            <i class="fas fa-sort-amount-down me-1"></i>Newest
                                        </a>
                                        <a href="{{ route('repairs.index', ['sort' => 'oldest', 'status' => request('status'), 'q' => request('q')]) }}" 
                                        class="btn {{ $sort === 'oldest' ? 'btn-primary' : 'btn-outline-primary' }}">
                                            <i class="fas fa-sort-amount-up me-1"></i>Oldest
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Repairs Table --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-0">
                    @if ($repairs->count() === 0)
                        <div class="text-center py-5">
                            <div class="d-inline-flex align-items-center justify-content-center bg-gradient-secondary shadow border-radius-lg mb-3" style="width: 64px; height: 64px;">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                            <h6 class="mb-2">No repair sessions yet</h6>
                            <p class="text-sm text-muted mb-4">Start your first repair to begin tracking</p>
                            <a href="{{ route('repairs.create') }}" class="btn bg-gradient-warning">
                                <i class="fas fa-plus me-2"></i> Start First Repair
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Device</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Risk Level</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Created</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Last Updated</th>
                                        <th class="text-secondary opacity-7"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($repairs as $repair)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @switch($repair->device_type)
                                                        @case('laptop')
                                                            <div class="d-flex align-items-center justify-content-center bg-gradient-primary shadow border-radius-md" style="width: 36px; height: 36px;">
                                                                <i class="fas fa-laptop text-white"></i>
                                                            </div>
                                                            @break
                                                        @case('phone')
                                                            <div class="d-flex align-items-center justify-content-center bg-gradient-info shadow border-radius-md" style="width: 36px; height: 36px;">
                                                                <i class="fas fa-mobile-alt text-white"></i>
                                                            </div>
                                                            @break
                                                        @case('tablet')
                                                            <div class="d-flex align-items-center justify-content-center bg-gradient-warning shadow border-radius-md" style="width: 36px; height: 36px;">
                                                                <i class="fas fa-tablet-alt text-white"></i>
                                                            </div>
                                                            @break
                                                        @default
                                                            <div class="d-flex align-items-center justify-content-center bg-gradient-secondary shadow border-radius-md" style="width: 36px; height: 36px;">
                                                                <i class="fas fa-desktop text-white"></i>
                                                            </div>
                                                    @endswitch
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 text-sm">{{ $repair->brand }}</h6>
                                                    <p class="text-xs text-secondary mb-0">{{ ($repair->model)  }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-sm bg-gradient-{{ $repair->risk_level == 'high' ? 'danger' : ($repair->risk_level == 'medium' ? 'warning' : 'success') }}">
                                                {{ ucfirst($repair->risk_level) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($repair->status === 'active')
                                                <span class="badge badge-sm bg-gradient-warning">
                                                    <i class="fas fa-spinner me-1"></i> Active
                                                </span>
                                            @elseif($repair->status === 'paused')
                                                <span class="badge badge-sm bg-gradient-info">
                                                    <i class="fas fa-pause-circle me-1"></i> Paused
                                                </span>
                                            @elseif($repair->status === 'completed')
                                                <span class="badge badge-sm bg-gradient-success">
                                                    <i class="fas fa-check me-1"></i> Completed
                                                </span>
                                            @elseif($repair->status === 'abandoned')
                                                <span class="badge badge-sm bg-gradient-danger">
                                                    <i class="fas fa-times me-1"></i> Abandoned
                                                </span>
                                            @else
                                                <span class="badge badge-sm bg-gradient-secondary">
                                                    {{ ucfirst($repair->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-xs text-secondary">{{ $repair->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <span class="text-xs text-secondary">{{ $repair->updated_at->diffForHumans() }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex gap-2">
                                                @if ($repair->status === 'active')
                                                    <a href="{{ route('repairs.diagnosis', $repair->id) }}" class="btn btn-sm bg-gradient-success shadow-sm">
                                                        <i class="fas fa-play me-1"></i> Continue
                                                    </a>
                                                @elseif ($repair->status === 'paused')
                                                    <form action="{{ route('repairs.resume', $repair->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm bg-gradient-info shadow-sm">
                                                            <i class="fas fa-play me-1"></i> Resume
                                                        </button>
                                                    </form>
                                                @else
                                                    @if ($repair->workflow_stage === 'diagnosis' || $repair->workflow_stage === 'diagnosis_result')
                                                        <a href="{{ route('repairs.diagnosis-result', $repair->id) }}" class="btn btn-sm bg-gradient-primary shadow-sm">
                                                            <i class="fas fa-eye me-1"></i> View
                                                        </a>
                                                    @else
                                                        <a href="{{ route('repairs.summary', $repair->id) }}" class="btn btn-sm bg-gradient-primary shadow-sm">
                                                            <i class="fas fa-eye me-1"></i> View
                                                        </a>
                                                    @endif
                                                @endif

                                                @if($repair->status === 'active' || $repair->status === 'paused')
                                                <form action="{{ route('repairs.abandon', $repair->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm bg-gradient-danger shadow-sm" 
                                                            onclick="return confirm('Are you sure you want to abandon this repair? This action cannot be undone.')">
                                                        <i class="fas fa-times me-1"></i> Abandon
                                                    </button>
                                                </form>
                                                @endif

                                                @if($repair->status === 'abandoned' || $repair->status === 'completed')
                                                <form action="{{ route('repairs.destroy', $repair->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm bg-gradient-danger shadow-sm" 
                                                            onclick="return confirm('Are you sure you want to permanently delete this repair?')">
                                                        <i class="fas fa-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Search Functionality --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('tbody tr');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
});
</script>

{{-- Add missing styles from dashboard --}}
<style>
.card {
    border-radius: 1rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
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

.table > :not(:first-child) {
    border-top: 0;
}

.table thead th {
    border-bottom: 1px solid #e9ecef;
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background-color: rgba(255, 107, 53, 0.02);
}

.avatar img {
    border: 3px solid rgba(255, 255, 255, 0.3);
}

.btn {
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}

.btn.bg-gradient-warning {
    color: white !important;
}

.btn.bg-gradient-warning:hover {
    background: linear-gradient(135deg, #e55a31 0%, #e57c41 100%);
}

.text-warning {
    color: #fb6340 !important;
}

.input-group.input-group-outline .form-control {
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
}

.input-group.input-group-outline .form-control:focus {
    border-color: #ff6b35;
    box-shadow: 0 0 0 2px rgba(255, 107, 53, 0.25);
}

.badge.badge-sm {
    padding: 0.35em 0.65em;
    font-size: 0.75em;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* For the quick action cards if you add them */
.card.border-0.shadow-sm {
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.card.border-0.shadow-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    border-color: #e9ecef;
}
</style>
@endsection



