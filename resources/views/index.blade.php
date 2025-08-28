<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f9fafb; }

        header, footer { background: #333; color: #fff; padding: 15px; text-align: center; }

        .container { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { 
            width: 220px; 
            background: #2d3748; 
            color: #fff; 
            padding: 20px; 
        }
        .sidebar h3 { color: #f1f1f1; margin-bottom: 20px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { margin-bottom: 12px; }
        .sidebar ul li a { 
            color: #cbd5e0; 
            text-decoration: none; 
            display: block; 
            padding: 10px; 
            border-radius: 4px; 
            transition: background 0.3s ease; 
        }
        .sidebar ul li a:hover { background: #4a5568; color: #fff; }

        /* Content */
        .content { flex: 1; padding: 30px; background: #fff; }
        h2 { margin-bottom: 15px; }

        .search-bar { margin-bottom: 20px; }
        .search-bar input { 
            padding: 8px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
        }
        .search-bar button { 
            padding: 8px 15px; 
            background: #3490dc; 
            color: #fff; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        .search-bar button:hover { background: #2779bd; }

        .add-button {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 20px;
            background-color: #38a169;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .add-button:hover { background-color: #2f855a; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        table, th, td { border: 1px solid #e2e8f0; }
        th { background: #edf2f7; }
        th, td { padding: 12px; text-align: left; }
        .actions a { margin-right: 10px; color: #3490dc; text-decoration: none; }
        .actions a:hover { text-decoration: underline; }
        .actions form button { background: none; border: none; color: red; cursor: pointer; }

        /* Pagination */
        .pagination { 
            display: flex; 
            justify-content: center; 
            margin-top: 20px; 
            list-style: none; 
            padding: 0; 
        }
        .pagination li { margin: 0 5px; }
        .pagination a, .pagination span {
            display: block; 
            padding: 8px 12px; 
            background: #f1f5f9; 
            border: 1px solid #d1d5db; 
            border-radius: 4px; 
            text-decoration: none; 
            color: #333; 
            transition: background 0.3s ease; 
        }
        .pagination a:hover { background: #e2e8f0; }
        .pagination .active span { background: #3490dc; color: #fff; border-color: #2779bd; }
        .pagination .disabled span { color: #9ca3af; background: #f9fafb; }
    </style>
</head>
<body>

<header>
    <h1>My App - Student Management</h1>
</header>

<div class="container">
    <aside class="sidebar">
        <h3>Navigation</h3>
        <ul>
            <li><a href="#">📊 Dashboard</a></li>
            <li><a href="#">👨‍🎓 Students</a></li>
            <li><a href="#">⚙️ Settings</a></li>
        </ul>
    </aside>

    <main class="content">
        <h2>Students</h2>

        <form method="GET" action="{{ URL('students') }}" class="search-bar">
            <input type="text" name="search" placeholder="Search students..." value="{{ request('search') }}">
            <button type="submit">Search</button>
        </form>

        <a href="{{ URL('students/add') }}" class="add-button">+ Add Student</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td>{{ ucfirst($student->gender) }}</td>
                        <td class="actions">
                            <a href="{{ URL('students/edit', $student->id) }}">Edit</a>
                            <form action="{{ URL('students/delete', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this student?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div>
            {{ $students->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </main>
</div>

<footer>
    <p>&copy; 2025 My Laravel App</p>
</footer>

</body>
</html>
