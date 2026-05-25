@extends('backend.layouts.vertical', ["page_title"=> "Documentos"])
@section('css')
<!-- third party css -->
<link href="{{asset('assets/libs/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css" />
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
                        <li class="breadcrumb-item">Documentos</li>
                        <li class="breadcrumb-item active">Auditoria</li>
                    </ol>
                </div>
                <h4 class="page-title">Usuários que visualizaram:</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Usuário</th>
                                <th>Setor</th>
                                <th>Email</th>
                                <th>Data/Hora</th>
                                <th>IP</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($viewLogs as $log)
                            <tr>
                                <td>{{ $log->user->name ?? '-' }}</td>
                                <td>{{ $log->user->sector->name ?? '-' }}</td>
                                <td>{{ $log->user->email ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($log->viewed_at)->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->ip_address }}</td>
                                <td>
                                    @if($log->photo_path)
                                        <button 
                                            class="btn btn-sm btn-primary btn-view-photo" 
                                            data-photo="{{ asset('storage/'.$log->photo_path) }}">
                                            Ver Foto
                                        </button>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Nenhum usuário registrou visualização ainda.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                
                <h4 class="page-title">Usuários que não visualizaram:</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Usuário</th>
                                <th>Setor</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($usersNotViewed as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->user->sector->name ?? '-' }}</td>
                                <td>{{ $user->email }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">Todos os usuários já visualizaram</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

    <!-- end row-->
</div> <!-- container -->

<div class="modal fade" id="photoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Foto de Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="photoModalImg" src="" class="img-fluid rounded shadow">
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn-view-photo').forEach(btn => {
        btn.addEventListener('click', function () {
            const photoUrl = this.dataset.photo;

            document.getElementById('photoModalImg').src = photoUrl;

            const modal = new bootstrap.Modal(document.getElementById('photoModal'));
            modal.show();
        });
    });

});
</script>

@endsection
@section('script')
<!-- third party js -->
<script src="{{asset('assets/libs/datatables/datatables.min.js')}}"></script>
<script src="{{asset('assets/libs/pdfmake/pdfmake.min.js')}}"></script>
<!-- third party js ends -->
<!-- demo app -->
<script src="{{asset('assets/js/pages/datatables.init.js')}}"></script>
<!-- end demo js-->
@endsection