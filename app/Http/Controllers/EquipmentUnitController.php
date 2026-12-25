<?php

namespace App\Http\Controllers;

use App\Enum\EquipmentUnitStatus;
use App\Http\Requests\EquipmentUnit\IndexEquipmentUnitRequest;
use App\Http\Requests\EquipmentUnit\StoreEquipmentUnitRequest;
use App\Http\Requests\EquipmentUnit\UpdateEquipmentUnitRequest;
use App\Http\Resources\EquipmentUnitResource;
use App\Models\Equipment;
use App\Models\EquipmentUnit;
use App\Services\EquipmentUnitService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentUnitController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly EquipmentUnitService $equipmentUnitService) {}

    public function index(IndexEquipmentUnitRequest $request): Response
    {
        $name = trim($request->string('name')->toString());
        $status = $request->enum('status', EquipmentUnitStatus::class);
        $units = EquipmentUnit::with('equipment:id,name')
            ->searchByIdentifier($name)
            ->searchByStatus($status)
            ->orderByDesc('id')
            ->paginate($request->perPage())
            ->withQueryString();

        return Inertia::render('equipment_units/Index', [
            'equipmentUnits' => EquipmentUnitResource::collection($units),
            'name' => $name,
            'status' => $status->value ?? 'all',
            'statuses' => EquipmentUnitStatus::cases(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', EquipmentUnit::class);

        return Inertia::render('equipment_units/Create', $this->formOptions());
    }

    public function store(StoreEquipmentUnitRequest $request): RedirectResponse
    {
        $this->equipmentUnitService->create($request->validated());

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

    public function update(UpdateEquipmentUnitRequest $request, EquipmentUnit $equipmentUnit): RedirectResponse
    {
        $this->equipmentUnitService->update($equipmentUnit, $request->validated());

        return to_route('equipment_units.index')->with('success', 'Equipment unit updated successfully.');
    }

    public function destroy(EquipmentUnit $equipmentUnit): RedirectResponse
    {
        $this->authorize('delete', $equipmentUnit);

        $this->equipmentUnitService->delete($equipmentUnit);

        return to_route('equipment_units.index')->with('success', 'Equipment unit deleted successfully.');
    }

    /** @return array{equipments: Collection<int, Equipment>, statuses: list<EquipmentUnitStatus>} */
    private function formOptions(): array
    {
        return [
            'equipments' => Equipment::orderBy('name')->get(['id', 'name']),
            'statuses' => EquipmentUnitStatus::cases(),
        ];
    }
}
