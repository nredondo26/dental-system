<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.services');
    }

    public function index()
    {
        $services = Service::where('clinic_id', auth()->user()->clinic_id)
            ->orderBy('category')->orderBy('name')
            ->paginate(20);

        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category'         => 'required|string|max:100',
            'name'             => 'required|string|max:200',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15',
            'color'            => 'nullable|string|max:7',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        Service::create($data);

        return back()->with('success', __('messages.service_created'));
    }

    public function update(Request $request, Service $service)
    {
        abort_unless($service->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'name'             => 'required|string|max:200',
            'price'            => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15',
            'active'           => 'boolean',
        ]);

        $data['active'] = $request->boolean('active');
        $service->update($data);

        return back()->with('success', __('messages.service_updated'));
    }

    public function destroy(Service $service)
    {
        abort_unless($service->clinic_id === auth()->user()->clinic_id, 403);
        $service->delete();
        return back()->with('success', __('messages.service_deleted'));
    }
}
