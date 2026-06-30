<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DoctorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.users');
    }

    public function index()
    {
        $clinicId = auth()->user()->isSuperAdmin() ? null : auth()->user()->clinic_id;

        $users = User::with('roles')
            ->when($clinicId, fn($q) => $q->where('clinic_id', $clinicId))
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = auth()->user()->isSuperAdmin()
            ? Role::all()
            : Role::whereNotIn('name', ['super-admin'])->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
            'role'     => 'required|exists:roles,name',
            'locale'   => 'nullable|in:es,en',
        ]);

        $clinicId = auth()->user()->isSuperAdmin()
            ? $request->validate(['clinic_id' => 'nullable|exists:clinics,id'])['clinic_id'] ?? null
            : auth()->user()->clinic_id;

        $user = User::create([
            'clinic_id' => $clinicId,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'phone'     => $data['phone'] ?? null,
            'locale'    => $data['locale'] ?? 'es',
        ]);

        $user->assignRole($data['role']);

        if ($data['role'] === 'doctor') {
            DoctorProfile::create([
                'user_id'        => $user->id,
                'license_number' => $request->license_number,
                'specialty'      => $request->specialty,
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', __('messages.user_created'));
    }

    public function edit(User $user)
    {
        $roles = auth()->user()->isSuperAdmin()
            ? Role::all()
            : Role::whereNotIn('name', ['super-admin'])->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->clinic_id === auth()->user()->clinic_id || auth()->user()->isSuperAdmin(), 403);

        $data = $request->validate([
            'name'   => 'required|string|max:100',
            'phone'  => 'nullable|string|max:20',
            'role'   => 'required|exists:roles,name',
            'active' => 'boolean',
            'locale' => 'nullable|in:es,en',
        ]);

        $user->update([
            'name'   => $data['name'],
            'phone'  => $data['phone'] ?? null,
            'active' => $request->boolean('active'),
            'locale' => $data['locale'] ?? 'es',
        ]);

        $user->syncRoles([$data['role']]);

        return back()->with('success', __('messages.user_updated'));
    }
}
