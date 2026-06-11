<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'URL Shortener') }}</title>

    <style>


        body {
            margin: 0;
            background: #ffffff;
            color: #111;
            font-family: "Courier New", monospace;
            font-size: 14px;
        }

        main {
            width: 980px;
            max-width: calc(100% - 32px);
            margin: 24px auto;
        }


        h1 {
            color: #ff1c1c;
            font-size: 22px;
            margin: 0 0 14px;
            font-weight: 400;
        }

        h2 {
            color: #006bd6;
            font-size: 17px;
            margin: 22px 0 12px;
            font-weight: 400;
        }

        a {
            color: #006bd6;
            text-decoration: none;
        }



        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 2px solid #222;
            margin-bottom: 12px;
        }

        th, td {
            border-bottom: 1px solid #222;
            padding: 13px 16px;
            text-align: left;
            font-size: 12px;
        }

        th {
            color: #666;
            font-weight: 400;
        }



        input, select {
            border: 2px solid #222;
            padding: 12px;
            font-family: inherit;
            background: white;
        }

        button, .button {
            border: 2px solid #0076d7;
            background: #b9dcff;
            color: #0060b4;
            padding: 8px 22px;
            font-family: inherit;
            cursor: pointer;
            display: inline-block;
        }



        .shell {
            border: 2px solid #222;
            background: #e8ebef;
        }

        .nav {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #ff9800;
            padding: 12px 16px;
            gap: 24px;
        }

        .logo {
            border: 2px solid #ff9800;
            color: #ff9800;
            padding: 6px 10px;
            font-size: 12px;
        }

        .logout {
            margin-left: auto;
        }

        .logout form {
            display: inline;
        }

        .logout button {
            border: 0;
            background: transparent;
            color: #111;
            padding: 0;
        }

        .content {
            padding: 28px 32px;
        }

        .panel {
            border: 2px solid #222;
            background: white;
            padding: 28px;
            margin-bottom: 22px;
        }

        .dashboard-area        { padding: 28px; }
        .role-super_admin      { background: #fff0a8; } 
        .role-admin            { background: #a9d9fb; }
        .role-member           { background: #b9f4c0; }

        .row {
            display: grid;
            gap: 8px;
            margin-bottom: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 36px;
            align-items: end;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 10px;
        }

        .filters {
            display: flex;
            gap: 10px;
            align-items: center;
        }


        .muted {
            color: #555;
            font-size: 12px;
        }

        .status {
            border: 2px solid #17803a;
            background: #e9f7ef;
            color: #17643a;
            padding: 10px;
            margin-bottom: 16px;
        }

        .error {
            color: #b42318;
            margin-top: 6px;
        }

    </style>
</head>
<body>
    <main>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        {{ $slot }}

    </main>
</body>
</html>