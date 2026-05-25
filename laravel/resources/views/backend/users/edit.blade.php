@extends('backend.layouts.vertical', ["page_title"=> "Editar Usuário"])

@section('css')
<!-- third party css -->
<link href="{{asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />
<!-- third party css end -->
@endsection

@section('content')
<!-- Start Content-->
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{route('users.index')}}">Usuários</a></li>
                        <li class="breadcrumb-item active">Editar</li>
                    </ol>
                </div>
                <h4 class="page-title">Editar Usuário</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-lg-6">
                                <label for="name" class="form-label">Nome</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Nome do Usuário">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-lg-6">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="E-mail utilizado para Login">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="birthday" class="form-label">Data de Nascimento</label>
                                <input type="date" class="form-control @error('birthday') is-invalid @enderror" id="birthday" name="birthday" value="{{ old('birthday', $user->birthday ? \Carbon\Carbon::parse($user->birthday)->format('Y-m-d') : '') }}">
                                @error('birthday')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="role" class="form-label">Nível de Acesso</label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="">Selecione</option>
                                    <option value="admin"   {{ old('role', $user->role) == 'admin'   ? 'selected' : '' }}>Administrador</option>
                                    <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Gestor</option>
                                    <option value="user"    {{ old('role', $user->role) == 'user'    ? 'selected' : '' }}>Funcionário</option>
                                </select>
                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-lg-4">
                                <label for="sector_id" class="form-label">Setor</label>
                                <select name="sector_id" id="sector_id" class="form-select @error('sector_id') is-invalid @enderror">
                                    <option value="">Nenhum</option>
                                    @foreach($sectors as $sector)
                                        <option value="{{ $sector->id }}" {{ old('sector_id', $user->sector_id) == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>
                                    @endforeach
                                </select>
                                @error('sector_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-6">
                                <label for="image" class="form-label">Foto</label>
                                
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if($user->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $user->image) }}" class="rounded-circle avatar-lg img-thumbnail" alt="foto-atual">
                                    </div>
                                @endif
                            </div>

                            <div class="col-lg-6">
                                <label for="position" class="form-label">Cargo</label>
                                <input type="text" class="form-control @error('position') is-invalid @enderror" id="position" name="position" value="{{ old('position', $user->position) }}" placeholder="Ex: Analista Administrativo">
                                @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!--
                        <div class="row mb-3">
                            <div class="col-lg-6">
                                <label for="password" class="form-label">Nova Senha <small class="text-muted">(deixe em branco para manter a atual)</small></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-lg-6">
                                <label for="password_confirmation" class="form-label">Confirmar Nova Senha</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                            </div>
                        </div>-->

                    </div>
                </div> <!-- end card -->
            </div> <!-- end col-->
        </div>
        <!-- end row -->

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{ route('users.index') }}" class="btn w-sm btn-secondary waves-effect waves-light me-1">Cancelar</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">Salvar</button>
                </div>
            </div>
        </div>
        <!-- end row -->
    </form>

</div> <!-- container -->
@endsection

@section('script')
<!-- third party js -->
<script src="{{asset('assets/libs/select2/select2.min.js')}}"></script>
<!-- third party js ends -->
@endsection
