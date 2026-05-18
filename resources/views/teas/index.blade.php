
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Teas</title>
</head>
<body>
    <h1>Teas</h1>
    <ul>
        @foreach($teas as $tea)
            <li>{{ $tea:{id} }}</li>
        @endforeach
    </ul>
</body>
</html>