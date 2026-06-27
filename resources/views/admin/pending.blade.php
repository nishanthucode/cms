<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Pending Approval — CMS</title>
    <link rel="icon" type="image/png" href="/favicon.png?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fafaf8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a1a1a;
        }

        .card {
            background: #fff;
            border: 1px solid #e2e0db;
            border-radius: 16px;
            padding: 3rem 2.5rem;
            max-width: 480px;
            width: 90%;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .06);
        }

        .icon-wrap {
            width: 72px;
            height: 72px;
            background: #fff3cd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            border: 2px solid #ffe69c;
        }

        h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: .6rem;
            color: #1a1a1a;
        }

        p {
            font-size: .9rem;
            color: #4a4a4a;
            line-height: 1.7;
            margin-bottom: 1.25rem;
        }

        .info-box {
            background: #f3f2ef;
            border-radius: 8px;
            padding: .9rem 1.1rem;
            font-size: .82rem;
            color: #4a4a4a;
            margin-bottom: 1.75rem;
            text-align: left;
        }

        .info-box strong {
            color: #1a1a1a;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: #e63946;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: .85rem;
            padding: .7rem 1.5rem;
            cursor: pointer;
            text-decoration: none;
            transition: background .18s;
        }

        .btn-logout:hover {
            background: #c1121f;
        }

        .cms-brand {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 1rem;
            font-weight: 700;
            color: #1d2433;
            margin-bottom: 2rem;
            display: block;
        }

        .cms-brand span {
            color: #e63946;
        }
    </style>
</head>

<body>
    <div class="card">
        <span class="cms-brand">CMS<span>.</span></span>
        <div class="icon-wrap">⏳</div>
        <h1>Account Pending Approval</h1>
        <p>Your account has been created successfully. A <strong>Admin</strong> needs to review and activate your
            account before you can access the panel.</p>

        <div class="info-box">
            <strong>Registered as:</strong> {{ auth()->user()->name }}<br>
            <strong>Email:</strong> {{ auth()->user()->email }}<br>
            <strong>Role:</strong> Editor
        </div>

        <p style="font-size:.8rem; color:#8a8a8a; margin-bottom:1.5rem;">
            Please contact your system administrator to get your account activated.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">⏻ &nbsp;Logout</button>
        </form>
    </div>
</body>

</html>