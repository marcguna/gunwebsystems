@extends('layouts.mainBackend')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Order Details Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Orders</a></li>
            <li class="active">Orders</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        <div class="box-body">
            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{ session()->get('message') }}
                </div>
            @endif
        </div>

        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Orders Number</th>
                                <th>Required Person</th>
                                <th>Company</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orderBasket as $OB)
                                <tr>
                                    <td>{{$OB->qn_number}}</td>
                                    <td>{{$OB->ebd_name}}</td>
                                    <td>{{$OB->ebd_company}}</td>
                                    <td>{{$OB->ebd_email}}</td>
                                    <td>{{$OB->ebd_contact}}</td>
                                    <td>
                                        <form action="{{ route('OrderDetailsCount.update',$OB->id) }}" method="POST">
                                            @method('PUT')
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <select style="width: 100%;" name="status" onchange="javascript:submit();">
                                                <option>Select....</option>
                                                <option value="New" @if($OB->ebd_payment_status == 'New') selected @endif>New</option>
                                                <option value="Inprogress" @if($OB->ebd_payment_status == 'Inprogress') selected @endif>Inprogress </option>
                                                <option value="Complete" @if($OB->ebd_payment_status == 'COMPLETED') selected @endif>Complete</option>
                                                <option value="Cancel" @if($OB->ebd_payment_status == 'Cancel') selected @endif>Cancel</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{ route('OrderDetailsCount.show',$OB->qn_number) }}" title="click for View"><span class="fa fa-eye"></span> View</a>
                                                </li>
                                                <li class="divider"></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
    <script>
    $(document).ready(function () {
      $('#example1').DataTable({
      "order": [[ 0, "desc" ]]
      });
    });
  </script>
@endsection

