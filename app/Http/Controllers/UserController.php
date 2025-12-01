<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function addUser(Request $request){
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],

            // Add 'confirmed' to the password rules
            'password' => ['required', 'confirmed'],
        ]);

        // ... create the user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);


    }

    public function deleteUser(Request $request){
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        User::destroy($request->user_id);
    }

    public function updateUser(Request $request){
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,'.$request->user_id],
            'password' => ['sometimes', 'confirmed'],
        ]);

        $user = User::find($request->user_id);

        if ($request->has('name')) {
            $user->name = $request->name;
        }

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        if ($request->has('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();
    }

    public function getUser(Request $request){
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        return User::find($request->user_id);
    }

    public function getAllUsers(){
        return User::all();
    }

    public function newUser(Request $request){
        try {
        $this->addUser($request);
        return redirect()->route('admin');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }


}
