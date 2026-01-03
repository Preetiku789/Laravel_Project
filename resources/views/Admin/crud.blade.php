@extends('Admin.Layouts.Main',['admin'=>$admin])

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="header-icon">
            <i class="fa fa-users"></i>
        </div>
        <div class="header-title">
            <h1>Form</h1>
            <small>Add  field</small>
        </div>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag">
                    <div class="panel-heading">
                        <div class="btn-group" id="buttonlist"> 
                            <a class="btn btn-add " href="/adminview">
                                <i class="fa fa-list"></i>  Data
                            </a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <form action="{{url('/')}}/crudregister " id="loginForm" novalidate method='post'  class="col-sm-6">
                            @csrf
                            <div class="row">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" class="form-control" placeholder="Enter First Name" name="name" value="{{ old('name') }}">
                                    <span class="help-block small">
                                        @error('name')
                                        {{$message}}
                                        @enderror
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" placeholder="Enter Email" name="email" value="{{ old('email') }}" >
                                    <span class="help-block small">
                                        @error('email')
                                        {{$message}}
                                        @enderror
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label>Mobile</label>
                                    <input type="number" class="form-control" placeholder="Enter Mobile" name="mobile" value="{{ old('mobile') }}" >
                                    <span class="help-block small">
                                        @error('mobile')
                                        {{$message}}
                                        @enderror
                                    </span>
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" class="form-control" placeholder="Address" name="address" value="{{ old('mobile') }}" >
                                       
                                        <span class="help-block small">
                                            @error('type')
                                            {{$message}}
                                            @enderror
                                        </span>
                                    </div>
                                  
                                </div>
                            </div>
                            <div class="reset-button">
                                <button class="btn btn-warning">Register</button>
                                <a href="/crudregister"></a>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>



    


       
@endsection      