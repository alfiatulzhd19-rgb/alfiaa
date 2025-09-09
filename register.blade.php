<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Senandika</title>
    <style>
        /* ====== RESET & BASE ====== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #ffd6e8, #ffe6f2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ====== CARD ====== */
        .card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            animation: fadeIn 0.7s ease-in-out;
        }

        .card h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #d63384;
            font-weight: 700;
        }

        /* ====== FORM ====== */
        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: .4rem;
            font-weight: 600;
            color: #444;
        }

        input {
            width: 100%;
            padding: .8rem;
            border: 1px solid #f5c2d3;
            border-radius: 10px;
            transition: all .3s ease;
            background-color: #fffafc;
        }

        input:focus {
            border-color: #ff80b5;
            outline: none;
            box-shadow: 0 0 6px rgba(255, 128, 181, 0.5);
        }

        .error {
            color: #e63946;
            font-size: .85rem;
            margin-top: .3rem;
        }

        /* ====== BUTTON ====== */
        .btn {
            width: 100%;
            padding: .9rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff99c8, #ff66a3);
            color: white;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: all .2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* ====== LINK ====== */
        .link {
            margin-top: 1rem;
            text-align: center;
            font-size: .9rem;
        }

        .link a {
            color: #d63384;
            text-decoration: none;
            font-weight: 600;
        }

        .link a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Sign Up</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
                @error('password_confirmation')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn">Register</button>

            <div class="link">
                <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
            </div>
        </form>
    </div>
</body>
</html>
