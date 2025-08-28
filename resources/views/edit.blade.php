 <style>
        .form-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            font-family: sans-serif;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .error-messages {
            color: red;
            margin-bottom: 15px;
            background: #ffe6e6;
            padding: 10px;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>

  <div class="form-container">
    <h2>Edit Student</h2>


    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ URL('students/update', $student->id) }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Name:</label><br>
            <input type="text" name="name" id="name" value="{{ $student->name }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" value="{{ $student->email }}">
        </div>

        <div class="form-group">
            <label for="age">Age:</label><br>
            <input type="number" name="age" id="age" value="{{ $student->age }}" required>
        </div>

        <div class="form-group">
            <label for="gender">Gender:</label><br>
            <select name="gender" id="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="m" {{ $student->gender == 'm' ? 'selected' : '' }}>Male</option>
                <option value="" {{ $student->gender == 'f' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <br>
        <button type="submit">Edit Student</button>
    </form>
</div>
