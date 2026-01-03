<aside class="main-sidebar">
            <!-- sidebar -->
            <div class="sidebar">
               <!-- sidebar menu -->
               <ul class="sidebar-menu">
                  <li class="active">
                     <a href="/dashboard"><i class="fa fa-tachometer"></i><span>Dashboard</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                    </li>
                    
                    
                    <!-- <ul class="sidebar-menu">
                  <li class="active">
                     <a href="{{url('/')}}/Adminviews/{id}"><i class="fa fa-tachometer"></i><span>View Profile</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                    </li> -->
 






                    
                    @if($admin->type == 'Super Admin' ?? '') 

               
                    <li class="treeview">
                     <a href="{{url('Adminviews').'/'.$admin->id ?? ''}}">
                      
                        <i class="fa fa-eye"></i><span> View Profile</span>
                        {{-- <span class="pull-right-container">
                           <i class="fa fa-angle-left pull-right"></i>
                        </span> --}}
                     </a>


                  
                     <a href="# ">
                      
                        <i class="fa fa-users"></i><span> Admin Management</span>
                        <span class="pull-right-container">
                           <i class="fa fa-angle-left pull-right"></i>
                        </span>
                     </a>
                     <ul class="treeview-menu">
                     <li><a href="/AdminRegister">Add Admin</a></li>
                     <li><a href="/adminview"> Admin List</a></li>
                        {{-- <li><a href="/adduser">Add Student</a></li>
                        <li><a href="/userview"> Students List</a></li> --}}
                     </ul>
                  </li>


                  <li class="treeview">
                     <a href="# ">
                        <i class="fa fa-users"></i><span> Student Management</span>
                        <span class="pull-right-container">
                           <i class="fa fa-angle-left pull-right"></i>
                        </span>
                     </a>




                  <ul class="treeview-menu">
                   
                     <li><a href="/adduser">Add Student</a></li>
                     <li><a href="/userview"> Students List</a></li>
                  </ul>


                  @else


                  <li class="treeview">
                     <a href="{{url('Adminviews').'/'.$admin->id ?? ''}}">
                      
                        <i class="fa fa-eye"></i><span> View Profile</span>
                        
                     <li class="treeview">
                     <a href="# ">
                        <i class="fa fa-users"></i><span> Student Management</span>
                        <span class="pull-right-container">
                           <i class="fa fa-angle-left pull-right"></i>
                        </span>
                     </a>
                     <ul class="treeview-menu">
                   
                        <li><a href="/adduser">Add Student</a></li>
                        <li><a href="/userview"> Students List</a></li>
                     </ul>
                  </li>
                  @endif
               </ul>
        
            </div>
         </aside>
























         
           