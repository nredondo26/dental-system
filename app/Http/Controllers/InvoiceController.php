<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Patient;
use App\Models\InvoiceResolution;
use App\Models\ElectronicInvoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('patient')
            ->where('clinic_id', auth()->user()->clinic_id)
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, fn($q, $s) => $q->where('invoice_number', 'like', "%$s%"))
            ->orderByDesc('issue_date')
            ->paginate(20);

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $patients = Patient::where('clinic_id', auth()->user()->clinic_id)->orderBy('last_name')->get();
        $patient = $request->patient_id ? Patient::find($request->patient_id) : null;
        return view('invoices.create', compact('patients', 'patient'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id,clinic_id,' . auth()->user()->clinic_id,
            'issue_date' => 'required|date',
            'due_date'   => 'nullable|date',
            'tax_rate'   => 'nullable|numeric|min:0|max:100',
            'discount'   => 'nullable|numeric|min:0',
            'notes'      => 'nullable|string',
            'items'               => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|integer|min:1',
            'items.*.unit_price'  => 'required|numeric|min:0',
        ]);

        $clinicId = auth()->user()->clinic_id;
        $taxRate = $data['tax_rate'] ?? 0;

        $resolution = InvoiceResolution::where('clinic_id', $clinicId)->where('active', true)
            ->where('current_number', '<', \DB::raw('end_number'))
            ->where('from_date', '<=', now()->toDateString())
            ->where('to_date', '>=', now()->toDateString())
            ->first();

        if ($resolution) {
            $nextNum = $resolution->nextNumber();
            $number = $resolution->prefix . str_pad($nextNum, 6, '0', STR_PAD_LEFT);
            $resolutionId = $resolution->id;
        } else {
            $number = 'INV-' . date('Y') . '-' . str_pad(Invoice::where('clinic_id', $clinicId)->whereYear('created_at', date('Y'))->count() + 1, 5, '0', STR_PAD_LEFT);
            $resolutionId = null;
        }

        $subtotal = 0;
        $totalTaxAmount = 0;
        $processedItems = [];

        foreach ($data['items'] as $item) {
            $lineTotal = $item['quantity'] * $item['unit_price'];
            $lineDiscount = $item['discount'] ?? 0;
            $lineNet = $lineTotal - $lineDiscount;
            $lineTax = $lineNet * ($taxRate / 100);
            $lineTotalWithTax = $lineNet + $lineTax;

            $processedItems[] = [
                'description'     => $item['description'],
                'quantity'        => $item['quantity'],
                'unit_price'      => $item['unit_price'],
                'discount'        => $lineDiscount,
                'total'           => $lineNet,
                'tax_percentage'  => $taxRate,
                'tax_amount'      => $lineTax,
                'total_with_tax'  => $lineTotalWithTax,
            ];

            $subtotal += $lineNet;
            $totalTaxAmount += $lineTax;
        }

        $total = $subtotal + $totalTaxAmount - ($data['discount'] ?? 0);

        $invoice = Invoice::create([
            'clinic_id'      => $clinicId,
            'patient_id'     => $data['patient_id'],
            'invoice_number' => $number,
            'resolution_id'  => $resolutionId,
            'issue_date'     => $data['issue_date'],
            'due_date'       => $data['due_date'] ?? null,
            'subtotal'       => $subtotal,
            'tax_rate'       => $taxRate,
            'tax_amount'     => $totalTaxAmount,
            'discount'       => $data['discount'] ?? 0,
            'total'          => $total,
            'notes'          => $data['notes'] ?? null,
            'status'         => 'draft',
        ]);

        foreach ($processedItems as $item) {
            $invoice->items()->create($item);
        }

        ElectronicInvoice::create([
            'invoice_id' => $invoice->id,
            'clinic_id'  => $clinicId,
            'status'     => 'pending',
        ]);

        return redirect()->route('invoices.show', $invoice)->with('success', __('messages.invoice_created'));
    }

    public function show(Invoice $invoice)
    {
        abort_unless($invoice->clinic_id === auth()->user()->clinic_id, 403);
        $invoice->load('patient', 'items', 'payments');
        return view('invoices.show', compact('invoice'));
    }

    public function pdf(Invoice $invoice)
    {
        abort_unless($invoice->clinic_id === auth()->user()->clinic_id, 403);
        $invoice->load('patient', 'items', 'payments');
        $clinic = auth()->user()->clinic;
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'clinic'));
        return $pdf->download("factura-{$invoice->invoice_number}.pdf");
    }

    public function pay(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'amount'       => 'required|numeric|min:0.01',
            'method'       => 'required|in:cash,card,transfer,check,insurance,other',
            'reference'    => 'nullable|string|max:100',
            'payment_date' => 'required|date',
        ]);

        Payment::create([
            'clinic_id'    => $invoice->clinic_id,
            'invoice_id'   => $invoice->id,
            'patient_id'   => $invoice->patient_id,
            'amount'       => $data['amount'],
            'method'       => $data['method'],
            'reference'    => $data['reference'] ?? null,
            'payment_date' => $data['payment_date'],
        ]);

        $paidTotal = $invoice->payments()->sum('amount');
        $invoice->update([
            'paid_amount' => $paidTotal,
            'status'      => $paidTotal >= $invoice->total ? 'paid' : 'partial',
        ]);

        return back()->with('success', __('messages.payment_registered'));
    }
}
