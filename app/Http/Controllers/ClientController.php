<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\Websitemail;
use App\Models\City;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function ClientLogin(){
        return view('client.client_login');
    }

    public function ClientRegister(){
        return view('client.client_register');
    }  

    public function ClientRegisterSubmit(Request $request){
        $request->validate([
            'name'=>['required','string','max:200'],
            'email'=>['required','string','unique:clients']
        ]);

        Client::insert([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'password'=>Hash::make($request->password),
            'role'=>'Client',
            'status'=>'0',

        ]);

        $notification = array(
            'message' => 'Client register Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('client.login')->with($notification);

    }

    public function ClientLoginSubmit(Request $request){

        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $check = $request->all();
        $data = [
            'email' => $check['email'],
            'password' => $check['password']
        ];


        if(Auth::guard('client')->attempt($data)){
            return redirect()->route('client.dashboard')->with('success','Login Successful');
        }else{
            return redirect()->route('client.login')->with('error','Invalid credentials');

        }

    }

    public function ClientDashboard(){
        return view('client.index');
    }

    public function ClientLogout(){
        Auth::guard('client')->logout();
        return redirect()->route('client.login')->with('success','Logout Successful');

    }

    public function ClientProfile(){
        $city = City::latest()->get();
        $id = Auth::guard('client')->id();
        $profile_data = Client::find($id);
        return view('client.client_profile',compact('profile_data','city'));
    }

    public function ClientProfileStore(Request $request){
        $id = Auth::guard('client')->id();
        $data = Client::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->address = $request->address;
        $data->city_id = $request->city_id;
        $data->shop_info = $request->shop_info;
        $oldPhotoPath = $data->photo;

        if($request->hasFile('cover_photo')){
            $file1 = $request->file('cover_photo');
            $filename1 = time().'.'.$file1->getClientOriginalExtension();
            $file1->move(public_path('uploads/client_images'),$filename1);
            $data->cover_photo = $filename1;
        }





        if($request->hasFile('photo')){
            $file = $request->file('photo');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/client_images'),$filename);
            $data->photo = $filename;

            if($oldPhotoPath && $oldPhotoPath != $filename){
                $this->deleteOldImage($oldPhotoPath);
            }

        }

        $data->save();
        $notification = array(
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }

    public function ClientChangePassword(){
        $id = Auth::guard('client')->id();
        $profile_data = Client::find($id);
        return view('client.client_change_password',compact('profile_data'));
    }

    public function ClientPasswordUpdate(Request $request){
        $admin = Auth::guard('client')->user();
        $request->validate([
            'old_password'=>'required',
            'new_password'=>'required|confirmed'
        ]);

        if(!Hash::check($request->old_password,$admin->password)){
            $notification = array(
                'message' => 'Old password does not match',
                'alert-type' => 'error'
            );

            return back()->with($notification);

        }

        Client::whereId($admin->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        $notification = array(
                'message' => 'Password updated successfully',
                'alert-type' => 'success'
            );

        return back()->with($notification);    

    }

    private function deleteOldImage(string $oldPhotoPath) : void {
        $fullpath = public_path('upload/client_images.'.$oldPhotoPath);
        if(file_exists($fullpath)){
            unlink($fullpath);
        }
    }


        public function ClientForgetpassword(){
        return view('client.forget_password');
    }

        public function ClientPasswordSubmit(Request $request){
        $request->validate([
            'email'=>'required|email',
        ]);

        $client_data = Client::where('email', $request->email)->first();
        if(!$client_data){
            return redirect()->back()->with('error','Email Not Found');
        }

        $token = hash('sha256',time());
        $client_data->token = $token;
        
        $client_data->save();
      
        
        
        $reset_link = url('client/reset_password/'.$token.'/'.$request->email);
        $subject = "Reset Password";
        $message = "Please click below to reset password<br>";
        $message .= "<a href='".$reset_link."'> Click here </a>";
        
        \Mail::to($request->email)->send(new Websitemail($subject, $message));

        return redirect()->back()->with('success', 'Reset password link sent on your email');

    }

    public function ClientResetPassword($token,$email){
        $admin_data = Client::where('email',$email)->where('token',$token);

        if(!$admin_data){
            return redirect()->route('client.login')->with('error','Invalid token or email');
        }

        return view('client.reset_password',compact('token','email'));
    }



    public function ResetPasswordSubmit(Request $request){
        $request->validate([
            'password'=>'required',
            'password_confirmation'=>'required|same:password',
        ]);

        $admin_data = Client::where('email',$request->email)->where('token',$request->token)->first();
        $admin_data->password = Hash::make($request->password);
        $admin_data->token = "";
        $admin_data->update();

        return redirect()->route('client.login')->with('success','Password Reset Successful');
    }


}
