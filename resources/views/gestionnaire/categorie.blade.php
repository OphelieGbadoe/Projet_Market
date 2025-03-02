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
                                        <td>{{$categorie->articles_qty}}</td>
                                        <td>{{$categorie->total_price}}</td>
                                        <td>{{$categorie->comment}}</td>
                                        <td>
                                            <div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
                                                <a href="#" class="btn btn-primary shadow btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>

                                                <form action=" {{ route('categorie.destroy', $categorie->id) }}" method="POST"
                                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-danger shadow btn-xs sharp"
                                                        aria-label="Delete"><i class="fa fa-trash">
                                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                                viewBox="0 0 20 20">

                                                            </svg>
                                                        </i>
                                                    </button>


                                                </form>

                                            </div>

                                        </td>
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

        @if($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
        @endif
        @if($message = Session::get('error'))
        <div class="alert alert-danger">{{ $message }}</div>
        @endif

        <form id="category-form" method="POST" action="{{route('addCategorie')}}">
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
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</div>



<!--**********************************
                Content body end
            ***********************************-->






@endsection