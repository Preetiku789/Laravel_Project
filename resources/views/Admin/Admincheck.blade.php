
 @extends('Admin.Layouts.Main',['admin'=>$admin])

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="header-icon">
      <i class="fa fa-users"></i>
    </div>
    <div class="header-title">
      <h1>Data</h1>
      <small>Data field</small>
    </div>
  </section>
  <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag">
                    <div class="panel-heading">
                        <div class="btn-group" id="buttonlist"> 
                            <a class="btn btn-add " href="/adminview"> 
                                <i class="fa fa-list"></i> Back to List
                            </a>
                        </div>
                    </div>
                    <div class="table-responsive">
                      <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                          <thead>
                         
                              <tr class="info">
  
  




 
    <thead>
      
        <h1>team</h1>


               
                


              

               

                



            <tr>
                <th>id</th>
               
                <th>Name</th>
                
                <th>Email </th>
                <th>Mobile </th>
                <th>type</th>
              
              
            
                
                
            </tr>
           
    
            <tr>
                <td>{{$list->id}}</td>
                
                <td>{{$list->name}}</td>
               
                <td>{{$list->email}}</td>
                <td>{{$list->mobile}}</td>
                <td>{{$list->type}}</td>
               
               
               
               
               
            </tr>
            </tbody>
          </table>
</section>

</div>



@endsection

      