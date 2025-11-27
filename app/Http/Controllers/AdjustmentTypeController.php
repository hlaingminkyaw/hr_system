<?php

namespace App\Http\Controllers;

use App\Models\AdjustmentType;
use App\Models\SalaryAdjustment;
use Illuminate\Http\Request;

class AdjustmentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $adjustment_types = AdjustmentType::where("status", 'active')->get();
        return view("adjustment_type.index", compact("adjustment_types"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('adjustment_type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'adjustment_type' => 'required|string|max:255',
        ]);

        AdjustmentType::create([
            "adjustment_type_name" => $request->adjustment_type,
        ]);

        return redirect()->route('adjustment_type.index')->with('success', 'New Adjustment Type is created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AdjustmentType $adjustmentType)
    {
        //
      
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $adjustment_type = AdjustmentType::find($id);

        return view('adjustment_type.edit', compact('adjustment_type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'adjustment_type' => 'required|string|max:255',
        ]);

        AdjustmentType::where('id',$id)->update([
            "adjustment_type_name" => $request->adjustment_type,
        ]);

        return redirect()->route('adjustment_type.index')->with('success', 'New leave type updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $count_adjustment_type = SalaryAdjustment::where('adjustment_type_id',$id)->first();
        
        if(!$count_adjustment_type){

            AdjustmentType::where('id',$id)->update([
               "status" => "inactive"
            ]);

            return redirect()->back()->with('success', 'This Adjustment Type is deleted');
        }else{

            return redirect()->back()->with('error', 'This Adjustment Type is already used');

        }
    }
}
