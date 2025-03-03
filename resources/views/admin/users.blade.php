@extends('admin.app')
 @section('title')

 Administrateur - BEST ELECTRONICS MARKET
 @endsection

 @section('body')
	
 <div class="content-body">
    <!-- container starts -->

    <!-- Column starts -->
    <div class="col-xl-12">
							<div class="card dz-card" id="accordion-three">
								<div class="card-header flex-wrap d-flex justify-content-between">
									<div>
									<h4 class="card-title">LISTE DES UTILISATEURS</h4>
								
									</div>
									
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
																<th>Nom</th>
																<th>Poste</th>
																<th>Genre</th>
																<th>Adresse</th>
																<th>Téléphone</th>
																<th>Email</th>
																<th>Date d'entrée</th>
																<th>Statut</th>
																<th>Action</th>
															</tr>
														</thead>
														<tbody>
															<tr>
																<td><img class="rounded-circle" width="35" src="images/profile/small/pic1.jpg" alt=""></td>
																<td>Tiger Nixon</td>
																<td>Architect</td>
																<td>Male</td>
																<td>M.COM., P.H.D.</td>
																<td><a href="javascript:void(0);"><strong>123 456 7890</strong></a></td>
																<td><a href="javascript:void(0);"><strong>info@example.com</strong></a></td>
																<td>2011/04/25</td>
                                                                <td>Inactif</td>
																<td>
																	<div class="d-flex">
																		<a href="{{ route('admin.addUsers') }}" class="btn btn-primary shadow btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
																		<a href="#" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
																	</div>												
																</td>												
															</tr>
															
														</tbody>
													</table>
												</div>
											</div>
										</div>
										<div class="tab-pane fade " id="withoutSpace-html" role="tabpanel" aria-labelledby="home-tab-2">
											<div class="card-body pt-0 p-0 code-area">	
	                                        </div>
										</div>
									</div>
									<!-- /tab-content -->		
							   
							</div>
						</div>
                    <!-- Column ends -->

                    @endsection