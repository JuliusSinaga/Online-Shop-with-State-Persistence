<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✅ Pesanan Berhasil</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 700px;
            width: 100%;
        }

        .success-box {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            animation: bounceIn 0.8s ease;
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.5);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .success-icon {
            font-size: 6em;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        h1 {
            color: #10b981;
            font-size: 2.5em;
            margin: 20px 0;
        }

        .thank-you {
            color: #666;
            font-size: 1.2em;
            margin-bottom: 30px;
        }

        .order-info {
            background: #f9fafb;
            padding: 25px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: left;
        }

        .order-info h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-weight: 600;
        }

        .info-value {
            color: #333;
            text-align: right;
        }

        .items-list {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }

        .total-row {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            font-size: 1.3em;
            font-weight: bold;
        }

        .btn-home {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1em;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        @media (max-width: 768px) {
            .success-box {
                padding: 30px 20px;
            }

            h1 {
                font-size: 2em;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .info-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-box">
            <div class="success-icon">✅</div>
            <h1>Pesanan Berhasil!</h1>
            <p class="thank-you">Terima kasih telah berbelanja di Toko Souvenir Batak</p>

            <div class="order-info">
                <h2>📋 Detail Pesanan</h2>
                
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value">{{ $order['name'] }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $order['email'] }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">No. Telepon</span>
                    <span class="info-value">{{ $order['phone'] }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Alamat</span>
                    <span class="info-value">{{ $order['address'] }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Tanggal Pesanan</span>
                    <span class="info-value">{{ $order['date']->format('d M Y, H:i') }}</span>
                </div>

                <div class="items-list">
                    <h3 style="margin-bottom: 10px; color: #333;">Produk yang dipesan:</h3>
                    @foreach($order['cart'] as $item)
                    <div class="item">
                        <span>{{ $item['name'] }}</span>
                        <span><strong>Rp{{ number_format($item['price'], 0, ',', '.') }}</strong></span>
                    </div>
                    @endforeach
                </div>

                <div class="total-row">
                    <span>Total Pembayaran</span>
                    <span>Rp{{ number_format($order['total'], 0, ',', '.') }}</span>
                </div>
            </div>

            <p style="color: #666; margin: 20px 0;">
                📧 Kami telah mengirim konfirmasi pesanan ke email Anda.<br>
                📦 Pesanan akan segera diproses dan dikirim ke alamat Anda.
            </p>

            <a href="/" class="btn-home">🏠 Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
