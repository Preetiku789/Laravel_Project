@extends('Admin.Layouts.Main',['admin'=>$admin])

@section('content')

{{-- <div class="content-wrapper">
   <div class="col-sm-12">
      <section class="content-header">
         <div class="header-icon">
            <i class="fa fa-dashboard"></i>
         </div>
         <div class="header-title">
            <h1>ADD STUDENTS</h1>
            <small>add students field</small>
         </div>
      </section> --}}
      <div class="content-wrapper">
         <section class="content-header">
             <div class="header-icon">
                 <i class="fa fa-users"></i>
             </div>
             <div class="header-title">
                 <h1>Add Student</h1>
                 <small>Add student field</small>
             </div>
         </section>
         <section class="content">
             <div class="row">
                 <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                         <div class="panel-heading">
                             <div class="btn-group" id="buttonlist"> 
                                 <a class="btn btn-add " href="userview"> 
                                     <i class="fa fa-list"></i>  Student List
                                 </a>
                             </div>
                         </div>


                   
                       
          
                         

      <div class="panel-body">
         <form action="{{url('/')}}/addUserdata" id="loginForm" novalidate method='post' class="col-sm-6" enctype="multipart/form-data" >
            @csrf





            <div class="form-group">
               <label>Add By</label>
               <input type="text" class="form-control" placeholder="Enter  Name" name="addby"  value="{{ old('addby') }}">
            </div>
            <span class="help-block small">
               @error('addby')
               {{$message}}
               @enderror
            </span>


            <div class="form-group">
               <label>First Name</label>
               <input type="text" class="form-control" placeholder="Enter First Name" name="firstname"  value="{{ old('firstname') }}" >
            </div>
            <span class="help-block small">
               @error('firstname')
               {{$message}}
               @enderror
            </span>



            <div class="form-group">
               <label>Last Name</label>
               <input type="text" class="form-control" placeholder="Enter last Name" name="lastname"  value="{{ old('lastname') }}" >
            </div>
            <span class="help-block small">
               @error('lastname')
               {{$message}}
               @enderror
            </span>
            <div class="form-group">
               <label>Email</label>
               <input type="email" class="form-control" placeholder="Enter Email" name="email"  value="{{ old('email') }}">
            </div>
            <span class="help-block small">
               @error('email')
               {{$message}}
               @enderror
            </span>
            {{-- <div class="form-group mobile-contai"> --}}
               <div class="form-group">

               <label>Mobile</label>
               <input type="number" class="form-control" placeholder="Enter Mobile" name="mobile"  value="{{ old('mobile') }}">
{{-- 
               <input type="number" id="no" class="form-control"  name="mobile[]"> --}}

              


            </div>
            {{-- <button type="button" class="add-more">add</button> --}}
            <span class="help-block small">
               @error('mobile')
               {{$message}}
               @enderror
            </span>
            <div class="form-group">
               <label class="form-label">Picture Upload</label>
               <input type="file" name="image[]" class="form-control" multiple> 
               {{-- <input type="file" name="image[]" class="form-control" > --}}

             
            </div>
           
            <span class="help-block small">
               @error('image')
               {{$message}}
               @enderror
            </span>
            <div class="form-group">
               <label>Date of Birth</label>
               <input type="date" class="form-control"  name="dob"  value="{{ old('dob') }}" >
            </div>
            <div class="form-group">
               <label>Address</label>
               <textarea class="form-control"   name="address"  value="{{ old('address') }}"></textarea>
            </div>
            <div class="form-group">
               <label>Gender</label><br>
               <label class="radio-inline"><input name="gender" value="Male" type="radio">Male</label> 
               <label class="radio-inline"><input name="gender" value="Female" type="radio">Female</label>
            </div>
            <div class="form-group ">
               <label>Password</label>
               <input type="password" value="" id="password" class="form-control" name="password">
               <span class="help-block small">
                  @error('password')
                  {{$message}}
                  @enderror
               </span> 
            </div>
            <div>
               
               <button class="btn btn-warning">Register</button>
               <a href="/userview"></a>

            </div>
         </form>
      </div>
   </div>
</section>

</div> 







                 
@endsection