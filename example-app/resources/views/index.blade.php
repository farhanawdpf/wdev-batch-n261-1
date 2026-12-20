<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>student list</h1>
<table border="1" cellpadding="10"> 
    <tr> 
        <td>id</td>
        <td>name</td>
        <td>details</td>
        <td>email</td>
        <td>Action</td>
    </tr>
 @foreach($stds as $s)

    <tr> 
        <td>{{$s->id}}</td>
        <td>{{$s->name}}</td>
        <td>{{$s->details}}</td>
        <td>{{$s->email}}</td>
         <td>
   <a href="/students/edit/{{ $s->id }}">Edit</a>

   
            <form action="/students/delete/{{ $s->id }}"
                  method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">Delete</button>

            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>