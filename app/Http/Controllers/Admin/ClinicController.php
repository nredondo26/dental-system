<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClinicController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:super-admin');
    }

    public function index()
    {
        $clinics = Clinic::withCount('patients', 'users')->orderBy('name')->paginate(20);
        return view('admin.clinics.index', compact('clinics'));
    }

    public function create()
    {
        return view('admin.clinics.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:150',
            'rfc'             => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'phone'           => 'nullable|string|max:20',
            'email'           => 'nullable|email',
            'primary_color'   => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'currency'        => 'nullable|string|max:3',
            'timezone'        => 'nullable|string|max:50',
            'locale'          => 'nullable|in:es,en',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $clinic = Clinic::create($data);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store("clinics/{$clinic->id}", 'public');
            $clinic->update(['logo' => $path]);
        }

        return redirect()->route('admin.clinics.index')->with('success', __('messages.clinic_created'));
    }

    public function edit(Clinic $clinic)
    {
        return view('admin.clinics.edit', compact('clinic'));
    }

    public function update(Request $request, Clinic $clinic)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:150',
            'rfc'             => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'phone'           => 'nullable|string|max:20',
            'email'           => 'nullable|email',
            'primary_color'   => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'currency'        => 'nullable|string|max:3',
            'timezone'        => 'nullable|string|max:50',
            'locale'          => 'nullable|in:es,en',
            'active'          => 'boolean',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($clinic->logo) {
                Storage::disk('public')->delete($clinic->logo);
            }
            $data['logo'] = $request->file('logo')->store("clinics/{$clinic->id}", 'public');
        }

        $data['active'] = $request->boolean('active');
        $clinic->update($data);

        return back()->with('success', __('messages.clinic_updated'));
    }

    public function settings(Clinic $clinic)
    {
        return view('admin.clinics.settings', compact('clinic'));
    }

    public function updateSettings(Request $request, Clinic $clinic)
    {
        $settings = $request->validate([
            'appointment_duration' => 'nullable|integer|min:15',
            'working_hours_start'  => 'nullable|string',
            'working_hours_end'    => 'nullable|string',
            'appointment_reminder' => 'nullable|boolean',
            'tax_name'             => 'nullable|string|max:20',
            'tax_rate'             => 'nullable|numeric|min:0|max:100',
            'invoice_footer'       => 'nullable|string',
        ]);

        $clinic->update(['settings' => array_merge($clinic->settings ?? [], $settings)]);

        $directFields = $request->validate([
            'document_type'        => 'nullable|in:NIT,CC,CE',
            'document_number'      => 'nullable|string|max:20',
            'dv'                   => 'nullable|string|max:5',
            'regime'               => 'nullable|in:simplificado,comun,no_responsable',
            'economic_activity_code' => 'nullable|string|max:10',
            'municipality_code'    => 'nullable|string|max:10',
        ]);

        $clinic->update(array_filter($directFields, fn($v) => !is_null($v)));

        $resolutionSettings = $request->validate([
            'resolution_number'      => 'nullable|string|max:20',
            'resolution_date'        => 'nullable|date',
            'resolution_prefix'      => 'nullable|string|max:10',
            'resolution_from'        => 'nullable|integer|min:1',
            'resolution_to'          => 'nullable|integer|min:1',
            'resolution_from_date'   => 'nullable|date',
            'resolution_to_date'     => 'nullable|date',
        ]);

        $clinic->update(['settings' => array_merge($clinic->settings ?? [], $resolutionSettings)]);

        $mailSettings = $request->validate([
            'mail_driver'     => 'nullable|string|in:smtp,sendmail,mailgun,ses,postmark,log,array',
            'mail_host'       => 'nullable|string|max:255',
            'mail_port'       => 'nullable|integer|min:1|max:65535',
            'mail_username'   => 'nullable|string|max:255',
            'mail_password'   => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|in:tls,ssl,null',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name'    => 'nullable|string|max:255',
        ]);

        if (!empty($mailSettings['mail_host'])) {
            $clinic->update(['mail_settings' => [
                'driver'       => $mailSettings['mail_driver'] ?? 'smtp',
                'host'         => $mailSettings['mail_host'],
                'port'         => $mailSettings['mail_port'] ?? 587,
                'username'     => $mailSettings['mail_username'] ?? '',
                'password'     => $mailSettings['mail_password'] ?? '',
                'encryption'   => $mailSettings['mail_encryption'] ?? 'tls',
                'from_address' => $mailSettings['mail_from_address'] ?? $clinic->email,
                'from_name'    => $mailSettings['mail_from_name'] ?? $clinic->name,
            ]]);
        } else {
            $clinic->update(['mail_settings' => null]);
        }

        return back()->with('success', __('messages.settings_saved'));
    }
}
