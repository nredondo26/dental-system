@extends('layouts.app')

@section('title', __('nav.inventory'))
@section('page-title', __('nav.inventory'))

@section('page-actions')
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalItem">
        <i class="bi bi-plus-lg me-1"></i>Nuevo artículo
    </button>
@endsection

@section('content')
@if($lowStock->count())
<div class="alert alert-warning d-flex align-items-center mb-3">
    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
    <span><strong>{{ $lowStock->count() }}</strong> {{ __('inventory.low_stock_alert') }}</span>
</div>
@endif
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Artículo</th><th>Categoría</th><th class="text-center">Stock</th><th class="text-center">Mínimo</th><th class="text-end">Precio unit.</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr @class(['table-warning' => $item->stock <= $item->min_stock])>
                    <td>
                        <div class="fw-semibold">{{ $item->name }}</div>
                        <div class="text-muted small">{{ $item->unit ?? '' }}</div>
                    </td>
                    <td>{{ $item->category ?? '—' }}</td>
                    <td class="text-center">
                        <span class="fw-bold {{ $item->stock <= $item->min_stock ? 'text-danger' : '' }}">
                            {{ $item->stock }}
                        </span>
                    </td>
                    <td class="text-center text-muted">{{ $item->min_stock ?? 0 }}</td>
                    <td class="text-end">{{ currency_format($item->unit_cost ?? 0) }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.inventory.movements.index', $item) }}" class="btn btn-sm btn-outline-info" title="{{ __('inventory.movements') }}">
                            <i class="bi bi-arrow-left-right"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-secondary edit-item"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-category="{{ $item->category }}"
                                data-stock="{{ $item->stock }}"
                                data-min-stock="{{ $item->min_stock }}"
                                data-unit="{{ $item->unit }}"
                                data-unit-cost="{{ $item->unit_cost }}"
                                data-bs-toggle="modal" data-bs-target="#modalItem">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.inventory.destroy', $item) }}" class="d-inline"
                              onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No hay artículos en inventario.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="card-footer bg-white">{{ $items->links() }}</div>
    @endif
</div>

{{-- Modal --}}
<div class="modal fade" id="modalItem" tabindex="-1">
    <div class="modal-dialog">
        <form id="itemForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Artículo de inventario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Categoría</label>
                    <input type="text" name="category" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unidad</label>
                    <input type="text" name="unit" class="form-control" placeholder="pzas, caja, mL...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stock mínimo</label>
                    <input type="number" name="min_stock" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Costo unit.</label>
                    <input type="number" name="unit_cost" class="form-control" min="0" step="0.01" value="0">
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
const createUrl = '{{ route("admin.inventory.store") }}';
document.getElementById('modalItem').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const form = document.getElementById('itemForm');
    ['name','category','unit','stock','min_stock','unit_cost'].forEach(k => {
        const el = form.querySelector(`[name="${k}"]`);
        if (el) el.value = btn?.dataset[k.replace('_','')] ?? (k === 'min_stock' || k === 'unit_cost' ? '0' : '');
    });
    if (btn && btn.classList.contains('edit-item')) {
        form.action = `/admin/inventory/${btn.dataset.id}`;
        const m = form.querySelector('[name="_method"]') || (() => { const i = document.createElement('input'); i.type='hidden'; i.name='_method'; form.insertBefore(i, form.firstChild); return i; })();
        m.value = 'PUT';
        form.querySelector('[name="name"]').value = btn.dataset.name;
        form.querySelector('[name="category"]').value = btn.dataset.category;
        form.querySelector('[name="unit"]').value = btn.dataset.unit;
        form.querySelector('[name="stock"]').value = btn.dataset.stock;
        form.querySelector('[name="min_stock"]').value = btn.dataset.minStock;
        form.querySelector('[name="unit_cost"]').value = btn.dataset.unitCost;
    } else {
        form.action = createUrl;
        const m = form.querySelector('[name="_method"]');
        if (m) m.remove();
    }
});
</script>
@endpush
