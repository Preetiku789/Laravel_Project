@extends('Admin.Layout.Head')
<div class="login-wrapper">
             <div class="back-link">
                <!-- <a href="/dashboard" class="btn btn-add">Back to Dashboard</a> -->
            </div>
            <div class="container-center">
            <div class="login-area">
                <div class="panel panel-bd panel-custom">
                    <div class="panel-heading">
                        <div class="view-header">
                            <div class="header-icon">
                                <i class="pe-7s-unlock"></i>
                            </div>
                            <div class="header-title">
                                <h3>Login</h3>
                                <small><strong>Please enter your credentials to login.</strong></small>
                            </div>
                        </div>
                    </div>
                    
                    <div >
                        @if(session()->has('check_message'))
                        <div class='alert alert-success'>
                            <button type="button" class="close" data-dismiss="alert">x</button>
                            {{session()->get('check_message')}}
                        </div>
                        @endif
                    </div>





                    <div class="panel-body">
                        <form action="{{url('/')}}/Loginsusers" id="loginform" novalidate method='post'>
                            @csrf
                            <div class="form-group">
                                <label class="control-label" for="email">email</label>
                                <input type="text" placeholder="" title="Please enter you username" required="" value="" name="email" id="username" class="form-control">
                                <!-- <span class="help-block small">Your unique username to app</span> -->
                            </div>
                            <div class="form-group">
                          
                                <label class="control-label" for="password">Password</label>
                                <input type="password" title="Please enter your password" placeholder="" id="password" required=""  value="" name="password" class="form-control">
                                
                                <!-- <span class="help-block small">Your strong password</span> -->
                            </div>
                            <div>
                                <!-- <button class="btn btn-add">Login</button> -->
                                
                                <!-- <a class="btn btn-warning" href="/auth">Register</a> -->
                                <button class="btn btn-add">Login</button>
                                <a href="/forget-password">Forget Password</a>
                              
                                <!-- <a class="btn btn-warning" href="/Loginsusers">Login</a> -->
                            </div>
                        </form>
                        </div>
                        </div>
                </div>
            </div>
</div>
    