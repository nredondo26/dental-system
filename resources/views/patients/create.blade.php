@extends('layouts.app')

@section('title', __('patients.new'))
@section('page-title', __('patients.new'))

@section('page-actions')
    <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('patients.store') }}">
            @csrf
            @include('patients._form')
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ __('app.save') }}</button>
                <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
