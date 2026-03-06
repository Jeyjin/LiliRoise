<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = Auth::user()->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }

        return view('checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'payment' => 'required|in:sbp,cash'
        ]);

        $user = Auth::user();
        $cart = $user->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }

        // Проверка наличия товаров
        foreach ($cart->items as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()->back()->with('error',
                    "Товара «{$item->product->title}» осталось только {$item->product->stock} шт.");
            }
        }

        DB::beginTransaction();

        try {
            // Уменьшаем остатки товаров
            foreach ($cart->items as $item) {
                $item->product->decrement('stock', $item->quantity);
            }


            Order::create([
                'user_id' => $user->id,
                'cart_id' => $cart->id,
                'status' => 'В обработке'
            ]);

            // Создаем новую пустую корзину
            $cart->status = 'ordered';
            $cart->save();

            Cart::create(['user_id' => $user->id]);

            DB::commit();

            return redirect()->route('checkout.success')->with('success', 'Заказ оформлен!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ошибка при оформлении заказа');
        }
    }

    public function success()
    {
        return view('checkout-success');
    }
}
