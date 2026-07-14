<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

use App\client;
use App\country;

class ClientController extends Controller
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
        $arr["clientList"] = DB::table('clients')
                             ->join('client_level','client_level.id','=','clie_level')
                             ->select('clients.id', 'clie_id', 'clie_fname', 'clie_lname', 'clie_company', 'email', 'clie_telephone', 'clie_address1',
                                      'clie_fax', 'clil_level')->get();
        return view('backend.client.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $arr["country"] = country::all();
        return view('backend.client.create')->with($arr);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,client $client)
    {
        //Search for duplicate email
        $result= client::where('email', $request->clie_email)->first();

        if ($result)
            return Redirect::back()->with('message','e-mail already exist');


        $client->clie_id = $request->clie_email;
        $client->clie_fname = $request->clie_fname;
        $client->clie_lname = $request->clie_lname;
        $client->clie_company = $request->clie_company;
        $client->password = Hash::make($request->clie_password);
        $client->email = $request->clie_email;
        $client->clie_telephone = $request->clie_telephone;
        $client->clie_fax = $request->clie_fax;

        $client->clie_address1 = $request->clie_address1;
        $client->clie_address2 = $request->clie_address2;
        $client->clie_address3 = $request->clie_address3;
        $client->clie_city = $request->clie_city;
        $client->clie_state = $request->clie_state;
        $client->clie_postcode = $request->clie_postcode;
        $client->clie_country = $request->clie_country;

        $client->clie_newslatter= $request->clie_newslatter;
        $client->clie_level = $request->clie_level;

        //Before upload checking client selected the logo or not
        if($request->file('clie_customer_logo')) {
            $imageName = $this->upload($request);
            $client->clie_customer_logo = $imageName;
        }
        $client->save();
        return redirect('ClientCont')->with('message','Successfully Created');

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
    public function edit(client $ClientCont)
    {
        $arr["client"] = $ClientCont;
        $arr["country"] = country::all();
        return view('backend.client.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,client $ClientCont)
    {
        $ClientCont->clie_fname = $request->clie_fname;
        $ClientCont->clie_lname = $request->clie_lname;
        $ClientCont->clie_company = $request->clie_company;
        $ClientCont->password =Hash::make($request->clie_password);
        $ClientCont->clie_telephone = $request->clie_telephone;
        $ClientCont->clie_fax = $request->clie_fax;

        $ClientCont->clie_address1 = $request->clie_address1;
        $ClientCont->clie_address2 = $request->clie_address2;
        $ClientCont->clie_address3 = $request->clie_address3;
        $ClientCont->clie_city = $request->clie_city;
        $ClientCont->clie_state = $request->clie_state;
        $ClientCont->clie_postcode = $request->clie_postcode;
        $ClientCont->clie_country = $request->clie_country;


        $ClientCont->clie_newslatter= $request->clie_newslatter;
        $ClientCont->clie_level = $request->clie_level;

        $image = $request->clie_customer_logo;

        //Before upload checking client selected the logo or not
        if ($request->file('clie_customer_logo')) {
            $imageName = $this->upload($request);
            $ClientCont->clie_customer_logo = $imageName;
        }

        $ClientCont->save();
        return redirect('ClientCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,client $ClientCont)
    {
        //destroy($ClientCont->id);
        client::where('id','=',$ClientCont->id)->delete();
        return redirect('ClientCont')->with('message','Successfully Deleted');
    }

    function upload(request $request)
    {

            $image = $request->file('clie_customer_logo');
            $new_name = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path("client_logo"), $new_name);
            return $new_name;

    }

    protected function validator(array $data)
    {
        // Currently this validation not working
        return Validator::make($data, [
            'clie_id' => 'required|string|email|max:255|unique:client',
            'clie_password' => 'required|string|min:6|confirmed',
        ]);
    }
}
