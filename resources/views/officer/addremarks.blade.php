@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}
                        <a class="btn btn-sm btn-success" href="{{route('complaints.index')}}">Complaint list</a>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif



                        <form method="POST" action="{{ route('remarks_added', $complaint->id) }}" enctype="multipart/form-data">
                            @csrf


                            <div class="row mb-3">
                                <label
                                    for="email"
                                    class="col-md-4 col-form-label text-md-end"
                                >{{ __('Department') }}</label>

                                <div class="col-md-6">
                                    <select name="department_id" id="department_id" disabled>
                                        <option value="">Select</option>
                                        @foreach($department as $dept)
                                            <option value="{{$dept->id}}" {{$complaint->department_id == $dept->id ? 'selected' : ''}}>{{$dept->department_name}}</option>
                                        @endforeach
                                    </select>

                                    @error('department_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="subject" class="col-md-4 col-form-label text-md-end">{{ __('Subject') }}</label>

                                <div class="col-md-6">
                                    <input
                                        id="subject"
                                        type="text"
                                        class="form-control @error('subject') is-invalid @enderror"
                                        name="subject"
                                        value="{{$complaint->subject }}"
                                        required
                                        autocomplete="subject"
                                        autofocus
                                        readonly
                                    >

                                    @error('subject')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label
                                    for="description"
                                    class="col-md-4 col-form-label text-md-end"
                                >{{ __('Description') }}</label>

                                <div class="col-md-6">
                                    <input
                                        id="description"
                                        type="text"
                                        class="form-control @error('subject') is-invalid @enderror"
                                        name="description"
                                        value="{{ $complaint->description }}"
                                        required
                                        autocomplete="description"
                                        autofocus
                                        readonly
                                    >

                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Priority') }}</label>

                                <div class="col-md-6">
                                    <select name="priority" id="priority" disabled>

                                        <option value="Low" {{$complaint->priority == 'Low' ? 'selected' : ''}}>Low</option>
                                        <option value="Medium" {{$complaint->priority == 'Medium' ? 'selected' : ''}}>Medium
                                        </option>
                                        <option value="High" {{$complaint->priority == 'High' ? 'selected' : ''}}>High
                                        </option>

                                    </select>

                                    @error('priority')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label
                                    for="attachment"
                                    class="col-md-4 col-form-label text-md-end"
                                >{{ __('Attachment') }}</label>

                                <div class="col-md-6">
                                    @if($complaint->attachment)
                                        <a href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank">
                                            View Attachment
                                        </a>
                                    @else
                                        No attachment
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="status" class="col-md-4 col-form-label text-md-end">{{ __('Status') }}</label>

                                <div class="col-md-6">
                                    <select name="status" id="status">

                                        <option value="In Progress" {{$complaint->status == 'In Progress' ? 'selected' : ''}}>In Progress</option>
                                        <option value="Resolved" {{$complaint->status == 'Resolved' ? 'selected' : ''}}>Resolved
                                        </option>
                                        <option value="Rejected" {{$complaint->status == 'Rejected' ? 'selected' : ''}}>Rejected
                                        </option>

                                    </select>

                                    @error('status')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label
                                    for="remarks"
                                    class="col-md-4 col-form-label text-md-end"
                                >{{ __('Remarks') }}</label>

                                <div class="col-md-6">
                                    <input
                                        id="remarks"
                                        type="text"
                                        class="form-control @error('subject') is-invalid @enderror"
                                        name="remarks"
                                        value=""
                                        required
                                    >

                                    @error('description')
                                        <span class=" invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Submit') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection