<?php
/**
 * Created by PhpStorm.
 * User: JERAD
 * Date: 4/7/2020
 * Time: 11:21 PM
 */
?>

@extends('layouts.mainBackend')

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            User
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Users</a></li>
            <li><a href="{{ route('UserCount.index') }}">Users List</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create User</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" method="POST" action="{{route('UserCount.store')}}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            @if ($errors->has('email'))
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red;">{{ $errors->first('email') }}</strong>
                                    </span></br>
                            @endif

                            @if ($errors->has('password'))
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red;">{{ $errors->first('password') }}</strong>
                                    </span></br>
                            @endif

                            <div class="form-group">
                                <label for="exampleInput">User First Name</label>
                                <input type="text" class="form-control" id="user_name" name="user_name" placeholder="User Name" required>
                            </div>

                            <div class="form-group">
                                <label for="exampleInput">User Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="User Email" required>
                            </div>

                            <!-- phone mask -->
                            <div class="form-group">
                                <label>User Phone Number</label>
                                <input type="text" class="form-control" name="user_phone">
                                <!-- /.input group -->
                            </div>
                            <!-- /.form group -->

                            <div class="form-group">
                                <label>User Address</label>
                                <textarea class="form-control" rows="5" placeholder="Enter ..." spellcheck="true" name="user_address"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInput">User Password</label>
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Password" required>
                            </div>

                            <div class="form-group">
                                <label for="exampleInput">Confirm Password</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Add Record</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->

            </div>


        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->

@endsection

