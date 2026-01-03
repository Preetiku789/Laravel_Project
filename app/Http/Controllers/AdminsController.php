<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\check;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;



class AdminsController extends Controller
{
    public function Register(){
        return view('Admin.Register');
    }

    public function registers(Request $request){
        $request->validate([
            // 'name'=>'required|regex:[a-zA-Z]',
             'email'=>'required|email',
             'mobile'=>'required|digits:10',

             'password'=>'required',
             
             ]
           );
           $registers=new check;
           $registers->name=$request->get('name');
           $registers->email=$request->get('email');
           $registers->mobile=$request->get('mobile');
           $registers->type=$request->get('type');
           $registers->password=Hash::make($request->get('password'));
           $registers->save();
           
     
           return view('admin.adminlogin');
        }

      

            public function loginsuser(){
                return view('admin.adminlogin');
            }




            public function Loginsusers(Request $request){
                $email=$request->input('email');
                $password=$request->input('password');
                $register=check::where('email',$email)->first();
               
                if (!$register){
                   
                      return ('Login Fail, please check email id');
        
                    }
                if (!Hash::check($password, $register->password))
                {
                    return ('login fail,please check password');
        
                }
        
        
        
              
        
                $request->Session()->put('value', $register);

                Session::flash('fashhh_message', 'you have been logged in');
              
        
        
        
                return redirect('/dashboard');
            }
            public function dashboard(){
                $p=session()->get('value');
        
                
                 //dd($p);
                // echo session($p);
              
                
        
        
        
                return view('admin.dashboard',['admin'=>$p,]);}

                public function logout()
                {
                    Session::flush();
                    Session::flash('check_message', 'you have been logout');
                    Auth::logout();
                    return redirect('/loginsuser');
                }

            





}

