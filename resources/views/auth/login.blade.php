<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CargoTrace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f3f6fb;
            color: #17243a;
        }

        .left-panel {
            width: 50%;
            background: linear-gradient(145deg, #102c50, #176b87);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 70px;
        }

        .brand {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 55px;
        }

        .brand span {
            color: #52d6c7;
        }

        .left-panel h1 {
            font-size: 43px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .left-panel p {
            color: #d6e6ef;
            font-size: 16px;
            line-height: 1.8;
            max-width: 430px;
        }

        .right-panel {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 42px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(20, 40, 70, 0.08);
        }

        .login-card h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #7b8798;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce3ec;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #176b87;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 7px;
        }

        .success {
            background: #e6f7ee;
            color: #18794e;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #176b87;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        button:hover {
            background: #12566d;
        }

        .footer {
            text-align: center;
            color: #98a2b3;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .left-panel {
                display: none;
            }

            .right-panel {
                width: 100%;
                padding: 20px;
            }

            .login-card {
                padding: 30px 24px;
            }
        }
    </style>
</head>

<body>

    <section class="left-panel">
        <div class="brand">Cargo<span>Trace</span></div>

        <h1>Global Shipment Visibility & Tracking</h1>

        <p>
            Monitor your shipments, track delivery progress,
            and stay informed about every important movement
            of your cargo across the world.
        </p>
    </section>

    <section class="right-panel">
        <div class="login-card">

            <h2>Welcome Back</h2>

            <p class="subtitle">
                Sign in to access your CargoTrace account.
            </p>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error" style="margin-bottom: 18px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit">
                    Sign In
                </button>
            </form>

            <div class="footer">
                © 2026 CargoTrace. Global Shipment Tracking System.
            </div>

        </div>
    </section>

</body>
</html>
