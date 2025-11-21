<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $products = Product::when($search, function($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('price', 'like', '%' . $search . '%');
        })->get();
        
        return view('products.index', compact('products', 'search'));
    }
    public function adminIndex(Request $request)
    {
        $search = $request->input('search');
        
        $products = Product::when($search, function($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('price', 'like', '%' . $search . '%')
                        ->orWhere('stock', 'like', '%' . $search . '%');
        })->get();
        
        return view('admin.products.index', compact('products', 'search'));
    }
    public function create()
    {
        return view('admin.products.create');
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'image' => 'required|image|max:5120', // 5MB in KB
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal. Silakan periksa kembali form Anda.');
        }

        try {
            $imageData = file_get_contents($request->file('image')->getRealPath());
            $base64Image = base64_encode($imageData);

            // Create product
            $product = Product::create([
                'name' => $request->name,
                'image' => $base64Image,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function show(string $id)
    {
        //
    }
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'image' => 'nullable|image|max:5120', // 5MB in KB
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal. Silakan periksa kembali form Anda.');
        }

        try {
            $product = Product::findOrFail($id);
            $base64Image = $product->image;

            // If new image uploaded
            if ($request->hasFile('image')) {
                $imageData = file_get_contents($request->file('image')->getRealPath());
                $base64Image = base64_encode($imageData);
            }

            // Update product
            $product->update([
                'name' => $request->name,
                'image' => $base64Image,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function destroy(string $id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // Delete product (no file to delete since image is stored as base64)
            $product->delete();

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
