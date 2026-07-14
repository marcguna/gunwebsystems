<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/17/2020
 * Time: 9:53 AM
 */
?>
@extends('layouts.mainBackend')

@section('content')

@section('content')

@section('script')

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
                xhr.open('POST', '{{route('ContentCont/ImageUpload')}}');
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
@endsection

    <section class="content-header">
        <h1>
            Content Manager
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Content Manager</a></li>
            <li class="active">Edit Content Manager</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit Content</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ContentCont.update',$content->id)}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Content Page ID</label>
                                <input type="text" class="form-control" id="cont_page_id" name="cont_page_id" placeholder="Enter Page ID" value="{{$content->cont_page_id}}" readonly>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Block Name</label>
                                <input type="text" class="form-control" id="cont_block_name" name="cont_block_name" placeholder="Enter Block Name" value="{{$content->cont_block_name}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Content Area</label>
                                <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                                <textarea class="form-control" id="myTextarea05" name="cont_content_area" placeholder="Enter Content" rows="10">{{$content->cont_content_area}}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Block Possition</label>
                                <input type="text" class="form-control" id="cont_block_possition" name="cont_block_possition" placeholder="Enter Block Possition" value="{{$content->cont_block_possition}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Page Type</label>
                                <select class="form-control" id="cont_page_type" name="cont_page_type">
                                    <option @if($content->cont_page_type=="Menu Page") selected @endif>Menu Page</option>
                                    <option @if($content->cont_page_type=="Content Page") selected @endif>Content Page</option>
                                </select>
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
@endsection
