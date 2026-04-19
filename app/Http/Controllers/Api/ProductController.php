<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // 1. GET
    public function index() {
        $products = Product::all();
        return new ProductResource('Success', 'Daftar semua menu Kopi Kenangan berhasil diambil', $products);
    }

    // 2. POST
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price_r' => 'required|numeric',
            'price_l' => 'required|numeric',
            'price_j' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Data tidak valid atau kurang lengkap',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::create($request->all());
        return new ProductResource('Success', 'Produk Kopi Kenangan berhasil ditambahkan!', $product);
    }

    // 3. GET 
    public function show($id) {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return new ProductResource('Success', 'Detail produk berhasil ditemukan', $product);
    }

    // 4. PUT
    public function update(Request $request, $id) {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'category' => 'sometimes|string',
            'price_r' => 'sometimes|numeric',
            'price_l' => 'sometimes|numeric',
            'price_j' => 'sometimes|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Format data update salah',
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update($request->all());
        return new ProductResource('Success', 'Data produk berhasil diubah!', $product);
    }

    // 5. DEL
    public function destroy($id) {
        $product = Product::find($id);
        
        if ($product) {
            $product->delete();
            return new ProductResource('Success', 'Data produk berhasil dihapus!', null);
        }
        
        return response()->json([
            'status' => 'Failed',
            'message' => 'Produk tidak ditemukan'
        ], 404);
    }
}