@extends('structure.inclusion.main')
@section('title', 'Toutes les missions')
@section('content')
<div>Sont répertoriés ici, toutes les missions proposées par votre structure</div>
    <div class="accordion" id="accordionPanelsStayOpenExample">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                    aria-controls="panelsStayOpen-collapseOne">
                    EN COURS
                </button>
            </h2>
            <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse">
                <div class="accordion-body">
                    <strong>Description: </strong> Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis
                    illo reprehenderit accusamus maiores hic, nulla, ipsum minima consequatur, iure sit reiciendis quia
                    culpa deleniti ex minus quos eos nisi assumenda.
                </div>
                <div class="accordion-body">
                    <a href="#" class="btn btn-primary">Plus d'informations</a>
                </div>
            </div>
        </div>
    </div>
@endsection
