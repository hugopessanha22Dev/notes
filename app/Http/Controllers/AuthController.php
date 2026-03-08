<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view('login');
    }

    public function loginSubmit(Request $request){

        //form validation
        $request->validate(
            [
                'text_username' => ['required','email'],
                'text_password' => ['required','min:6','max:16']
            ],
            [
                'text_username.required' => 'O user name e obrigatorio',
                'text_username.email' => 'Username deve ser um email valido',
                'text_password.required' => 'Password e obrigatorio',
                'text_password.min'=> 'Password deve ter pelo menos  :min de caracteres',
                'text_password.max'=> 'Password deve ter no maximo  :max de caracteres'
            ]
        );
       $username = $request->input('text_username');
       $userpassword = $request->input('text_password');

        // check if user exist
        $user = User::where('username',$username)
                    ->where('deleted_at',NULL)
                    ->first();

        if(!$user){
            return redirect()
            ->back()
            ->withInput()
            ->with('loginError','Username ou password incorretos');
        }
        // check password is correct
        if(!password_verify($userpassword,$user->password)){
            return redirect()
                        ->back()
                        ->withInput()
                        ->with('loginError','Username ou password incorretos');
        }
        $user->last_login = date('Y-m-d H:i:s');
        $user->save();

        session([
            'user' => [
                'id' =>$user->id,
                'username' =>$user->username
                ]
        ]);


       return redirect()->to('/');
    }

    public function logout(){
            // Lougt from the application
            session()->forget('user');
            return redirect()->to('/login');
    }
}
