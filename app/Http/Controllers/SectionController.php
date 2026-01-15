<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = Section::all();
        return view('sections.sections',compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
      $req->validate(
        [ 
            'section_name'=>'required|unique:sections',
            'description'=> 'required'

    
    ],
        ['section_name.required'=>'يجب ادخال اسم القسم',
          'section_name.unique'=>'اسم القسم مضاف مسبقا',
          'description.required'=>' الوصف مطلوووووووووووووب',

         ]

);
 Section::create([
        'section_name'=> $req->section_name,
        'description'=> $req->description,
        'created_by'=> Auth::user()->name
          ]);

   return redirect()->back();









        
     //   $IsExist = Section::where('section_name','=',$request->section_name)->exists();
       // if($IsExist){
         //   session()->flash('Error','خطأ القسم مسجل مسبقا');
           // return redirect()->back();
       // }
        //else{
          //  Section::create([
        //'section_name'=> $request->section_name,
        //'description'=> $request->description,
        //'created_by'=> Auth::user()->name
          //  ]);
            //session()->flash('Add','تم اضافة القسم بنجاح');
             //return redirect()->back();
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Section $section)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Section $section)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req)
    {
        $id =$req->id;
        $req->validate(['section_name'=>'required|unique:sections,section_name,' . $id, 
        'description'=> 'required'],
        
        ['section_name.required'=>'يجب ادخال اسم القسم',
        'section_name.unique'=>'اسم القسم مضاف مسبقا',
        'description.required'=>' الوصف مطلوووووووووووووب',
        
        ]
        
      );
      $section= Section::findOrFail($id);
          
        $section->update(['section_name'=> $req->section_name,
        'description'=> $req->description,
        'created_by'=> Auth::user()->name
    ]);
 return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $req)
    {
      $id = $req->id;
      Section::findOrFail($id)->delete();
        return redirect()->back();
    }
}
