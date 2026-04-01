<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HRIS Dashboard</title>
    <style>
        :root {
            --bg-1: #0f172a;
            --bg-2: #1e293b;
            --card: #ffffff;
            --ink: #0f172a;
            --muted: #475569;
            --accent: #0ea5e9;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at 10% 10%, #1d4ed8 0%, var(--bg-1) 35%, var(--bg-2) 100%);
            min-height: 100vh;
            color: #fff;
        }

        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .top h1 {
            margin: 0;
            font-size: 28px;
        }

        .top form button {
            border: 0;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 700;
            background: var(--accent);
            color: #04202f;
            cursor: pointer;
        }

        .grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .card {
            background: var(--card);
            color: var(--ink);
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 20px 50px rgba(2, 6, 23, 0.35);
        }

        .label {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .value {
            font-size: 30px;
            font-weight: 800;
        }
    </style>
</head>
<body>
<div class="wrap">
    <header class="top">
        <h1>HRIS Control Panel</h1>
        <form method="post" action="/api/auth/logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    <section class="grid">
        <article class="card">
            <div class="label">Employees</div>
            <div class="value">{{ $stats['employees'] }}</div>
        </article>
        <article class="card">
            <div class="label">Departments</div>
            <div class="value">{{ $stats['departments'] }}</div>
        </article>
        <article class="card">
            <div class="label">Pending Leave</div>
            <div class="value">{{ $stats['pending_leave_requests'] }}</div>
        </article>
        <article class="card">
            <div class="label">Attendance Today</div>
            <div class="value">{{ $stats['today_attendance'] }}</div>
        </article>
    </section>
</div>
</body>
</html>
