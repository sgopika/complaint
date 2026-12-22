@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}  
                        <a class="btn btn-sm btn-success" href="{{route('complaints.index')}}">Complaint list</a></div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif



                        <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
                            @csrf



                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Department') }}</label>

                                <div class="col-md-6">
                                    <select name="department_id" id="department_id">
                                        @foreach($department as $dept)
                                            <option value="{{$dept->id}}">{{$dept->department_name}}</option>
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
                                        value="{{ old('subject') }}"
                                        required
                                        autocomplete="subject"
                                        autofocus
                                    >

                                    @error('subject')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="description" class="col-md-4 col-form-label text-md-end">{{ __('Description') }}</label>

                                <div class="col-md-6">
                                    <input
                                        id="description"
                                        type="text"
                                        class="form-control @error('subject') is-invalid @enderror"
                                        name="description"
                                        value="{{ old('description') }}"
                                        required
                                        autocomplete="description"
                                        autofocus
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
                                    <select name="priority" id="priority">

                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>

                                    </select>

                                    @error('priority')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="attachment" class="col-md-4 col-form-label text-md-end">{{ __('Attachment') }}</label>

                                <div class="col-md-6">
                                    <input
                                        id="attachment"
                                        type="file"
                                        class="form-control"
                                        name="attachment"
                                        required
                                    >

                                    @error('attachment')
                                        <span class="invalid-feedback" role="alert">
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
