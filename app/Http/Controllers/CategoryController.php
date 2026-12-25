<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryReqeust;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Category::class);

        $query = Category::orderBy('id', 'desc')
            ->searchByName($request->name)
            ->searchByStatus($request->status);

        $perPage = $request->has('perPage') ? $request->perPage : 10;

        return Inertia::render('categories/Index', [
            'categories' => CategoryResource::collection(
                $query->paginate($perPage)->withQueryString()
            ),
            'name' => $request->query('name'),
            'status' => $request->query('status'),
            'perPage' => $request->query('perPage'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Category::class);

        return Inertia::render('categories/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $this->authorize('create', Category::class);

        Category::create([
            ...$request->validated(),
            'slug' => Str::slug($request->name),
        ]);
        $toRoute = $request->save_another ? 'categories.create' : 'categories.index';

        return to_route($toRoute)
            ->with('success', 'Category created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $this->authorize('view', $category);

        return Inertia::render('categories/Show', [
            'category' => new CategoryResource($category),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this->authorize('update', $category);

        return Inertia::render('categories/Edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryReqeust $request, Category $category)
    {
        $this->authorize('update', $category);

        $category->update([
            ...$request->validated(),
            'slug' => Str::slug($request->name),
        ]);

        return to_route('categories.index')
            ->with('success', 'Category updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        DB::transaction(function () use ($category): void {
            $category = Category::lockForUpdate()->findOrFail($category->id);
            if ($category->equipments()->exists()) {
                throw ValidationException::withMessages([
                    'delete' => 'This category contains equipment. Move or delete the equipment before deleting the category.',
                ]);
            }

            $category->delete();
        });

        return to_route('categories.index')
            ->with('success', 'Category deleted.');
    }

    public function toggleStatus(Category $category)
    {
        $this->authorize('toggleStatus', $category);

        $category->status = ! $category->status;
        $category->update();
    }
}
