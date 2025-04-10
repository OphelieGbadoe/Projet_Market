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
                                            <span class="badge badge-primary badge-pill">2</span>
                                        </h4>
                                        <ul class="list-group mb-3">
                                            <li class="list-group-item d-flex justify-content-between lh-condensed">
                                                <div>
                                                    <h6 class="my-0">Iphone 16</h6>
                                                    
                                                </div>
                                                <span class="text-muted">500 000 F</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between lh-condensed">
                                                <div>
                                                    <h6 class="my-0">AirPods Pro 2</h6>
                                                   
                                                </div>
                                                <span class="text-muted">150 000 F</span>
                                            </li>
                                           
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Total (FCFA)</span>
                                                <strong>650 000 F</strong>
                                            </li>
                                        </ul>

                                      
                                    </div>
                                    <div class="col-lg-8 order-lg-1">
                                     
                                        <form class="needs-validation" novalidate="">
                                        <div class="row">
                                              <div class="col-md-6 mb-3">
                                                    <label for="firstName" class="form-label">Vendeur</label>
                                                    <input type="text" class="form-control" id="firstName" placeholder="Jhon" value="{{ auth()->User()->name.' '.auth()->User()->firstname }}"  disabled required="">
                                                    <div class="invalid-feedback">
                                                        Valid first name is required.
                                                    </div>
                                                </div>
                                              <div class="col-md-6 mb-3">
                                                    <label for="firstName" class="form-label">Date</label>
                                                    <input type="text" class="form-control" id="firstName" placeholder="Jhon" value="{{ now()->format('d-m-Y') }}"  disabled required="">
                                                    <div class="invalid-feedback">
                                                        Valid first name is required.
                                                    </div>
                                                </div>
                                        </div>
                                            <div class="row mt-5">
                                                
                                           
                                                <div class="col-md-6 mb-3 ">
                                                    <label for="firstName" class="form-label">Nom</label>
                                                    <input type="text" class="form-control" id="firstName" placeholder="Jhon" value="" required="">
                                                    <div class="invalid-feedback">
                                                        Valid first name is required.
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="lastName"  class="form-label">Prenom</label>
                                                    <input type="text" class="form-control" id="lastName" placeholder="Lee" value="" required="">
                                                    <div class="invalid-feedback">
                                                        Valid last name is required.
                                                    </div>
                                                </div>
                                            </div>  

                                            <div class="row">
                                                
                                            <div class="col-md-6 mb-3">
                                                <label for="address"  class="form-label">Numéro</label>
                                                <input type="text" class="form-control" id="address" placeholder=" " required="">
                                                <div class="invalid-feedback">
                                                    Please enter your shipping address.
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="address2"  class="form-label">Adresse  <span
                                                        class="text-muted">(Optionnel)</span></label>
                                                <input type="text" class="form-control" id="address2" placeholder="Apartment or suite">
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
                                            <button class="btn btn-primary btn-lg btn-block" type="submit">Valider</button>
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
	