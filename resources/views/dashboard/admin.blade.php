@extends('layouts.template')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Welcome back, {{ auth()->user()->name }}!</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <p class="text-muted ms-4">
                        You are logged in as an <strong>Administrator</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card mb-4">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Users</p>
                            <h5 class="font-weight-bolder">
                                {{ \App\Models\User::count() }}
                            </h5>
                            <p class="mt-3 mb-0 text-sm">
                                <span class="text-success me-2">
                                    <i class="fa fa-arrow-up"></i>
                                </span>
                                <span class="text-nowrap">Total registered users</span>
                            </p>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape icon-lg bg-gradient-primary shadow text-center border-radius-xl">
                            <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12">
        <div class="card mb-4">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Repairs</p>
                            <h5 class="font-weight-bolder">
                                {{ \App\Models\Repair::count() }}
                            </h5>
                            <p class="mt-3 mb-0 text-sm">
                                <span class="text-success me-2">
                                    <i class="fa fa-arrow-up"></i>
                                </span>
                                <span class="text-nowrap">Total repairs</span>
                            </p>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape icon-lg bg-gradient-danger shadow text-center border-radius-xl">
                            <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12">
        <div class="card mb-4">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Technicians</p>
                            <h5 class="font-weight-bolder">
                                {{ \App\Models\User::where('role', 'technician')->count() }}
                            </h5>
                            <p class="mt-3 mb-0 text-sm">
                                <span class="text-success me-2">
                                    <i class="fa fa-arrow-up"></i>
                                </span>
                                <span class="text-nowrap">Active technicians</span>
                            </p>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape icon-lg bg-gradient-success shadow text-center border-radius-xl">
                            <i class="ni ni-paper-badge text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12">
        <div class="card mb-4">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-uppercase font-weight-bold">Messages</p>
                            <h5 class="font-weight-bolder">
                                {{ \App\Models\Message::count() }}
                            </h5>
                            <p class="mt-3 mb-0 text-sm">
                                <span class="text-success me-2">
                                    <i class="fa fa-arrow-up"></i>
                                </span>
                                <span class="text-nowrap">Total messages</span>
                            </p>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape icon-lg bg-gradient-warning shadow text-center border-radius-xl">
                            <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
