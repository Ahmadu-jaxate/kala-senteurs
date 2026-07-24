<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide !');
        }
        $total = array_sum(array_map(fn($item) => $item['prix'] * $item['quantite'], $cart));
        return view('orders.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'adresse_livraison' => 'required|string',
            'ville' => 'required|string',
            'code_postal' => 'required|string',
            'telephone' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['prix'] * $item['quantite'], $cart));

        $order = Order::create([
            'user_id' => auth()->id(),
            'statut' => 'en_attente',
            'total' => $total,
            'adresse_livraison' => $request->adresse_livraison,
            'ville' => $request->ville,
            'code_postal' => $request->code_postal,
            'telephone' => $request->telephone,
        ]);

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantite' => $item['quantite'],
                'prix_unitaire' => $item['prix'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('orders.confirmation', $order->id);
    }

    public function confirmation($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('orders.confirmation', compact('order'));
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('orders.index', compact('orders'));
    }
}