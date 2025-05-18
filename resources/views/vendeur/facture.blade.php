@extends('vendeur.app')
@section('title')

Vendeur - BEST ELECTRONICS MARKET
@endsection

@section('body')


<!--**********************************
            Content body start
        ***********************************-->


<div class="content-body" >
    <div class="container-fluid">

        <div class="row" >
            <div class="col-lg-12">
<div id="facture">
                <div class="card mt-3">
                    <div class="card-header"> <strong>Facture: {{ $factures->Numero_facture }}</strong> <strong>{{ now()->format('d-m-Y') }}</strong> <span class="float-end">
                            <strong>Vendeur : </strong> {{ auth()->User()->name.' '.auth()->User()->firstname }}</span> </div>
                    <div class="card-body">
                        <div class="row mb-5">
                            <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                <h6>De :</h6>
                                <div> <strong>BEST ELECTRONICS MARKET</strong> </div>
                                <div>Hedzanawoe, immeuble CIS</div>
                                <div>Email: bemarket@gmail.com</div>
                                <div>Téléphone: +48 444 666 3333</div>
                            </div>
                            <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                <h6>A :</h6>
                                <div><strong>{{ $factures->client_name.' '. $factures->firstname }}</strong></div>

                                <div>Email: {{ $factures->email }}</div>
                                <div>Téléphone: {{ $factures->phone }}</div>
                            </div>
                            <div class="mt-4 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex justify-content-lg-end">
                                <div class="row align-items-center">
                                    <div class="col-sm-9">
                                        <div class="brand-logo mb-2 inovice-logo">

                                            <img src="{{ asset('images/LOGO_JOJO_CORRECT.png')}}" height="50px" width="50px" alt="">
                                        </div>
                                        <span>Merci pour votre confiance.</span><br>
                                        <span>A bientôt !</span>
                                    </div>
                                    <div class="col-sm-3 mt-3"> <img src="images/qr.png" alt="" class="img-fluid width110"> </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-border">
                                <thead>
                                    <tr>
                                        <th class="center">#</th>
                                        <th>Articles</th>
                                        <th class="right">Prix Unitaire</th>
                                        <th class="center">Quantité</th>
                                        <th class="right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($articles as $article)
                                    <tr>
                                        <td class="center"></td>
                                        <td>{{ $article->article_id }}</td>
                                        <td class="right">{{ number_format($article->unity_price) }} </td>
                                        <td class="center">{{ $article->article_quantity }}</td>
                                        <td class="right">{{ number_format($article->total_price) }}</td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-lg-7 col-sm-5"> </div>
                            <div class="col-lg-7 col-sm-5 ms-auto table-margin">
                                <table class="table table-clear">
                                    <tbody>

                                        <tr>
                                            <td class="left"><strong class="text-dark">Total</strong></td>
                                            <td class="center">{{ $articles->sum('article_quantity')}}</td>
                                            <td class="right">{{ number_format($articles->sum('total_price')) }} FCFA</td>
                                        </tr>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <li>
        <button class=" btn btn-primary nav-link btn-sm " id="profile-tab-4" data-bs-toggle="tab" data-bs-target="#leftPosition-html" type="button" role="tab" aria-selected="false"> <svg viewBox="0 0 48 48" id="a" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><defs><style>.b{fill:#ffffff;}.c{fill:none;stroke:#ffffff;stroke-linecap:round;stroke-linejoin:round;stroke-width:1px;}</style></defs><path class="c" d="M14.5171,35.415H6.4026c-.4985,0-.9026-.4041-.9026-.9026v-13.504c0-.4985,.4041-.9026,.9026-.9026H41.5974c.4985,0,.9026,.4041,.9026,.9026v13.504c0,.4985-.4041,.9026-.9026,.9026h-8.1144"></path><rect class="c" x="14.5171" y="31.4366" width="18.9659" height="10.13"></rect><path class="c" d="M33.4829,20.1056H14.5171V6.4334h14.9659l4,4v9.6723Z"></path><polyline class="c" points="29.8724 6.4334 29.8724 10.0439 33.4829 10.0439"></polyline><circle class="b" cx="39.8515" cy="22.8983" r=".75"></circle><circle class="b" cx="36.8351" cy="22.8983" r=".75"></circle><circle class="b" cx="33.8187" cy="22.8983" r=".75"></circle></g></svg>IMPRIMER</button>
        
        </li>
    </div>
</div>


<!--**********************************
            Content body end
        ***********************************-->

@endsection