<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    // Simple inventory adjustments using a table 'inventories' that stores product_id and qty
    public function index()
    {
        $items = DB::table('inventories')
            ->join('products','inventories.product_id','=','products.id')
            ->select('products.*','inventories.qty')
            ->get();
        return response()->json($items);
    }

    public function adjust(Request $req, $productId)
    {
        $data = $req->validate(['qty'=>'required|integer']);
        $exists = DB::table('inventories')->where('product_id',$productId)->first();
        if ($exists) {
            DB::table('inventories')->where('product_id',$productId)->update(['qty'=>$data['qty']]);
        } else {
            DB::table('inventories')->insert(['product_id'=>$productId,'qty'=>$data['qty']]);
        }
        return response()->json(['product_id'=>$productId,'qty'=>$data['qty']]);
    }

    public function sale(Request $req, $productId)
    {
        $data = $req->validate(['qty'=>'required|integer|min:1']);
        $current = DB::table('inventories')->where('product_id',$productId)->value('qty') ?? 0;
        if ($current < $data['qty']) {
            return response()->json(['error'=>'Insufficient stock'],400);
        }
        DB::table('inventories')->where('product_id',$productId)->decrement('qty',$data['qty']);
        return response()->json(['product_id'=>$productId,'sold'=>$data['qty']]);
    }
}
