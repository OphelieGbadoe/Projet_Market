@extends('gestionnaire.app')


@section('content')


<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
    <!-- container starts -->




    <!-- Column starts -->
    <div class="col-xl-12">
        <div class="card dz-card" id="accordion-three">
            <div class="card-header flex-wrap d-flex justify-content-between">
                <div>
                    <h2 class="card-title">LISTE DES CATEGORIES</h4>

                </div>
                <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab-2" data-bs-toggle="tab" data-bs-target="#withoutSpace" type="button" role="tab" aria-selected="true"> <i class="fas fa-plus"> AJOUTER UNE CATEGORIE</i></button>

                    </li>

                </ul>
            </div>


            @if($message = Session::get('error'))
            <div class="alert alert-danger">{{ $message }}</div>
            @endif

            @if($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
            @endif


            <div class="alert alert-danger" id="addCategoryError" style="display: none;"></div>
            <div class="alert alert-success" id="addCategorySucess" style="display: none;"></div>
            <!-- /tab-content -->
            <div class="tab-content" id="myTabContent-2">
                <div class="tab-pane fade show active" id="withoutSpace" role="tabpanel" aria-labelledby="home-tab-2">
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="example3" class="display table" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>NOM</th>
                                        <th>QUANTITE D'ARTICLES</th>
                                        <th>PRIX TOTAL</th>
                                        <th>COMMENTAIRE</th>
                                        <th>ACTION</th>
                                    </tr>
                                <tbody>
                                    @foreach ($categories as $categorie)
                                    <tr>


                                        <td> <img style=" width: 3rem; height:3rem; border-radius:100%;" class="object-cover w-full h-full rounded-full"
                                                src="{{ asset('storage/' . Str::replaceFirst('storage/', '', $categorie->photo)) }}"
                                                alt="Image de la catégorie"
                                                loading="lazy" /> </td>
                                        <td>{{$categorie->name}}</td>
                                        <td>{{ $categorie->total_quantity ?? 0 }}</td>
                                        <td>{{ $categorie->total_price ?? 0 }}</td>
                                        <td>{{$categorie->comment}}</td>
                                        <td>
                                            <div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
                                                <div style="display: flex; gap: 1rem; align-items: center" class="flex items-center space-x-4 text-sm">
                                                    <a href="#" class="btn btn-primary shadow btn-xs sharp me-1" id="update-catgory-btn" onclick="openCategoryEditModal('{{ $categorie->id }}', '{{ $categorie->name }}', '{{ $categorie->comment }}',)">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>

                                                    <button type="button" class="btn btn-danger shadow btn-xs sharp" onclick="openDeleteModal('{{ route('categorie.destroy', $categorie->id) }}')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>



                                                </div>


                                    </tr>
                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>


                <!-- /tab-content -->


            </div>
        </div>
        <!-- Column ends -->



    </div>
</div>

<!-- Overlay canvas pour ajouter une catégorie -->
<div id="category-overlay" class="overlay" style="display: none;">
    <div id="form-category" class="form-container">
        <!-- Croix en haut à droite -->
        <button type="button" class="btn-close" id="close-category-form" aria-label="Close"></button>

        </td>


        <form id="category-form" method="POST" action="{{route('addCategorie')}}">
            @csrf


            <div class="mb-3">
                <label for="category-photo" class="form-label">Photo</label>
                <input type="file" class="form-control " id="category-photo" name="photo">
            </div>
            <div class="mb-3">
                <label for="category-name" class="form-label">Nom de la catégorie</label>
                <input type="text" class="form-control" id="category-name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="category-comment" class="form-label">Commentaire</label>
                <textarea class="form-control" id="category-comment" name="comment" rows="3"></textarea>
            </div>
            <input type="text" class="form-control" id="category-id" name="name" style="display: none;">
            <button type="submit" id="but" class="btn btn-primary">Enregistrer</button>

        </form>
    </div>
</div>





<!-- Modal de confirmation de suppression -->

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmation de Suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer cette catégorie ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton">Supprimer</button>

            </div>
        </div>
    </div>
</div>


<!-- Modal de confirmation de modification -->

<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Confirmation de modification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir modifier cette catégorie ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmUpdateButton">Modifier</button>

            </div>
        </div>
    </div>
</div>


<!--**********************************
                Content body end
            ***********************************-->






@endsection