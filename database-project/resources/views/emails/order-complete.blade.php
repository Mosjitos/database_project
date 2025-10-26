<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Complete</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px 0;
        }
        .email-container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .email-header {
            background: linear-gradient(135deg, #3F72AF 0%, #112D4E 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .email-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            animation: float 20s linear infinite;
        }
        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 30px); }
        }
        .email-header h1 {
            margin: 0;
            font-size: 36px;
            font-weight: 700;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .email-header p {
            margin: 15px 0 0 0;
            font-size: 18px;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        .email-body {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
        }
        .greeting strong {
            color: #3F72AF;
            font-size: 20px;
        }
        .intro-text {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .order-info {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 5px solid #3F72AF;
        }
        .order-info p {
            margin: 8px 0;
            font-size: 15px;
            color: #112D4E;
        }
        .order-info strong {
            font-weight: 600;
            min-width: 100px;
            display: inline-block;
        }
        .section-title {
            color: #112D4E;
            font-size: 24px;
            font-weight: 700;
            margin: 40px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 3px solid #3F72AF;
        }
        .product-item {
            background: #fff;
            border: 2px solid #e8ecf1;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .product-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(63,114,175,0.15);
            border-color: #3F72AF;
        }
        .product-name {
            font-size: 20px;
            font-weight: 700;
            color: #112D4E;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .product-name .icon {
            font-size: 24px;
        }
        .product-name .title {
            flex: 0 1 auto;
        }
        .platform-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            box-shadow: 0 2px 8px rgba(102,126,234,0.3);
            flex-shrink: 0;
        }
        .keys-label {
            margin: 15px 0 10px 0;
            font-size: 14px;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .key-code {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #00fff5;
            padding: 14px 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 18px;
            font-weight: bold;
            margin: 8px 0;
            display: inline-block;
            letter-spacing: 2px;
            box-shadow: 0 4px 12px rgba(0,255,245,0.2), 0 0 20px rgba(0,255,245,0.1);
            border: 2px solid #00fff5;
            position: relative;
            overflow: hidden;
        }
        .key-code::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(0,255,245,0.2), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        @keyframes shine {
            0% { left: -50%; }
            100% { left: 150%; }
        }
        .no-keys {
            color: #999;
            font-style: italic;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            text-align: center;
        }
        .warning-box {
            background: linear-gradient(135deg, #FFF3CD 0%, #FFE69C 100%);
            border-left: 5px solid #FFC107;
            padding: 20px;
            margin-top: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(255,193,7,0.2);
        }
        .warning-box p {
            margin: 0 0 12px 0;
            font-weight: 700;
            color: #856404;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .warning-box ul {
            margin: 0;
            padding-left: 20px;
            color: #856404;
        }
        .warning-box li {
            margin: 8px 0;
            line-height: 1.5;
        }
        .btn-container {
            text-align: center;
            margin-top: 40px;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #FF6B6B 0%, #EE5A6F 100%);
            color: white;
            padding: 16px 40px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 8px 20px rgba(255,107,107,0.4);
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(255,107,107,0.5);
            background: linear-gradient(135deg, #EE5A6F 0%, #FF6B6B 100%);
        }
        .footer {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 30px 20px;
            text-align: center;
            color: #666;
        }
        .footer p {
            margin: 8px 0;
            font-size: 15px;
        }
        .footer a {
            color: #3F72AF;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .footer a:hover {
            color: #112D4E;
        }
        .footer .emoji {
            font-size: 24px;
            display: inline-block;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>🎮 Order Complete!</h1>
            <p>Your game keys are ready to play</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <p class="greeting">Hi <strong>{{ $order->user->name }}</strong>,</p>
            
            <p class="intro-text">Great news! Your order <strong>#{{ $order->id }}</strong> has been completed and your product keys are ready to use. Get ready to start gaming! 🎉</p>

            <!-- Order Info -->
            <div class="order-info">
                <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Total:</strong> ฿{{ number_format($order->total, 2) }}</p>
            </div>

            <h2 class="section-title">🔑 Your Product Keys</h2>

            <!-- Products & Keys -->
            @foreach($order->orderItems as $item)
                <div class="product-item">
                    <div class="product-name">
                        <span class="icon">🎮</span>
                        <span class="title">{{ $item->product->name }}</span>
                        <span class="platform-badge">{{ $item->product->platform }}</span>
                    </div>
                    
                    @if($item->productKeys && $item->productKeys->count() > 0)
                        <p class="keys-label">
                            {{ $item->productKeys->count() > 1 ? '🔐 Your Activation Keys' : '🔐 Your Activation Key' }}
                        </p>
                        @foreach($item->productKeys as $key)
                            <div class="key-code">{{ $key->key_code }}</div>
                        @endforeach
                    @else
                        <p class="no-keys">⚠️ No keys available</p>
                    @endif
                </div>
            @endforeach

            <!-- Instructions -->
            <div class="warning-box">
                <p>📌 Important Notes</p>
                <ul>
                    <li>Keep your keys safe and secure - treat them like cash!</li>
                    <li>Keys are single-use only and cannot be refunded after activation</li>
                    <li>Activate your keys as soon as possible to ensure they work</li>
                    <li>If you have any issues, contact our support team immediately</li>
                </ul>
            </div>

            <div class="btn-container">
                <a href="{{ route('orders.index') }}" class="btn" style="color: #ffffff !important; text-decoration: none !important;">View My Orders</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for shopping with us! <span class="emoji">🎉</span></p>
            <p>
                <a href="{{ url('/') }}">Visit Our Store</a> 
            </p>
            <p style="margin-top: 15px; font-size: 13px; color: #999;">
                © {{ date('Y') }} KeyGame Store. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>