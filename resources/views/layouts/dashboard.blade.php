<!DOCTYPE html>
<html>
<head>

<title>Centre de Formation</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand">Centre Formation</a>

<div>
<a href="/dashboard" class="btn btn-light">Dashboard</a>

<form method="POST" action="{{ route('logout') }}" style="display:inline;">
@csrf
<button class="btn btn-danger">Logout</button>
</form>

</div>

</div>
</nav>

@yield('content')

</body>
</html>