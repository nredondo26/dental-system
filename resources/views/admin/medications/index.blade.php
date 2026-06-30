@extends('layouts.app')

@section('title', __('medications.title'))
@section('page-title', __('medications.title'))

@section('page-actions')
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#medicationModal">
        <i class="bi bi-plus-lg me-1"></i>{{ __('medications.new') }}
    </button>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="medicationSearch" class="form-control" placeholder="{{ __('medications.search_hint') }}">
        <style>
        .pagination { font-size: .85rem; }
        .pagination .page-link { padding: .25rem .6rem; }
        </style>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="medicationsTable">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('medications.name') }}</th>
                        <th>{{ __('medications.generic_name') }}</th>
                        <th>{{ __('medications.presentation') }}</th>
                        <th>{{ __('medications.category') }}</th>
                        <th>{{ __('medications.unit') }}</th>
                        <th>{{ __('medications.unit_cost') }}</th>
                        <th>{{ __('medications.active') }}</th>
                        <th>{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($medications as $med)
                    <tr>
                        <td>{{ $med->name }}</td>
                        <td class="text-muted">{{ $med->generic_name ?? '-' }}</td>
                        <td>{{ $med->presentation ?? '-' }}</td>
                        <td>{{ $med->category ?? '-' }}</td>
                        <td>{{ $med->unit }}</td>
                        <td>{{ currency_format($med->unit_cost) }}</td>
                        <td>
                            @if($med->active)
                                <span class="badge bg-success">{{ __('app.yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('app.no') }}</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-medication"
                                    data-id="{{ $med->id }}"
                                    data-name="{{ $med->name }}"
                                    data-generic_name="{{ $med->generic_name }}"
                                    data-presentation="{{ $med->presentation }}"
                                    data-category="{{ $med->category }}"
                                    data-unit="{{ $med->unit }}"
                                    data-unit_cost="{{ $med->unit_cost }}"
                                    data-notes="{{ $med->notes }}"
                                    data-active="{{ $med->active ? '1' : '0' }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.medications.destroy', $med) }}" class="d-inline" onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $medications->links() }}
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="medicationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="medicationForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">{{ __('medications.new') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('admin.medications._form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.edit-medication').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        document.getElementById('modalTitle').textContent = '{{ __("medications.edit") }}';
        document.getElementById('medicationForm').action = '/admin/medications/' + id;
        document.getElementById('medicationForm').insertAdjacentHTML('afterbegin', '<input type="hidden" name="_method" value="PUT">');
        document.getElementById('name').value = this.dataset.name;
        document.getElementById('generic_name').value = this.dataset.generic_name;
        document.getElementById('presentation').value = this.dataset.presentation;
        document.getElementById('category').value = this.dataset.category;
        document.getElementById('unit').value = this.dataset.unit;
        document.getElementById('unit_cost').value = this.dataset.unit_cost;
        document.getElementById('notes').value = this.dataset.notes;
        document.getElementById('active').checked = this.dataset.active === '1';
        new bootstrap.Modal(document.getElementById('medicationModal')).show();
    });
});

document.getElementById('medicationModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('medicationForm').reset();
    document.getElementById('medicationForm').action = '{{ route("admin.medications.store") }}';
    document.getElementById('medicationForm').querySelector('input[name="_method"]')?.remove();
    document.getElementById('modalTitle').textContent = '{{ __("medications.new") }}';
});

document.getElementById('medicationSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#medicationsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush
