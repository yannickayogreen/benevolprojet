@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")

@section('bigTitle', 'Gestion des enroleur')
@section('title2', "Mettre à jour les informations d'un enrôleur ( Modifier, Supprimer, Activer / Désactiver un bénévole,...)")
@section('content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Listes des enroleurs</h5>
            <!--p>Add lightweight datatables to your project with using the <a href="https://github.com/fiduswriter/Simple-DataTables" target="_blank">Simple DataTables</a> library. Just add <code>.datatable</code> class name to any table you wish to conver to a datatable. Check for <a href="https://fiduswriter.github.io/simple-datatables/demos/" target="_blank">more examples</a>.</!--p-->

            <!-- Table with stripped rows -->
            <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom/Prénoms</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($acteurs as $acteur)
                        <tr>
                            <td>{{ $acteur->id }}</td>
                            <td>{{ $acteur->nom }} {{$acteur->prenoms}}</td>
                            <td>{{ $acteur->email }}</td>
                            <td>{{ $acteur->contact }}</td>
                            <td>{{ $acteur->role->nom }}</td> <!-- Assurez-vous que la relation est définie -->
                            <td>
                                <div class="btn-group mr-2" role="group" aria-label="First group">
                                    <a href="/edit_acteurView/{{ $acteur->id}}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                </div>
                                <div class="btn-group ml-2" role="group" aria-label="Second group">
                                    <form action="/delete_acteur/{{ $acteur->id}}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet acteur ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
            <!-- End Table with stripped rows -->

          </div>
        </div>

      </div>
    </div>
  </section>





@endsection
