<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categpries = Category::select('id', 'name')->whereLike('name', '%' . $request->search . '%' ?? '' )->forPage($request->page ?? 1, 10)->get();
        $total = Category::count();

        return response()->json([
            'data' => $categpries,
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
    public function store(StoreCategoryRequest $request)
    {
         $category = Category::create($request->validated());
        return response()->json([
            'data'=> $category,
            'message'=> 'category created successfully',
            
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        if(!$category){
            return response()->json([
                'msg'=>'category not found'
            ], 404);
        }
        return response()->json([
            'data'=> $category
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
    public function update(StoreCategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->validated());
        return response()->json([
            'message'=> 'category updated successfully',
            'data'=> $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $category = Category::where( 'id',$id)->delete();
       if(!$category){
        // $category = ->delete();
        return response()->json([
            'message'=> 'category not found',
            
        ], 404);
       }
        return response()->json([
            'message'=> 'category deleted successfully',
            
        ]);
    }
}
