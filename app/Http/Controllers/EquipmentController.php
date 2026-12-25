<?php

namespace App\Http\Controllers;

use App\Http\Requests\Equipment\IndexEquipmentRequest;
use App\Http\Requests\Equipment\StoreEquipmentRequest;
use App\Http\Requests\Equipment\UpdateEquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\EquipmentUnit;
use App\Services\EquipmentService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly EquipmentService $equipmentService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(IndexEquipmentRequest $request): Response
    {
        $query = Equipment::with('category')
            ->withCount('equipmentUnits')
            ->latest()->orderByDesc('id')
            ->searchByName($request->validated('name'))
            ->searchByStatus($request->validated('status'))
            ->searchByCategory($request->validated('category'));

        return Inertia::render('equipments/Index', [
            'equipments' => EquipmentResource::collection($query->paginate($request->perPage())->withQueryString()),
            'categories' => $this->getCategories(),
            'status' => $request->validated('status'),
            'name' => $request->validated('name'),
            'category' => $request->validated('category'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Equipment::class);

        return Inertia::render('equipments/Create', [
            'categories' => $this->getCategories(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $this->equipmentService->create($request->validated());

        $route = $request->create_another ? 'equipments.create' : 'equipments.index';

        return to_route($route)
            ->with('success', 'Equipment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipment $equipment): Response
    {
        $this->authorize('view', $equipment);

        return Inertia::render('equipments/Show', [
            'equipment' => new EquipmentResource($equipment->load('category')),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Equipment $equipment): Response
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
    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $this->equipmentService->update($equipment, $request->validated());

        return to_route('equipments.index')->with('success', 'Equipment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->authorize('delete', $equipment);

        $this->equipmentService->delete($equipment);

        return to_route('equipments.index')
            ->with('success', 'Equipment deleted successfully.');
    }

    public function toggleStatus(Equipment $equipment): void
    {
        $this->authorize('toggleStatus', $equipment);

        $this->equipmentService->toggleStatus($equipment);
    }

    /** @return Collection<int, Category> */
    private function getCategories(): Collection
    {
        return Category::select('id', 'name')
            ->where('status', 1)
            ->get();
    }
}
