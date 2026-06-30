@extends('layouts.app')

@section('title', __('invoices.new'))
@section('page-title', __('invoices.new'))

@section('page-actions')
    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm">
    @csrf
    <div class="row g-3">
        {{-- Info general --}}
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('invoices.patient') }} *</label>
                            <select name="patient_id" class="form-select select2" required>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($patients as $pat)
                                    <option value="{{ $pat->id }}" @selected(old('patient_id', $patient?->id) == $pat->id)>
                                        {{ $pat->full_name }} ({{ $pat->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">{{ __('invoices.issue_date') }} *</label>
                            <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('invoices.due_date') }}</label>
                            <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Conceptos --}}
            <div class="card mb-3">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold">{{ __('invoices.items') }}</h6>
                </div>
                <div class="card-body">
                    <div id="items-container">
                        <div class="row g-2 mb-2 item-row">
                            <div class="col-md-5">
                                <input type="text" name="items[0][description]" class="form-control form-control-sm"
                                       placeholder="{{ __('invoices.description') }}" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="items[0][quantity]" class="form-control form-control-sm item-qty"
                                       placeholder="{{ __('invoices.qty') }}" min="1" value="1" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="items[0][unit_price]" class="form-control form-control-sm item-price"
                                       placeholder="{{ __('invoices.unit_price') }}" min="0" step="0.01" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-center">
                                <span class="item-total text-muted small">{{ currency_symbol() }}0.00</span>
                                <button type="button" class="btn btn-sm text-danger ms-auto remove-item" style="display:none">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addItem" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="bi bi-plus"></i> {{ __('invoices.add_item') }}
                    </button>
                </div>
            </div>

            {{-- Notas --}}
            <div class="card">
                <div class="card-body">
                    <label class="form-label">{{ __('invoices.notes') }}</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Totales y guardar --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Resumen</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ __('invoices.subtotal') }}</span>
                        <span id="display-subtotal">{{ currency_symbol() }}0.00</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">{{ __('invoices.tax') }} (%)</span>
                        <input type="number" name="tax_rate" id="taxRate" class="form-control form-control-sm text-end"
                               style="width:80px" value="{{ old('tax_rate', 0) }}" min="0" max="100" step="0.1">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">{{ __('invoices.discount') }}</span>
                        <input type="number" name="discount" id="discountAmt" class="form-control form-control-sm text-end"
                               style="width:80px" value="{{ old('discount', 0) }}" min="0" step="0.01">
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>{{ __('invoices.total') }}</span>
                        <span id="display-total">{{ currency_symbol() }}0.00</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-check-lg me-1"></i>{{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let itemIndex = 1;

function calcTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('.item-qty')?.value) || 0;
        const price = parseFloat(row.querySelector('.item-price')?.value) || 0;
        const line  = qty * price;
        row.querySelector('.item-total').textContent = '{{ currency_symbol() }}' + line.toFixed(2);
        subtotal += line;
    });
    const tax      = subtotal * (parseFloat(document.getElementById('taxRate').value) || 0) / 100;
    const discount = parseFloat(document.getElementById('discountAmt').value) || 0;
    const total    = subtotal + tax - discount;
    document.getElementById('display-subtotal').textContent = '{{ currency_symbol() }}' + subtotal.toFixed(2);
    document.getElementById('display-total').textContent    = '{{ currency_symbol() }}' + total.toFixed(2);
}

function buildRow(index) {
    const div = document.createElement('div');
    div.className = 'row g-2 mb-2 item-row';
    div.innerHTML = `
        <div class="col-md-5"><input type="text" name="items[${index}][description]" class="form-control form-control-sm" placeholder="{{ __('invoices.description') }}" required></div>
        <div class="col-md-2"><input type="number" name="items[${index}][quantity]" class="form-control form-control-sm item-qty" value="1" min="1" required></div>
        <div class="col-md-3"><input type="number" name="items[${index}][unit_price]" class="form-control form-control-sm item-price" min="0" step="0.01" required></div>
        <div class="col-md-2 d-flex align-items-center"><span class="item-total text-muted small">{{ currency_symbol() }}0.00</span>
            <button type="button" class="btn btn-sm text-danger ms-auto remove-item"><i class="bi bi-trash"></i></button>
        </div>`;
    return div;
}

document.getElementById('addItem').addEventListener('click', () => {
    document.getElementById('items-container').appendChild(buildRow(itemIndex++));
});

document.getElementById('items-container').addEventListener('input', calcTotals);
document.getElementById('items-container').addEventListener('click', e => {
    if (e.target.closest('.remove-item')) {
        e.target.closest('.item-row').remove();
        calcTotals();
    }
});
document.getElementById('taxRate').addEventListener('input', calcTotals);
document.getElementById('discountAmt').addEventListener('input', calcTotals);
</script>
@endpush
