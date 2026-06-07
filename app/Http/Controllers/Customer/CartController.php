<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dish;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        return response()->json(['cart' => $this->getCart()]);
    }

    public function add(Request $request, $id)
    {
        $dish = Dish::findOrFail($id);
        $user = Auth::guard('customer')->user();

        if ($user) {
            // Save to DB
            $cartItem = CartItem::firstOrNew([
                'u_id' => $user->u_id,
                'd_id' => $dish->d_id,
            ]);

            $cartItem->quantity = $cartItem->exists ? $cartItem->quantity + 1 : 1;
            $cartItem->save();
        } else {
            // Save to session (guest)
            $cart = session()->get('cart', []);

            $imgPath = !empty($dish->img)
                ? (str_contains($dish->img, 'uploads/dishes')
                    ? asset($dish->img)
                    : asset('uploads/dishes/'.$dish->img))
                : asset('customer_css/images/pizza.jpg');

            $cart[$id] = [
                "d_id" => $dish->d_id,
                "title" => $dish->title,
                "quantity" => isset($cart[$id]) ? $cart[$id]['quantity'] + 1 : 1,
                "price" => (float) $dish->price,
                "img" => $imgPath,
            ];

            session()->put('cart', $cart);
        }

        return response()->json(['cart' => $this->getCart()]);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::guard('customer')->user();
        $action = $request->input('action');

        if ($user) {
            $item = CartItem::where('u_id', $user->u_id)->where('d_id', $id)->first();
            if (!$item) return response()->json(['error' => 'Item not found'], 404);

            if ($action === 'increase') $item->quantity++;
            elseif ($action === 'decrease') $item->quantity = max(1, $item->quantity - 1);
            elseif ($action === 'set') $item->quantity = max(1, (int) $request->input('quantity', 1));

            $item->save();
        } else {
            $cart = session()->get('cart', []);
            if (!isset($cart[$id])) return response()->json(['error' => 'Item not found'], 404);

            if ($action === 'increase') $cart[$id]['quantity']++;
            elseif ($action === 'decrease') $cart[$id]['quantity'] = max(1, $cart[$id]['quantity'] - 1);
            elseif ($action === 'set') $cart[$id]['quantity'] = max(1, (int) $request->input('quantity', 1));

            session()->put('cart', $cart);
        }

        return response()->json(['cart' => $this->getCart()]);
    }

    public function remove($id)
    {
        $user = Auth::guard('customer')->user();

        if ($user) {
            CartItem::where('u_id', $user->u_id)->where('d_id', $id)->delete();
        } else {
            $cart = session()->get('cart', []);
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return response()->json(['cart' => $this->getCart()]);
    }

    public function clear()
    {
        $user = Auth::guard('customer')->user();

        if ($user) {
            CartItem::where('u_id', $user->u_id)->delete();
        } else {
            session()->forget('cart');
        }

        return response()->json(['cart' => []]);
    }

    public function getCart()
    {
        $user = Auth::guard('customer')->user();

        if ($user) {
            $items = CartItem::where('u_id', $user->u_id)->with('dish')->get();
            $cart = [];

            foreach ($items as $item) {
                $dish = $item->dish;

                $imgPath = !empty($dish->img)
                    ? (str_contains($dish->img, 'uploads/dishes')
                        ? asset($dish->img)
                        : asset('uploads/dishes/'.$dish->img))
                    : asset('customer_css/images/pizza.jpg');

                $cart[$dish->d_id] = [
                    "d_id" => $dish->d_id,
                    "title" => $dish->title,
                    "quantity" => $item->quantity,
                    "price" => (float) $dish->price,
                    "img" => $imgPath,
                ];
            }

            return $cart;
        }

        return session()->get('cart', []);
    }


    public function getCartItems()
{
    $user = auth('customer')->user();
    if (!$user) return response()->json(['cart' => [], 'total' => '0.00']);

    $cartItems = CartItem::with('dish')->where('u_id', $user->u_id)->get();

    $cart = [];
    $total = 0;

    foreach ($cartItems as $item) {
        $dish = $item->dish;

        // Correct image handling
        $imgPath = !empty($dish->img)
            ? (str_contains($dish->img, 'uploads/dishes')
                ? asset($dish->img)
                : asset('uploads/dishes/'.$dish->img))
            : asset('customer_css/images/pizza.jpg');

        $cart[$dish->d_id] = [
            'd_id' => $dish->d_id,
            'title' => $dish->title, // ✅ fixed from ->name to ->title
            'price' => (float) $dish->price,
            'quantity' => $item->quantity,
            'img' => $imgPath, // ✅ fixed from ->image_url to ->img
        ];

        $total += $item->quantity * $dish->price;
    }

    return response()->json([
        'cart' => $cart,
        'total' => number_format($total, 2)
    ]);
}




}
