@extends('layouts.app')

@section('title', __('reports.inventory_valuation'))
@section('page-title', __('reports.inventory_valuation'))

@section('page-actions')
    <a href="{{ route('reports.inventory-valuation-pdf') }}" class="btn btn-success btn-sm">
        <i class="bi bi-file-pdf me-1"></i>{{ __('app.pdf') }}
    </a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">{{ __('reports.total_items') }}</div>
            <div class="fs-3 fw-bold">{{ $itemCount }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">{{ __('reports.total_stock') }}</div>
            <div class="fs-3 fw-bold">{{ number_format($totalStock) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">{{ __('reports.inventory_value') }}</div>
            <div class="fs-3 fw-bold text-success">{{ currency_format($totalValue) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">{{ __('reports.low_stock_items') }}</div>
            <div class="fs-3 fw-bold text-{{ $lowStockCount > 0 ? 'danger' : 'muted' }}">{{ $lowStockCount }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">{{ __('reports.detail') }}</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('inventory.name') }}</th>
                                <th>{{ __('inventory.category') }}</th>
                                <th class="text-end">{{ __('inventory.stock') }}</th>
                                <th class="text-end">{{ __('inventory.unit_cost') }}</th>
                                <th class="text-end">{{ __('reports.total_value') }}</th>
                                <th>{{ __('inventory.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr class="{{ $item->isLowStock() ? 'table-warning' : '' }}">
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category ?? '-' }}</td>
                                <td class="text-end">{{ $item->stock }}</td>
                                <td class="text-end">{{ currency_format($item->unit_cost) }}</td>
                                <td class="text-end fw-semibold">{{ currency_format($item->total_value) }}</td>
                                <td>
                                    @if($item->isLowStock())
                                        <span class="badge bg-warning text-dark">{{ __('inventory.low_stock') }}</span>
                                    @else
                                        <span class="badge bg-success">{{ __('inventory.ok') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="2">{{ __('reports.total') }}</td>
                                <td class="text-end">{{ number_format($totalStock) }}</td>
                                <td></td>
                                <td class="text-end">{{ currency_format($totalValue) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">{{ __('reports.by_category') }}</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('inventory.category') }}</th>
                                <th class="text-end">{{ __('reports.items') }}</th>
                                <th class="text-end">{{ __('reports.value') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($byCategory as $cat)
                            <tr>
                                <td>{{ $cat['category'] }}</td>
                                <td class="text-end">{{ $cat['count'] }}</td>
                                <td class="text-end">{{ currency_format($cat['total_value']) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($lowStockCount > 0)
        <div class="card mt-3 border-warning">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 text-warning mb-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <strong>{{ __('reports.low_stock_alert') }}</strong>
                </div>
                <p class="mb-0 small">{{ $lowStockCount }} {{ __('reports.low_stock_description') }}</p>
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-sm btn-outline-warning mt-2">
                    <i class="bi bi-box-seam me-1"></i>{{ __('inventory.title') }}
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection