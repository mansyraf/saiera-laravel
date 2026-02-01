@extends('layouts.template')

@section('content')
<div class="container">
    <h3 class="text-danger mb-3">
        Technician Required
    </h3>

    <p>
        Based on the diagnosis, this repair involves complex or unsafe
        components and should be handled by a professional technician.
    </p>

    <ul>
        <li>Possible motherboard issue</li>
        <li>High-voltage components involved</li>
        <li>Special tools required</li>
    </ul>

    <a href="{{ route('repairs.index') }}" class="btn btn-primary">
        Back to Repairs
    </a>
</div>
@endsection
