<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | AEvent</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #EEF5FA;
            color: #102A43;
            padding: 40px 20px;
        }

        .form-card {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
        }

        label {
            display: block;
            margin-top: 18px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 18px;
            background: #102A43;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: #B42318;
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h1>Add User</h1>
        <p>Create a new AEvent user account.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <label for="name">Full Name</label>
            <input id="name" name="name" type="text"
                   value="{{ old('name') }}" required>

            <label for="email">Email</label>
            <input id="email" name="email" type="email"
                   value="{{ old('email') }}" required>


<label for="role">Role</label>
<select id="role" name="role" required>
    <option value="">Select role</option>

    <option value="administrator"
        @selected(old('role') === 'administrator')>
        Administrator
    </option>

    <option value="organiser"
        @selected(old('role') === 'organiser')>
        Organiser
    </option>

    <option value="customer"
        @selected(old('role') === 'customer')>
        Customer
    </option>
</select>
         

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   minlength="8" required>

            <button type="submit">Save User</button>
            <a class="back" href="{{ route('users.index') }}">Cancel</a>
        </form>
    </div>
</body>
</html>
