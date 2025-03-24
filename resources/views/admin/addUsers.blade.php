@extends('admin.app')
 @section('title')

 Administrateur - BEST ELECTRONICS MARKET
 @endsection

 @section('body')
	
 
    <!-- container starts -->
		<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
			<div class="container-fluid">
				<!-- row -->
				<div class="row">
					<div class="col-xl-3 col-lg-4">
						<div class="clearfix">
							<div class="card card-bx profile-card author-profile m-b30">
								<div class="card-body">
									<div class="p-5">
										<div class="author-profile">
											<div class="author-media">
												<img src="images/user.jpg" alt="">
												<div class="upload-link" title="" data-toggle="tooltip" data-placement="right" data-original-title="update">
													<input type="file" class="update-flie">
													<i class="fa fa-camera"></i>
												</div>
											</div>
											<div class="author-info">
												<h6 class="title">Nella Vita</h6>
												<span>Developer</span>
											</div>
										</div>
									</div>
									<div class="info-list">
										<ul>
											<li><a href="app-profile.html">Models</a><span>36</span></li>
											<li><a href="uc-lightgallery.html">Gallery</a><span>3</span></li>
											<li><a href="app-profile.html">Lessons</a><span>1</span></li>
										</ul>
									</div>
								</div>
								<div class="card-footer">
									<div class="input-group mb-3">
										<div class="form-control text-center bg-white">Portfolio</div>
									</div>
									<div class="input-group">
										<a href="https://www.dexignzone.com/" target="_blank" class="form-control text-primary text-center bg-white">www.dexignzone.com</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-9 col-lg-8">
						<div class="card profile-card card-bx m-b30">
							<div class="card-header">
								<h6 class="title">MODIFICATION DE COMPTE</h6>
							</div>
							<form class="profile-form">
								<div class="card-body">
									<div class="row">
										<div class="col-sm-6 m-b30">
											<label class="form-label">NOM</label>
											<input type="text" class="form-control" id="name" value="">
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">PRENOMS</label>
											<input type="text" class="form-control" id="firstname" value="">
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">POSTE</label>
											<select class="default-select form-control" id="role">
												<option  data-display="Select">selectionner </option>
												<option value="html">Admin</option>
												<option value="css">Gestionnaire</option>
												<option value="javascript">Vendeur</option>
											</select>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">ADRESSE</label>
											<input type="text" class="form-control" id="adresse" value="">
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">GENRE</label>
											<select class="default-select form-control" id="genre">
												<option  data-display="Select">selectionner</option>
												<option value="html">Masculin</option>
												<option value="css">Feminin</option>
											
											</select>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">DATE D'ENTREE</label>
											<div class="input-hasicon mb-xl-0 mb-3">
												<input class="form-control mb-xl-0 mb-3 bt-datepicker" type="date" id="">
												<div class="icon"><i class="far fa-calendar"></i></div>
											</div>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">TELEPHONE</label>
											<input type="text" class="form-control" id="phone" placeholder="123456789">
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">EMAIL </label>
											<input type="text" class="form-control" id="email" placeholder="ex: admin@gmail.com">
										</div>
                                        <div class="col-sm-6 m-b30">
											<label class="form-label">STATUT</label>
											<select class="default-select form-control" id="statut">
												<option  data-display="Select">selectionner</option>
												<option value="html">Actif</option>
												<option value="css">Inactif</option>
											
											</select>
										
									</div>
								</div>
								<div class="card-footer">
									<button class="btn btn-primary">MODIFIER</button>
									
								</div>
							</form>
						</div>
					</div>
				</div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
		
		
		
      

		<!--**********************************
           Support ticket button start
        ***********************************-->
		
        <!--**********************************
           Support ticket button end
        ***********************************-->


	</div>
    <!--**********************************
        Main wrapper end
    ***********************************-->
    @endsection