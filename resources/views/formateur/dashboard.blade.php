@extends('layouts.dashboard')

@section('content')

<div style="background:#2563eb; min-height:100vh; padding:40px;">

<div class="container">

<h2 class="text-white mb-4">Dashboard Formateur</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Mes Formations</h5>
<p>Voir les formations que vous enseignez</p>
<a href="#" class="btn btn-primary">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Apprenants</h5>
<p>Voir les apprenants inscrits</p>
<a href="#" class="btn btn-primary">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Sessions</h5>
<p>Gérer les sessions de formation</p>
<a href="#" class="btn btn-primary">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Présence</h5>
<p>Gestion des présences des apprenants</p>
<a href="#" class="btn btn-primary">Voir</a>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body text-center">
<h5 class="fw-bold">Statistiques</h5>
<p>Voir les performances des formations</p>
<a href="#" class="btn btn-primary">Voir</a>
</div>
</div>
</div>

</div>

</div>

</div>

@endsection