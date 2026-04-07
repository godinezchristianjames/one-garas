<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One Garas - Login | Motorshop Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .login-container { background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4); width: 100%; max-width: 420px; overflow: hidden; }
        .login-header { background: #FF6B35; padding: 60px 30px; text-align: center; color: white; }
        
        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 72px;
            font-weight: 800;
            margin-bottom: 5px;
            -webkit-text-stroke: 2px rgba(0,0,0,0.2);
            letter-spacing: -1px;
            line-height: 1;
            text-shadow: 
                3px 3px 0px rgba(255,255,255,0.3),
                -1px -1px 0px rgba(0,0,0,0.2);
        }
        
        .brand-tagline { 
            font-size: 16px; 
            font-weight: 800; 
            letter-spacing: 3px;
            margin-top: 15px;
        }
        
        .login-body { padding: 40px 30px; }
        .form-group { margin-bottom: 22px; }
        label { display: block; margin-bottom: 8px; color: #1B2B4D; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 14px 16px; border: 2px solid #E8EEF7; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; background: #F9FAFB; }
        input[type="email"]:focus, input[type="password"]:focus { outline: none; border-color: #FF6B35; background: white; box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1); }
        input::placeholder { color: #AAA; }
        .error { color: #EF4444; font-size: 13px; margin-top: 6px; }
        .submit-btn { width: 100%; background: linear-gradient(135deg, #FF6B35 0%, #FF8C42 100%); color: white; border: none; padding: 14px; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(255, 107, 53, 0.3); }
        .credentials-box { background: #FFF8F4; border-left: 4px solid #FF6B35; padding: 16px; border-radius: 8px; margin-top: 30px; font-size: 13px; color: #1B2B4D; line-height: 1.6; }
        .credentials-box strong { color: #FF6B35; display: block; margin-bottom: 8px; }
        code { background: white; padding: 3px 8px; border-radius: 4px; font-family: 'Courier New', monospace; color: #FF6B35; margin: 0 4px; font-size: 12px; font-weight: 600; }
        .location { text-align: center; font-size: 12px; color: #888; margin-top: 20px; padding-top: 15px; border-top: 1px solid #E8EEF7; }
        .location strong { color: #FF6B35; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="brand-logo">One Garas</div>
            <div class="brand-tagline">⚙ MOTORSHOP</div>
        </div>
        <div class="login-body">
            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="admin@onegaras.com">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="submit-btn">Sign In</button>
            </form>
            <div class="credentials-box">
                <strong>✓ Demo Credentials</strong>
                Admin: <code>admin@onegaras.com</code> / <code>6015</code><br>
                Cashier: <code>cashier@onegaras.com</code> / <code>6015</code>
            </div>
            <div class="location">
                <strong>One Garas Motorshop</strong><br>
                Purok Ipil-ipil, Brgy. Estaca Compostela, Cebu
            </div>
        </div>
    </div>
</body>
</html>
