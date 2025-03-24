@extends('gestionnaire.app')


@section('content')

<div class="content-body">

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


                                       <td></td>
                                        <td>{{$article->name}}</td>
                                        <td>{{$article->quantity}}</td>
                                        <td>{{$article->unity_price}}</td>
                                        <td>{{$article->total_price}}</td>
                                        <td>{{$article->comment}}</td>
                                        <td></td>
                                        <td>{{$article->statut}}</td>
                                        <td>
                                            <div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
                                                <div style="display: flex; gap: 1rem; align-items: center" class="flex items-center space-x-4 text-sm"> 
                                                    <a href="#" class="btn btn-primary shadow btn-xs sharp me-1" >
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </a>

                                                    <button type="button" class="btn btn-danger shadow btn-xs sharp" >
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

			</td>


			<form id="article-form" method="POST" action="{{route('addArticle')}}">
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
					<input type="number" class="form-control" id="total_price" name="total_price" required>
				</div>

				<div class="mb-3">
					<label for="categorie" class="mb-1 form-label">Categorie</label>
					<select class="default-select form-control" id="categorie" name="categorie">
						<option data-display="Select">selectionner</option>
						<option value="Disponible">Disponible</option>
						<option value="En rupture">En rupture</option>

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
	@endsection


	<!--ARTICLES-->
	<script>
		// Afficher le formulaire comme un canvas (overlay)
		document.getElementById('profile-tab-4').addEventListener('click', function() {
			document.getElementById('article-overlay').style.display = 'flex'; // Afficher le formulaire (overlay)

		});

		// Fermer le formulaire en cliquant sur la croix
		document.getElementById('close-article-form').addEventListener('click', function() {
			document.getElementById('article-overlay').style.display = 'none'; // Cacher l'overlay (fermer le formulaire)
		});

		// Enregistrement de la catégorie
		document.getElementById('but').addEventListener('click', function(event) {
			event.preventDefault(); // Empêche la soumission normale du formulaire

			// Créer un objet FormData avec les données du formulaire
			const formData = new FormData();
			formData.append('name', document.getElementById('name').value);
			formData.append('quantity', document.getElementById('quantity').value);
			formData.append('unity_price', document.getElementById('unity_price').value);
			formData.append('total_price', document.getElementById('total_price').value);
			formData.append('comment', document.getElementById('comment').value);
			formData.append('categorie', document.getElementById('categorie').value);
			formData.append('statut', document.getElementById('statut').value);

			// Envoyer les données au serveur via AJAX
			fetch("{{ route('addArticle') }}", {
					method: "POST",
					body: formData,
					headers: {
						'X-CSRF-TOKEN': '{{ csrf_token() }}', // CSRF token nécessaire pour Laravel
						'Accept': 'application/json',
					}
				})
				.then(response => response.json()) // Si la réponse est en JSON
				.then(data => {
					// Vérifier si l'ajout a été effectué avec succès
					if (data.success) {
						// Ajouter la nouvelle catégorie à la table
						const table = document.getElementById('example5').getElementsByTagName('tbody')[0];
						const row = table.insertRow(-1); // Insertion de la ligne en haut de la table
						row.innerHTML = `
						<td></td>
                <td>${data.name}</td>
                <td>${data.quantity}</td>
                <td>${data.unity_price}</td>
                <td>${data.total_price}</td>
                <td>${data.comment}</td>
                <td></td>
                <td>${data.statut}</td>
                <td>
                    <div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
                        <a href="#" class="btn btn-primary shadow btn-xs sharp me-1">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <a href="#" class="btn btn-danger shadow btn-xs sharp">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            `;
					}

					const divToUse = data.success ? document.getElementById('addArticleSucess') : document.getElementById('addArticleError')
					divToUse.style.display = 'block'

					divToUse.innerHTML = data.message
					// Réinitialiser et cacher le formulaire
					document.getElementById('article-form').reset();
					document.getElementById('article-overlay').style.display = 'none'; // Cacher l'overlay
				})

				.catch(error => {
					console.error('Erreur lors de l\'ajout de l\'article:', error);
				});
		});
	</script>