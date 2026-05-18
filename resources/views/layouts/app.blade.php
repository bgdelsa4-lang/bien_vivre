<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>reseau_social - @yield('title')</title>

    <style>

        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f8f4ef;
        }

        .navbar{
            background:#8b5e3c;
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .nav-left h2{ margin:0; }

        .nav-center{
            display:flex;
            gap:20px;
        }

        .nav-right{
            display:flex;
            gap:15px;
        }

        .navbar a{
            color:white;
            text-decoration:none;
            font-weight:bold;
        }

        .navbar a:hover{ color:#f3e8dc; }

        .container{
            display:flex;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            background:white;
            padding:20px;
            border-right:3px solid #8b5e3c;
        }

        .sidebar h2,
        .sidebar h3{
            color:#8b5e3c;
        }

        .sidebar p{ color:#555; }

        .sidebar a{
            display:block;
            text-decoration:none;
            color:#8b5e3c;
            background:#f3e8dc;
            padding:10px;
            margin-bottom:10px;
            border-radius:5px;
        }

        .sidebar a:hover{
            background:#8b5e3c;
            color:white;
        }

        .content{
            flex:1;
            padding:20px;
        }

        .card{
            background:white;
            border-radius:10px;
            padding:20px;
            margin-bottom:20px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
            border-left:5px solid #8b5e3c;
        }

        .row{
            display:flex;
            gap:20px;
            margin-bottom:20px;
        }

        .row .card{
            flex:1;
            text-align:center;
        }

        .footer{
            background:#8b5e3c;
            color:white;
            text-align:center;
            padding:12px;
        }

        img{ border-radius:10px; }

        h1,h2,h3{ color:#5c3b28; }

        .btn{
            background:#8b5e3c;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
            display:inline-block;
        }

        .btn:hover{ background:#5c3b28; }

    </style>

</head>

<body>

    @include('layouts.navigation')

    <div class="container">

        @include('partials.sidebar')

        <div class="content">
            @yield('content')
        </div>

    </div>

    @include('partials.footer')

</body>

</html>