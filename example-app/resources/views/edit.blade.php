<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit Student</h2>

<form action="/students/update/{{ $student->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text" name="name"
           value="{{ old('name', $student->name) }}">

    <br><br>

    <input type="email" name="email"
           value="{{ old('email', $student->email) }}">

    <br><br>

    <input type="text" name="details"
           value="{{ old('details', $student->details) }}">

    <br><br>

    <button type="submit">Update Student</button>

</form>
</body>
</html>