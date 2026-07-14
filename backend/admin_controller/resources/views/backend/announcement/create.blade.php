<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/9/2020
 * Time: 12:21 PM
 */
?>
@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Announcement Bar
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Announcement Bar</a></li>
            <li class="active">Announcement Creation</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Announcement Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('AnnouncementCount.store')}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="announcement_flag" id="announcement_flag" value="Yes"> Show/Hide Announcement Bar
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Announcement</label>
                                <textarea class="form-control" name="announcement" maxlength="120" id="announcement" placeholder="Welcome to the Website"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Width</label>
                                <input type="text" class="form-control" id="announce_width" name="announce_width" placeholder="60%">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Background Color</label>
                                <input type="color" class="form-control" id="background_color" name="background_color" value="#ff0000">
                                <!--<input type="text" class="form-control" id="background_color" name="background_color" placeholder="Enter Background Colour">-->
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Font Family</label>
                                <input type="text" class="form-control" id="font_family" name="font_family" placeholder="Times New Roman">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Font Colour </label>
                                <input type="color" class="form-control" id="font_color" name="font_color" value="#ff0000">
                                <!--<input type="text" class="form-control" id="font_color" name="font_color" placeholder="Enter Font Colour">-->
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Font Size </label>
                                <input type="text" class="form-control" id="font_size" name="font_size" placeholder="16px">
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
        function maxLength(el) {	
        	if (!('maxLength' in el)) {
        		var max = el.attributes.maxLength.value;
        		el.onkeypress = function () {
        			if (this.value.length >= max) return false;
        		};
        	}
        }
        
        maxLength(document.getElementById("announcement"));
    </script>
    
@endsection
