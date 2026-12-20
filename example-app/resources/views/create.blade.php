<h2>Add New Student</h2>

<form action="/students/store" method="POST">

    @csrf

    <input type="text" name="name" placeholder="Student Name">
    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <br><br>

    <input type="email" name="email" placeholder="Email">
    @error('email')
        <p>{{ $message }}</p>
    @enderror

    <br><br>



    <input type="text" name="details" placeholder="details">
    @error('department')
        <p>{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Save Student</button>

</form>