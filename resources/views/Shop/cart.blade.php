<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛒 Keranjang Belanja</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            color: #667eea;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .back-link {
            color: #667eea;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            gap: 10px;
        }

        .cart-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-cart-icon {
            font-size: 5em;
            margin-bottom: 20px;
        }

        .empty-cart p {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 20px;
        }

        .cart-items {
            margin-bottom: 30px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 2px solid #f3f4f6;
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: #f9fafb;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-size: 1.1em;
            color: #333;
            font-weight: 600;
        }

        .item-price {
            color: #667eea;
            font-size: 1.2em;
            font-weight: bold;
        }

        .cart-total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .cart-total h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .cart-total .total-amount {
            font-size: 2em;
            font-weight: bold;
        }

        .cart-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-clear {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-clear:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        .btn-continue {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-continue:hover {
            background: #667eea;
            color: white;
        }

        .alert {
            background: #4ade80;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: slideDown 0.5s ease;
        }

        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <a href="/" class="back-link">← Kembali Belanja</a>
            <h1>🛒 Keranjang Belanja</h1>
        </header>

        @if(session('success'))
        <div class="alert">
            ✅ {{ session('success') }}
        </div>
        @endif

        <div class="cart-content">
            @if(empty($cart))
                <div class="empty-cart">
                    <div class="empty-cart-icon">🛒</div>
                    <p>Keranjang belanja Anda masih kosong</p>
                    <a href="/" class="btn btn-continue">Mulai Belanja</a>
                </div>
            @else
                <div class="cart-items">
                    @foreach($cart as $item)
                    <div class="cart-item">
                        <span class="item-name">{{ $item['name'] }}</span>
                        <span class="item-price">Rp{{ number_format($item['price'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="cart-total">
                    <h2>Total Belanja</h2>
                    <div class="total-amount">Rp{{ number_format($total, 0, ',', '.') }}</div>
                </div>

                <div class="cart-actions">
                    <a href="/checkout" class="btn btn-checkout">
                        ✅ Lanjut ke Checkout
                    </a>
                    <form action="/clear-cart" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-clear" onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                            🗑️ Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
