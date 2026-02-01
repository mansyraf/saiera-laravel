@extends('layouts.template')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Repair</h3>

    <form action="{{ route('repairs.update', $repair->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Device Type --}}
        <div class="mb-3">
            <label class="form-label">Device Type</label>
            <select name="device_type" class="form-select">
                <option value="laptop" @selected($repair->device_type === 'laptop')>
                    Laptop
                </option>
            </select>
        </div>

        {{-- Repair Mode --}}
        <div class="mb-3">
            <label class="form-label">Repair Mode</label>
            <select name="repair_mode" class="form-select">
                <option value="chat" @selected($repair->repair_mode === 'chat')>
                    Chat
                </option>
                <option value="camera" @selected($repair->repair_mode === 'camera')>
                    Camera
                </option>
            </select>
        </div>

        {{-- Symptoms --}}
        <div class="mb-3">
            <label class="form-label">Symptoms</label>
            <textarea name="symptoms"
                      class="form-control"
                      rows="4">{{ $repair->symptoms }}</textarea>
        </div>

        {{-- Suspected Components --}}
        <div class="mb-3">
            <label class="form-label">Suspected Components</label>
            <textarea name="suspected_components"
                      class="form-control"
                      rows="3">{{ $repair->suspected_components }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('repairs.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
