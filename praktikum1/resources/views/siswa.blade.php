<!DOCTYPE html>
<html>

<head>
    <title>Mengirim Data</title>
</head>

<body>
    <h1>Laravel 2</h1>
    <br>
    <p>kelas: {{ $nama }}</p>
    <p></p>
    <ul>
        @foreach ($namasiswa as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>
</body>

</html>
