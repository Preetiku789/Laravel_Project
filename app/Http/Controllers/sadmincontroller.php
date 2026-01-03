<?php

namespace App\Http\Controllers;
use App\Models\crud;
use App\Models\logo;
use App\Models\Admin;
use App\Models\check;
use App\Models\adduser;
use App\Models\crudcheck;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

use Illuminate\Http\Request;


class sadmincontroller extends Controller
{
    
    public function AdminRegister(){
        $p=session()->get('value');
        return view('Admin.AdminRegiste',['admin'=>$p]);
    }
    public function AdminRegisters(Request $request){
        $request->validate([
            'name'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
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
        Session::flash('flash_message', 'added  successfully.');
        return redirect('/adminview');
    }
    public function adminview(Request $request)
    {
        $p=session()->get('value');
        $registers=check::all();
        $hiddendataId=1;
        $filterddata=$registers->reject(function($hiddenid) use ($hiddendataId)
        {
            return $hiddenid->id==$hiddendataId;});
            return view('admin.AdminList',[ 'admin'=>$p,'lists'=>$filterddata]);
            // $registers=crm::all();
            // $p=session()->get('value');
            // return view('admin.AdminList',['admin'=>$p,'lists'=>$registers]);
        }
        public function admindestroy($id){
            $va=check::find($id);
            $va->delete();
            return redirect('/adminview')->with('message','Deleted Successfully' );
        }
        public function Adminviews(Request $request,$id){
            $variable=check::find($id);
            $p=session()->get('value');
            return view('admin.Admincheck',['admin'=>$p,'list'=>$variable]);
        }
        public function adminedit($id){
            $p=session()->get('value');
            $va=check::find($id);
            // return view('Admin.Adminedit',compact('va'));
            return view('Admin.Adminedit',['admin'=>$p,'va'=>$va]);
        }
        public function adminupdate(Request $request,$id){
            $request->validate([
                'name'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
                'email'=>'required|email',
                'mobile'=>'required|digits:10',
                ]
            );


                $va=check::find($id);
               
              
                $va->name=$request->get('name');
               
                $va->email=$request->get('email');
                $va->mobile=$request->get('mobile');
        
              
        
        
        
        
        
               
              
                $va->update();
                Session::flash('fash_message', 'update successfully.');
                return redirect('/adminview');
            }


            public function Viewprofile(Request $request,$id){
                $variable=check::find($id);
            
                
                $p=session()->get('value');
                return view('admin.ViewProfile',['admin'=>$p,'list'=>$variable]);}


                public function crud(){
                    $p=session()->get('value');
            
                    return view('Admin.crud',['admin'=>$p]);
                }


                public function crudregister(Request $request){
                    $request->validate([
                        'name'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
                         'email'=>'required|email',
                         'mobile'=>'required|digits:10',
                         ]
                        );
                        $view=new crudcheck;
                       $view->name=$request->get('name');
                       $view->email=$request->get('email');
                       $view->mobile=$request->get('mobile');
                       $view->address=$request->get('address');
                       $view->save();
                    //    dd($view);
                      
                       Session::flash('flash_message', 'added  successfully.');
                       return redirect('/crudview');
                    }

                    public function crudview(Request $request)

                    {
                        $p=session()->get('value');
                        $registers=crudcheck::all();
                        return view('admin.crudlist',['admin'=>$p,'lists'=>$registers]);
                    }

                    public function crudedit($id){
                        $p=session()->get('value');
                        $va=crudcheck::find($id);
                     
                        return view('Admin.crudedit',['admin'=>$p,'va'=>$va]);
                
                    }

                    public function crudupdate(Request $request,$id){
                        $request->validate([
                            'name'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
                            'email'=>'required|email',
                            'mobile'=>'required|digits:10',
                            ]
                        );
        
        
                        $va=crudcheck::find($id);

                        $request->validate([
                            'name'=>'required|regex:/^[a-zA-Z0-9 ]+$/',
                             'email'=>'required|email',
                             'mobile'=>'required|digits:10',
                
                            
                             
                             ]
                           );
                       
                      
                        $va->name=$request->get('name');
                       
                        $va->email=$request->get('email');
                        $va->mobile=$request->get('mobile');
                        $va->address=$request->get('address');
                        $va->update();
                        Session::flash('fash_message', 'update successfully.');
                        return redirect('/crudview');
                    }

                    public function cruddestroy($id){
                        $va=crudcheck::find($id);
                        $va->delete();
                        return redirect('/crudview')->with('message','Deleted Successfully' );}

                        public function branch(){
                         
                    
                            return view('Admin.branch');
                        }

                        public function brancheck(Request $request){
                            $request->validate([
                                'branch'=>'required',]
                               );

                               $users=new logo;

                               $users->branch=$request->get('branch');
                               $users->data_id=$request->get('data_id');
                              
                           

                               $users->save();
                               $value = DB::table('data')
                               ->join('branch', 'data.id', '=','branch.data_id')
                               ->select('data.firstname','branch.branch')
                             
                               ->get(); 
                               dd($value);
                               return redirect('/brachlist',['result'=>$value]);
                            }

                            public function showForgetPasswordForm()

                            {
                                $p=session()->get('value');
                               return view('admin.forgetPassword',['admin'=>$p]);
                            }

                            public function submitForgetPasswordForm(Request $request)
                            {
                                $request->validate([
                                    'email' => 'required|email|exists:users',
                                ]);
                        
                                $token = Str::random(64);
                        
                                DB::table('password_reset_tokens')->insert([
                                    'email' => $request->email, 
                                    'token' => $token, 
                                    'created_at' => Carbon::now()
                                  ]);
                        
                                Mail::send('emails.forgetPassword', ['token' => $token], function($message) use($request){
                                    $message->to($request->email);
                                    $message->subject('Reset Password');
                                });
                        
                                return back()->with('message', 'We have e-mailed your password reset link!');
                            }

                            public function showResetPasswordForm($token) { 
                                return view('admin.forgetPasswordLink', ['token' => $token]);
                             }
                          

                            public function submitResetPasswordForm(Request $request)
                            {
                                $request->validate([
                                    'email' => 'required|email|exists:users',
                                    'password' => 'required|string|min:6|confirmed',
                                    'password_confirmation' => 'required'
                                ]);
                        
                                $updatePassword = DB::table('password_reset_tokens')
                                                    ->where([
                                                      'email' => $request->email,
                                                      'token' => $request->token
                                                    ])
                                                    ->first();
                        
                                if(!$updatePassword){
                                    return back()->withInput()->with('error', 'Invalid token!');
                                }
                        
                                $user = check::where('email', $request->email)
                                            ->update(['password' => Hash::make($request->password)]);
                       
                                DB::table('contacts')->where(['email'=> $request->email])->delete();
                        
                                return redirect('/loginsuser')->with('message', 'Your password has been changed!');
                            }
                      

                            
                        



                          
                        



                    
                



    
    


}

