@extends('layouts.app')

@section('title', __('inventory.movements'))
@section('page-title', __('inventory.movements') . ' — ' . $inventory->name)

@section('page-actions')
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalMovement">
        <i class="bi bi-plus-lg me-1"></i>{{ __('inventory.register_movement') }}
    </button>
    <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="card stat-card p-3 text-center">
            <div class="text-muted small">{{ __('inventory.current_stock') }}</div>
            <div class="fs-3 fw-bold {{ $inventory->isLowStock() ? 'text-danger' : 'text-success' }}">
                {{ $inventory->stock }}
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card stat-card p-3 text-center">
            <div class="text-muted small">{{ __('inventory.min_stock') }}</div>
            <div class="fs-3 fw-bold">{{ $inventory->min_stock }}</div>
        </div>
    </div>
    <div class="col-4">
        <div class="card stat-card p-3 text-center">
            <div class="text-muted small">{{ __('inventory.unit_cost') }}</div>
            <div class="fs-3 fw-bold">{{ currency_format($inventory->unit_cost) }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('app.date') }}</th>
                    <th>{{ __('inventory.type') }}</th>
                    <th class="text-center">{{ __('inventory.quantity') }}</th>
                    <th class="text-center">{{ __('inventory.stock_before') }}</th>
                    <th class="text-center">{{ __('inventory.stock_after') }}</th>
                    <th>{{ __('inventory.reason') }}</th>
                    <th>{{ __('app.by') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                <tr>
                    <td class="text-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($m->type === 'in')
                            <span class="badge bg-success">{{ __('inventory.in') }}</span>
                        @elseif($m->type === 'out')
                            <span class="badge bg-danger">{{ __('inventory.out') }}</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ __('inventory.adjustment') }}</span>
                        @endif
                    </td>
                    <td class="text-center fw-bold">{{ $m->quantity }}</td>
                    <td class="text-center">{{ $m->stock_before }}</td>
                    <td class="text-center">{{ $m->stock_after }}</td>
                    <td>{{ $m->reason ?? '—' }}</td>
                    <td>{{ $m->user?->name ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">{{ __('inventory.no_movements') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($movements->hasPages())
    <div class="card-footer bg-white">{{ $movements->links() }}</div>
    @endif
</div>

{{-- Modal --}}
<div class="modal fade" id="modalMovement" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.inventory.movements.store', $inventory) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('inventory.register_movement') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ __('inventory.type') }} *</label>
                    <select name="type" class="form-select" required>
                        <option value="in">{{ __('inventory.in') }}</option>
                        <option value="out">{{ __('inventory.out') }}</option>
                        <option value="adjustment">{{ __('inventory.adjustment') }}</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ __('inventory.quantity') }} *</label>
                    <input type="number" name="quantity" class="form-control" min="1" required>
                    <div class="form-text">{{ __('inventory.qty_help') }}</div>
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('inventory.reason') }}</label>
                    <input type="text" name="reason" class="form-control" maxlength="200">
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('app.notes') }}</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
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
