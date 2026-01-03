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


  <h2>Admin's Data</h2>
           
  {{-- <table class="table"> --}}
    <div class="table-responsive">
      <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
          <thead>
         
              <tr class="info">


  
  


               
                


              

               

                



            <tr>
                <th>id</th>
               
                <th>Name</th>
                
                <th>Email </th>
                <th>Mobile </th>
                <th>type</th>
                <th>Action</th>
              
              
            
                
                
            </tr>
           
    
            <tr>
                <td>{{$list->id}}</td>
                
                <td>{{$list->name}}</td>
               
                <td>{{$list->email}}</td>
                <td>{{$list->mobile}}</td>
                <td>{{$list->type}}</td>

                <td><a href="{{url('adminedit').'/'.$list->id ?? ''}}" class="btn btn-primary">Edit</button></td>

          
               
               
            </tr>
            </tbody>
  </table>

</div>
</section>
</div>


@endsection

      