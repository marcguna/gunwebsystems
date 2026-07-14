<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{$Site_Settings->site_name}}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="icon" href="{{asset('frontend_assets/images/logo.png')}}" sizes="50x50" type="image/png">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css')}}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/font-awesome/css/font-awesome.min.css')}}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/Ionicons/css/ionicons.min.css')}}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css')}}">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="{{asset('assets/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('assets/dist/css/AdminLTE.min.css')}}">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{asset('assets/dist/css/skins/_all-skins.min.css')}}">
    <!-- Morris chart -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/morris.js/morris.css')}}">
    <!-- jvectormap -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/jvectormap/jquery-jvectormap.css')}}">
    <!-- Date Picker -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css')}}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{asset('assets/bower_components/select2/dist/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet" href="{{asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/dist/css/AdminLTE.min.css')}}">

    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{asset('assets/dist/css/skins/_all-skins.min.css')}}">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script src="https://cdn.tiny.cloud/1/bjqsv4b8ernezngrhdeem1vh18fdpfcczmz7zd383vgbxhry/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#myTextarea',
            height:400,
            convert_urls: false,
            statusbar: false,

            plugins: 'image code print preview  searchreplace autolink directionality  visualblocks visualchars fullscreen image link table charmap hr pagebreak nonbreaking  toc insertdatetime advlist lists textcolor wordcount imagetools contextmenu colorpicker textpattern media ',



            toolbar: 'formatselect | bold italic strikethrough forecolor backcolor | link | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent  | removeformat |undo redo | image code| link fontsizeselect  | ',

            image_title: true,
            automatic_uploads: true,

            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', '{{route('WebpageCont/ImageUpload')}}');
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

    <!-- Start Script For Location fetch -->
    <script type="text/javascript">
        $(document).ready(function(){
            // Department Change
            $('#suct_top_cat_id').change(function(){
                // Department id
                var id = $(this).val();
                // Empty the dropdown
                $('#suct_sub_cat_one_id').find('option').not(':first').remove();
                // AJAX request
                $.ajax({
                    url: "{{ route('SubCategoryTwoCont/show') }}?topCate=" + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response){
                        //alert(response);
                        $('#suct_sub_cat_one_id').html(response.html);
                    }
                });
            });
        });
    </script>

    @yield('script')

    <!-- End Script For Location fetch -->

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <header class="main-header">
        <!-- Logo -->
        <a href="https://newmpsrapid.mypromosearch.au/clientdemosite" class="logo" target="_blank">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini"><b>G</b>WS</span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg">{{$Site_Settings->site_name}}</span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top">
            <!-- Sidebar toggle button-->
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                <span class="sr-only">Toggle navigation</span>
            </a>

            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="{{asset('assets/dist/img/user2-160x160.jpg')}}" class="user-image" alt="User Image">
                            <span class="hidden-xs">{{ Auth::user()->user_name }}</span>
                        </a>
                        <ul class="dropdown-menu">
                            <!-- User image -->
                            <li class="user-header">
                                <img src="{{asset('assets/dist/img/user2-160x160.jpg')}}" class="img-circle" alt="User Image">

                                <p>
                                    {{ Auth::user()->user_name }}
                                    <small>{{ Auth::user()->email }}</small>
                                </p>
                            </li>

                            <!-- Menu Footer-->
                            <li class="user-footer">
{{--                                <div class="pull-left">--}}
{{--                                    <a href="#" class="btn btn-default btn-flat">Profile</a>--}}
{{--                                </div>--}}
                                <div class="pull-right">
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-default btn-flat">Sign out</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <!-- Control Sidebar Toggle Button -->

                </ul>
            </div>
        </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
            <!-- Sidebar user panel -->
            <div class="user-panel">
                <div class="pull-left image">
                    <img src="{{asset('assets/dist/img/user2-160x160.jpg')}}" class="img-circle" alt="User Image">
                </div>
                <div class="pull-left info">
                    <p>{{ Auth::user()->user_name }}</p>
                    <a href="#"> {{ Auth::user()->email }}</a>
                </div>
            </div>
            <!-- search form -->
            <form action="#" method="get" class="sidebar-form">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search...">
                    <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
                </div>
            </form>
            <!-- /.search form -->
            <!-- sidebar menu: : style can be found in sidebar.less -->
            <ul class="sidebar-menu" data-widget="tree">
                <li class="header">MAIN NAVIGATION</li>
                <li class="">
                  <a href="{{ route('admin') }}">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                  </a>
                </li>
                
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i> <span>Content Manager</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        
                         <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Banner Manager</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('BannerCont.index')}}"><i class="fa fa-circle-o"></i>Banner List</a></li>
                                <li class="active"><a href="{{route('BannerCont.create')}}"><i class="fa fa-circle-o"></i>Banner Creation</a></li>
                            </ul>
                        </li>
                        
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Blog Manager</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('BlogCount.index')}}"><i class="fa fa-circle-o"></i>Blog List</a></li>
                                <li class="active"><a href="{{route('BlogCount.create')}}"><i class="fa fa-circle-o"></i>Blog Creation</a></li>
                            </ul>
                        </li>

                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Content Manager</span>
                                <span class="pull-right-container">
                                  <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('AnnouncementCount.index')}}"><i class="fa fa-bullhorn"></i>Announcement Bar</a></li>
                                <li class="active"><a href="{{route('CodeSnippetsCount.index')}}"><i class="fa fa-pencil"></i>Code Snippets</a></li>
                                <li class="active"><a href="{{route('ContentCont.index')}}"><i class="fa fa-circle-o"></i>Content List</a></li>
                                <li class="active"><a href="{{route('ContentCont.create')}}"><i class="fa fa-circle-o"></i>Content Creation</a></li>
                            </ul>
                        </li>
                        
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Virtual Pages</span>
                                <span class="pull-right-container">
                                  <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('WebpageCont.index')}}"><i class="fa fa-circle-o"></i>Virtual page List</a></li>
                                <li class="active"><a href="{{route('WebpageCont.create')}}"><i class="fa fa-circle-o"></i>Virtual page Creation</a></li>
        
                            </ul>
                        </li>
                        
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>Client Manager</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('ClientCont.index')}}"><i class="fa fa-circle-o"></i>Client List</a></li>
                        <li class="active"><a href="{{route('ClientCont.create')}}"><i class="fa fa-circle-o"></i>Client Creation</a></li>
                        <li class="active"><a href="{{route('ClientLevelCont.index')}}"><i class="fa fa-circle-o"></i>Client Level List</a></li>
                        <li class="active"><a href="{{route('ClientLevelCont.create')}}"><i class="fa fa-circle-o"></i>Client Level Creation</a></li>

                        <li class="active"><a href="{{route('ClientProductPermissionCont.index')}}"><i class="fa fa-circle-o"></i>Client Product Permission List</a></li>
                        <li class="active"><a href="{{route('ClientProductPermissionCont.create')}}"><i class="fa fa-circle-o"></i>Client Product Permission Creation</a></li>
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>User Manager</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('UserCount.index')}}"><i class="fa fa-circle-o"></i>User List</a></li>
                        <li class="active"><a href="{{route('UserCount.create')}}"><i class="fa fa-circle-o"></i>User Creation</a></li>
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>Category Manager</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('TopLevelCategoryCont.create')}}"><i class="fa fa-circle-o"></i>Top Level Category Creation</a></li>
                        <li class="active"><a href="{{route('TopLevelCategoryCont.index')}}"><i class="fa fa-circle-o"></i>Top Level Category List</a></li>
                        <li class="active"><a href="{{route('view_position')}}"><i class="fa fa-circle-o"></i>Top Level Category Position</a></li>
                        
                        <li class="active"><a href="{{route('SubCategoryOneCont.index')}}"><i class="fa fa-circle-o"></i>Sub Category One List</a></li>
                        <li class="active"><a href="{{route('SubCategoryOneCont.create')}}"><i class="fa fa-circle-o"></i>Sub Category One Creation</a></li>
                        <li class="active"><a href="{{route('SubCategoryTwoCont.index')}}"><i class="fa fa-circle-o"></i>Sub Category Two List</a></li>
                        <li class="active"><a href="{{route('SubCategoryTwoCont.create')}}"><i class="fa fa-circle-o"></i>Sub Category Two Creation</a></li>
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>Supplier Manager</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('SupplierCont.index')}}"><i class="fa fa-circle-o"></i>Supplier List</a></li>
                        <li class="active"><a href="{{route('SupplierCont.create')}}"><i class="fa fa-circle-o"></i>Supplier Creation</a></li>
                        <!--<li class="active"><a href=""><i class="fa fa-circle-o"></i>Supplier Stock Count</a></li>-->
                        <li class="active"><a href="{{route('SupplierDeleteCount.create')}}"><i class="fa fa-circle-o"></i>Delete Range By Supplier</a></li>
                    </ul>
                </li>

               <li class="treeview">
                   <a href="#">
                       <i class="fa fa-dashboard"></i>
                        <span>Decoration</span>
                       <span class="pull-right-container">
                           <i class="fa fa-angle-left pull-right"></i>
                       </span>
                   </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('DecorationCont.index')}}"><i class="fa fa-circle-o"></i>Decoration List</a></li>
                       <li class="active"><a href="{{route('DecorationCont.create')}}"><i class="fa fa-circle-o"></i>Decoration Creation</a></li>.
                       <li class="active"><a href="{{route('SubDecorationCont.index')}}"><i class="fa fa-circle-o"></i>Sub Decoration List</a></li>
                       <li class="active"><a href="{{route('SubDecorationCont.create')}}"><i class="fa fa-circle-o"></i>Sub Decoration Creation</a></li>
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>Products</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('ProductCount.index')}}"><i class="fa fa-circle-o"></i>Product List</a></li>
                        <li class="active"><a href="{{route('ProductCount.create')}}"><i class="fa fa-circle-o"></i>Product Creation</a></li>
                        <li class="active"><a href="{{route('ProBulkUploadCount.create')}}"><i class="fa fa-circle-o"></i>Product Bulk Upload</a></li>
                        <li class="active"><a href="{{route('SupportCount.index')}}"><i class="fa fa-circle-o"></i>Update Minimum Price</a></li>

                        <li class="active"><a href="{{route('CategoryProductCount.index')}}"><i class="fa fa-circle-o"></i>Product Category List</a></li>
                        <li class="active"><a href="{{route('CategoryProductCount.create')}}"><i class="fa fa-circle-o"></i>Product Category Creation</a></li>
                        
                        <li class="active"><a href="{{route('productReferenceCode')}}"><i class="fa fa-circle-o"></i>Product Reference Code</a></li>
                    </ul>
                </li>

                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>Enquiry Quote</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('EnquiryBasketCount.index')}}"><i class="fa fa-circle-o"></i>Enquiry Quote</a></li>
                    </ul>
                </li>
                
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i>
                        <span>Orders</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="active"><a href="{{route('OrderDetailsCount.index')}}"><i class="fa fa-circle-o"></i>Orders</a></li>
                    </ul>
                </li>
                
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-dashboard"></i> <span>System Master</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-cogs"></i>
                                <span>Site Configuration</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('SiteSettingsCount.show','1')}}"><i class="fa fa-circle-o"></i>Site Settings</a></li>
                            </ul>
                        </li>
                        
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Support Functions</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('PrintedTypeCount.index')}}"><i class="fa fa-circle-o"></i>Printed Type List</a></li>
                                <li class="active"><a href="{{route('longDescipCount.index')}}"><i class="fa fa-circle-o"></i>Long Description Keywords</a></li>
                                <li class="active"><a href="{{route('CategoryCleanupView')}}"><i class="fa fa-circle-o"></i>Category Cleanup</a></li>
                                <li class="active"><a href="{{route('PriceRangeSlider')}}"><i class="fa fa-circle-o"></i>Price Range Slider</a></li>
                            </ul>
                        </li>

                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>System Master</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('SysteMasterCount.index')}}"><i class="fa fa-circle-o"></i>System Master</a></li>
                            </ul>
                        </li>

                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>SEO Functions</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('SEOFunction')}}"><i class="fa fa-circle-o"></i>SEO Functions</a></li>
                            </ul>
                        </li>

                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>API Product Request</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('api_request')}}"><i class="fa fa-circle-o"></i>Requester</a></li>
                                <li class="active"><a href="{{route('API_update_log_list')}}"><i class="fa fa-circle-o"></i>Cron Error Log</a></li>
                                <li class="active"><a href="{{route('API_access_log_list')}}"><i class="fa fa-circle-o"></i>API Access Log</a></li>
                            </ul>
                        </li>

                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Developer Notes</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{route('DeveloperNoteCount.index')}}"><i class="fa fa-circle-o"></i>Developer Notes</a></li>
                            </ul>
                        </li>
                
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-dashboard"></i>
                                <span>Cache Clear</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active"><a href="{{url('clear-cache')}}"><i class="fa fa-circle-o"></i>Cache Clear</a></li>
                                <!--<li class="active"><a href="{{url('optimize')}}"><i class="fa fa-circle-o"></i>Optimize Site</a></li>-->
                                <!--<li class="active"><a href="{{url('route-cache')}}"><i class="fa fa-circle-o"></i>Route Cache Clear</a></li>-->
                                <!--<li class="active"><a href="{{url('route-clear')}}"><i class="fa fa-circle-o"></i>Route Clear</a></li>-->
                                <!--<li class="active"><a href="{{url('view-clear')}}"><i class="fa fa-circle-o"></i>View Clear</a></li>-->
                                <!--<li class="active"><a href="{{url('config-cache')}}"><i class="fa fa-circle-o"></i>Config Cache Clear</a></li>-->
                            </ul>
                        </li> 
                    </ul>
                </li>

            </ul>
        </section>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
    @yield('content')
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
        <div class="pull-right hidden-xs">
            <!--<b>Developed By</b> <a href="https://textustech.com/">Textus Technology</a>-->
        </div>
        <strong>Copyright &copy; {{date('Y')}} <a href="https://gunwebsystems.com.au">Gun Web Systems</a>.</strong> All rights
        reserved.
    </footer>


    <!-- /.control-sidebar -->
    <!-- Add the sidebar's background. This div must be placed
         immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="{{asset('assets/bower_components/jquery/dist/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('assets/bower_components/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="{{asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>

<!-- DataTables -->
<script src="{{asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js')}}"></script>

<!-- Bootstrap4 Duallistbox -->
<script src="{{asset('assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>

<!-- Select2 -->
<script src="{{asset('assets/bower_components/select2/dist/js/select2.full.min.js')}}"></script>

<!-- Morris.js charts -->
<script src="{{asset('assets/bower_components/raphael/raphael.min.js')}}"></script>
<script src="{{asset('assets/bower_components/morris.js/morris.min.js')}}"></script>
<!-- Sparkline -->
<script src="{{asset('assets/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js')}}"></script>
<!-- jvectormap -->
<script src="{{asset('assets/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js')}}"></script>
<script src="{{asset('assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js')}}"></script>
<!-- jQuery Knob Chart -->
<script src="{{asset('assets/bower_components/jquery-knob/dist/jquery.knob.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{asset('assets/bower_components/moment/min/moment.min.js')}}"></script>
<script src="{{asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
<!-- datepicker -->
<script src="{{asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="{{asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js')}}"></script>
<!-- Slimscroll -->
<script src="{{asset('assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script>
<!-- FastClick -->
<script src="{{asset('assets/bower_components/fastclick/lib/fastclick.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('assets/dist/js/adminlte.min.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{asset('assets/dist/js/pages/dashboard.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{asset('assets/dist/js/demo.js')}}"></script>
<script>
    $(function () {

        $('#example1').DataTable()
        $('#example2').DataTable({
            'paging'      : true,
            'lengthChange': false,
            'searching'   : false,
            'ordering'    : true,
            'info'        : true,
            'autoWidth'   : false
        })
    });
</script>

<script>
    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2()

        //Datemask dd/mm/yyyy
        $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
        //Datemask2 mm/dd/yyyy
        $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
        //Money Euro
        $('[data-mask]').inputmask()

        //Date range picker
        $('#reservation').daterangepicker()
        //Date range picker with time picker
        $('#reservationtime').daterangepicker({
            timePicker: true,
            timePickerIncrement: 30,
            locale: { format: 'MM/DD/YYYY hh:mm A'}
        })
        //Date range as a button
        $('#daterange-btn').daterangepicker(
            {
                ranges   : {
                    'Today'       : [moment(), moment()],
                    'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month'  : [moment().startOf('month'), moment().endOf('month')],
                    'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                startDate: moment().subtract(29, 'days'),
                endDate  : moment()
            },
            function (start, end) {
                $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
            }
        )

        //Date picker
        $('#datepicker').datepicker({
            autoclose: true
        })

        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
            checkboxClass: 'icheckbox_minimal-blue',
            radioClass   : 'iradio_minimal-blue'
        })
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
            checkboxClass: 'icheckbox_minimal-red',
            radioClass   : 'iradio_minimal-red'
        })
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass   : 'iradio_flat-green'
        })

        //Colorpicker
        $('.my-colorpicker1').colorpicker()
        //color picker with addon
        $('.my-colorpicker2').colorpicker()

        //Timepicker
        $('.timepicker').timepicker({
            showInputs: false
        })
    })
</script>

@yield('sysFooterScript')

</body>
</html>
