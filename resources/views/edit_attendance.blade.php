<!DOCTYPE html>
<html>
<head>
    <title>EDIT ATTENDANCE</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">

    
    <div class="form-box">
        <h3>Edit Attendance</h3>

        <form method="POST" action="/update/{{ $record['id'] }}">
            @csrf
            <input type="text" name="name" value="{{ $record['name'] }}" placeholder=" Update Name " required>
            <input type="text" name="course" value="{{ $record['course'] }}" placeholder=" Update Course " required>
            <input type="text" name="time_out" value="{{ $record['time_out'] }}" placeholder="Time Out ( Hours : Mins : AM/PM )">
            

            
            <button type="submit">Update Attendance</button>
        </form>

        <a href="/" class="back-link"> ← BACK TO THE LIST</a>
    </div>

</div>
</body>
</html>
