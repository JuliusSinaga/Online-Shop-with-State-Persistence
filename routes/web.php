<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $products = [
        ["id"=>1, "name"=>"Kaos Batak", "price"=>80000, "img"=>"https://via.placeholder.com/300x300/4F46E5/ffffff?text=Kaos+Batak"],
        ["id"=>2, "name"=>"Ulos Tradisional", "price"=>150000, "img"=>"https://via.placeholder.com/300x300/7C3AED/ffffff?text=Ulos"],
        ["id"=>3, "name"=>"Gantungan Kunci Toba", "price"=>25000, "img"=>"https://via.placeholder.com/300x300/EC4899/ffffff?text=Gantungan"],
        ["id"=>4, "name"=>"Topi Samosir", "price"=>50000, "img"=>"https://via.placeholder.com/300x300/F59E0B/ffffff?text=Topi"],
        ["id"=>5, "name"=>"Tas Tenun", "price"=>120000, "img"=>"https://via.placeholder.com/300x300/10B981/ffffff?text=Tas+Tenun"],
        ["id"=>6, "name"=>"Selendang Batik", "price"=>95000, "img"=>"https://via.placeholder.com/300x300/EF4444/ffffff?text=Selendang"],
    ];

    $filter = $request->get('filter', 'default');

    if ($filter == 'asc') {
        usort($products, fn($a,$b) => $a['price'] - $b['price']);
    } elseif ($filter == 'desc') {
        usort($products, fn($a,$b) => $b['price'] - $a['price']);
    }

    $cartCount = count(session('cart', []));

    return view('shop.index', compact('products', 'filter', 'cartCount'));
});

Route::post('/add-to-cart', function (Request $request) {
    $cart = session('cart', []);
    
    $cart[] = [
        'id' => $request->id,
        'name' => $request->name,
        'price' => $request->price,
    ];
    
    session(['cart' => $cart]);
    
    return redirect('/')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
});

Route::get('/cart', function () {
    $cart = session('cart', []);
    $total = array_sum(array_column($cart, 'price'));
    
    return view('shop.cart', compact('cart', 'total'));
});

Route::post('/clear-cart', function () {
    session()->forget('cart');
    return redirect('/cart')->with('success', 'Keranjang berhasil dikosongkan!');
});

Route::get('/checkout', function () {
    $cart = session('cart', []);
    
    if (empty($cart)) {
        return redirect('/cart');
    }
    
    $total = array_sum(array_column($cart, 'price'));
    
    return view('shop.checkout', compact('cart', 'total'));
});

Route::post('/checkout', function (Request $request) {
    // Simpan pesanan (bisa ditambahkan ke database nanti)
    $orderData = [
        'name' => $request->name,
        'email' => $request->email,
        'address' => $request->address,
        'phone' => $request->phone,
        'cart' => session('cart', []),
        'total' => array_sum(array_column(session('cart', []), 'price')),
        'date' => now(),
    ];
    
    // Simpan ke session sebagai history pesanan
    $orders = session('orders', []);
    $orders[] = $orderData;
    session(['orders' => $orders]);
    
    // Kosongkan keranjang
    session()->forget('cart');
    
    return redirect('/summary')->with('order', $orderData);
});

Route::get('/summary', function () {
    $order = session('order');
    
    if (!$order) {
        return redirect('/');
    }
    
    return view('shop.summary', compact('order'));
});
