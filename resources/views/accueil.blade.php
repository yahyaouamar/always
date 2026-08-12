<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alwaysdata</title>
</head>

<body>
    <h1>Bienvenue sur Alwaysdata<br>
        @foreach($users as $user)
        Ceci vient de la bd : {{ $user->name }}
        @endforeach
    </h1>
</body>

</html>