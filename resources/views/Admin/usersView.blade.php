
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
                            <a class="btn btn-add " href="/userview"> 
                                <i class="fa fa-list"></i> Back to List
                            </a>
                        </div>
                    </div>
                    <div class="table-responsive">
                      <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                          <thead>
                         
                              <tr class="info">
    <thead>


               
                



            <tr>
                <th>id</th>
                <th>Add By</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email </th>
                <th>Mobile </th>
                <th>Image </th>
                <th>DOB</th>
                <th>Address </th>
                <th>Gender </th>
            
                
                
            </tr>
           
    
            <tr>
                <td>{{$list->id}}</td>
                <td>{{$list->addby}}</td>
                <td>{{$list->firstname}}</td>
                <td>{{$list->lastname}}</td>
                <td>{{$list->email}}</td>
                <td>{{$list->mobile}}</td>
                <!-- <td>{{$list->image}}</td> -->
               <td>
                @php 
                $logo=json_decode($list->image);
                
                 
                 @endphp
                 @foreach($logo as $check)
                 <img src="{{asset('images/'.$check)}}" width='50' height='50'>
                
                  @endforeach 
              
                 {{-- <img src="{{asset('images/'.$list->image)}}" width='50' height='50'></td> --}}
                <td>{{$list->dob}}</td>
         
                <td>{{$list->address}}</td>
                <td>{{$list->gender}}</td>
               
               
            </tr>
        </tbody>
  </table>
</div>
</section>
</div>
@endsection

  