<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["User"] = User::all();
        return view('backend.users.index')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.users.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, User $user)
    {
        $user->user_name = $request->user_name;
        $user->email = $request->email;
        $user->user_phone = $request->user_phone;
        $user->user_address = $request->user_address;
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('UserCount')->with('message','Successfully User Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $UserCount)
    {
        $arr["User"] = $UserCount;
        return view('backend.users.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $UserCount)
    {


        $UserCount->user_name = $request->user_name;
        $UserCount->email = $request->email;
        $UserCount->user_phone = $request->user_phone;
        $UserCount->user_address = $request->user_address;
        if($request->password!='')
        {
            $UserCount->password = Hash::make($request->password);
        }

        $UserCount->save();

        return redirect('UserCount')->with('message','Successfully User Updated');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'user_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'user_phone' => 'required|string|max:15',
            'user_address' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::destroy($id);
        return redirect('UserCount')->with('message','Successfully User Deleted');
    }
}
