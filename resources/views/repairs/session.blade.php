@extends('layouts.template')

@section('content')
<div class="container">
    <h4 class="mb-3">Repair Session</h4>

    <p class="text-muted">
        Follow the steps carefully. If unsure, stop and seek a technician.
    </p>

    {{-- Example step --}}
    @include('repairs.partials.step-card', [
        'step' => [
            'number' => 1,
            'title' => 'Disconnect power',
            'instruction' => 'Unplug the charger and remove the battery.',
            'warning' => 'Do not work while the device is powered.'
        ]
    ])

    <a href="{{ route('repairs.show', $repair->id) }}" class="btn btn-secondary">
        Back to Chat
    </a>
</div>
@endsection
