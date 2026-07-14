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
            Client Level
            <small>Create</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">General Elements</li>
        </ol>
    </section>



    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Client Level Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ClientLevelCont.update',$client_level->id)}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Client Level ID</label>
                                <input type="text" class="form-control" id="clil_id" name="clil_id" placeholder="Enter Client ID" value="{{$client_level->clil_id}}" disabled>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Client Level</label>
                                <input type="text" class="form-control" id="clil_level" name="clil_level" placeholder="Enter Client Level" value="{{$client_level->clil_level}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Client Discount</label>
                                <input type="text" class="form-control" id="clil_discuont" name="clil_discuont" placeholder="Enter Client Discount" value="{{$client_level->clil_discuont}}">
                            </div>
                        {{--<div class="checkbox">
                            <label>
                                <input type="checkbox"> Check me out
                            </label>
                        </div>
                    </div>--}}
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
@endsection
