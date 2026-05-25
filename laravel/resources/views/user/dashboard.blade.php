@extends('user.layouts.vertical', ["page_title"=> "Dashboard"])

@section('css')
<!-- third party css -->
<link href="{{asset('assets/libs/admin-resources/admin-resources.min.css')}}" rel="stylesheet" type="text/css" />
<!-- third party css end -->
@endsection

@section('content')
<!-- Start Content-->
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Olá, {{ auth()->user()->name }}</h4>
                <p>Seja bem-vindo ao ambiente Intranet da Teksea. Você está em ambiente restrito, no qual terá acesso a documentos internos.</p>
            </div>
        </div>
    </div>
    <!-- end page title -->




    

</div> <!-- container -->
@endsection

@section('script')
<!-- third party js -->
<script src="{{asset('assets/libs/apexcharts/apexcharts.min.js')}}"></script>
<script src="https://apexcharts.com/samples/assets/ohlc.js"></script>
<!-- third party js ends -->

<!-- demo app -->
<script src="{{asset('assets/js/pages/crm-dashboard.init.js')}}"></script>
<!-- end demo js-->
@endsection