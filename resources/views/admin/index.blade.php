@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif


                        <table class="table table-responsive">
                            <tr>
                                <th>Sl No.</th>
                                <th>Complaint no</th>
                                <th>Department</th>
                                <th>subject & Description</th>
                                <th>Priority </th>
                                <th>Status </th>

                                <th>Action</th>

                            </tr>
                            @foreach($complaints as $res)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$res->complaint_no}}</td>
                                    <td>{{$res->department->department_name}}</td>
                                    <td>subject :{{$res->subject}} <br>
                                        Description :{{$res->description}}
                                    </td>
                                    <td>{{$res->priority}}</td>
                                    <td>{{$res->status}}</td>
                                    <td>@if($res->status == 'Assigned')
                                        {{$res->status}}

                                    @else
                                            <a class="btn btn-sm btn-info" href="{{route('assign_officer', $res->id)}}">Assign</a>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
