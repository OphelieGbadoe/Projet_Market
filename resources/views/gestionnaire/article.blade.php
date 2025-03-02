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
										<button class="nav-link " id="profile-tab-4" data-bs-toggle="tab" data-bs-target="#leftPosition-html" type="button" role="tab"  aria-selected="false"> <i class="fas fa-plus">AJOUTER UN ARTICLE</i></button>
									</li>
								</ul>	
							</div>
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
											
										</table>
									</div>
									</div>
								</div>
							
								<div class="tab-pane fade " id="leftPosition-html" role="tabpanel" aria-labelledby="home-tab-4">
									<div class="card-body pt-0 p-0 code-area">
<pre class="mb-0"><code class="language-html">&lt;div class="table-responsive"&gt;
&lt;table id="example5" class="display table" style="min-width: 845px"&gt;
	&lt;thead&gt;
		&lt;tr&gt;
			&lt;th&gt;
				&lt;div class="custom-control d-inline custom-checkbox"&gt;
					&lt;input type="checkbox" class="form-check-input" id="checkAll" required=""&gt;
					&lt;label class="form-check-label" for="checkAll"&gt;&lt;/label&gt;
				&lt;/div&gt;
			&lt;/th&gt;
			&lt;th&gt;Patient ID&lt;/th&gt;
			&lt;th&gt;Date Check in&lt;/th&gt;
			&lt;th&gt;Patient Name&lt;/th&gt;
			&lt;th&gt;Doctor Assgined&lt;/th&gt;
			&lt;th&gt;Disease&lt;/th&gt;
			&lt;th&gt;Status&lt;/th&gt;
			&lt;th&gt;Room no&lt;/th&gt;
			&lt;th&gt;Action&lt;/th&gt;
		&lt;/tr&gt;
	&lt;/thead&gt;
	
&lt;/table&gt;
&lt;/div&gt;
</code></pre>
								</div>
								</div>
							</div>
							<!-- /tab-content -->		
                           
                        </div>
                    </div>
                    <!-- Column ends -->


					@endsection