@extends('gestionnaire.app')


@section('content')


<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
	<!-- container starts -->

	<!-- Column starts -->
	<div class="col-xl-12">
		<div class="card dz-card" id="accordion-five">
			<div class="card-header flex-wrap d-flex justify-content-between">
				<div>
					<h4 class="card-title">LISTE DES ARTICLES</h4>

				</div>
				<ul class="nav nav-tabs dzm-tabs" id="myTab-4" role="tablist">

					<li class="nav-item" role="presentation">
						<button class="nav-link " id="profile-tab-4" data-bs-toggle="tab" data-bs-target="#leftPosition-html" type="button" role="tab" aria-selected="false"> <i class="fas fa-plus">AJOUTER UN ARTICLE</i></button>
					</li>
				</ul>
			</div>


			@if($message = Session::get('error'))
			<div class="alert alert-danger">{{ $message }}</div>
			@endif

			@if($message = Session::get('success'))
			<div class="alert alert-success">{{ $message }}</div>
			@endif


			<div class="alert alert-danger" id="addArticleError" style="display: none;"></div>
			<div class="alert alert-success" id="addArticleSucess" style="display: none;"></div>
			<!-- tab-content -->
			<div class="tab-content" id="myTabContent-4">
				<div class="tab-pane fade show active" id="leftPosition" role="tabpanel" aria-labelledby="home-tab-4">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example5" class="display table" style="min-width: 845px">
								<thead>
									<tr>
										<th>
											<div class="custom-control d-inline custom-checkbox">
												<input type="checkbox" class="form-check-input" id="checkAll" required="">
												<label class="form-check-label" for="checkAll"></label>
											</div>
										</th>
										<th>NOM</th>
										<th>QUANTITE</th>
										<th>PRIX UNITAIRE</th>
										<th>PRIX TOTAL</th>
										<th>COMMENTAIRE</th>
										<th>CATEGORIE</th>
										<th>STATUT</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($articles as $article)
									<tr>


										<td><div class="custom-control d-inline custom-checkbox">
												<input type="checkbox" class="form-check-input" id="checkAll" required="">
												<label class="form-check-label" for="checkAll"></label>
											</div></td>
										<td>{{$article->name}}</td>
										<td>{{$article->quantity}}</td>
										<td>{{$article->unity_price}}</td>
										<td>{{$article->total_price}}</td>
										<td>{{$article->comment}}</td>
										<td>{{$article->categorie->name ?? 'Non spécifiée'}}</td>

										<td>{{$article->statut}}</td>
										<td>
											<div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
												<div style="display: flex; gap: 1rem; align-items: center" class="flex items-center space-x-4 text-sm">
													<a href="#" class="btn btn-primary shadow btn-xs sharp me-1">
														<i class="fas fa-pencil-alt"></i>
													</a>

													<button type="button" class="btn btn-danger shadow btn-xs sharp">
														<i class="fa fa-trash"></i>
													</button>



												</div>
											</div>
										</td>

									</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>


			</div>
			<!-- /tab-content -->

		</div>
	</div>
	<!-- Column ends -->



	<!-- Overlay canvas pour ajouter un article -->
	<div id="article-overlay" class="overlay" style="display: none;">
		<div id="form-article" class="form-container">
			<!-- Croix en haut à droite -->
			<button type="button" class="btn-close" id="close-article-form" aria-label="Close"></button>

			<form id="article-form" method="POST" action="{{route('addArticle')}}" enctype="multipart/form-data">
				@csrf

				<div class="mb-3">
					<label for="name" class="form-label">Nom de l'article</label>
					<input type="text" class="form-control" id="name" name="name" required>
				</div>
				<div class="mb-3">
					<label for="quantity" class="form-label">Quantité</label>
					<input type="number" class="form-control" id="quantity" name="quantity" required>
				</div>
				<div class="mb-3">
					<label for="unity_price" class="form-label">Prix Unitaire</label>
					<input type="number" class="form-control" id="unity_price" name="unity_price" required>
				</div>
				<div class="mb-3">
					<label for="total_price" class="form-label">Prix Total</label>
					<input type="number" class="form-control" id="total_price" name="total_price" disabled required>
				</div>

				<div class="mb-3">
					<label for="categorie" class="mb-1 form-label">Categorie</label>
					<select class="default-select form-control" id="categorie" name="categorie_id">
						<option data-display="Select">selectionner</option>
						@foreach ($categories as $category)
						<option value="{{ $category->id }}">{{ $category->name }}</option>
						@endforeach
					</select>
				</div>

				<div class="mb-3">
					<label for="statut" class="mb-1 form-label">Statut</label>
					<select class="default-select form-control" id="statut" name="statut">
						<option data-display="Select">selectionner</option>
						<option value="Disponible">Disponible</option>
						<option value="En rupture">En rupture</option>

					</select>

				</div>
				<div class="mb-3">
					<label for="comment" class="form-label">Commentaire</label>
					<textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
				</div>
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
</div>
@endsection


