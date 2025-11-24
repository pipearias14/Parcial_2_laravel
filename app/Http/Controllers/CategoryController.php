<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return Category::all();
    }

    /**
     * Store a newly created resource in storaged
     */
    public function store(StoreCategoryRequest $request)
    {
        // Ahora $request->validated() sí existe y funciona
        $category = Category::create($request->validated());
        
        return response()->json($category, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return $category->load('computers');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category) 
    {
   
        $category->update($request->validated());

        return response()->json($category->load('computers'), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
            return response()->noContent();
    }

    public function activeWithComputers()
    {
        return Category::where('is_active', true) // Filtra solo las activas
                       ->with('computers')        // Carga los computadores relacionados
                       ->get();
    }
}
