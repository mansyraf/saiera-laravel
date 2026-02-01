@extends('layouts.template')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">
            Step {{ $step['number'] }}: {{ $step['title'] }}
        </h5>

        <p>{{ $step['instruction'] }}</p>

        @if (!empty($step['warning']))
            <div class="alert alert-warning">
                ⚠ {{ $step['warning'] }}
            </div>
        @endif

        <button class="btn btn-success">
            I’ve completed this step
        </button>
    </div>
</div>
@endsection