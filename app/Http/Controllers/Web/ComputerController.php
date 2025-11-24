<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ComputerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $computers = Computer::query()
            ->with('category') // Cargar relación para mostrar el nombre de la categoría en la tabla
            ->when($search, function ($query, $search) {
                $query->where('computer_brand', 'ilike', "%{$search}%")
                      ->orWhere('computer_model', 'ilike', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Computers/Index', [
            'computers' => $computers,
            'filters' => ['search' => $search]
        ]);
    }

    public function create()
    {
        // Enviamos las categorías para el <select>
        return Inertia::render('Computers/Create', [
            'categories' => Category::where('is_active', true)->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'computer_brand' => 'required|string',
            'computer_model' => 'required|string',
            'computer_price' => 'required|numeric',
            'computer_ram_size' => 'required|integer',
            'computer_is_laptop' => 'required|boolean',
            'barcode' => 'nullable|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        Computer::create($validated);

        return redirect()->route('web.computers.index')->with('message', 'Computador creado.');
    }

    public function show(Computer $computer)
    {
        $computer->load('category');
        return Inertia::render('Computers/Show', ['computer' => $computer]);
    }

    public function edit(Computer $computer)
    {
        return Inertia::render('Computers/Edit', [
            'computer' => $computer,
            'categories' => Category::where('is_active', true)->get()
        ]);
    }

    public function update(Request $request, Computer $computer)
    {
        $validated = $request->validate([
            'computer_brand' => 'required|string',
            'computer_model' => 'required|string',
            'computer_price' => 'required|numeric',
            'computer_ram_size' => 'required|integer',
            'computer_is_laptop' => 'required|boolean',
            'barcode' => 'nullable|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $computer->update($validated);

        return redirect()->route('web.computers.index')->with('message', 'Computador actualizado.');
    }

    public function destroy(Computer $computer)
    {
        $computer->delete();
        return redirect()->route('web.computers.index')->with('message', 'Computador eliminado.');
    }
}