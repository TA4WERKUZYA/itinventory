<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Tenancy\TenantManager;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function __construct(private TenantManager $tenantManager) {}

    public function index()
    {
        $offices = Office::withCount(['users'])->paginate(20);
        return view('admin.offices.index', compact('offices'));
    }

    public function create()
    {
        return view('admin.offices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:offices,slug'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $office = Office::create($validated);

        // Create dedicated tenant database
        $this->tenantManager->createDatabase($office);

        return redirect()->route('admin.offices.index')
            ->with('success', 'Офис успешно создан. База данных выделена.');
    }

    public function edit(Office $office)
    {
        return view('admin.offices.edit', compact('office'));
    }

    public function update(Request $request, Office $office)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:offices,slug,' . $office->id],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $office->update($validated);

        return redirect()->route('admin.offices.index')
            ->with('success', 'Офис успешно обновлен.');
    }

    public function destroy(Office $office)
    {
        $this->tenantManager->initialize($office);

        if ($office->hardware()->count() > 0 || $office->users()->count() > 0) {
            return back()->with('error', 'Нельзя удалить офис, содержащий технику или пользователей.');
        }

        $office->delete();

        return redirect()->route('admin.offices.index')
            ->with('success', 'Офис успешно удален.');
    }
}
