    @extends('vendeur.app')
    @section('title')

    Vendeur - BEST ELECTRONICS MARKET
    @endsection

    @section('body')


    <!--**********************************
            Content body start
        ***********************************-->
    <!--**********************************
            Content body start
        ***********************************-->
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 order-lg-2 mb-4">
                                    <h4 class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-dark">ARTICLES</span>
                                        <span class="badge badge-primary badge-pill" id="article-count">0</span>
                                    </h4>
                                    <ul class="list-group mb-3" id="articles-list">


                                    </ul>


                                </div>
                                <div class="col-lg-8 order-lg-1">

                                    <form class="needs-validation" method="POST" action="{{ route('vente') }}" enctype="multipart/form-data">
                                        @csrf

                                        <div>
                                            <div class="mb-3">
                                                <label for="Numero_facture" class="form-label">Facture N° </label>
                                                <input type="text" class="form-control" id="Numero_facture" placeholder="" value=""  readonly required="">
                                                <div class="invalid-feedback">
                                                    Valid first name is required.
                                                </div>
                                            </div>

                                            <div class="row">

                                                <div class="col-md-6 mb-3 ">
                                                    <label for="user_name" class="form-label">Vendeur</label>
                                                    <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Jhon" value="{{ auth()->User()->name.' '.auth()->User()->firstname }}" readonly required="">
                                                    <div class="invalid-feedback">
                                                        Valid first name is required.
                                                    </div>
                                                    <input type="hidden" id="user_id" name="user_id" value="{{ auth()->User()->id }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="date" class="form-label">Date</label>
                                                    <input type="text" class="form-control" id="date" placeholder="Jhon" value="{{ now()->format('d-m-Y') }}" readonly required="">
                                                    <div class="invalid-feedback">
                                                        Valid first name is required.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">


                                                <div class="col-md-6 mb-3 ">
                                                    <label for="client_name" class="form-label">Nom</label>
                                                    <input type="text" class="form-control" id="client_name" placeholder="Jhon" value="" name="client_name" required="">
                                                    <div class="invalid-feedback">
                                                        Valid first name is required.
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="firstname" class="form-label">Prenom</label>
                                                    <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Lee" value="" required="">
                                                    <div class="invalid-feedback">
                                                        Valid last name is required.
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label for="phone" class="form-label">Numéro</label>
                                                    <input type="text" class="form-control" id="phone" name="phone" placeholder=" " required="">
                                                    <div class="invalid-feedback">
                                                        Please enter your shipping address.
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label for="email" class="form-label">email <span
                                                            class="text-muted">(Optionnel)</span></label>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="">
                                                </div>
                                            </div>

                                            <div class="" id="accordion-three">
                                                <div class=" flex-wrap d-flex justify-content-between">

                                                    <ul class="nav nav-tabs dzm-tabs" id="myTab-2" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active" id="home-tab-2" data-bs-toggle="tab" data-bs-target="#withoutSpace" type="button" role="tab" aria-selected="true"> <i class="fas fa-plus"> AJOUTER UN ARTICLE</i></button>

                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>

                                            <hr class="mb-4">
                                            <button class="btn btn-primary btn-lg btn-block" id="validation" type="submit">Valider</button>

                                            <input type="hidden" name="articles_json" id="articles_json">

                                            <!-- Overlay canvas pour ajouter un article -->
                                            <div id="article-overlay" class="overlay" style="display: none;">
                                                <div id="form-article" class="form-container">
                                                    <!-- Croix en haut à droite -->
                                                    <button type="button" class="btn-close" id="close-article-form" aria-label="Close"></button>

                                                    <div class="mb-3">
                                                        <label for="article_name" class="form-label">Nom de l'article</label>
                                                        <input type="text" class="form-control" id="article_name" list="articlesList" autocomplete="off">
                                                        <input type="hidden" id="article_id"> <!-- champ caché pour l'ID -->
                                                        <datalist id="articlesList">
                                                            @foreach ($articles as $article)
                                                            <option value="{{ $article->name }}" data-id="{{ $article->id }}"></option>
                                                            @endforeach
                                                        </datalist>
                                                        <small id="name-error" class="text-danger" style="display:none;"></small>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="article_quantity" class="form-label">Quantité</label>
                                                        <input type="number" class="form-control" id="article_quantity">
                                                        <small id="quantity-error" class="text-danger" style="display:none;"></small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="unity_price" class="form-label">Prix Unitaire</label>
                                                        <input type="number" class="form-control" id="unity_price" readonly>
                                                        <small id="unity_price-error" class="text-danger" style="display:none;"></small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="total_price" class="form-label">Prix Total</label>
                                                        <input type="number" class="form-control" id="total_price" readonly>
                                                    </div>
                                                    <button id="but" class="btn btn-primary">Enregistrer</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="warningOverlay" class="d-none" style="
                                            position: fixed;
                                            top: 20px;
                                            left: 50%;
                                            transform: translateX(-50%);
                                            z-index: 1050;
                                            background-color: #ffe6e6;
                                            border: 1px solid red;
                                            padding: 15px 20px;
                                            border-radius: 8px;
                                            box-shadow: 0 0 10px rgba(0,0,0,0.2);
                                            max-width: 400px;
                                            width: 100%;
                                        ">
                                            <form>
                                                <label style="color: red; font-weight: bold;" id="warningMessage"></label>
                                            </form>
                                        </div>





                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
            Content body end
        ***********************************-->



    @endsection