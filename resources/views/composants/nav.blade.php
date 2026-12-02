<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
     <nav class="navbar navbar-expand-lg bg-secondary navbar-dark sticky-top">
        <div class="navbar-nav">
        <a class="nav-link {{request()->routeIs('hm')?'active ':''}}" href="{{route('hm')}}">Home</a>
        <a class="nav-link {{request()->routeIs('abt')?'active ':''}}" href="{{route('abt')}}">About-Us</a>
        <a class="nav-link {{request()->routeIs('usr')?'active ':''}}" href="{{route('usr')}}">list d'utilisateurs</a>
        <a class="nav-link {{request()->routeIs('prd')?'active ':''}}" href="{{route('prd')}}">list des produits</a>
        <a class="nav-link {{request()->routeIs('nvprd')?'active ':''}}" href="{{route('nvprd')}}">Ajoute nouveau produit</a>
        </div>
    </nav>
</body>
</html>
