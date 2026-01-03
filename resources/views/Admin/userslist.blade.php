
@extends('Admin.Layouts.Main',['admin'=>$admin])

@section('content')
<!-- <div class="wrapper"> -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="header-icon">
            <i class="fa fa-dashboard"></i>
        </div>
        <div class="header-title">
            <h1>STUDENT'S LIST </h1>
            <!-- <small>Very detailed & featured admin.</small> -->
        </div>
        <div>
            <div>
                @if(session()->has('message'))
                <div class='alert alert-success'>
                    <button type="button" class="close" data-dismiss="alert">x</button>
                    {{session()->get('message')}}</div>
                    
                    @endif
                
                
                </div>
                <table class="table table-striped">
                    <!-- <button type="button" class="btn btn-primary">Primary</button> -->
                    <div>
                        @if(session()->has('flash_message'))
                        <div class='alert alert-success'>
                            <button type="button" class="close" data-dismiss="alert">x</button>
                            {{session()->get('flash_message')}}
                        </div>
                        @endif
                    </div>

                    <div>
                        @if(session()->has('fash_message'))
                        <div class='alert alert-success'>
                            <button type="button" class="close" data-dismiss="alert">x</button>
                            {{session()->get('fash_message')}}
                        </div>
                        @endif
                    </div>
{{-- 
                    <form method="GET">
                        <div class="input-group mb-6">
                          <input 
                            type="text" 
                            name="search" 
                            value="{{ request()->get('search') }}" 
                            class="form-control" 
                            placeholder="Search..." 
                            aria-label="Search" 
                            aria-describedby="button-addon2">
                          <button class="btn btn-success" type="submit" id="button-addon2">Search</button>
                        </div>
                    </form> --}}
               
                    

                    <form action="{{ route('search') }}" method="post">
                      
                        @csrf

                        <div class="form-group">
                        <input type="text" name="query" placeholder="Search" class="form-control">
                        <button type="submit">Search </button>
                        </div>
                       
                    </form>
                


                    <div class="table-responsive">
                        <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr class="info">
                                    <tr>
                                        <th>S.no</th>
                                        <th>Add By</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email </th>
                                        <th>Mobile </th>
                                        <th>Image </th>
                                        <th>DOB</th>
                                        <th>Address </th>
                                        <th>Gender </th>
                                        <th colspan="3">Action</th>
                                    </tr>
                                    {{-- @foreach($list as $va) --}}
                                    <?php $i = 0 ?>
                                    @foreach ($list as $va)
                                    <?php $i++ ?>  
                                    <tr>
                                        <td>{{ $i}}</td>
                                        {{-- <td>{{$va->id}}</td> --}}
                                        <td>{{$va->addby}}</td>
                                        <td>{{$va->firstname}}</td>
                                        <td>{{$va->lastname}}</td>
                                        <td>{{$va->email}}</td>
                                        <td>{{$va->mobile}}</td>
                                        {{-- <td>
                                            {{-- <img src="{{asset('images/'.$va->image)}}" width='50' height='50'></td> --}}
                                            {{-- {{$newStr = explode(" ",$data)}}; --}}
                                            {{-- dd{{$data}} --}}
                                        <td>
                                              
                                            @php 
                                           $logo=json_decode($va->image);
                                           
                                            
                                            @endphp
                                            @foreach($logo as $check)
                                            <img src="{{asset('images/'.$check)}}" width='50' height='50'>
                                           
                                             @endforeach 
                                        </td>
                                        <td>{{$va->dob}}</td>
                                        <td>{{$va->address}}</td>
                                        <td>{{$va->gender}}</td>
                                        <td><a href="{{url('useredit').'/'.$va->id ?? ''}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                                            <a href="{{url('deletes').'/'.$va->id ?? ''}}"  onclick="return confirm('Are you sure want to delete?')"  class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                <a href="{{url('Usercheck').'/'.$va->id ?? ''}}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button></td>
                </tr>
            @endforeach
        </table>
        {{-- {{ $list->links()}} --}}
        {{-- {{ $list->links()}} --}}
        {{ $list->links('pagination::bootstrap-4', ['onEachSide' => 3]) }}


    </div>
</div>

@endsection
