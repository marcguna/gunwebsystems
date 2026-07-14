@extends('layouts.mainBackend')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Enquiry Basket
        <small>#{{$enquiryDeatils->qn_number}}</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Enquiry Basket</a></li>
        <li class="active">Enquiry Basket Invoice</li>
    </ol>
</section>

<!-- Main content -->
<section class="invoice">
    <!-- title row -->
    <div class="row">
        <div class="col-xs-12">
            <h2 class="page-header">
                <i class="fa fa-globe"></i> {{$enquiryDeatils->ebd_company}}
                <small class="pull-right">Date: {{Carbon\Carbon::parse($enquiryDeatils->ebd_cart)->format('d/m/Y')}}</small>
            </h2>
        </div>
        <!-- /.col -->
    </div>
    <!-- info row -->
    <div class="row invoice-info">
        <div class="col-sm-4 invoice-col">
            Request Person Details
            <address>
                <strong>{{$enquiryDeatils->ebd_company}}</strong><br>
                Full name: {{$enquiryDeatils->ebd_name}} {{$enquiryDeatils->ebd_surname}}<br>
                Email: {{$enquiryDeatils->ebd_email}}<br>
                Phone: {{$enquiryDeatils->ebd_contact}}<br>
                Address: {{$enquiryDeatils->ebd_address}} {{$enquiryDeatils->ebd_state}} {{$enquiryDeatils->ebd_postcode}}<br>
                Number of Colours: {{$enquiryDeatils->ebd_print_color}}<br>
                Date Required: {{ date('d-m-Y', strtotime($enquiryDeatils->eb_requiredby)) }}<br>
                Additional Information: {{$enquiryDeatils->eb_notes}}
            </address>
            <p>Upload Logo : <a href="{{asset("public/new_logo_enquiry/".$enquiryDeatils->ebd_new_logo)}}" download>Download</a></p></br>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Table row -->
    <div class="row">
        <div class="col-xs-12 table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Items</th>
                    <th>Quote Number</th>
                    <th>Product Code</th>
                    <th>Supplier</th>
                    <th>Product Name</th>
                    <th>QTY</th>
                    <th>Additional Notes</th>
                </tr>
                </thead>
                <tbody>
                @foreach($enquiryBasket as $eb)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$eb->qn_number}}</td>
                        <td>{{$eb->eb_pro_code}}</td>
                        <td>{{$eb->supp_name}}</td>
                        <td>{{$eb->eb_pro_name}}</td>
                        <td>{{$eb->eb_pro_qty}}</td>
                        <td>{{$eb->eb_additional}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->


    <!-- this row will not appear when printing -->
    <div class="row no-print">
        <div class="col-xs-12">
            <!--<button type="button" class="btn btn-primary pull-right" style="margin-right: 5px;">-->
            <!--    <i class="fa fa-download"></i> Generate PDF-->
            <!--</button>-->
        </div>
    </div>
</section>
<!-- /.content -->
<div class="clearfix"></div>

@endsection
