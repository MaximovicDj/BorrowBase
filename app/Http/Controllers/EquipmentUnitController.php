<?php

namespace App\Http\Controllers;

use App\Enum\EquipmentUnitStatus;
use App\Http\Requests\EquipmentUnitRequest;
use App\Http\Resources\EquipmentUnitResource;
use App\Models\Equipment;
use App\Models\EquipmentUnit;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentUnitController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', EquipmentUnit::class);

        $name = trim($request->string('name')->toString());
        $status = $request->enum('status', EquipmentUnitStatus::class);
        $perPage = $request->integer('perPage', 10);
        $units = EquipmentUnit::with('equipment:id,name')
            ->searchByIdentifier($name)
            ->searchByStatus($status)
            ->orderByDesc('id')
            ->paginate(in_array($perPage, [5, 10, 15, 20], true) ? $perPage : 10)
            ->withQueryString();

        return Inertia::render('equipment_units/Index', [
            'equipmentUnits' => EquipmentUnitResource::collection($units),
            'name' => $name,
            'status' => $status?->value ?? 'all',
            'statuses' => EquipmentUnitStatus::cases(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', EquipmentUnit::class);

        return Inertia::render('equipment_units/Create', $this->formOptions());
    }

    public function store(EquipmentUnitRequest $request): RedirectResponse
    {
        EquipmentUnit::create($request->validated());

        return to_route($request->boolean('create_another') ? 'equipment_units.create' : 'equipment_units.index')
            ->with('success', 'Equipment unit created successfully.');
    }

    public function show(EquipmentUnit $equipmentUnit): Response
    {
        $this->authorize('view', $equipmentUnit);

        return Inertia::render('equipment_units/Show', [
            'equipmentUnit' => new EquipmentUnitResource($equipmentUnit->load('equipment:id,name')),
        ]);
    }

    public function edit(EquipmentUnit $equipmentUnit): Response
    {
        $this->authorize('update', $equipmentUnit);

        return Inertia::render('equipment_units/Edit', [
            ...$this->formOptions(),
            'equipmentUnit' => new EquipmentUnitResource($equipmentUnit),
        ]);
    }

    public function update(EquipmentUnitRequest $request, EquipmentUnit $equipmentUnit): RedirectResponse
    {
        $equipmentUnit->update($request->validated());

        return to_route('equipment_units.index')->with('success', 'Equipment unit updated successfully.');
    }

    public function destroy(EquipmentUnit $equipmentUnit): RedirectResponse
    {
        $this->authorize('delete', $equipmentUnit);
        $equipmentUnit->delete();

        return to_route('equipment_units.index')->with('success', 'Equipment unit deleted successfully.');
    }

    private function formOptions(): array
    {
        return [
            'equipments' => Equipment::orderBy('name')->get(['id', 'name']),
            'statuses' => EquipmentUnitStatus::cases(),
        ];
    }
}
