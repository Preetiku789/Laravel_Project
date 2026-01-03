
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
                    <h1>  List </h1>
                    <!-- <small>Very detailed & featured admin.</small> -->
                </div>


                <div>

                <div>
                   
                    

                </div>
                    <table class="table table-striped">
            <!-- <button type="button" class="btn btn-primary">Primary</button> -->
            <div>
                @if(session()->has('flash_message'))
                <div class='alert alert-success'>
                    <button type="button" class="close" data-dismiss="alert">x</button>
                    {{session()->get('flash_message')}}</div>
                    @endif
                </div>

                <div>
                @if(session()->has('fash_message'))
                <div class='alert alert-success'>
                    <button type="button" class="close" data-dismiss="alert">x</button>
                    {{session()->get('fash_message')}}</div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr class="info">



                



            <tr>
                <th>id</th>
               
                <th>Name</th>
                <th>Email </th>
                <th>Mobile </th>
                <th>Address </th>
                <th colspan="3">Action</th>

                
            </tr>
            <?php $i = 0 ?>
            @foreach ($lists as $va)
            <?php $i++ ?>
            {{-- @foreach($lists as $va) --}}
            <tr>
                <td>{{ $i}}</td>
                {{-- <td>{{$va->id}}</td> --}}
              
                <td>{{$va->name}}</td>
               
                <td>{{$va->email}}</td>
                <td>{{$va->mobile}}</td>
                <td>{{$va->address}}</td>
               
               
               
                
                <td><a href="{{url('crudedit').'/'.$va->id ?? ''}}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>

                <a href="{{url('cruddelete').'/'.$va->id ?? ''}}"  onclick="return confirm('Are you sure want to delete?')"  class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> </button> 
               
               {{-- <a href="{{url('Adminviews').'/'.$va->id ?? ''}}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button></td> --}}

<!-- 
                <td><a href="{{url('delete').'/'.$va->id ?? ''}}" class="btn btn-danger">Delete</button></td> -->
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
