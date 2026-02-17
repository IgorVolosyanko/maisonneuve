@extends('layout')

@section('title', 'Liste des étudiants')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Liste des étudiants</h2>
    <a href="{{route('students.create')}}" class="btn btn-success">
        + Nouvel étudiant
    </a>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Ville</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->city->name }}</td>
            <td class="d-flex gap-1">
                <a href="{{route('students.show', $student->id)}}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{route('students.edit', $student->id)}}" class="btn btn-warning btn-sm">Modifier</a>

                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal-{{$student->id}}"
                        >
                        Supprimer
                    </button>
            </td>
        </tr>
        <!-- Modal -->
<div class="modal fade" id="deleteModal-{{$student->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="deleteModalLabel">Supprimer</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Annuler"></button>
      </div>
      <div class="modal-body">
        Voulez-vous vraiment supprimer : <strong>{{$student->name}}</strong>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        
        <form action="{{ route('students.destroy', $student->id) }}" method="POST">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-secondary btn-danger">Supprimer</button>
        </form>
      </div>
    </div>
  </div>
</div>
        @endforeach
    </tbody>
</table>

@endsection
