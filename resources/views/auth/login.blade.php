<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HRIS Login</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #f0f4ff 0%, #e5fff2 100%);
            min-height: 100vh;
            display: grid;
            place-items: center;
        }

        .card {
            width: min(420px, 92vw);
            background: #fff;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 20px 60px rgba(26, 36, 68, 0.12);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #1f2a44;
        }

        p {
            margin-top: 0;
            color: #4a5878;
        }

        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 6px;
            color: #26314d;
            font-weight: 600;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #cfd8ea;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
        }

        button {
            margin-top: 18px;
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            background: #1f7a50;
            cursor: pointer;
        }

        .error {
            margin-top: 14px;
            color: #ac1f1f;
            font-size: 13px;
        }
    </style>
</head>
<body>
<main class="card">
    <h1>HRIS Login</h1>
    <p>Sign in to access HR and manager tools.</p>

    <form method="post" action="/api/auth/login">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" required autocomplete="email" value="{{ old('email') }}">

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">

        <button type="submit">Sign in</button>
    </form>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
</main>
</body>
</html>
