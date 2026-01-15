<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    //index
    public function index()
    {
        $admin = User::where('id',auth()->user()->id)->first();
        return view('admin.profile.index',compact('admin'));
    }

    //store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'email|required',
        ]);
        $admin = User::where('id',auth()->user()->id)->first();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->save();
        return redirect()->back()->with('success','Profile Updated');
    }

    //changePassword
    public function changePassword()
    {
        return view('admin.profile.changePassword');
    }



    //updatePassword
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_pw' => 'required',
            'new_pw' => 'required|same:confirm_pw',
            'confirm_pw' => 'required',
        ],[
            'current_pw.required' => 'Current Password is required',
            'new_pw.required' => 'New Password is required',
            'confirm_pw.required' => 'Confirm Password is required',
            'new_pw.confirmed' => 'New Password and Confirm Password are not same',
            'confirm_pw.confirmed' => 'New Password and Confirm Password are not same',
        ]);
        $admin = User::where('id',auth()->user()->id)->first();
        if($request->current_pw == $request->new_pw){
            return redirect()->back()->with('error','New Password and Current Password are same');
        }else if($request->new_pw != $request->confirm_pw){
            return redirect()->back()->with('error','New Password and Confirm Password are not same');
        }else if(!Hash::check($request->current_pw,$admin->password)){
            return redirect()->back()->with('error','Current Password is not correct');
        }else{
            $admin->password = Hash::make($request->new_pw);
            $admin->save();
            return redirect()->back()->with('success','Password Updated');
        }
    }
}
