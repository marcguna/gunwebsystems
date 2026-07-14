@extends('layouts.mainBackend')

@section('script')

    <script>
        function DecoEditForm()
        {
            //alert('Testing Form');
            document.getElementById("ProEdit_form").submit();
        }
    </script>
    
    <script type="text/javascript">
        $(document).ready(function(){
            // Department Change
            $('#prod_top_category').change(function(){
                // Department id
                var id = $(this).val();
                //alert(id);
                // Empty the dropdown
                $('#prod_sub_category_one').find('option').not(':first').remove();
                // AJAX request
                $.ajax({
                    url: "{{ route('CategoryProductCount/show') }}?topCate=" + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response){
                        //alert(response);
                        $('#prod_sub_category_one').html(response.html);
                    }
                });
            });
        });
    </script>

    <script>
        tinymce.init({
            selector: '#myTextarea05',
            plugins: ['advlist','autolink','lists','link','image','code','charmap','preview','anchor','searchreplace','visualblocks','fullscreen','insertdatetime','media','table','help','wordcount'],
            toolbar: 'undo redo | formatpainter casechange blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist checklist outdent indent | removeformat | a11ycheck code table help',
            min_height: 500,

            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', '{{route('ProductCount/ImageUpload')}}');
                var token = document.getElementById("_token").value;
                xhr.setRequestHeader("X-CSRF-Token", token);
                xhr.onload = function() {
                    var json;
                    if (xhr.status != 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }
                    json = JSON.parse(xhr.responseText);

                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    success(json.location);
                };
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            },
            file_picker_callback: function(cb, value, meta) {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.onchange = function() {
                    var file = this.files[0];
                    var id = 'blobid' + (new Date()).getTime();
                    var blobCache = tinymce.activeEditor.editorUpload.blobCache;
                    var blobInfo = blobCache.create(id, file);
                    blobCache.add(blobInfo);
                    cb(blobInfo.blobUri(), { title: file.name });
                };
                input.click();
            }

        });
    </script>
    
    <script>
        $(document).ready(function(){
            var maxField = (8 - {{$TotRowCount}}); //Input fields increment limitation
            var addButton = $('.add_button'); //Add button selector
            var wrapper = $('.field_wrapper'); //Input field wrapper
            var x = 1; // Initial field counter is 1 (since one field is already present)
        
            function generateProLineCode(index) {
                var date = new Date();
                var year = date.getFullYear().toString().slice(-2); // Get the last 2 digits of the current year
                var month = date.getMonth() + 1; // getMonth() returns month from 0-11
                var day = date.getDate();
                var minutes = date.getMinutes(); // Get current minutes
                var codeBase = (month * 10000) + (day * 100) + minutes; // Generate a base code from month, day, and minutes
                var finalCode = codeBase + index; // Add the index to ensure uniqueness
                return 'PL-' + year + '' + finalCode;
            }
        
            //Set initial code for the first input
            $('[name="prol_product_line_code[]"]').val(generateProLineCode(x - 1));
        
            //Once add button is clicked
            $(addButton).click(function(){
                //Check maximum number of input fields
                if(x < maxField){
                    x++; // Increment field counter
                    var fieldHTML = '<div id="removeClass"><div class="col-xs-3">' +
                                    '<input type="text" class="form-control" placeholder="Pro Line Code" name="prol_product_line_code[]" value="'+generateProLineCode(x - 1)+'" readonly style="margin-top: 5px;"></div>' +
                                    '<div class="col-xs-3"><input type="text" class="form-control" placeholder="Red" name="prol_color[]" style="margin-top: 5px;"></div>' +
                                    '<div class="col-xs-4"><input type="hidden" name="countRow[]" value="'+x+'"><input type="file" class="form-control" name="Colorimages_'+x+'[]" accept="image/x-png,image/jpeg" multiple style="margin-top: 5px;"></div>' +
                                    '<div class="col-xs-2"><a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button" style="margin-top: 5px;width: 33px;">-</a></div></div>';
                    $(wrapper).append(fieldHTML); //Add field html
                }
            });
        
            //Once remove button is clicked
            $(document).on('click', '.remove_button', function(e){
                e.preventDefault();
                $(this).closest('#removeClass').remove(); //Remove field html
                x--; //Decrement field counter
            });
        });
    </script>

    <script>
        $(document).ready(function(){
            var maxFieldQ = (8 - {{$qtyTotCount}}); //Input fields increment limitation
            var addButtonQ = $('.add_button_qty'); //Add button selector
            var wrapperQ = $('.field_wrapper_qty'); //Input field wrapper
            
            //New input field html
            var x = 1; //Initial field counter is 1
            
            //Once add button is clicked
            $(addButtonQ).click(function(){
                //Check maximum number of input fields
                if(x < maxFieldQ){
                    var totCount = ($('#quab_quantity_break_level').val());
                    var finalCount = (Number(x)+Number(totCount));
                    x++; //Increment field counter
                    
                    var fieldHTMLQ = '<div id="removeClassQty"><div class="col-xs-3"><input type="number" class="form-control" placeholder="0" name="quab_quantity_break_level[]" style="margin-top: 5px;" value="'+finalCount+'"></div>' +
                '<div class="col-xs-3"><input type="number" class="form-control" placeholder="0" name="quab_quantity[]" min="0" style="margin-top: 5px;"></div>' +
                '<div class="col-xs-4"><input type="number" class="form-control" placeholder="0.00" name="quab_price[]" min="0" step="0.01" style="margin-top: 5px;"></div>' +
                '<div class="col-xs-2"><a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button_qty" style="margin-top: 5px;width: 33px;">-</a></div></div>';
                    
                    $(wrapperQ).append(fieldHTMLQ); //Add field html
                }
            });

            //Once remove button is clicked
            $(document).on('click', '.remove_button_qty', function(e){
                e.preventDefault();
                $(this).closest('#removeClassQty').remove(); //Remove field html
                x--; //Decrement field counter
                //alert(x);
            });
        });
    </script>

@endsection

@section('content')

    <section class="content-header">
        <h1>
            Product
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product Edit</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ProductCount.update',$product->id)}}" method="post" name="ProEdit_form" id="ProEdit_form" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="col-md-6">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Edit</h3>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Product Code</label>
                                    <input type="text" class="form-control" id="prod_product_code " name="prod_product_code" value="{{$product->prod_product_code}}" placeholder="Enter Product Code" required>
                                    <input type="hidden" name="old_pro_code" value="{{$product->prod_product_code}}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" name="product_name" value="{{$product->product_name}}" placeholder="Enter Product Name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Supplier</label>
                                    <select class="form-control" id="prod_supplier_code" name="prod_supplier_code" required>
                                        <option value="">Select Supplier</option>
                                        @foreach($supplier as $supp)
                                            <option value="{{$supp->supp_code}}"
                                                    @if($supp->supp_code==$product->prod_supplier_code)
                                                      selected
                                                    @endif>{{$supp->supp_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                        
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Top Level Category</label>
                                    <select class="form-control" id="prod_top_category" name="catpro_main_cat_id" required>
                                        <option value="">Select Top Level category</option>
                                        @foreach($topcate as $topcateList)
                                            <option value="{{$topcateList->id}}" @if($TopCategry->topCatId==$topcateList->id) selected @endif>{{$topcateList->tolc_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Sub Category One</label>
                                    <select class="form-control select2" multiple="multiple" data-placeholder="Select Sub Category One" id="prod_sub_category_one" name="suco_id[]" style="width: 100%;" required>
                                        <option value="">Select Sub Category</option>
                                        @foreach($subcateone as $subCateList)
                                            <option value="{{$subCateList->id}}"
                                            @foreach($Categories as $CateList) @if($CateList->subCatId==$subCateList->id) selected @endif @endforeach>
                                                {{$subCateList->suco_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Long Description</label>
                                    <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                                    <textarea class="form-control" id="myTextarea05" name="prod_long_description" placeholder="Enter Long Description" rows="5">{{$product->prod_long_description}}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Decoration</label>
                                    <select class="form-control select2" multiple="multiple" data-placeholder="Select Decoration" id="prod_decoration_type" name="prod_decoration_type[]" style="width: 100%;">
                                        @foreach($MainDecoration as $mDeco)
                                            <option value="{{$mDeco->deco_print_type}}" 
                                            @if(is_array(explode(',', $product->prod_decoration_type)) && in_array($mDeco->deco_main_type, explode(',', $product->prod_decoration_type))) selected @endif>
                                           {{$mDeco->deco_name}} - - {{$mDeco->deco_main_type}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Product Printed</label>-->
                                <!--    <select class="form-control" id="prod_printed" name="prod_printed">-->
                                <!--        <option value="1" @if($product->prod_printed=="1") selected @endif>Yes</option>-->
                                <!--        <option value="0" @if($product->prod_printed=="0") selected @endif>No</option>-->
                                <!--    </select>-->
                                <!--</div>-->

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Printed Type</label>-->
                                <!--    <select class="form-control" id="prod_printed_type" name="prod_printed_type">-->
                                <!--        <option>Select Printed Type</option>-->
                                <!--        @foreach($printedType as $pt)-->
                                <!--            <option value="{{$pt->id}}" @if($pt->id==$product->prod_printed_type) selected @endif>{{$pt->printed_type}}</option>-->
                                <!--        @endforeach-->
                                <!--    </select>-->
                                <!--</div>-->

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Registertion Require</label>-->
                                <!--    <select class="form-control" id="prod_is_registration_required" name="prod_is_registration_required">-->
                                <!--        <option value="Y" @if($product->prod_is_registration_required=="Y") selected @endif>Yes</option>-->
                                <!--        <option value="N" @if($product->prod_is_registration_required=="N") selected @endif>No</option>-->
                                <!--    </select>-->
                                <!--</div>-->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Thumbnail Image</label>
                                        <input type="file" class="form-control" name="prod_image1" accept="image/x-png,image/jpeg">
                                        <input type="hidden" name="image01" value="{{$product->prod_image1}}">
                                        @if($product->prod_image1!="")
                                            <img src="{{asset("public/".$product->prod_image1)}}" width="50" height="50">
                                        @else
                                            <img src="{{asset("frontend_assets/images/No-image-available.png")}}" width="50" height="50">
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Detailed Product Image</label>
                                        <input type="file" class="form-control" name="prod_image2" accept="image/x-png,image/jpeg">
                                        <input type="hidden" name="image02" value="{{$product->prod_image2}}">
                                        @if($product->prod_image2!="")
                                            <img src="{{asset("public/".$product->prod_image2)}}" width="50" height="50">
                                        @else
                                            <img src="{{asset("frontend_assets/images/No-image-available.png")}}" width="50" height="50">
                                        @endif
                                    </div>
                                </div>

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Unit Per Price</label>-->
                                <!--        <input type="text" class="form-control" id="prod_number_of_items_per_unit_price" name="prod_number_of_items_per_unit_price" value="{{$product->prod_number_of_items_per_unit_price}}" placeholder="Enter Unit Price">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Unit Per Carton</label>-->
                                <!--        <input type="text" class="form-control" id="prod_number_of_units_per_carton" name="prod_number_of_units_per_carton" value="{{$product->prod_number_of_units_per_carton}}" placeholder="Enter Unit Per Carton">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Product Width</label>-->
                                <!--        <input type="text" class="form-control" id="prod_width" name="prod_width" value="{{$product->prod_width}}" placeholder="Enter Product Width">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Product Length</label>-->
                                <!--        <input type="text" class="form-control" id="prod_length" name="prod_length" value="{{$product->prod_length}}" placeholder="Enter Product Length">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Product Depth</label>-->
                                <!--        <input type="text" class="form-control" id="prod_depth" name="prod_depth" value="{{$product->prod_depth}}" placeholder="Enter Product Depth">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Carton Weight</label>-->
                                <!--        <input type="text" class="form-control" id="prod_carton_weight" name="prod_carton_weight" value="{{$product->prod_carton_weight}}" placeholder="Enter Carton Weight">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Display Order</label>
                                        <input type="text" class="form-control" id="prod_sorting" name="prod_sorting" value="{{$product->prod_sorting}}" placeholder="Enter Pro Display Order">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Featured Product</label>
                                        <select class="form-control" id="prod_new_arrival" name="prod_new_arrival">
                                            <option value="1" @if($product->prod_new_arrival=="1") selected @endif>Yes</option>
                                            <option value="2" @if($product->prod_new_arrival=="2") selected @endif>No</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Show Client</label>
                                        <select class="form-control" id="prod_show_client" name="prod_show_client">
                                            <option value="1" @if($product->prod_show_client=="1") selected @endif>Yes</option>
                                            <option value="0" @if($product->prod_show_client=="0") selected @endif>No</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-6 field_wrapper">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Line Creation</h3>
                                </div>

                                <div class="col-xs-3">
                                    <label>Pro Line Code</label>
                                </div>

                                <div class="col-xs-3">
                                    <label>Color</label>
                                </div>

                                <div class="col-xs-4">
                                    <label>Images</label>
                                </div>

                                @foreach($proLine as $key=>$proLI)

                                    <div class="col-xs-3">
                                        <label></label>
                                        <input type="hidden" name="proLineId[]" value="{{$proLI->id}}">
                                        <input type="text" class="form-control" placeholder="Pro Line Code" name="prol_product_line_code1[]" value="{{$proLI->prol_product_line_code}}">
                                    </div>
                                    <div class="col-xs-3">
                                        <label></label>
                                        <input type="text" class="form-control" placeholder="Red" name="prol_color1[]" value="{{$proLI->prol_color}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label></label>
                                        <input type="hidden" name="countRow1[]" value="1">
                                        <input type="file" class="form-control" name="Colorimagess_{{$key}}[]" accept="image/x-png,image/jpeg" multiple>
                                    </div>
                                    <div class="col-xs-2">
                                        <label></label>
                                        <span class="input-group-btn">
                                             <a href="javascript:void(0)" title="click for delete" onclick="$('#ProlDeleteForm{{$proLI->id}}').submit()" class="btn btn-danger btn-flat" style="margin-top: 0;">x</a>
                                        </span>
                                    </div>


                                @endforeach

                                <div class="col-xs-3" style="margin-top: 25px;">
                                    <label>Pro Line Code</label>
                                    <input type="text" class="form-control" placeholder="Pro Line Code" name="prol_product_line_code[]">
                                </div>
                                <div class="col-xs-3" style="margin-top: 25px;">
                                    <label>Color</label>
                                    <input type="text" class="form-control" placeholder="Red" name="prol_color[]">
                                </div>
                                <div class="col-xs-4" style="margin-top: 25px;">
                                    <label>Images</label>
                                    <input type="hidden" name="countRow[]" value="1">
                                    <input type="file" class="form-control" name="Colorimages_0[]" accept="image/x-png,image/jpeg" multiple>
                                </div>
                                <div class="col-xs-2" style="margin-top: 25px;">
                                    <label></label>
                                    <span class="input-group-btn">
                                      <a href="javascript:void(0);" class="btn btn-info btn-flat add_button" style="margin-top: 5px;">+</a>
                                    </span>
                                </div>

                            </div>

                            <div class="col-md-6 field_wrapper_qty" style="margin-top: 50px;">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Quantity Break Creation</h3>
                                </div>

                                <div class="col-xs-3">
                                    <label>QTY Break</label>
                                </div>

                                <div class="col-xs-3">
                                    <label>Quantity</label>
                                </div>

                                <div class="col-xs-4">
                                    <label>Price</label>
                                </div>

                                @foreach($qtyBreak as $qtBreak)
                                    <div class="col-xs-3">
                                        <label></label>
                                        <input type="number" class="form-control" placeholder="0" name="quab_quantity_break_level1[]" value="{{$qtBreak->quab_quantity_break_level}}" readonly>
                                    </div>
                                    <div class="col-xs-3">
                                        <label></label>
                                        <input type="number" class="form-control" placeholder="0" name="quab_quantity1[]" min="0" value="{{$qtBreak->quab_quantity}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label></label>
                                        <input type="hidden" name="qtyBreakId[]" value="{{$qtBreak->id}}">
                                        <input type="text" class="form-control" placeholder="0.00" name="quab_price1[]" min="0" step="0.01" value="{{$qtBreak->quab_price}}">
                                    </div>
                                    <div class="col-xs-2">
                                        <label></label>
                                        <span class="input-group-btn">
                                             <a href="javascript:void(0)" title="click for delete" onclick="$('#QtyDeleteForm{{$qtBreak->id}}').submit()" class="btn btn-danger btn-flat" style="margin-top: 0;">x</a>
                                        </span>
                                    </div>
                                @endforeach
                                
                                
                                @if($qtyTotCount < 8)
                                @php
                                    $totbreakcount = ($qtyTotCount + 1);
                                @endphp

                                <div class="col-xs-3" style="margin-top: 25px;">
                                    <label>QTY Break</label>
                                    <input type="number" class="form-control" placeholder="0" id="quab_quantity_break_level" name="quab_quantity_break_level[]" value="{{$totbreakcount}}">
                                </div>
                                <div class="col-xs-3" style="margin-top: 25px;">
                                    <label>Quantity</label>
                                    <input type="number" class="form-control" placeholder="0" min="0" name="quab_quantity[]">
                                </div>
                                <div class="col-xs-4" style="margin-top: 25px;">
                                    <label>Price</label>
                                    <input type="number" class="form-control" placeholder="0.00" min="0" step="0.01" name="quab_price[]">
                                </div>
                                <div class="col-xs-2" style="margin-top: 25px;">
                                    <label></label>
                                    <span class="input-group-btn">
                                      <a href="javascript:void(0);" class="btn btn-info btn-flat add_button_qty" style="margin-top: 5px;">+</a>
                                    </span>
                                </div>
                                @endif

                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Update</button>
                        </div>
                    </form>
                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('ProLineCount.destroy',$proLI->id) }}" method="POST" id="ProlDeleteForm{{$proLI->id}}">
                        @method('DELETE')
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    </form>

                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('QtyBreakCount.destroy',$qtBreak->id) }}" method="POST" id="QtyDeleteForm{{$qtBreak->id}}">
                        @method('DELETE')
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

@endsection
