
@extends('Admin.Layouts.Main',['admin'=>$admin])

@section('content')

<div class="content-wrapper">
  <section class="content-header">
      <div class="header-icon">
          <i class="fa fa-users"></i>
      </div>
      <div class="header-title">
          <h1>Update </h1>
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
                              <i class="fa fa-list"></i>  Back to List 
                          </a>
                      </div>
                  </div>

                  <div class="panel-body">

  
    <form action="{{url('/update',$va->id)}}" id="loginForm"  class="col-sm-6" novalidate method='POST'>
        @csrf
           
            <div class="form-group">
          
            <label for="firstname"><b> Name</b></label>
            <input type="text"  id="username"  name="name"class="form-control" required value={{$va->name}}>
            </div>
            <span class="help-block small">
              @error('name')
              {{$message}}
              @enderror
          </span>

            
          <div class="form-group">
            <label for="email"><b>Email</b></label>
            <input type="text"  id="email"  name="email" class="form-control" required value={{$va->email}}>
          </div>
            <span class="help-block small">
              @error('email')
              {{$message}}
              @enderror
          </span>

          <div class="form-group">
            <label for="mobile"><b>Mobile</b></label>
            <input type="text"  id="username"  name="mobile" class="form-control" required value={{$va->mobile}}>
          </div>
            <span class="help-block small">
              @error('mobile')
              {{$message}}
              @enderror
          </span>

           
          
    
         

          

           

           
            <button  type="submit" class="registerbtn">Update</button>
        </div>
    </form>
  </div>

</div>
</section>

</div>


@endsection


{{-- </body>
</html> --}}



      