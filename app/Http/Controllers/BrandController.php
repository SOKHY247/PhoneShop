<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\StoreBrandsRequest;
// use App\Http\Requests\StoreCategoryRequest;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $brands = Brand::select('id', 'name')->whereLike('name', '%' . $request->search . '%' ?? '')
        ->forPage($request->page ?? 1, $request->limit ?? 15)->with('products')->get();
        $total = Brand::count();

        return response()->json([
            'data' => $brands,
            'total' => $total
        ]);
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
    public function store(StoreBrandRequest $request)
    {
          $brand = Brand::create($request->validated());
        return response()->json([
            'data'=> $brand,
            'message'=> 'brand created successfully',
            
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $brand = Brand::findOrFail($id);
        if(!$brand){
            return response()->json([
                'msg'=>'brand not found'
            ], 404);
        }
        return response()->json([
            'data'=> $brand
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBrandRequest $request, string $id)
    {
         $brand = Brand::findOrFail($id);
        $brand->update($request->validated());
        return response()->json([
            'message'=> 'brand updated successfully',
            'data'=> $brand
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $brand = Brand::where( 'id',$id)->delete();
       if(!$brand){
        $brand->delete();
        return response()->json([
            'message'=> 'brand not found',
            
        ], 404);
       }
        return response()->json([
            'message'=> 'brand deleted successfully',
            
        ]);
    }
}
