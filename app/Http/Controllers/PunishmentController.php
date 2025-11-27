<?php

namespace App\Http\Controllers;

use App\Models\EmployeePunishment;
use App\Models\Position;
use App\Models\Punishment;
use Illuminate\Http\Request;
use App\Models\PositionHistory;

class PunishmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $punishments = Punishment::where("is_delete", 0)->get();
        return view("punishment.index", compact("punishments"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('punishment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'punishmentName' => 'required|string|max:255',
        ]);

        Punishment::create([
            "punishment_name" => $request->punishmentName,
        ]);

        return redirect()->route('punishment.index')->with('success', 'New punishment created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Punishment $punishment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $punishment = Punishment::find($id);

        return view('punishment.edit', compact('punishment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'punishmentName' => 'required|string|max:255',
        ]);

        Punishment::where('id',$id)->update([
            "punishment_name" => $request->punishmentName,
        ]);

        return redirect()->route('punishment.index')->with('success', 'New punishment updated.');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $count_punishment = EmployeePunishment::where('punishment_id',$id)->first();
        
        if(!$count_punishment){

            Punishment::where('id',$id)->update([
                "is_delete" => '1',
                "deleted_at" => now(),
            ]);

            return redirect()->back()->with('success', 'This Punishment is deleted');
        }else{

            return redirect()->back()->with('error', 'This Punishment is currently used');

        }
    }
}
