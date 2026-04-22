<!DOCTYPE html>
<html>
<head>
    <title>Animal Management</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: white;
            margin-bottom: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 20px;
        }

        .card, .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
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

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* 🔥 important for alignment */
}

th, td {
    padding: 12px;
    text-align: left;
}

th {
    background: #667eea;
    color: white;
}

td {
    border-bottom: 1px solid #eee;
}

/* 🔥 Ensure consistent column widths */
th:nth-child(1), td:nth-child(1) { width: 8%; }
th:nth-child(2), td:nth-child(2) { width: 20%; }
th:nth-child(3), td:nth-child(3) { width: 18%; }
th:nth-child(4), td:nth-child(4) { width: 10%; }
th:nth-child(5), td:nth-child(5) { width: 20%; }
th:nth-child(6), td:nth-child(6) { width: 24%; }

        .actions {
            display: flex;
            gap: 5px;
        }

        .view { background: #3498db; }
        .edit { background: #f39c12; }
        .delete { background: #e74c3c; }

        .actions a, .actions button {
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
            font-size: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🐾 Animal Management Dashboard</h1>

    <div class="grid">

        <!-- FORM -->
        <div class="card">
            <h2>➕ Add Animal</h2>

            <form action="/animals" method="POST">
                @csrf

                <input type="text" name="name" placeholder="Name" required>
                <input type="text" name="species" placeholder="Species" required>
                <input type="number" name="age" placeholder="Age" required>
                <input type="text" name="habitat" placeholder="Habitat" required>

                <button type="submit" class="btn">Add Animal</button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="table-card">
            <h2>📋 Animal List</h2>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Species</th>
                    <th>Age</th>
                    <th>Habitat</th>
                    <th>Actions</th>
                </tr>

                @foreach($animals as $animal)
                <tr>
                    <td>{{ $animal->id }}</td>
                    <td><strong>{{ $animal->name }}</strong></td>
                    <td>{{ $animal->species }}</td>
                    <td>{{ $animal->age }}</td>
                    <td>{{ $animal->habitat }}</td>

                    <td>
                        <div class="actions">
                            <a href="/animals/{{ $animal->id }}" class="view">View</a>
                            <a href="/animals/{{ $animal->id }}/edit" class="edit">Edit</a>

                            <form action="/animals/{{ $animal->id }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this animal?');">
                                @csrf
                                @method('DELETE')
                                <button class="delete">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach

            </table>
        </div>

    </div>
</div>

</body>
</html>