@extends('layouts.dashboard')

@section('content')

<div style="background:#16a34a; min-height:100vh; padding:40px;">

<div class="container">

<h2 class="text-white mb-4">Dashboard Apprenant</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Mes Formations</h5>
<p>Voir les formations où vous êtes inscrit</p>
<a href="#" class="btn btn-success">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Mes Cours</h5>
<p>Accéder aux cours et supports</p>
<a href="#" class="btn btn-success">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Présence</h5>
<p>Voir votre présence aux sessions</p>
<a href="#" class="btn btn-success">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Notes</h5>
<p>Consulter vos résultats</p>
<a href="#" class="btn btn-success">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Profil</h5>
<p>Modifier vos informations</p>
<a href="/profile" class="btn btn-success">Voir</a>
</div>
</div>
</div>

</div>

</div>

</div>

@endsection