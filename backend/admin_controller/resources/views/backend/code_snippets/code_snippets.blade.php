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
            Code Snippets
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Code Snippets</a></li>
            <li class="active">Code Snippets</li>
        </ol>
    </section>
@if(isset($CodeSnippets->id))
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Code Snippets Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    
                    <form role="form" action="{{route('CodeSnippetsCount.update',$CodeSnippets->id)}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Code Snippets Position</label>
                                <select id="code_snippets_position" name="code_snippets_position" class="form-control" required>
                                    <option value="">Select Code Snippets Position</option>
                                    <option value="Header" @if($CodeSnippets->code_snippets_position=='Header') selected @endif>Header</option>
                                    <option value="Footer" @if($CodeSnippets->code_snippets_position=='Footer') selected @endif>Footer</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Code Snippets</label>
                                <textarea type="text" class="form-control" id="code_snippets" rows="10" name="code_snippets">{{$CodeSnippets->code_snippets}}</textarea>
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
 @endif
    
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                <tr class="header">
                    <th>Code Position</th>
                    <th>Code Snippets</th>
                    <th>Action</th>
                </tr>
                </thead>
                @foreach($CodeSnippetsView as $csv)
                    <tr>
                        <td>{{$csv->code_snippets_position}}</td>
                        <td>{{$csv->code_snippets}}</td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                <ul class="dropdown-menu" role="menu">
                                    <li>
                                        <a href="{{ route('CodeSnippetsCount.edit',$csv->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                    </li>
                                    <li class="divider"></li>
                                    <!--<li>-->
                                    <!--    <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>-->
                                    <!--    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('CodeSnippetsCount.destroy',$csv->id) }}" method="POST">-->
                                    <!--        @method('DELETE')-->
                                    <!--        <input type="hidden" name="_token" value="{{ csrf_token() }}">-->
                                    <!--    </form>-->
                                    <!--</li>-->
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
@endsection
