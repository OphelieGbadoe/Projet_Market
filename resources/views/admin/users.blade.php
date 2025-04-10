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

								
								@if($message = Session::get('error'))
            <div class="alert alert-danger">{{ $message }}</div>
            @endif

            @if($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
            @endif

							   
									<!-- /tab-content -->	
									<div class="tab-content" id="myTabContent-2">
										<div class="tab-pane fade show active" id="withoutSpace" role="tabpanel" aria-labelledby="home-tab-2">
											 <div class="card-body pt-0">
												<div class="table-responsive">
													<table id="example4" class="display table" style="min-width: 845px">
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
														@foreach ($users as $user)
															<tr>
																<td> <img style=" width: 3rem; height:3rem; border-radius:100%;" class="object-cover w-full h-full rounded-full"
                                                src="{{ asset('storage/' . Str::replaceFirst('storage/', '', $user->photo)) }}"
                                                alt="Image de l'utilisateur'"
                                                loading="lazy" /> </td>
																<td>{{$user->name.' '. $user->firstname}}</td>
																<td>{{$user->role}}</td>
																<td>{{$user->gender}}</td>
																<td>{{$user->address}}</td>
																<td><a href="javascript:void(0);"><strong>{{$user->phone}}</strong></a></td>
																<td><a href="javascript:void(0);"><strong>{{$user->email}}</strong></a></td>
																<td>{{$user->created_at}}</td>
                                                                <td>{{$user->statut}}</td>
																<td>
																	<div class="d-flex">
																		<a href="{{ route('admin.addUsers', ['id' => $user->id])  }}" class="btn btn-primary shadow btn-xs sharp me-1" ><i class="fas fa-pencil-alt"></i></a>
																		<button type="button" class="btn btn-danger shadow btn-xs sharp" onclick="openDeleteModal('{{ route('user.delete', $user->id) }}')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
																	</div>												
																</td>												
															</tr> 
															 @endforeach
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

					<!-- Modal de confirmation de suppression -->

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmation de Suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer cet utilisateur ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton">Supprimer</button>

            </div>
        </div>
    </div>
</div>

                    @endsection