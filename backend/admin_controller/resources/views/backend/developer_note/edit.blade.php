@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Developer Note
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Developer Note</a></li>
            <li class="active">Developer Note Edit</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Developer Note Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('DeveloperNoteCount.update',$developNote->id)}}" method="post">
                        @method('PUT')
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Ticket No</label>
                                <input type="text" class="form-control" id="ticketNo" name="ticketNo" placeholder="Enter Ticket No" value="{{$developNote->ticketNo}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Ticket Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Ticket Title" value="{{$developNote->title}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Task No</label>
                                <input type="text" class="form-control" id="task_no" name="task_no" placeholder="Enter Task No" value="{{$developNote->task_no}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Developer</label>
                                <select class="form-control" id="Developer" name="Developer">
                                    @foreach($developer as $developer)
                                        <option value="{{$developer->id}}" @if($developer->id==$developNote->Developer) selected @endif>{{$developer->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Description</label>
                                <textarea class="form-control" id="description" name="description" placeholder="Enter Description" rows="5">{{$developNote->description}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Created By</label>
                                <select class="form-control" id="created_by" name="created_by">
                                    @foreach($creator as $creator)
                                        <option value="{{$creator->id}}" @if($creator->id==$developNote->created_by) selected @endif>{{$creator->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Updated By</label>
                                <select class="form-control" id="updated_by" name="updated_by">
                                    @foreach($developerList as $developerList)
                                        <option value="{{$developerList->id}}" @if($developerList->id==$developNote->updated_by) selected @endif>{{$developerList->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Tested By</label>
                                <select class="form-control" id="tester" name="tester">
                                    @foreach($Testing as $Testing)
                                        <option value="{{$Testing->id}}" @if($Testing->id==$developNote->tester) selected @endif>{{$Testing->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Test Review</label>
                                <textarea class="form-control" id="test_review" name="test_review" placeholder="Enter Test Review" rows="5">{{$developNote->test_review}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Status</label>
                                <select class="form-control" id="status" name="status">
                                    @foreach($status as $status)
                                        <option value="{{$status->id}}">{{$status->status}}</option>
                                    @endforeach
                                </select>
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
@endsection
