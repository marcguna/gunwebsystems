@extends('layouts.mainBackend')

@section('content')

@section('script')

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        tinymce.init({
        selector: '#myTextarea05',
        plugins: ['advlist','autolink','lists','link','image','code','charmap','preview','anchor','searchreplace','visualblocks','fullscreen','insertdatetime','media','table','help','wordcount'],
        toolbar: 'undo redo | formatpainter casechange blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist checklist outdent indent | removeformat | a11ycheck code table help',
        min_height: 500,
        
        /* ðŸ”¥ FIX FOR YOUR ISSUE */
        relative_urls: false,
        remove_script_host: false,
        convert_urls: false,
    
        images_upload_handler: function (blobInfo) {
            return new Promise((resolve, reject) => {
                let xhr = new XMLHttpRequest();
                xhr.open('POST', '{{route('BlogCont/ImageUpload')}}');
    
                let token = document.getElementById("_token").value;
                xhr.setRequestHeader("X-CSRF-Token", token);
    
                xhr.onload = function () {
                    console.log("RAW RESPONSE:", xhr.responseText);
    
                    if (xhr.status !== 200) {
                        reject('HTTP Error: ' + xhr.status);
                        return;
                    }
    
                    let json;
                    try {
                        json = JSON.parse(xhr.responseText);
                    } catch (e) {
                        console.error("JSON PARSE ERROR:", e);
                        reject('Invalid JSON response');
                        return;
                    }
    
                    console.log("PARSED JSON:", json);
    
                    if (!json || typeof json.location !== 'string') {
                        reject('Invalid JSON format: ' + xhr.responseText);
                        return;
                    }
    
                    console.log("FINAL IMAGE URL:", json.location);
    
                    resolve(json.location); // âœ… VERY IMPORTANT
                };
    
                xhr.onerror = function () {
                    reject('Image upload failed due to network error.');
                };
    
                let formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
    
                xhr.send(formData);
            });
        },
    
        file_picker_callback: function(cb, value, meta) {
            let input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
    
            input.onchange = function() {
                let file = this.files[0];
                let id = 'blobid' + (new Date()).getTime();
                let blobCache = tinymce.activeEditor.editorUpload.blobCache;
                let blobInfo = blobCache.create(id, file);
                blobCache.add(blobInfo);
    
                cb(blobInfo.blobUri(), { title: file.name });
            };
    
            input.click();
        }
    });
    </script>
@endsection

<section class="content-header">
    <h1>
        Blog Manager
        <small>Creation</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Blog Manager</a></li>
        <li class="active">Blog Creation</li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-9">
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Blog Creation</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" action="{{route('BlogCount.store')}}" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="box-body">

                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog Name</label>
                            <input type="text" class="form-control" id="blog_name" name="blog_name" placeholder="Enter Blog Name">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog Heading</label>
                            <input type="text" class="form-control" id="blog_heading" name="blog_heading" placeholder="Enter Blog Heading">
                        </div>

                        <div class="form-group">
                            <label>Blog Placeholder</label>
                        
                            <select class="form-control" id="place_holder_select">
                                <option value="">-- Select Existing --</option>
                        
                                @foreach($PlaceHolder as $ph)
                                    <option value="{{ $ph->place_holder }}">
                                        {{ $ph->place_holder }}
                                    </option>
                                @endforeach
                        
                                <option value="new">+ Create New Placeholder</option>
                            </select>
                        </div>
                        
                        <div class="form-group mt-2">
                            <input 
                                type="text"
                                class="form-control"
                                id="place_holder"
                                name="place_holder"
                                placeholder="Enter placeholder"
                                readonly
                            >
                        </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog Content Area</label>
                            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                            <textarea class="form-control" id="myTextarea05" name="blog_content" placeholder="Enter Content" rows="10"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog Position</label>
                            <input type="text" class="form-control" id="blog_position" name="blog_position" placeholder="Enter Blog Position">
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog H1 Tag</label>
                            <input type="text" class="form-control" id="blog_h1_tag" name="blog_h1_tag">
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog H2 Tag</label>
                            <input type="text" class="form-control" id="blog_h2_tag" name="blog_h2_tag">
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog Meta Description</label>
                            <input type="text" class="form-control" id="blog_mete_desc" name="blog_mete_desc">
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Blog Meta Keywords</label>
                            <input type="text" class="form-control" id="blog_meta_key" name="blog_meta_key">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputFile">Blog Thumbnail</label>
                            <input type="file" id="blog_thum_image" name="blog_thum_image">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputFile">Blog Large Image</label>
                            <input type="file" id="blog_large_image" name="blog_large_image">
                        </div>

                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>

<script>
    const selectBox = document.getElementById('place_holder_select')
    const inputBox = document.getElementById('place_holder')

    selectBox.addEventListener('change', function () {

        if (this.value === 'new') {
            inputBox.value = ''
            inputBox.removeAttribute('readonly')
            inputBox.focus()
        } else {
            inputBox.value = this.value
            inputBox.setAttribute('readonly', true)
        }

    })
</script>
@endsection
