
 
@extends('Admin.Layouts.Main',['admin'=>$admin])

 @section('content')
 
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
                          <a class="btn btn-add " href="/userview"> 
                              <i class="fa fa-list"></i>  Back to List
                          </a>
                      </div>
                  </div>
                  <div class="panel-body">

  <form action="{{url('/updates',$va->id)}}" id="loginForm" novalidate method='POST'  class="col-sm-6" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          {{-- <h2>Update Student Form</h2> --}}
            <label for="addby"><b>Add By</b></label>
            <input type="text"  id="username" class="form-control" name="addby" required value={{$va->addby}}>
        </div>
            <div>
              <span class="help-block small">
                @error('addby')
                {{$message}}
                @enderror
              </span>
            </div>
         

          
        
            <div class="form-group">
            <label for="firstname"><b>First Name</b></label>
            <input type="text"  id="username" class="form-control" name="firstname" required value={{$va->firstname}}>
            </div>
            <div>
              <span class="help-block small">
                @error('firstname')
                {{$message}}
                @enderror
            </span>
            <div>
            
              <div class="form-group">
                <label for="lasttname"><b>Last Name</b></label>
                <input type="text"  id="username" class="form-control" name="lastname" required value={{$va->lastname}}>
              </div>
            <div>
              <span class="help-block small">
                @error('lastname')
                {{$message}}
                @enderror
              </span>
            </div>

          
        
            <div class="form-group">
              <label for="email"><b>Email</b></label>
              <input type="text"  id="email" class="form-control" name="email" required value={{$va->email}}>
            </div>
            <div>
              <span class="help-block small">
                @error('email')
                {{$message}}
                @enderror
              </span>
            </div>
            
         

      
      
        

            <div class="form-group">
            <label for="mobile"><b>Mobile</b></label>
            <input type="text"  id="username" class="form-control" name="mobile" required value={{$va->mobile}}>
            </div>
            <div>
              <span class="help-block small">
                @error('mobile')
                {{$message}}
                @enderror
              </span>
            </div>

        
            <div class="form-group">
            <label for="image"><b>Image</b></label>
            
            <input type="file"  id="username" class="form-control"  name="image[]"  required value={{$va->image}} multiple >
            
            </div>
            <div>
              <span class="help-block small">
                @error('image')
                {{$message}}
                @enderror
              </span>
            </div>
            
            
        
        
      
        
            <div class="form-group">
            <label for="dob"><b>DOB</b></label>
            <input type="date"  id="username" class="form-control" name="dob" required value={{$va->dob}}>
            </div>
            <div>
              <span class="help-block small">
                @error('dob')
                {{$message}}
                @enderror
              </span>
            </div>

            
           

            
          
       

            <div class="form-group">
            <label for="address"><b>Address<b></label>
            <input type="text"  id="" class="form-control" name="address"  required value={{$va->address}}>
            </div>
            <div>
              <span class="help-block small">
                @error('address')
                {{$message}}
                @enderror
              </span>
            </div>
          
   

            <label>Gender</label>
            <div class='form-check-form-check-inline'>
              
             

          
              <label>Male</label>  
            <input class="form-check-input" type='radio' name="gender" value="Male" {{($va->gender=='Male') ? "checked" : ""}}/>
            <label>Female</label> 
            <input class="form-check-input" type='radio' name="gender" value="Female" {{($va->gender=='Female') ? "checked" : ""}}/>
            <div>
              <span class="help-block small">
                @error('gender')
                {{$message}}
                @enderror
              </span>
            </div>
          
           
            
            <button  type="submit" class="registerbtn">Update</button>
        </div>
    </form>
  </div>

</div>
</section>

</div> 
@endsection 
{{-- 
</body>
</html>   --}}



      