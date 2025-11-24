<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Http\Requests\StoreComputerRequest;
use App\Http\Requests\UpdateComputerRequest;
use Illuminate\Http\Response;


class ComputerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Computer::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreComputerRequest $request)
    {
       $computer = new Computer();
       $computer->computer_brand = $request->input('computer_brand');
       $computer->computer_model = $request->input('computer_model'); 
       $computer->computer_price = $request->input('computer_price');
       $computer->computer_ram_size = $request->input('computer_ram_size');
       $computer->computer_is_laptop = $request->input('computer_is_laptop');
        $computer->category_id = $request->input('category_id');
         $computer->barcode = $request->input('barcode');
       $computer->save();

       return $computer;
    }

    /**
     * Display the specified resource.
     */
  // app/Http/Controllers/ComputerController.php

        public function show(Computer $computer)
        {
            // Carga el computador junto con su relación 'category'
            $computer->load('category');
            return response()->json($computer);
        }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateComputerRequest $request, Computer $computer)
    {
        if($computer->update($request->all())){
            return response()->json([
                'message' => true,
                'computer' => $computer
            ],);
        } else {
            return response()->json([
                'message' => false
            ],);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Computer $computer)
    {
        if($computer->delete()){
            return response()->json([
                'message' => true
            ],);
        } else {
            return response()->json([
                'message' => false
            ],);
        }
    }
}
