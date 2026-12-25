<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\EquipmentUnit;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class EquipmentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Equipment::class);

        $query = Equipment::with('category')
            ->latest()
            ->searchByName($request->name)
            ->searchByStatus($request->status)
            ->searchByCategory($request->category);

        $perPage = $request->perPage ?? 10;

        return Inertia::render('equipments/Index', [
            'equipments' => EquipmentResource::collection($query->paginate($perPage)->withQueryString()),
            'categories' => $this->getCategories(),
            'status' => $request->status,
            'name' => $request->name,
            'category' => $request->category,
            'perPage' => $request->query('perPage'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Equipment::class);

        return Inertia::render('equipments/Create', [
            'categories' => $this->getCategories(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EquipmentRequest $request)
    {
        $this->authorize('create', Equipment::class);

        Equipment::create([
            ...$request->validated(),
            'slug' => Str::slug($request->name),
        ]);

        $route = $request->create_another ? 'equipments.create' : 'equipments.index';

        return to_route($route)
            ->with('success', 'Equipment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipment $equipment)
    {
        $this->authorize('view', $equipment);

        return Inertia::render('equipments/Show', [
            'equipment' => new EquipmentResource($equipment->load('category')),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Equipment $equipment)
    {
        $this->authorize('update', $equipment);

        $relations = ['category'];
        if ($request->user()->can('viewAny', EquipmentUnit::class)) {
            $relations[] = 'equipmentUnits';
        }

        return Inertia::render('equipments/Edit', [
            'equipment' => new EquipmentResource($equipment->load($relations)),
            'categories' => $this->getCategories(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEquipmentRequest $request, Equipment $equipment)
    {
        $this->authorize('update', $equipment);
        $equipment->update($request->validated());

        return to_route('equipments.index')->with('success', 'Equipment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->authorize('delete', $equipment);

        DB::transaction(function () use ($equipment): void {
            $equipment = Equipment::lockForUpdate()->findOrFail($equipment->id);
            if ($equipment->equipmentUnits()->exists()) {
                throw ValidationException::withMessages([
                    'delete' => 'This equipment has linked units. Move or delete the units before deleting the equipment.',
                ]);
            }

            $equipment->delete();
        });

        return to_route('equipments.index')
            ->with('success', 'Equipment deleted successfully.');
    }

    public function toggleStatus(Equipment $equipment)
    {
        $this->authorize('toggleStatus', $equipment);
        $equipment->status = ! $equipment->status;
        $equipment->update();
    }

    private function getCategories()
    {
        return Category::select('id', 'name')
            ->where('status', 1)
            ->get();
    }
}
