<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount(['users', 'permissions'])->get();
        return view('roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissions = Permission::getGrouped();
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'array',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'description' => $validated['description'] ?? null,
        ]);

        if (isset($validated['permissions'])) {
            $role->permissions()->attach($validated['permissions']);
        }

        return redirect()->route('roles.index')
            ->with('success', 'نقش با موفقیت ایجاد شد.');
    }

    public function show(string $id): View
    {
        $role = Role::with(['permissions', 'users'])->findOrFail($id);
        return view('roles.show', compact('role'));
    }

    public function edit(string $id): View
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::getGrouped();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'array',
        ]);

        $role->update([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'description' => $validated['description'] ?? null,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')
            ->with('success', 'نقش با موفقیت بروزرسانی شد.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $role = Role::findOrFail($id);

        // جلوگیری از حذف نقش ادمین
        if ($role->name === 'admin') {
            return redirect()->back()
                ->with('error', 'نقش مدیر سیستم قابل حذف نیست.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'نقش با موفقیت حذف شد.');
    }
}
