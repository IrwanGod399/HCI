<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='icon' type='image/png' href="{{ asset('image/logo.png') }}">
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        .input-aw input, button {
            width: 100%;
            padding: 0.75rem;
            margin-top: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-ann {
            background-color: #007bff;
            color: white;
            border: none;
        }
        .btn-google {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border: 1px solid #ddd;
            padding: 8px 16px;
            font-size: 16px;
            color: #444;
            border-radius: 4px;
            cursor: pointer;
            transition: box-shadow 0.2s ease;
            user-select: none;
        }

        .btn-google:hover {
            box-shadow: 0 0 8px rgba(66, 133, 244, 0.6);
        }

        .google-icon {
            height: 20px;
            padding-left: 5px;
        }

        .inss { display: block; margin-top: 1rem; text-align: center; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
