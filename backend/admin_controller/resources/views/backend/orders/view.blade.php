@extends('layouts.mainBackend')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Order Details
        <small>#{{$orderDeatils->qn_number}}</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Order Details</a></li>
        <li class="active">Order Invoice</li>
    </ol>
</section>

<!-- Main content -->
<section class="invoice">
    <!-- title row -->
    <div class="row">
        <div class="col-xs-12">
            <h2 class="page-header">
                <i class="fa fa-globe"></i> {{$orderDeatils->ebd_company}}
                <small class="pull-right">Date: {{Carbon\Carbon::parse($orderDeatils->ebd_cart)->format('d/m/Y')}}</small>
            </h2>
        </div>
        <!-- /.col -->
    </div>
    <!-- info row -->
    <div class="row invoice-info">
        <div class="col-sm-4 invoice-col">
            Request Person Details
            <address>
                <strong>{{$orderDeatils->ebd_company}}</strong><br>
                {{$orderDeatils->ebd_name}}<br>
                {{$orderDeatils->ebd_address}}<br>
                Phone: {{$orderDeatils->ebd_contact}}<br>
                Email: {{$orderDeatils->ebd_email}}
            </address>
            <p>Upload Logo : <a href="{{asset("public/new_logo_enquiry/".$orderDeatils->ebd_new_logo)}}" download>Download</a></p>
            <p style="font-size: 20px;"><strong>Order Number: {{$orderDeatils->qn_number}}</strong></p></br>
            <p style="font-size: 14px;">Payment: {{$orderDeatils->ebd_payment_type}}</p>
            <p style="font-size: 14px;">Transaction ID: {{$orderDeatils->ebd_transaction_id}}</p>
            <p style="font-size: 14px;">Payment Status: {{$orderDeatils->ebd_payment_status}}</p>
        </div>
        
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Table row -->
    <div class="row">
        <div class="col-xs-12 table-responsive">
            <table id="example1" class="table table-striped">
                <thead>
                <tr>
                    <th>Items</th>
                    <th>Product Code</th>
                    <th>Supplier</th>
                    <th>Product Name</th>
                    <th>No. of Print Colours</th>
                    <th>RequiredBy</th>
                    <th>Notes</th>
                    <th>QTY</th>
                    <th>Price</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orderBasket as $ob)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$ob->eb_pro_code}}</td>
                        <td>{{$ob->supp_name}}</td>
                        <td>{{$ob->eb_pro_name}}</td>
                        <td>{{$ob->eb_print_colours}}</td>
                        <td>{{$ob->eb_requiredby}}</td>
                        <td>{{$ob->eb_notes}}</td>
                        <td>{{$ob->eb_pro_qty}}</td>
                        <td style="text-align:right;">${{$ob->eb_pro_price}}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
					  <tr>
						<th colspan="7"></th>
						<th class="text-right" style=""><h4><b style="font-size: 14px;">Sub-Total :</b></h4></th>

						<th style="text-align:right;">
							<h4 style="font-size: 14px;">${{$orderDeatils->ebd_sub_tot}}</h4>
						</th>
					  </tr>
					  <tr>
						<th colspan="7"></th>
						<th class="text-right" style=""><h4><b style="font-size: 14px;">Total :</b></h4></th>

						<th style="text-align:right;">
							<h4 style="font-size: 14px;">${{$orderDeatils->ebd_total}}</h4>
						</th>
					  </tr>
				</tfoot>

            </table>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->


    <!-- this row will not appear when printing -->
    <div class="row no-print">
		<div class="col-xs-12">
            <button class="btn btn-danger pull-right" style="margin-right: 5px;"><i class="fa fa-file-pdf-o"></i><a href="{{route('GenerateInvoice',$orderDeatils->qn_number)}}" target="blank" style="color:#fff;"> PDF</a></button>
		</div>
	</div>
</section>
<!-- /.content -->
<div class="clearfix"></div>

@endsection
