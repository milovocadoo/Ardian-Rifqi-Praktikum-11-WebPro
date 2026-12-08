<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eff3fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            width: 400px;
            max-width: 100%;
            border-radius: 16px;
            box-shadow: 0 10px 30px #00000012;
        }

        h2 {
            text-align: center;
            color: #172554;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
        }

        label {
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button, .btn {
            display: block;
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover, .btn:hover {
            background: #1d4ed8;
        }

        .data {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 16px;
            overflow-wrap: anywhere;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .icon {
            text-align: center;
            font-size: 40px;
        }
    </style>
</head>

<body>
    <div class="card">
        @yield('content')
    </div>
</body>
</html>