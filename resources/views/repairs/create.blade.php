@extends('layouts.template')

@section('title', 'Start New Repair')

@section('content')
<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-white shadow-lg border-0 border-start border-4 border-success">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="text-dark mb-2">Start New Repair</h4>
                            <p class="text-muted mb-0">
                                <i class="fas fa-plus-circle me-2"></i>
                                Begin a new repair session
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

    {{-- Form Section --}}
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('repairs.store') }}" method="POST" id="repairForm">
                        @csrf

                        {{-- Progress Indicator --}}
                        <div class="mb-5">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Repair Information</h6>
                                <span class="badge bg-gradient-success">Step 1 of 1</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-gradient-success" style="width: 100%"></div>
                            </div>
                        </div>

                        {{-- Device Type --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark mb-3">
                                <i class="fas fa-laptop me-2 text-primary"></i>
                                Device Type
                            </label>
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-3 text-center">
                                                <div class="mb-3">
                                                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-primary shadow border-radius-md" style="width: 80px; height: 80px;">
                                                        <i class="fas fa-laptop text-white fa-3x"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-9">
                                                <h5 class="mb-2">Laptop Repair</h5>
                                                <p class="text-muted mb-3">
                                                    Desktop computers, notebooks, and laptop devices. Select this option for all laptop-related repairs.
                                                </p>
                                                <div class="d-flex align-items-center">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="device_type" id="laptop" value="laptop" checked>
                                                        <label class="form-check-label fw-semibold" for="laptop">
                                                            Selected
                                                        </label>
                                                    </div>
                                                    <span class="mx-2 text-muted">•</span>
                                                    <small class="text-muted">Only laptop repairs are currently supported</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <input type="hidden" name="device_type" id="selectedDevice" value="laptop" required>
                        </div>

                        {{-- Device Details --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark mb-3">
                                <i class="fas fa-tag me-2 text-warning"></i>
                                Device Details
                            </label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label text-sm">Brand *</label>
                                        <div class="input-group input-group-outline">
                                            <input type="text"
                                                   name="brand"
                                                   class="form-control"
                                                   placeholder="e.g., ASUS, Dell, HP"
                                                   required
                                                   value="{{ old('brand') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label text-sm">Model (Optional)</label>
                                        <div class="input-group input-group-outline">
                                            <input type="text"
                                                   name="model"
                                                   class="form-control"
                                                   placeholder="e.g., MacBook Pro, XPS 13"
                                                   value="{{ old('model') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Problem Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark mb-3">
                                <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                                Problem Description
                            </label>
                            <div class="form-group">
                                <div class="input-group input-group-outline">
                                    <textarea name="problem_description"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Describe the issue in detail. Be as specific as possible about symptoms, error messages, and when the problem occurs."
                                              required>{{ old('problem_description') }}</textarea>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Examples: "Laptop won't power on", "Screen shows no display", "Overheating and shutting down"</small>
                                </div>
                            </div>
                        </div>

                        {{-- Repair Mode --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark mb-3">
                                <i class="fas fa-cogs me-2 text-info"></i>
                                Repair Mode
                            </label>
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-2 text-center">
                                                <div class="mb-3">
                                                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-success shadow border-radius-md" style="width: 60px; height: 60px;">
                                                        <i class="fas fa-wrench text-white fa-2x"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <h5 class="mb-2">Standard Repair</h5>
                                                <p class="text-muted mb-3">
                                                    Standard troubleshooting and repair process. Recommended for most laptop repairs.
                                                </p>
                                                <div class="d-flex align-items-center">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="repair_mode" id="standard" value="standard" checked>
                                                        <label class="form-check-label fw-semibold text-success" for="standard">
                                                            Selected
                                                        </label>
                                                    </div>
                                                    <span class="mx-2 text-muted">•</span>
                                                    <small class="text-muted">This is the default and only available repair mode</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <input type="hidden" name="repair_mode" id="selectedRepairMode" value="standard">
                        </div>

                        {{-- Risk Assessment --}}
                        <div class="mb-5">
                            <label class="form-label fw-bold text-dark mb-3">
                                <i class="fas fa-shield-alt me-2 text-primary"></i>
                                Initial Risk Assessment
                            </label>
                            <div class="alert alert-light border">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-info-circle text-info fa-lg"></i>
                                    </div>
                                    <div>
                                        <p class="mb-0 text-sm">Risk level will be automatically assessed based on your problem description. You can adjust it during the repair process.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Form Actions --}}
                        <div class="d-flex justify-content-between pt-4 border-top">
                            <a href="{{ route('repairs.index') }}" class="btn bg-gradient-secondary text-white shadow">
                                <i class="fas fa-times me-2"></i> Cancel
                            </a>
                            <button type="submit" class="btn bg-gradient-success text-white shadow" id="submitBtn">
                                <i class="fas fa-play-circle me-2"></i> Start Repair Session
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Tips --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header pb-0 p-3">
                    <h6 class="mb-0">
                        <i class="fas fa-lightbulb me-2 text-warning"></i>
                        Quick Tips for Better Repairs
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-xs me-3 bg-gradient-primary shadow text-center border-radius-sm">
                                    <i class="fas fa-camera text-white opacity-10"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-sm">Take Photos</h6>
                                    <p class="text-xs text-muted mb-0">Document the device condition</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-xs me-3 bg-gradient-info shadow text-center border-radius-sm">
                                    <i class="fas fa-clipboard-list text-white opacity-10"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-sm">Checklist</h6>
                                    <p class="text-xs text-muted mb-0">Follow step-by-step process</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-xs me-3 bg-gradient-success shadow text-center border-radius-sm">
                                    <i class="fas fa-tools text-white opacity-10"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-sm">Right Tools</h6>
                                    <p class="text-xs text-muted mb-0">Prepare tools before starting</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Device type selection
    const deviceOptions = document.querySelectorAll('.device-option');
    const selectedDevice = document.getElementById('selectedDevice');
    
    deviceOptions.forEach(option => {
        option.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            const isDisabled = this.classList.contains('opacity-50');
            
            if (!isDisabled) {
                // Remove active class from all options
                deviceOptions.forEach(opt => {
                    opt.classList.remove('border-primary', 'border-2');
                    opt.classList.add('border-0');
                });
                
                // Add active class to selected option
                this.classList.remove('border-0');
                this.classList.add('border-primary', 'border-2');
                
                // Update hidden input
                selectedDevice.value = value;
            }
        });
    });

    // Set laptop as default active
    const laptopOption = document.querySelector('.device-option[data-value="laptop"]');
    if (laptopOption) {
        laptopOption.classList.remove('border-0');
        laptopOption.classList.add('border-primary', 'border-2');
    }

    // Repair mode selection
    const repairOptions = document.querySelectorAll('.repair-option');
    const selectedRepairMode = document.getElementById('selectedRepairMode');
    
    repairOptions.forEach(option => {
        option.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            const isDisabled = this.classList.contains('opacity-50');
            
            if (!isDisabled) {
                // Remove active class from all options
                repairOptions.forEach(opt => {
                    opt.classList.remove('border-primary', 'border-2');
                    opt.classList.add('border-0');
                });
                
                // Add active class to selected option
                this.classList.remove('border-0');
                this.classList.add('border-primary', 'border-2');
                
                // Update hidden input
                selectedRepairMode.value = value;
            }
        });
    });

    // Set standard as default active
    const standardOption = document.querySelector('.repair-option[data-value="standard"]');
    if (standardOption) {
        standardOption.classList.remove('border-0');
        standardOption.classList.add('border-primary', 'border-2');
    }

    // Form validation
    const form = document.getElementById('repairForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Starting...';
    });

    // Character counter for problem description
    const textarea = document.querySelector('textarea[name="problem_description"]');
    if (textarea) {
        const charCount = document.createElement('div');
        charCount.className = 'text-end text-xs text-muted mt-1';
        textarea.parentNode.appendChild(charCount);
        
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length} characters`;
            
            if (length < 20) {
                charCount.classList.add('text-danger');
                charCount.classList.remove('text-success');
            } else if (length < 100) {
                charCount.classList.remove('text-danger', 'text-success');
            } else {
                charCount.classList.add('text-success');
                charCount.classList.remove('text-danger');
            }
        });
        
        // Trigger on load
        textarea.dispatchEvent(new Event('input'));
    }
});
</script>

<style>
.card {
    border-radius: 1rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.hover-lift {
    transition: all 0.2s ease;
    cursor: pointer;
}

.hover-lift:hover:not(.opacity-50) {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #2dce89 0%, #5cd9a6 100%);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #1171ef 0%, #5d9dfc 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ff6b35 0%, #ff8a50 100%);
}

.bg-gradient-secondary {
    background: linear-gradient(135deg, #8898aa 0%, #aab8c5 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #11cdef 0%, #5dc9fc 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #f5365c 0%, #f56036 100%);
}

.input-group.input-group-outline .form-control,
.input-group.input-group-outline .form-select {
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
}

.input-group.input-group-outline .form-control:focus,
.input-group.input-group-outline .form-select:focus {
    border-color: #2dce89;
    box-shadow: 0 0 0 2px rgba(45, 206, 137, 0.25);
}

.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.icon.icon-xs {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.75rem;
}

.device-option.active,
.repair-option.active {
    border: 2px solid #1171ef !important;
}

.border-radius-md {
    border-radius: 0.75rem;
}

.btn {
    transition: all 0.2s ease;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}

.alert-light {
    background-color: #f8f9fa;
    border-color: #e9ecef;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    border-radius: 10px;
}

.text-xs {
    font-size: 0.75rem;
}
</style>
@endsection