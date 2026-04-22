<!DOCTYPE html>
<html>
<head>
    <title>Edit Animal</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 12px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #5a67d8;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>✏ Edit Animal</h2>

    <form action="/animals/{{ $animal->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $animal->name }}" placeholder="Name" required>
        <input type="text" name="species" value="{{ $animal->species }}" placeholder="Species" required>
        <input type="number" name="age" value="{{ $animal->age }}" placeholder="Age" required>
        <input type="text" name="habitat" value="{{ $animal->habitat }}" placeholder="Habitat" required>

        <button type="submit" class="btn">Update Animal</button>
    </form>

    <a href="/animals" class="back-link">⬅ Back to Animals</a>
</div>

</body>
</html>