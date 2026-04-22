<!DOCTYPE html>
<html>
<head>
    <title>Animal Details</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f6fa;
            padding: 20px;
        }
        .card {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        p {
            margin: 10px 0;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🐾 Animal Details</h2>

    <p><strong>Name:</strong> {{ $animal->name }}</p>
    <p><strong>Species:</strong> {{ $animal->species }}</p>
    <p><strong>Age:</strong> {{ $animal->age }}</p>
    <p><strong>Habitat:</strong> {{ $animal->habitat }}</p>

    <a href="/animals">⬅ Back</a>
</div>

</body>
</html>