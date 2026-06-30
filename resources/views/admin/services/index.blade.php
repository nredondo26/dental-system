@extends('layouts.app')

@section('title', __('nav.services'))
@section('page-title', __('nav.services'))

@section('page-actions')
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalService">
        <i class="bi bi-plus-lg me-1"></i>Nuevo servicio
    </button>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nombre</th><th>Categoría</th><th class="text-end">Precio</th><th>Duración</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $service->name }}</div>
                        <div class="text-muted small">{{ Str::limit($service->description, 60) }}</div>
                    </td>
                    <td>{{ $service->category ?? '—' }}</td>
                    <td class="text-end">{{ currency_format($service->price) }}</td>
                    <td>{{ $service->duration_minutes ? $service->duration_minutes . ' min' : '—' }}</td>
                    <td>
                        <span class="badge {{ $service->active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $service->active ? __('app.active') : __('app.inactive') }}
                        </span>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-secondary edit-service"
                                data-id="{{ $service->id }}"
                                data-name="{{ $service->name }}"
                                data-price="{{ $service->price }}"
                                data-category="{{ $service->category }}"
                                data-duration="{{ $service->duration_minutes }}"
                                data-description="{{ $service->description }}"
                                data-active="{{ (int)$service->active }}"
                                data-bs-toggle="modal" data-bs-target="#modalService">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="d-inline"
                              onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No hay servicios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-white">{{ $services->links() }}</div>
    @endif
</div>

{{-- Modal Crear/Editar --}}
<div class="modal fade" id="modalService" tabindex="-1">
    <div class="modal-dialog">
        <form id="serviceForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Precio *</label>
                    <input type="number" name="price" class="form-control" min="0" step="0.01" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Duración (min)</label>
                    <input type="number" name="duration_minutes" class="form-control" min="5" step="5">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Categoría</label>
                    <input type="text" name="category" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Estado</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="active" value="1" checked role="switch">
                        <label class="form-check-label">{{ __('app.active') }}</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const createUrl = '{{ route("admin.services.store") }}';
document.getElementById('modalService').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const form = document.getElementById('serviceForm');
    form.querySelector('[name="name"]').value = '';
    form.querySelector('[name="price"]').value = '';
    form.querySelector('[name="duration_minutes"]').value = '';
    form.querySelector('[name="category"]').value = '';
    form.querySelector('[name="description"]').value = '';
    form.querySelector('[name="active"]').checked = true;

    if (btn && btn.classList.contains('edit-service')) {
        const id = btn.dataset.id;
        form.action = `/admin/services/${id}`;
        const method = form.querySelector('[name="_method"]') || (() => { const i = document.createElement('input'); i.type='hidden'; i.name='_method'; form.insertBefore(i, form.firstChild); return i; })();
        method.value = 'PUT';
        form.querySelector('[name="name"]').value = btn.dataset.name;
        form.querySelector('[name="price"]').value = btn.dataset.price;
        form.querySelector('[name="duration_minutes"]').value = btn.dataset.duration;
        form.querySelector('[name="category"]').value = btn.dataset.category;
        form.querySelector('[name="description"]').value = btn.dataset.description;
        form.querySelector('[name="active"]').checked = btn.dataset.active === '1';
    } else {
        form.action = createUrl;
        const method = form.querySelector('[name="_method"]');
        if (method) method.remove();
    }
});
</script>
@endpush
