<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvoiceApiController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Invoice::class, 'invoice');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $invoices = Invoice::with(['patient', 'items', 'payments'])
            ->where('clinic_id', auth()->user()->clinic_id)
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->patient_id, fn($q, $v) => $q->where('patient_id', $v))
            ->when($request->date_from, fn($q, $v) => $q->whereDate('issue_date', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->whereDate('issue_date', '<=', $v))
            ->orderBy('issue_date', 'desc')
            ->paginate($request->per_page ?? 20);

        return InvoiceResource::collection($invoices);
    }

    public function show(Invoice $invoice): InvoiceResource
    {
        $invoice->load(['patient', 'items', 'payments']);

        return new InvoiceResource($invoice);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $validated['clinic_id'] = auth()->user()->clinic_id;
        $validated['tax_rate'] ??= 0;
        $validated['discount'] ??= 0;
        $validated['tax_amount'] = $validated['subtotal'] * ($validated['tax_rate'] / 100);
        $validated['total'] = $validated['subtotal'] + $validated['tax_amount'] - $validated['discount'];
        $validated['paid_amount'] = 0;
        $validated['balance'] = $validated['total'];
        $validated['status'] = Invoice::STATUS_PENDING;
        $validated['invoice_number'] = Invoice::generateNumber($validated['clinic_id']);

        $invoice = Invoice::create($validated);

        foreach ($validated['items'] as $item) {
            $invoice->items()->create($item);
        }

        return response()->json(new InvoiceResource($invoice->load(['patient', 'items'])), 201);
    }

    public function pay(Request $request, Invoice $invoice): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0|max:' . $invoice->balance,
            'method' => 'required|string|in:cash,card,transfer,check,other',
            'reference' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
        ]);

        $payment = $invoice->payments()->create([
            'clinic_id' => $invoice->clinic_id,
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'reference' => $validated['reference'] ?? null,
            'payment_date' => $validated['payment_date'] ?? now(),
        ]);

        $invoice->refresh();

        return response()->json([
            'payment' => [
                'id' => $payment->id,
                'amount' => (float) $payment->amount,
                'method' => $payment->method,
                'reference' => $payment->reference,
                'payment_date' => $payment->payment_date->format('Y-m-d'),
            ],
            'invoice' => new InvoiceResource($invoice->load(['patient', 'items', 'payments'])),
        ]);
    }
}
