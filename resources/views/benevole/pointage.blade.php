@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', "Chef d'équipe")
@section('title2', 'Pointages')
@section('content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Datatables</h5>
            <p>Add lightweight datatables to your project with using the <a href="https://github.com/fiduswriter/Simple-DataTables" target="_blank">Simple DataTables</a> library. Just add <code>.datatable</code> class name to any table you wish to conver to a datatable. Check for <a href="https://fiduswriter.github.io/simple-datatables/demos/" target="_blank">more examples</a>.</p>

            <!-- Table with stripped rows -->
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Customer</th>
                  <th scope="col">Product</th>
                  <th scope="col">Price</th>
                  <th scope="col">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th scope="row"><a href="#">#2457</a></th>
                  <td>Brandon Jacob</td>
                  <td><a href="#" class="text-primary">Intérêt général / Domaine de compétence qu'il a choisit</a></td>
                  <td>$64</td>
                  <td>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Présent</span>
                    <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Absent</span>
                  </td>
                </tr>
                <tr>
                  <th scope="row"><a href="#">#2147</a></th>
                  <td>Bridie Kessler</td>
                  <td><a href="#" class="text-primary">Intérêt général / Domaine de compétence qu'il a choisit</a></td>
                  <td>$47</td>
                  <td>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Présent</span>
                    <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Absent</span>
                  </td>
                </tr>
                <tr>
                  <th scope="row"><a href="#">#2049</a></th>
                  <td>Ashleigh Langosh</td>
                  <td><a href="#" class="text-primary">Intérêt général / Domaine de compétence qu'il a choisit</a></td>
                  <td>$147</td>
                  <td>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Présent</span>
                    <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Absent</span>
                  </td>
                </tr>
                <tr>
                  <th scope="row"><a href="#">#2644</a></th>
                  <td>Angus Grady</td>
                  <td><a href="#" class="text-primar">Intérêt général / Domaine de compétence qu'il a choisit</a></td>
                  <td>$67</td>
                  <td>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Présent</span>
                    <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Absent</span>
                  </td>
                </tr>
                <tr>
                  <th scope="row"><a href="#">#2644</a></th>
                  <td>Raheem Lehner</td>
                  <td><a href="#" class="text-primary">Intérêt général / Domaine de compétence qu'il a choisit</a></td>
                  <td>$165</td>
                  <td>
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Présent</span>
                    <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Absent</span>
                  </td>
                </tr>
              </tbody>
            </table>
            <!-- End Table with stripped rows -->

          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
