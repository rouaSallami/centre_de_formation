@extends('layouts.dashboard')

@section('content')

<div style="background:#b91c1c; min-height:100vh; padding:40px;">

<div class="container">

<h2 class="text-white mb-4">Admin Dashboard</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Formateurs</h5>
<p>Gestion des formateurs</p>
<a href="#" class="btn btn-danger">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Apprenants</h5>
<p>Gestion des apprenants</p>
<a href="#" class="btn btn-danger">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Formations</h5>
<p>Gestion des formations</p>
<a href="#" class="btn btn-danger">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Inscriptions</h5>
<p>Voir les inscriptions</p>
<a href="#" class="btn btn-danger">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Statistiques</h5>
<p>Voir les statistiques</p>
<a href="#" class="btn btn-danger">Voir</a>
</div>
</div>
</div>

</div>

</div>

</div>

@endsection