<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            color: #E93434;
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            background-color: #E93434;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 10px 25px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }

        button:hover {
            background-color: #d62c2c;
        }
    </style>
</head>
    <div class="login-container">
        <h2>Admin Login</h2>

        @if(config('app.env') === 'local' && config('app_settings.admin.allow_default_login', false))
            <!-- Development Credentials Info (Only shown in local environment) -->
            <div style="background-color: #fff3cd; padding: 15px; margin: 15px 0; border-radius: 4px; border-left: 4px solid #ffc107;">
                <h4 style="margin: 0 0 10px 0; color: #856404;">⚠️ Development Mode</h4>
                <p style="margin: 5px 0; font-size: 13px;"><strong>Default Login:</strong> Username: <code>admin</code>, Password: <code>password123</code></p>
                <p style="margin: 5px 0; font-size: 12px; color: #856404;"><em>This will be disabled in production.</em></p>
            </div>
        @endif

        @if(session('success'))
            <div style="color: green; background-color: #f1f8e9; padding: 10px; border-radius: 4px; margin: 10px 0;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="color: red; background-color: #ffebee; padding: 10px; border-radius: 4px; margin: 10px 0;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="form-group">
                <label>Username or Email:</label>
                <input type="text" name="username" value="{{ old('username') }}"
                       placeholder="Enter your admin username or email" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
