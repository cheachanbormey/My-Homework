<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homework5</title>
</head>
<body>
    <h2>Form CRUD</h2>
    <hr>
    <form action="{{ route('register.save') }}" method="POST">
        {{ csrf_field() }}
        <div>
            <label for="username">Username</label>
            <input type="text" name="username">
        </div>
        <div style="margin-top: 20px;">
            <label for="email">Email</label>
            <input type="email" name="email">
        </div>
        <div>
            <button>Submit</button>
        </div>
    </form>
</body>
</html>