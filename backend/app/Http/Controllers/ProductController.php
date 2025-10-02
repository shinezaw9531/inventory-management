<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::all();
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'name'=>'required|string',
            'sku'=>'required|string|unique:products,sku',
            'price'=>'required|numeric',
            'description'=>'nullable|string'
        ]);
        $p = Product::create($data);
        return response()->json($p,201);
    }

    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function update(Request $req, $id)
    {
        $p = Product::findOrFail($id);
        $p->update($req->only(['name','sku','price','description']));
        return response()->json($p);
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
