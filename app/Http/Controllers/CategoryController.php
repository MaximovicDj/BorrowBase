<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\IndexCategoryRequest;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly CategoryService $categoryService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(IndexCategoryRequest $request): Response
    {
        $query = Category::orderBy('id', 'desc')
            ->searchByName($request->validated('name'))
            ->searchByStatus($request->validated('status'));

        return Inertia::render('categories/Index', [
            'categories' => CategoryResource::collection(
                $query->paginate($request->perPage())->withQueryString()
            ),
            'name' => $request->validated('name'),
            'status' => $request->validated('status'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Category::class);

        return Inertia::render('categories/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->categoryService->create($request->validated());

        $toRoute = $request->save_another ? 'categories.create' : 'categories.index';

        return to_route($toRoute)
            ->with('success', 'Category created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): Response
    {
        $this->authorize('view', $category);

        return Inertia::render('categories/Show', [
            'category' => new CategoryResource($category),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): Response
    {
        $this->authorize('update', $category);

        return Inertia::render('categories/Edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->categoryService->update($category, $request->validated());

        return to_route('categories.index')
            ->with('success', 'Category updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $this->categoryService->delete($category);

        return to_route('categories.index')
            ->with('success', 'Category deleted.');
    }

    public function toggleStatus(Category $category): void
    {
        $this->authorize('toggleStatus', $category);

        $this->categoryService->toggleStatus($category);
    }
}
