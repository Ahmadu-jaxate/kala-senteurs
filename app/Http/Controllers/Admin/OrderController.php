<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        return view('admin.commandes.index', compact('orders'));
    }

    public function show(Order $commande)
    {
        $commande->load(['user', 'items.product']);
        return view('admin.commandes.show', compact('commande'));
    }

    public function update(Request $request, Order $commande)
    {
        $commande->update(['statut' => $request->statut]);
        return redirect()->route('admin.commandes.index')->with('success', 'Statut mis à jour !');
    }

    public function create() { return view('admin.commandes.index'); }
    public function store(Request $request) {}
    public function edit(Order $commande) {}
    public function destroy(Order $commande) {}
}