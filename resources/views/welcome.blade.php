<!DOCTYPE html>
<html>
<head>
    <title>Student Page</title>
</head>
<body>

<h1>Student Page</h1>

<a href="{{ route('student_data', ['st_name' => 'Ali', 'phone' => '0555555555', 'bus_no' => '12']) }}">
    Show Student
</a>

</body>
</html>