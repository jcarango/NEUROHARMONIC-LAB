<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            
            margin: 0;
            background-image: url("storage/logoweb.png");
            background-position: center;
            background-repeat: no-repeat;
            
            background-color: #f8fafc;
        }
        .container {
            text-align: center;
        }
        h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #333;
        }
        p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            color: #666;
        }
        a {
            text-decoration: none;
            background-color: #3490dc;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            margin: 0.5rem;
            display: inline-block;
        }
        a:hover {
            background-color: #2779bd;
        }
    </style>
</head>
<body>
    <div class="container">
        </br>
        </br>
        </br></br></br></br></br></br></br></br></br></br>
        </br>
        <h1>Kamara Q</h1>
        <p>Un viaje de inmersión a tu interior</p>
        <a href="{{ url('/admin/login') }}">Ingreso</a>
    </div>
</body>
</html>

