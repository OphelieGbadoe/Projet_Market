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
                                        <img src="{{ old('photo', $user ? asset('storage/' . Str::replaceFirst('storage/', '', $user->photo)) : '') }}" alt="">

                                        <div class="upload-link" title="" data-toggle="tooltip" data-placement="right" data-original-title="update">
                                            <input type="file" class="update-flie">
                                            <i class="fa fa-camera"></i>
                                        </div>
                                    </div>
                                    <div class="author-info">
                                        <h6 class="title">{{ old('name', $user ? $user->name : '') . ' ' . old('firstname', $user ? $user->firstname : '') }}</h6>

                                        <span>{{ old('email', $user->email ?? '') }}</span>
                                    </div>
                                </div>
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
                    <form class="profile-form" method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" value="PUT">
                        <div class="card-body">
                            <div class="col-sm-6 m-b30">
                                <label for="photo" class="form-label">Photo</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                            </div>
                            <div class="row">


                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">NOM</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user ? $user->name : '') }}">
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">PRENOMS</label>
                                    <input type="text" class="form-control" id="firstname" name="firstname" value="{{ old('firstname', $user ? $user->firstname : '') }}">
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">EMAIL</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email ?? '') }}">
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">GENRE</label>
                                    <select class="default-select form-control" id="genre" name="gender">
                                        <option data-display="Select" value="">selectionner</option>
                                        <option value="Masculin" {{ old('gender', $user->gender ?? '') == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                        <option value="Feminin" {{ old('gender', $user->gender ?? '') == 'Feminin' ? 'selected' : '' }}>Feminin</option>
                                    </select>
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">ADRESSE</label>
                                    <input type="text" class="form-control" id="adresse" name="address" value="{{ old('address', $user->address ?? '') }}">
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">TELEPHONE</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">POSTE</label>
                                    <select class="default-select form-control" id="role" name="role">
                                        <option data-display="Select" value="">selectionner</option>
                                        <option value="Admin" {{ old('role', $user->role ?? '') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="Gestionnaire" {{ old('role', $user->role ?? '') == 'Gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
                                        <option value="Vendeur" {{ old('role', $user->role ?? '') == 'Vendeur' ? 'selected' : '' }}>Vendeur</option>
                                    </select>
                                </div>
                                <div class="col-sm-6 m-b30">
                                    <label class="form-label">STATUT</label>
                                    <select class="default-select form-control" id="statut" name="statut">
                                        <option data-display="Select" value="">selectionner</option>
                                        <option value="Actif" {{ old('statut', $user->statut ?? '') == 'Actif' ? 'selected' : '' }}>Actif</option>
                                        <option value="Inactif" {{ old('statut', $user->statut ?? '') == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                </div>
                                <input type="text" class="form-control" id="user-id" name="id" value="{{ $user->id }}" style="display: none;">


                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary" id="modif">MODIFIER</button>
                            </div>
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