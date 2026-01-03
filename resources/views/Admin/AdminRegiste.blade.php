@extends('Admin.Layouts.Main',['admin'=>$admin])

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="header-icon">
            <i class="fa fa-users"></i>
        </div>
        <div class="header-title">
            <h1>Add Admin</h1>
            <small>Add admin field</small>
        </div>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag">
                    <div class="panel-heading">
                        <div class="btn-group" id="buttonlist"> 
                            <a class="btn btn-add " href="/adminview">
                                <i class="fa fa-list"></i>  Admin List
                            </a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <form action="{{url('/')}}/AdminRegisters" id="loginForm" novalidate method='post'  class="col-sm-6">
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
                                        <label>Type</label>
                                        <select  value="" id="email" class="form-control" name="type" value="{{ old('type') }}">
                                            <option value="Admin">Admin</option>
                                            <!-- <option value="Super Admin">Super Admin</option> -->
                                        </select>
                                        <span class="help-block small">
                                            @error('type')
                                            {{$message}}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group ">
                                        <label>Password</label>
                                        <input type="password" value="" id="password" class="form-control" name="password" >
                                        <span class="help-block small">
                                            @error('password')
                                            {{$message}}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="reset-button">
                                <button class="btn btn-warning">Register</button>
                                <a href="/loginsusers"></a>

                               

                                
                            
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>



    


       
@endsection      