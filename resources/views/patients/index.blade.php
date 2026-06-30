@extends('layouts.app')

@section('title', __('nav.patients'))
@section('page-title', __('nav.patients'))

@section('page-actions')
    @can('patients.create')
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>{{ __('patients.new') }}
    </a>
    @endcan
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="{{ __('patients.search_placeholder') }}" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">{{ __('app.search') }}</button>
                @if(request('search'))
                    <a href="{{ route('patients.index') }}" class="btn btn-outline-danger ms-1"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>{{ __('patients.code') }}</th>
                        <th>{{ __('patients.name') }}</th>
                        <th>{{ __('patients.phone') }}</th>
                        <th>{{ __('patients.birth_date') }}</th>
                        <th>{{ __('patients.gender') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $patient->code }}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->full_name) }}&size=32&background=0d6efd&color=fff"
                                     class="rounded-circle me-2" width="32" height="32">
                                <div>
                                    <div class="fw-semibold">{{ $patient->full_name }}</div>
                                    <div class="text-muted small">{{ $patient->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $patient->phone }}</td>
                        <td>{{ $patient->birth_date?->format('d/m/Y') }} @if($patient->age) <span class="text-muted small">({{ $patient->age }} {{ __('patients.years') }})</span> @endif</td>
                        <td>{{ $patient->gender ? __('patients.gender_' . $patient->gender) : '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('patients.edit')
                            <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            {{ __('patients.no_results') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $patients->links() }}
    </div>
</div>
@endsection
