@extends('layouts.mainBackend')

@section('content')
    <meta name="_token" content="{{ csrf_token() }}">
    <script src = "https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    
    <!-- CSS alertiry js -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
    
    <script type="text/javascript">
        // $(document).ready(function() {
        //     $('#supp_range').on('change', function() {
        //         this.form.submit();
        //     });
        // });
    </script>
    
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
            Product Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product List</li>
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
            
            <div class="col-md-4">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Supplier Range</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ProductSearch')}}" method="get">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Range</label>
                                <select class="form-control select2" id="supp_range" name="supp_range">
                                    <option value="">Select Supplier Range</option>
                                    @foreach($supplier as $supp)
                                        <option value="{{$supp->supp_code}}">{{$supp->supp_name}} - {{$supp->supp_code}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category</label>
                                <select class="form-control select2" id="sub_category" name="sub_category">
                                    <option value="">Select Sub Category</option>
                                    @foreach($subCate as $subCate)
                                        <option value="{{$subCate->id}}">{{$subCate->suco_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Product Search</label>
                                <input type="text" class="form-control" name="prodCode" id="prodCode" placeholder="Product Code or Product Name">
                            </div>
                            
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right" name="action" value="search">Find</button>
                            <button type="submit" class="btn btn-warning pull-left" name="action" value="hide">Hide</button>
                            <button type="submit" class="btn btn-success pull-left" name="action" value="show" style="margin-left: 15px;">Show</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
            
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('ProductCount.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">

                        <table id="example__1" class="table table-bordered table-striped">

                            <thead>
                                <tr class="header">
                                    <th>Supplier Code</th>
                                    <th>Sub Category</th>
                                    <th>Product Code</th>
                                    <th>Product Name</th>
                                    <th>Product Position</th>
                                    <th>Show / Hide</th>
                                    <!--<th>Buy Now</th>-->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($product as $key=>$pro)
                                <tr>
                                    <td>{{$pro->prod_supplier_code}}</td>
                                    <td>{{$pro->suco_name}}</td>
                                    <td>{{$pro->prod_product_code}}</td>
                                    <td>{{$pro->product_name}}</td>
                                    <td>
                                        <form action="{{ route('ProductCount.show',$pro->prod_product_code) }}" method="GET">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                @method('GET')
                                                <input type="hidden" name="prodCode" value="{{ $pro->prod_product_code }}">
                                                <input type="text" class="form-control" name="sequnce" id="sequnce" value="{{$pro->prod_sorting}}" style="width:75px!important;text-align:center;">
                                            
                                            <span class="input-group-btn">
                                                <button type="submit" class="btn btn-info btn-flat add_button_qty" style="margin-top: 5px;margin-left: 1px;width: 74px;">Update</button>
                                            </span>
                                        </form>
                                    </td>
                                    
                                    <td>
                                        <label class="switch">
                                          <input type="checkbox" id="prodtoggle{{$key}}" value="{{$pro->prod_product_code}}" name="toggle" @if($pro->prod_flag=="1") checked=checked @endif >
                                          <span class="slider round"></span>
                                        </label>
                                        
                                        <script>
                                              $('#prodtoggle{{$key}}').change(function(){
                                                var mode= $(this).prop('checked');
                                                var id=$( this ).val();
                                                
                                                $.ajax({
                                                    url: "{{ route('productHideNow') }}",
                                                    type:"get",
                                                    data:{
                                                      mode:mode,
                                                      prodCode:id
                                                    },
                                                    success:function(data){
                                                        console.log(data);
                                                        if(data=='1')
                                                            alertify.alert('Success', "Product available to view");
                                                        else
                                                            alertify.alert('Success', "Product is now hidden");
                                                    }
                                                      
                                                    });
                                             });
                                            </script>
                                    </td>
                                    
                                    <!--<td>-->
                                    <!--    <label class="switch">-->
                                    <!--      <input type="checkbox" id="toggle{{$key}}" value="{{$pro->prod_product_code}}" name="toggle" @if($pro->prod_buy_now=="1") checked=checked @endif >-->
                                    <!--      <span class="slider round"></span>-->
                                    <!--    </label>-->
                                        
                                    <!--    <script>-->
                                    <!--          $('#toggle{{$key}}').change(function(){-->
                                    <!--            var mode= $(this).prop('checked');-->
                                    <!--            var id=$( this ).val();-->
                                                
                                    <!--            $.ajax({-->
                                    <!--                url: "{{ route('productBuyNow') }}",-->
                                    <!--                type:"get",-->
                                    <!--                data:{-->
                                    <!--                  mode:mode,-->
                                    <!--                  prodCode:id-->
                                    <!--                },-->
                                    <!--                success:function(data){-->
                                    <!--                    console.log(data);-->
                                    <!--                    if(data=='1')-->
                                    <!--                        alertify.alert('Success', "Buy Now option is successfully enabled");-->
                                    <!--                    else-->
                                    <!--                        alertify.alert('Success', "Buy Now option is successfully disabled");-->
                                    <!--                }-->
                                                      
                                    <!--                });-->
                                    <!--         });-->
                                    <!--        </script>-->
                                    <!--</td>-->
                                
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{route('ProductCount.edit',$pro->id)}}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                                </li>
                                                <li class="divider"></li>
                                                <li>
                                                    <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('ProductCount.destroy',$pro->id) }}" method="POST">
                                                        @method('DELETE')
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    </form>
                                                </li>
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
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <script>
        $(document).ready( function() {
           $('#example__1').dataTable({
               'stateSave': true,
                'paging'      : true,
            'lengthChange': true,
            'searching'   : true,
            'info'        : true,
            'autoWidth'   : true,
            "pageLength": 25,
              order: [[3, 'asc']]
            })
        })
    </script>
    
@endsection