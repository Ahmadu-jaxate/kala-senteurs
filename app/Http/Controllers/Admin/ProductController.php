<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.produits.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'marque' => 'required|string',
            'prix' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nom) . '-' . time();
        $data['actif'] = $request->has('actif') ? 1 : 0;

        Product::create($data);
        return redirect()->route('admin.produits.index')->with('success', 'Produit ajouté !');
    }

    public function edit(Product $produit)
    {
        $categories = Category::all();
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Product $produit)
    {
        $request->validate([
            'nom' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'marque' => 'required|string',
            'prix' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $data = $request->all();
        $data['actif'] = $request->has('actif') ? 1 : 0;

        $produit->update($data);
        return redirect()->route('admin.produits.index')->with('success', 'Produit modifié !');
    }

    public function destroy(Product $produit)
    {
        $produit->delete();
        return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé !');
    }

    public function show(Product $produit) {}
}