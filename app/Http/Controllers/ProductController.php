<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = Section::all();
        $products = Product::all();
        return view('products.products',compact('sections','products'));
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
      $req->validate([
        'product_name'=>'required|unique:products'
        ,'section_id'=>'required',


      ]);
      Product::create([
        'product_name'=>$req->product_name,
        'description'=>$req->description,
        'section_id'=>$req->section_id,
        
      ]);
      return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $req)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req)
    {
       $section = Section::where('section_name',$req->section_name)->first();
       $product = Product::findOrFail($req->id);
       $product->update([
        'product_name'=> $req->product_name,
        'description'=> $req->description,
        'section_id' => $section->id
       ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $req)
    {
      $id = $req->id;  // ✅ صح
      Product::findOrFail($id)->delete();
      return redirect()->back()->with('delete', 'تم حذف المنتج بنجاح');

    }
}
