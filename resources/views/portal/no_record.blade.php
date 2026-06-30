@extends('portal.layout')

@section('title', __('portal.no_patient_record'))
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card text-center p-5">
            <i class="bi bi-person-x fs-1 text-danger mb-3"></i>
            <h5>{{ __('portal.no_patient_record') }}</h5>
            <p class="text-muted">Si crees que esto es un error, contacta a tu clínica dental para que vinculen tu cuenta.</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right me-1"></i>{{ __('portal.logout') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
