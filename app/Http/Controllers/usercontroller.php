<?php

namespace App\Http\Controllers;
use App\Models\logo;
use App\Models\adduser;
use Jorenvh\Share\Share;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class usercontroller extends Controller
{
    public function adduser(){
      
        $p=session()->get('value');

     

        return view('admin.users',['admin'=>$p,]);
        
    }

    public function addUserdata(Request $request )
    {
        $request->validate([
            'addby'=>'required',
            'firstname'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
            'lastname'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
            'email'=>'required|email',
            'mobile'=>'required|digits:10',
            'image' => 'required',
            'image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
           
            'dob'=>'required',
            'address'=>'required',
            'gender'=>'required',
            'password'=>'required',
          
            ]
        );

    



        $registers=new adduser;
        $registers->addby=$request->get('addby');
        $registers->firstname=$request->get('firstname');
        $registers->lastname=$request->get('lastname');
        $registers->email=$request->get('email');
        $registers->mobile=$request->get('mobile');
        
      


        $image = [];
        if ($request->image)
        {
            foreach($request->image as $key => $images)
            {
                $imageName = $images->getClientOriginalName();  
                $images->move(public_path('images'), $imageName);
  
                $data[] = $imageName;
            }
            $registers['image']=json_encode($data);
        }
    
      
       $registers->dob=$request->get('dob');
        $registers->address=$request->get('address');
        $registers->gender=$request->get('gender');
        $registers->password=Hash::make($request->get('password'));
       
       
        $registers->save();
       

        Session::flash('flash_message', 'added successfully.');
        return redirect('/userview');


    }

    public function userview(Request $request)
    {
       
        $registers=adduser::paginate(2);
      
       
        

        


        $p=session()->get('value');
        return view('admin.userslist',['admin'=>$p,'list'=>$registers]);
    }
    public function userdestroy($id){
        $va=adduser::find($id);
        $va->delete();
        return redirect('/userview')->with('message','Deleted Successfully' );
    }

    public function useredit($id){
        $p=session()->get('value');
        $val=adduser::find($id);
      
        return view('Admin.Useredit',['admin'=>$p,'va'=>$val]);

    }

    public function userupdate(Request $request,$id){
        $request->validate([
            'addby'=>'required',
            'firstname'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
            'lastname'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
            'email'=>'required|email',
            'mobile'=>'required|digits:10',
          
          
            ]
        );

    
            
    
    
       

        $va=  adduser::find($id);
       
        $va->addby=$request->get('addby');
        $va->firstname=$request->get('firstname');
        $va->lastname=$request->get('lastname');
        $va->email=$request->get('email');
        $va->mobile=$request->get('mobile');

       

        $image = [];
        if ($request->image)
        {
            foreach($request->image as $key => $images)
            {
                $imageName = $images->getClientOriginalName();  
                $images->move(public_path('images'), $imageName);
  
                $data[] = $imageName;
            }
            $va['image']=json_encode($data);
        }
    






        $va->dob=$request->get('dob');
        $va->address=$request->get('address');
        $va->gender=$request->get('gender');

      
        $va->update();
        Session::flash('fash_message', 'edit users successfully.');
        return redirect('/userview');
    }



    public function Usercheck(Request $request,$id){
        $variable=adduser::find($id);
        
    
        
        $p=session()->get('value');
        return view('admin.UsersView',['admin'=>$p,'list'=>$variable]);
       
       
     
    }

    public function index()
    {
        return view('imageUpload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
      
        $images = [];
        if ($request->images){
            foreach($request->images as $key => $image)
            {
                $imageName = time().rand(1,99).'.'.$image->extension();
           
                $image->move(public_path('images'), $imageName);
  
                $images[]['name'] = $imageName;
            }
        }
  
        foreach ($images as $key => $image) {
            
           
            return $this->belongsTo('App\user');
          
            logo::create($image);


        }


     
        
      
      
  






    

    }

    
public function searchs(Request $request)
{
    $p=session()->get('value');
    $query = $request->input('query');

  

    $results = Adduser::where(function($queryBuilder) use ($query) {
        $queryBuilder->where('email', 'LIKE', '%' . $query . '%')
                     ->orWhere('firstname', 'LIKE', '%' . $query . '%')
                     ->orWhere('lastname', 'LIKE', '%' . $query . '%')
                     ->orWhere(DB::raw('CONCAT(firstname, " ", lastname)'), 'LIKE', '%' . $query . '%');
                   


    })->paginate(2);
    

    return view('admin.userslist',['list'=>$results,'admin'=>$p,]);
}

    


}
