@extends('layouts.mainBackend')

@section('content')

    <script src = "https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    
    <!-- CSS alertiry js -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>

    <style>
        .switch {
          position: relative;
          display: inline-block;
          width: 60px;
          height: 34px;
        }
        
        .switch input { 
          opacity: 0;
          width: 0;
          height: 0;
        }
        
        .slider {
          position: absolute;
          cursor: pointer;
          top: 0;
          left: 0;
          right: 0;
          bottom: 0;
          background-color: #ccc;
          -webkit-transition: .4s;
          transition: .4s;
        }
        
        .slider:before {
          position: absolute;
          content: "";
          height: 26px;
          width: 26px;
          left: 4px;
          bottom: 4px;
          background-color: white;
          -webkit-transition: .4s;
          transition: .4s;
        }
        
        input:checked + .slider {
          background-color: #2196F3;
        }
        
        input:focus + .slider {
          box-shadow: 0 0 1px #2196F3;
        }
        
        input:checked + .slider:before {
          -webkit-transform: translateX(26px);
          -ms-transform: translateX(26px);
          transform: translateX(26px);
        }
        
        /* Rounded sliders */
        .slider.round {
          border-radius: 34px;
        }
        
        .slider.round:before {
          border-radius: 50%;
        }
    </style>


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Supplier List
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Supplier Manager</a></li>
            <li class="active">Supplier List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible col-md-6">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Alert!</h4>
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('SupplierCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Supplier Code</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Telephone</th>
                                <th>Product Count</th>
                                <th>Margin</th>
                                <th>Status</th>
                                <th>Sequence</th>
                                <!--<th>Buy Now</th>-->
                                <th>Action</th>


                            </tr>
                            </thead>
                            <tbody>
                                
                                @php
                                    $total = 0;
                                @endphp
                                
                            @foreach($supplier as $key=>$supp)
                            
                                @php
                                  if($supp->supp_flag!=0)
                                  {
                                    $status = "Active";
                                  }else
                                  {
                                    $status = "Disable";
                                  }
                                @endphp
                                
                                
                                    
                                @if($total == $supp->count && $total !='0')
                            
                            <tr>
                                <td>Total Product Count</td>
                                <td>Total Product Count</td>
                                <td></td>
                                <td>{{$total}}</td>
                                <td></td>
                                <td></td>
                                <td>
                                    
                                </td>
                                <td>
                                   
                                </td>
                            </tr>
                            @else
                            
                            <tr>
                                <td>{{$supp->supp_code}}</td>
                                <td>{{$supp->supp_name}} - {{$supp->supp_generic_catalogue}}</td>
                                 <td>{{$supp->supp_email}}</td>
                                <td>{{$supp->supp_telephone}}</td>
                                <td>{{$supp->count}}</td>
                                <td>{{$supp->supp_margin}}</td>
                                <td>{{$status}}</td>
                                <td>
                                    <form action="{{ route('SupplierCont.show',$supp->id) }}" method="GET">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        @method('GET')
                                        <input type="hidden" name="suppId" value="{{ $supp->id }}">
                                        <input type="text" class="form-control" name="sequnce" id="sequnce" value="{{$supp->supp_seq_no}}" style="width:75px!important;text-align:center;">
                                        
                                        <span class="input-group-btn">
                                            <button type="submit" class="btn btn-info btn-flat add_button_qty" style="margin-top: 5px;margin-left: 1px;width: 74px;">Update</button>
                                        </span>
                                    </form>
                                </td>
                                <!--<td>-->
                                <!--        <label class="switch">-->
                                <!--          <input type="checkbox" id="toggle{{$key}}" value="{{$supp->supp_code}}" name="toggle" @if($supp->supp_buy_now=="1") checked=checked @endif >-->
                                <!--          <span class="slider round"></span>-->
                                <!--        </label>-->
                                        
                                <!--        <script>-->
                                <!--              $('#toggle{{$key}}').change(function(){-->
                                <!--                var mode= $(this).prop('checked');-->
                                <!--                var id=$( this ).val();-->
                                                
                                <!--                $.ajax({-->
                                <!--                    url: "{{ route('supplierBuyNow') }}",-->
                                <!--                    type:"get",-->
                                <!--                    data:{-->
                                <!--                      mode:mode,-->
                                <!--                      suppCode:id-->
                                <!--                    },-->
                                <!--                    success:function(data){-->
                                <!--                        console.log(data);-->
                                <!--                        if(data=='1')-->
                                <!--                            alertify.alert('Success', "Buy Now option is successfully enabled");-->
                                <!--                        else-->
                                <!--                            alertify.alert('Success', "Buy Now option is successfully disabled");-->
                                <!--                    }-->
                                                      
                                <!--                    });-->
                                <!--             });-->
                                <!--            </script>-->
                                <!--    </td>-->
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li>
                                                <a href="{{ route('SupplierCont.edit',$supp->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                            </li>
                                            <li class="divider"></li>
                                            @if($supp->supp_flag!='0')
                                            
                                                @php
                                                  $value = $supp->id."-".$supp->supp_flag;
                                                @endphp
                                            
                                                <li>
                                                    <a href="{{ route('SupplierCont.show',$value) }}" title="click for Disable" onclick="return confirm('Sure Are You Want To Disable ?')"><span class="fa fa-times-circle-o"></span> Disable</a>
                                                    
                                                </li>
                                            @else
                                            
                                                @php
                                                  $value = $supp->id."-".$supp->supp_flag;
                                                @endphp
                                            
                                                <li>
                                                    <a href="{{ route('SupplierCont.show',$value) }}" title="click for Active" onclick="return confirm('Sure Are You Want To Active ?')"><span class="fa fa-check-circle-o"></span> Active</a>
                                                    
                                                </li>
                                            @endif
                                            
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            
                            @endif
                            @php
                                     $total += $supp->count;
                                 @endphp
                            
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
    
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <script>
        $(document).ready(function() {
    $('#example1').DataTable( {
        "order": [[ 4, "ASC" ]]
    } );
} );
    </script>
    
@endsection