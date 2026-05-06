<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
// use GuzzleHttp\Psr7\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $product = Product::select('id', 'name', 'price', 'image', 'category_id', 'brand_id')
       ->whereLike("name", "%" . $request->search . "%" ?? "")->with(['category', 'brand']);
       
       if($request->brand_id){
        $product = $product->where('brand_id', $request->brand_id);
       }
         if($request->category_id){
          $product = $product->where('category_id', $request->category_id); 
    }
    $product->forPage($request->page ?? 1, $request->limit ?? 15)->get();

    $products = $product->get();
    $total = Product::count();
    return response()->json([
        'data' => $products,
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
    public function store(StoreProductRequest $request)
    {
        DB::beginTransaction();
        try {
            $path = $request->file('image')->store('images','public');
            $product = Product::create(
                ['image'=>$path] + $request->validated()
            );
            
            DB::commit();
            return response()->json([
                'data'=> $product,
                'message'=> 'product created successfully'
            ], 201);

        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message'=>$e->getMessage()
            ], 422);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
       $product = Product::with(['category', 'brand'])->find($product->id);
       if(!$product){
        return response()->json([ 
            'message' => 'product not found'
        ], 404);
       }
         return response()->json([
          'product' => $product
         ]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
      $data = $request->validated();
      if ($request->hasFile('image')) {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $data['image'] = $request->file('image')->store('images', 'public');
      }

      if ($request->image_remove) {
        Storage::disk('public')->delete($product->image);
        $data['image'] = null;
      }

      $product->update($data);
      return response()->json([
        'data' => $product,
        'message' => 'product updated successfully'
      ], 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product = Product::find($product->id);
        if(!$product){
            return response()->json([
                'message' => 'product not found'
            ], 404); 
          }
          if($product->image){
            Storage::disk('public')->delete($product->image);
          }
          $product->delete();
          return response()->json([
            'message' => 'product deleted successfully'
          ], 200);
        
        // DB::beginTransaction();
        // try {
        //     $product->delete();
        //     DB::commit();
        //     return response()->json([
        //         'message'=> 'product deleted successfully'
        //     ], 200);

        // } catch (Throwable $e) {
        //     DB::rollBack();
        //     return response()->json([
        //         'message'=>$e->getMessage()
        //     ], 422);
        // }
       
    }
    
}
