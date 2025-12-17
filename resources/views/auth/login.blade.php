<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Geeloo Account</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: arial, sans-serif;
            background: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #202124;
            margin: 0;
            padding: 0;
        }
        
        .login-container {
            background: white;
            border: 1px solid #dadce0;
            border-radius: 8px;
            box-shadow: none;
            padding: 48px 40px 36px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
        }
        
        .google-logo {
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
        }
        
        .google-text {
            font-size: 24px;
            font-weight: 400;
            color: #202124;
            margin-bottom: 8px;
            letter-spacing: 0;
            margin-top: 0;
        }
        
        .subtitle {
            font-size: 16px;
            color: #5f6368;
            margin-bottom: 32px;
            line-height: 1.3333;
            font-weight: 400;
            max-width: 380px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .form-group {
            margin-bottom: 24px;
            text-align: left;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            color: #5f6368;
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 16px;
            color: #202124;
            background: #fff;
            transition: border-color 0.1s ease-in-out, box-shadow 0.1s ease-in-out;
            font-family: 'Google Sans', 'Noto Sans Myanmar UI', arial, sans-serif;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .form-input.error {
            border-color: #d93025;
        }
        
        .form-input::placeholder {
            color: #5f6368;
        }
        
        .error-message {
            color: #d93025;
            font-size: 14px;
            margin-top: 8px;
        }
        
        .forgot-link {
            color: #1a73e8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .forgot-link:hover {
            text-decoration: underline;
        }
        
        .guest-mode {
            color: #5f6368;
            font-size: 14px;
            margin: 16px 0;
        }
        
        .guest-link {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 500;
        }
        
        .guest-link:hover {
            text-decoration: underline;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 32px;
        }
        
        .create-account {
            color: #1a73e8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        
        .create-account:hover {
            text-decoration: underline;
        }
        
        .next-btn {
            background: #1a73e8;
            color: white;
            border: 1px solid transparent;
            padding: 9px 23px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.04s ease-in-out, border-color 0.04s ease-in-out, box-shadow 0.04s ease-in-out;
            font-family: 'Google Sans', 'Noto Sans Myanmar UI', arial, sans-serif;
            min-width: 80px;
        }
        
        .next-btn:hover {
            background: #1557b0;
            box-shadow: 0 1px 2px 0 rgba(26,115,232,0.45), 0 1px 3px 1px rgba(26,115,232,0.3);
        }
        
        .next-btn:focus {
            background: #1557b0;
            box-shadow: 0 1px 2px 0 rgba(26,115,232,0.45), 0 1px 3px 1px rgba(26,115,232,0.3);
            outline: none;
        }
        
        .next-btn:disabled {
            background: #dadce0;
            color: #5f6368;
            cursor: not-allowed;
            box-shadow: none;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #f9f9f9;
            padding: 15px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #5f6368;
            border-top: 1px solid #e8eaed;
        }
        
        .footer-links {
            display: flex;
            gap: 24px;
        }
        
        .footer-links a {
            color: #5f6368;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            text-decoration: underline;
        }
        
        .language-selector {
            color: #5f6368;
        }
        
        /* Responsive adjustments */
        @media (max-width: 480px) {
            .login-container {
                padding: 24px 24px 36px;
                margin: 0 8px;
                border: none;
                box-shadow: none;
            }
            
            .footer {
                position: relative;
                margin-top: 48px;
                border-top: none;
                background: transparent;
                padding: 24px 0;
            }
            
            .footer-links {
                flex-wrap: wrap;
                gap: 16px;
            }
        }
        
        .success-message {
            background: #e8f5e8;
            color: #137333;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        
        .register-form {
            display: none;
        }
        
        .register-form.active {
            display: block;
        }
        
        .login-form.hidden {
            display: none;
        }
        
        .toggle-link {
            color: #1a73e8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
        }
        
        .toggle-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="google-logo">
            <div style="font-family: 'Product Sans', arial, sans-serif; font-size: 32px; font-weight: 400; letter-spacing: -0.5px; display: inline-block;">
                <span style="color: #4285F4;">G</span><span style="color: #EA4335;">e</span><span style="color: #FBBC05;">e</span><span style="color: #4285F4;">l</span><span style="color: #34A853;">o</span><span style="color: #EA4335;">o</span>
            </div>
        </div>
        
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Login Form -->
        <div class="login-form" id="loginForm">
            <h1 class="google-text">Sign in</h1>
            <p class="subtitle">with your Geeloo Account. This account will be available to other Geeloo apps in the browser.</p>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email or phone</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-input @error('email') error @enderror"
                        required
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-input @error('password') error @enderror"
                        required
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div style="text-align: left; margin-bottom: 16px;">
                    <a href="#" class="forgot-link">Forgot email?</a>
                </div>
                
                <div class="guest-mode">
                    Not your computer? Use Guest mode to sign in privately.<br>
                    <a href="#" class="guest-link">Learn more about using Guest mode</a>
                </div>
                
                <div class="form-actions">
                    <a href="#" class="toggle-link" >Create account</a>
                    <button type="submit" class="next-btn">Next</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="footer">
        <div class="footer-links">
            <a href="#">Help</a>
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
        </div>
        <div class="language-selector">English (United States)</div>
    </div>

</body>
</html>
