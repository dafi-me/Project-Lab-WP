@extends('navbarHome')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    @section('content')
        <div class="BG" style="background-image: linear-gradient(rgba(67, 68, 71, 0.7), rgba(67, 68, 71, 0.7)), url(assets/maiboutiqueBG.jpg);">
            <div class="bg-content">
                <h1>Welcome to MaiBoutique</h1>
                <p>Online Boutique that Provides You with Various Clothes to Suit Your Various Activities</p>
                <button class="btn" style="background-color:#C58940" type="submit"> <a href={{ url('/signUp') }}>Sign Up Now</a></button>
            </div>
            <button class="btn" style="background-color:#C58940; margin-left: 47%; margin-top:10px " type="submit"> <a href="/home">As Guest</a></button>
        </div>
    @endsection
</body>

</html>
