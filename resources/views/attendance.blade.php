<!DOCTYPE html>
<html>
<head>
    <title>ATTENDANCE MANAGEMENT SYSTEM</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h3>ATTENDANCE MANAGEMENT SYSTEM</h3>

    <form method="POST" action="/add">
        @csrf
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="text" name="course" placeholder="Enter Course" required>
        <button type="submit">ADD ATTENDANCE</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>COURSE</th>
            <th>TIME IN</th>
            <th>TIME OUT</th>
            <th>PERFORM</th>
        </tr>
        @foreach($attendances as $a)
        <tr>
            <td>{{ $a['id'] }}</td>
            <td>{{ $a['name'] }}</td>
            <td>{{ $a['course'] }}</td>
            <td>{{ $a['time_in'] }}</td>
            <td>{{ $a['time_out'] }}</td>
            <td>
                <a href="/edit/{{ $a['id'] }}">Edit</a> |
                <a href="/delete/{{ $a['id'] }}" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>

    
</div>
</body>
</html>
