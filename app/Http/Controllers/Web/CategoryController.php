<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = Category::query()
            // SOLUCIÓN BLINDADA: Usamos 'use ($search)' para heredar la variable sí o sí
            ->when($search, function ($query) use ($search) {
                // Agrupamos la búsqueda para evitar errores lógicos con el OR
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'ilike', "%{$search}%")
                             ->orWhere('description', 'ilike', "%{$search}%");
                });
            })
            ->withCount('computers')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'filters' => ['search' => $search]
        ]);
    }

    // ... el resto de tus métodos (create, store, etc.) se quedan igual
    public function create()
    {
        return Inertia::render('Categories/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        Category::create($validated);

        return redirect()->route('web.categories.index')
            ->with('message', 'Categoría creada exitosamente.');
    }

    public function show(Category $category)
    {
        $category->load('computers');
        return Inertia::render('Categories/Show', ['category' => $category]);
    }

    public function edit(Category $category)
    {
        return Inertia::render('Categories/Edit', ['category' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $category->update($validated);

        return redirect()->route('web.categories.index')
            ->with('message', 'Categoría actualizada correctamente.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('web.categories.index')
            ->with('message', 'Categoría eliminada.');
    }
}