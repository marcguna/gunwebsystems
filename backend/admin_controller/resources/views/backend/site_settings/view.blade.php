@extends('layouts.mainBackend')

@section('content')

    <style>
        div.mm-dropdown {
          border: 1px solid #ddd;
          width: 100%;
          border-radius: 3px;
        }
        
        div.mm-dropdown ul {
          list-style: none;
          padding: 0;
          margin: 0;
          border: 0;
        }
        
        div.mm-dropdown ul li,
        div.mm-dropdown div.textfirst {
          padding: 0;
          color: #333;
          border-bottom: 1px solid #ddd;
          padding: 5px 15px;
        }
        
        div.mm-dropdown div.textfirst img.down {
          float: right;
          margin-top: 5px
        }
        
        div.mm-dropdown ul li:last-child {
          border-bottom: 0;
        }
        
        div.mm-dropdown ul li {
          display: none;
          padding-left: 25px;
        }
        
        div.mm-dropdown ul li.main {
          display: block;
        }
        
        div.mm-dropdown ul li img {
          width: 75px;
          height: 40px;
        }
        
        /* 2nd drop down */
        
        div.mm-dropdown1 {
          border: 1px solid #ddd;
          width: 100%;
          border-radius: 3px;
        }
        
        div.mm-dropdown1 ul {
          list-style: none;
          padding: 0;
          margin: 0;
          border: 0;
        }
        
        div.mm-dropdown1 ul li,
        div.mm-dropdown1 div.textfirst1 {
          padding: 0;
          color: #333;
          border-bottom: 1px solid #ddd;
          padding: 5px 15px;
        }
        
        div.mm-dropdown1 div.textfirst1 img.down {
          float: right;
          margin-top: 5px
        }
        
        div.mm-dropdown1 ul li:last-child {
          border-bottom: 0;
        }
        
        div.mm-dropdown1 ul li {
          display: none;
          padding-left: 25px;
        }
        
        div.mm-dropdown1 ul li.main {
          display: block;
        }
        
        div.mm-dropdown1 ul li img {
          width: 75px;
          height: 40px;
        }
    </style>
    
    <script>
        tinymce.init({
            selector: '#myTextarea05',
            plugins: ['advlist','autolink','lists','link','code','charmap','preview','anchor','searchreplace','visualblocks','fullscreen','insertdatetime','media','table','help','wordcount'],
            toolbar: 'undo redo | formatpainter casechange blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist checklist outdent indent | removeformat | a11ycheck code table help',
            min_height: 500,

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

    <section class="content-header">
        <h1>
            Site Settings
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Site Configuration</a></li>
            <li class="active">Site Settings</li>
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
                    <form role="form" action="{{route('SiteSettingsCount.update','1')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="col-md-6">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Site Settings</h3>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Site Title</label>
                                    <input type="text" class="form-control" id="site_name " name="site_name" value="{{$SiteSettings->site_name}}" placeholder="Enter Site Title" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Site ABN Number</label>
                                    <input type="text" class="form-control" id="site_abn " name="site_abn" value="{{$SiteSettings->site_abn}}" placeholder="Enter Site Title">
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Site Email</label>
                                    <input type="text" class="form-control" id="site_email" name="site_email" value="{{$SiteSettings->site_email}}" placeholder="Enter Site Email">
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Site Phone</label>
                                    <input type="text" class="form-control" id="site_tel_number" name="site_tel_number" value="{{$SiteSettings->site_tel_number}}" placeholder="Enter Site Phone">
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Site Address</label>
                                    <textarea class="form-control" row="5" id="myTextarea05" name="site_address" placeholder="Enter Site Address">{{$SiteSettings->site_address}}</textarea>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Site Logo</label>
                                        <input type="file" class="form-control" name="site_logo" accept="image/x-png,image/jpeg">
                                        <input type="hidden" name="image01" value="{{$SiteSettings->site_logo}}">
                                        @if($SiteSettings->site_logo!="")
                                            <img src="{{asset("public/".$SiteSettings->site_logo)}}" width="100" height="50">
                                        @else
                                            <img src="{{asset("frontend_assets/images/No-image-available.png")}}" width="100" height="50">
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Site Favicon</label>
                                        <input type="file" class="form-control" name="site_fav_logo" accept="image/x-png,image/jpeg">
                                        <input type="hidden" name="image02" value="{{$SiteSettings->site_fav_logo}}">
                                        @if($SiteSettings->site_fav_logo!="")
                                            <img src="{{asset("public/".$SiteSettings->site_fav_logo)}}" width="100" height="50">
                                        @else
                                            <img src="{{asset("frontend_assets/images/No-image-available.png")}}" width="100" height="50">
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Site Logo</label>
                                        <!-- Dev. by munkgorn -->
                                        <!-- Use This! #just fix width+height IMG  -->
                                        <div class="mm-dropdown">
                                          <div class="textfirst">Select<img src="https://cdn4.iconfinder.com/data/icons/ionicons/512/icon-arrow-down-b-128.png" width="10" height="10" class="down" /></div>
                                          <ul>
                                                @foreach($images as $image)
                                                    <li class="input-option" data-value="1">
                                                      <img src="{{asset('public/site_img/'.$image)}}" alt="" width="100" height="50" />
                                                    </li>
                                                @endforeach
                                          </ul>
                                          <input type="hidden" class="option" name="namesubmit" value="" />
                                          <input type="hidden" id="siteLogo" name="siteLogo">
                                        </div>
                                        
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Site Favicon Logo</label>
                                        <!-- Dev. by munkgorn -->
                                        <!-- Use This! #just fix width+height IMG  -->
                                        <div class="mm-dropdown1">
                                          <div class="textfirst1">Select<img src="https://cdn4.iconfinder.com/data/icons/ionicons/512/icon-arrow-down-b-128.png" width="10" height="10" class="down" /></div>
                                          <ul>
                                            @foreach($favImage as $imageFav)
                                                <li class="input-option1" data-value="2">
                                                  <img src="{{asset('public/site_fav_img/'.$imageFav)}}" alt="" width="100" height="50" />
                                                </li>
                                            @endforeach
                                          </ul>
                                          <input type="hidden" class="option1" name="namesubmit" value="" />
                                          <input type="hidden" id="sitefavLogo" name="sitefavLogo">
                                        </div>
                                        
                                    </div>
                                </div>

                            </div>
                            
                            <div class="col-md-6">
                            
                                <div class="col-md-12 field_wrapper">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Site Font Settings</h3>
                                    </div>
    
                                    <div class="col-xs-6">
                                        <label>Site Font Family</label>
                                        <input type="text" class="form-control" placeholder="Verdana, Geneva, sans-serif" name="site_font_family" value="{{$SiteSettings->site_font_family}}">
                                    </div>
                                    
                                    <div class="col-xs-6">
                                        <label>Site Font Size</label>
                                        <input type="text" class="form-control" placeholder="12px" name="site_font_size" value="{{$SiteSettings->site_font_size}}">
                                    </div>
                                    
                                    <div class="col-xs-6">
                                        <label>Site Font Weight</label>
                                        <input type="text" class="form-control" placeholder="bold" name="site_font_weight" value="{{$SiteSettings->site_font_weight}}">
                                    </div>
                                    
                                    <div class="col-xs-6">
                                        <label>Site Font Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_font_color" value="{{$SiteSettings->site_font_color}}"></br></br>
                                    </div>
                                </div>
    
                                <div class="col-md-12 field_wrapper">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Site Color Settings</h3>
                                    </div>
    
                                    <div class="col-xs-6">
                                        <label>Site Main Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_common_color" value="{{$SiteSettings->site_common_color}}">
                                    </div>
                                    <div class="col-xs-6">
                                        <label>Top & Bottom Header & Footer Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_hf_color" value="{{$SiteSettings->site_hf_color}}">
                                    </div>
                                    <div class="col-xs-6">
                                        <label>Site Button Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_btn_color" value="{{$SiteSettings->site_btn_color}}"></br></br>
                                    </div>
                                </div>
                                
                                <div class="col-md-12 field_wrapper">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Site API Section Settings</h3>
                                    </div>
    
                                    <div class="col-xs-6">
                                        <label>API Btn Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_api_color" value="{{$SiteSettings->site_api_color}}">
                                    </div>
                                    <div class="col-xs-6">
                                        <label>Table Header Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_th_color" value="{{$SiteSettings->site_th_color}}">
                                    </div>
                                    <div class="col-xs-6">
                                        <label>Table Body Color</label>
                                        <input type="color" class="form-control" placeholder="#5da213" name="site_tb_color" value="{{$SiteSettings->site_tb_color}}"></br></br>
                                    </div>
                                </div>
                                
                                <div class="col-md-12 field_wrapper">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Site Social Media Links</h3>
                                    </div>
    
                                    <div class="col-xs-4">
                                        <label>YouTube</label>
                                        <input type="text" class="form-control" placeholder="YouTube" name="site_youtube" value="{{$SiteSettings->site_youtube}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label>Facebook</label>
                                        <input type="text" class="form-control" placeholder="Facebook" name="site_facebook" value="{{$SiteSettings->site_facebook}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label>LinkedIn</label>
                                        <input type="text" class="form-control" placeholder="LinkedIn" name="site_linkedIn" value="{{$SiteSettings->site_linkedIn}}">
                                    </div>
                                    
                                    <div class="col-xs-4">
                                        <label>Twitter</label>
                                        <input type="text" class="form-control" placeholder="Twitter" name="site_twitter" value="{{$SiteSettings->site_twitter}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label>Instagram</label>
                                        <input type="text" class="form-control" placeholder="Instagram" name="site_instagram" value="{{$SiteSettings->site_instagram}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label>Discord</label>
                                        <input type="text" class="form-control" placeholder="Discord" name="site_discord" value="{{$SiteSettings->site_discord}}">
                                    </div>
                                    
                                    <div class="col-xs-4">
                                        <label>Snapchat</label>
                                        <input type="text" class="form-control" placeholder="Snapchat" name="site_snapchat" value="{{$SiteSettings->site_snapchat}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label>TikTok</label>
                                        <input type="text" class="form-control" placeholder="TikTok" name="site_tikTok" value="{{$SiteSettings->site_tikTok}}">
                                    </div>
                                    <div class="col-xs-4">
                                        <label>Pinterest</label>
                                        <input type="text" class="form-control" placeholder="Pinterest" name="site_pinterest" value="{{$SiteSettings->site_pinterest}}">
                                    </div>
                                </div>
                                
                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Submit</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
    
        <!-- scripts -->
        <script type="text/javascript">
            $(function() {
  // Set
              var main = $('div.mm-dropdown .textfirst')
              var li = $('div.mm-dropdown > ul > li.input-option')
              var inputoption = $("div.mm-dropdown .option")
              var default_text = 'Select<img src="https://cdn4.iconfinder.com/data/icons/ionicons/512/icon-arrow-down-b-128.png" width="10" height="10" class="down" />';
            
              // Animation
              main.click(function() {
                main.html(default_text);
                li.toggle('fast');
              });
            
              // Insert Data
              li.click(function() {
                // hide
                li.toggle('fast');
                var livalue = $(this).data('value');
                var lihtml = $(this).html();
                main.html(lihtml);
                
                let text = $(".textfirst img").attr("src");
                const myArray = text.split("/");
                $('#siteLogo').val(myArray[4]+"/"+myArray[5]);
                inputoption.val(livalue);
              });
              
              // 2nd Drop down section
              
              var main1 = $('div.mm-dropdown1 .textfirst1')
              var li1 = $('div.mm-dropdown1 > ul > li.input-option1')
              var inputoption1 = $("div.mm-dropdown1 .option1")
              var default_text = 'Select<img src="https://cdn4.iconfinder.com/data/icons/ionicons/512/icon-arrow-down-b-128.png" width="10" height="10" class="down" />';
            
              // Animation
              main1.click(function() {
                main1.html(default_text);
                li1.toggle('fast');
              });
            
              // Insert Data
              li1.click(function() {
                // hide
                li1.toggle('fast');
                var livalue1 = $(this).data('value');
                var lihtml1 = $(this).html();
                main1.html(lihtml1);
                let text1 = $(".textfirst1 img").attr("src");
                const myArray1 = text1.split("/");
                $('#sitefavLogo').val(myArray1[4]+"/"+myArray1[5]);
                inputoption1.val(livalue1);
              });
            });
        </script>

@endsection