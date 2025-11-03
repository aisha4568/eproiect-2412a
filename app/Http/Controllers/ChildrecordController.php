<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Childrecord;
class ChildrecordController extends Controller
{
    
public function childs()
{
    $records = Childrecord::all();
    return view('admin.showRecord', compact('records'));
}


    public function record_data(Request $request)
    
    {
        $request->validate([
            "name" => 'required',
            "age" => 'nullable',
            "gender" => 'nullable',
            "vaccinetype" => 'nullable',
            "image" => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

          $imagename = null;

        if ($request->hasFile('image')) {
            $imagename = time() . "." . $request->image->extension();
            $request->image->move(public_path('uploads'), $imagename);
        }
          $record = new Childrecord();
        $record->name = $request->name;
        $record->age = $request->age;
        $record->gender = $request->gender;
        $record->vaccinetype = $request->vaccinetype;
        $record->image = $imagename;
        $record->save();

        return back()->with('success', 'Record saved successfully!');
    }
}
