<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function signIn()
    {
        return view('formSignin');
    }

    public function signUp()
    {
        return view('formSignup');
    }

    public function newUser(Request $request){
        $this->validate($request, [
            'username' => 'required | min:5 | max:20 | unique:users,username',
            'email' => 'required | email | unique:users,email',
            'password' => [
                'required',
                'min:6',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
            'phone_number' => [
                'required',
                'min:10',
                'max:13',
                'regex:/[0-9]/',
            ],
            'address' => 'required | min:5',
        ]);

        $user = new User();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->phone_number = $request->phone_number;
        $user->address = $request->address;
        $user->date_joined = Carbon::now()->setTimezone('Asia/Jakarta');
        $user->save();

        Auth::login($user);

        $user_id = Auth::user()->id;

        DB::table('carts')->insert([
            'user_id'=>$user_id
        ]);

        return redirect('/home');
    }

    public function newSignin(Request $request){
        $email = $request->email;
        $pass = $request->password;

        if (Auth::attempt(['email' => $email, 'password' => $pass], true)){
            return redirect('/home');
        } else{
            return back();
        }

        $credential = [
            'email' => $email,
            'password' => $pass
        ];

        if($request->remember_me){
            Cookie::queue('cookie', $credential, 120);
        }else{
            Cookie::queue('cookie', $credential, -1);
        }
    }

    public function signOut(){
        Auth::logout();
        return redirect('/');
    }

    public function viewProfile(){
        $user = User::all();
        return view('userProfile', compact('user'));
    }

    public function viewEdit($id){
        $user = User::find($id);

        return view('editProfile', compact('user'));
    }

    public function edit(Request $request, $id){
        $user = User::find($id);
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        $user->address = $request->address;

        $user->save();

        return redirect('/profile');
    }

    public function viewEditPass($id){
        $user = User::find($id);

        return view('editPassword', compact('user'));
    }

    public function editPass(Request $request, $id){
        $user = User::find($id);
        $oldpass = $request->oldPassword;
        if (!(Hash::check($request->get('oldPassword'), Auth::user()->password))){
            return redirect()->back()->with("error","Your current password does not matches with the password.");
        } else{
            $this->validate($request, [
                'newPassword' => [
                    'required',
                    'min:6',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
            ]);
            $user->password = bcrypt($request->newPassword);
            $user->save();

            if(Auth::id($user->id) == 1){
                return redirect('/profileAdmin')->with("Success Change Password");
            }else{
                return redirect('/profile')->with("Success Change Password");
            }
        }
    }

    public function viewEditPassAdmin($id){
        $user = User::find($id);

        return view('admin.adminEditpass', compact('user'));
    }
}
