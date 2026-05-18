<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hitesh Code Lab</title>
  @vite(['resources/css/app.css'])
</head>
<body>
  <div class ="flex flex-col items-center justify-center container mx-auto p-4">
    {{ $slot }}
  </div>
</body>
</html>