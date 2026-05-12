<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class PageController extends Controller
{
    public function home()
    {
        $products = Product::with('category')->take(8)->get();
        return view('pages.home', compact('products'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function categories()
    {
        $categories = Category::with('products')->get();
        return view('pages.categories', compact('categories'));
    }

    public function shopAll()
    {
        $products = Product::where('stock', '>', 0)->with('category')->get();
        return view('pages.shop-all', compact('products'));
    }

    public function wear()
    {
        return view('pages.wear');
    }

    public function walk()
    {
        return view('pages.walk');
    }

    public function living()
    {
        return view('pages.living');
    }

    public function travel()
    {
        return view('pages.travel');
    }

    public function cart()
    {
        return view('pages.cart');
    }

    public function addToCart(\Illuminate\Http\Request $request)
    {
        $cart = session()->get('cart', []);
        
        $id = $request->id;
        $qtyToAdd = $request->has('qty') ? (int)$request->qty : 1;
        
        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $qtyToAdd;
        } else {
            $cart[$id] = [
                "name" => $request->name,
                "quantity" => $qtyToAdd,
                "price" => $request->price,
                "image" => $request->image
            ];
        }
        
        session()->put('cart', $cart);
        // Redirect to cart page when item is added
        return redirect()->route('cart')->with('success', 'Product added to cart successfully!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart')->with('success', 'Product removed from cart successfully!');
    }

    public function checkout()
    {
        return view('pages.checkout');
    }

    public function dashboard()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            $totalProducts = \App\Models\Product::count();
            $totalOrders = \App\Models\Order::count();
            $totalCategories = \App\Models\Category::count();
            $totalUsers = \App\Models\User::count();

            return view('dashboard', compact('totalProducts', 'totalOrders', 'totalCategories', 'totalUsers'));
        }
        return redirect('/');
    }

    public function processCheckout(\Illuminate\Http\Request $request)
    {
        // Validation - Laravel Best Practice
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'payment' => 'required|string',
            'card_number' => 'required|string|max:20',
        ]);

        $cart = session()->get('cart', []);
        
        if(count($cart) == 0) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += (float)$item['price'] * $item['quantity'];
        }

        // Create the order
        $order = \App\Models\Order::create([
            'user_id' => auth()->id() ?? null,
            'total_amount' => $total,
            'status' => 'pending',
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'email' => $validatedData['email'],
            'address' => $validatedData['address'],
            'city' => $validatedData['city'],
            'zip_code' => $validatedData['zip_code'],
            'payment_method' => $validatedData['payment'],
            'card_number' => $validatedData['card_number'],
        ]);

        // Create order items
        foreach($cart as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'image' => $item['image']
            ]);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('pages.shop-all')->with('success', 'Order placed successfully! Thank you for shopping with us.');
    }

    public function favorites()
    {
        $favorites = session()->get('favorites', []);
        return view('pages.favorites', compact('favorites'));
    }

    public function addFavorite(\Illuminate\Http\Request $request)
    {
        $favorites = session()->get('favorites', []);
        
        // Use name as ID for simplicity if ID is not provided
        $id = $request->id ?? md5($request->name);
        
        if(!isset($favorites[$id])) {
            $favorites[$id] = [
                "name" => $request->name,
                "price" => $request->price,
                "image" => $request->image
            ];
            session()->put('favorites', $favorites);
        }
        
        return redirect()->route('favorites')->with('success', 'Added to favorites!');
    }

    public function productDetails(\Illuminate\Http\Request $request)
    {
        $product = [
            'name' => $request->name ?? 'Luxury Pet Collar',
            'price' => $request->price ?? '4000.00',
            'image' => $request->image ?? '/images/wear1.png',
            'description' => 'Premium leather collar with gold-plated hardware. Adjustable and comfortable for daily wear.',
            'rating' => 4.8,
            'reviews' => 128,
            'category' => 'WEAR'
        ];
        return view('pages.product-details', compact('product'));
    }
}
