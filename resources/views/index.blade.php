
<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
</head>
<body>

<h1>Students List</h1>

@foreach($students as $student)

<p>Name: {{ $student->name }}</p>

<p>Email: {{ $student->email }}</p>

<p>Course: {{ $student->course }}</p>

<hr>

@endforeach

</body>
</html>
