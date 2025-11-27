<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Exports\ExportOffice;
use App\Models\PositionHistory;
use Maatwebsite\Excel\Facades\Excel;

class OfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $offices = Office::where('is_delete','0')->get();
        return view('office.index',compact('offices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('office.create');

    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'officeName' => 'required|string|max:255',
        ]);

        $office = Office::create([
            "office_name" => $request->officeName,
        ]);

        PositionHistory::create([
            'office_id' => $office->id
        ]);

        return redirect()->route('office.index')->with('success', 'New office created.');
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
        $office = Office::find($id);

        return view('office.edit', compact('office'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'officeName' => 'required|string|max:255',
        ]);

        Office::where('id',$id)->update([
            "office_name" => $request->officeName,
        ]);

        return redirect()->route('office.index')->with('success', 'New office updated.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $count_office = PositionHistory::where('office_id',$id)->where('status','active')->first();
        
        if(!$count_office){

            Office::where('id',$id)->update([
                "is_delete" => '1',
                "deleted_at" => now(),
            ]);

            return redirect()->back()->with('success', 'This Office is deleted');
        }else{

            return redirect()->back()->with('error', 'This Office is currently used');

        }
  
    }

    public function exportExcel(){

        return Excel::download(new ExportOffice, 'office.xlsx');
        
    }
}
