@extends('admin.app')
@section('title')

Admin - BEST ELECTRONICS MARKET
@endsection

@section('body')

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">

    <!-- Column starts -->
    <div class="col-xl-12">
        <div class="card dz-card" id="accordion-one">
            <div class="card-header flex-wrap">
                <div>
                    <h4 class="card-title">HISTORIQUE DES VENTES</h4>
                    
                </div>
              
            </div>
            <!--tab-content-->
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="Preview" role="tabpanel" aria-labelledby="home-tab">
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="example" class="display table" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>N° Facture</th>
                                        <th>Client</th>
                                        <th>Article</th>
                                        <th>Quantité</th>
                                        <th>Prix Unitaire</th>
                                        <th>Prix Total</th>
                                        <th>Contact</th>
                                        <th>Vendeur</th>
                                        <th>Date d'achat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($factures as $facture)
                                        @foreach($articles as $article)
                                            <tr>
                                                <td>{{ $facture->Numero_facture}}</td>
                                                <td>{{ $facture->client_name.' '. $facture->firstname }}</td>
                                                <td>{{ $article->article_name }}</td>
                                                <td>{{ $article->article_quantity }}</td>
                                                <td>{{ $article->unity_price }} </td>
                                                <td>{{ $article->total_price }}</td>
                                                <td>{{ $facture->phone }}</td>
                                                <td>{{ $facture->user_name }}</td>
                                                <td>{{$facture->created_at}}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                    
                                </tbody>
                              
                            </table>
                        </div>
                    </div>
                    <!-- /Default accordion -->
                </div>
                
		
                

            </div>
                <!-- Column ends -->

              


 @endsection