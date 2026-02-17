@extends('layout')

@section('title', 'Détails étudiant')

@section('content')

<h2>Détails de l’étudiant</h2>

<ul class="list-group mb-3">
    <li class="list-group-item"><strong>Nom :</strong> {{ $student->name }}</li>
    <li class="list-group-item"><strong>Adresse :</strong> {{ $student->address }}</li>
    <li class="list-group-item"><strong>Téléphone :</strong> {{ $student->phone }}</li>
    <li class="list-group-item"><strong>Email :</strong> {{ $student->email }}</li>
    <li class="list-group-item"><strong>Date de naissance :</strong> {{ $student->birthday }}</li>
    <li class="list-group-item"><strong>Ville :</strong> {{ $student->city->name }}</li>
</ul>

<a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">Modifier</a>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Retour</a>

@endsection
