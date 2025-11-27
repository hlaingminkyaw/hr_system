<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use App\Exports\ExportPosition;
use App\Models\PositionHistory;
use App\Models\DepartmentPosition;
use Maatwebsite\Excel\Facades\Excel;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $positions = Position::where('is_delete','0')->get();
        return view('position.index',compact('positions'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('position.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'positionName' => 'required|string|max:255',
        ]);

        Position::create([
            "position_name" => $request->positionName,
        ]);

        return redirect()->route('position.index')->with('success', 'New position created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $position = Position::find($id);

        return view('position.edit', compact('position'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'positionName' => 'required|string|max:255',
        ]);

        Position::where('id',$id)->update([
            "position_name" => $request->positionName,
        ]);

        return redirect()->route('position.index')->with('success', 'New position updated.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $count_position = PositionHistory::where('position_id',$id)->where('status','active')->first();
        
        if(!$count_position){

            Position::where('id',$id)->update([
                "is_delete" => '1',
                "deleted_at" => now(),
            ]);

            return redirect()->back()->with('success', 'This Position is deleted');
        }else{

            return redirect()->back()->with('error', 'This Position is currently used');

        }

    }

    public function exportExcel(){

        return Excel::download(new ExportPosition, 'position.xlsx');

    }
}
