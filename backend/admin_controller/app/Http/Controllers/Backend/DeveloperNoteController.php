<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\developer_note;
use App\developer_note_creators;
use App\developer_note_developer;
use App\Developer_note_testers;
use App\developer_note_status;

class DeveloperNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $arr["devepNote"] = DB::table('developernote as dvn_id')
                            ->join('developernoteticketcreators as dvc_id','dvc_id.id','=','created_by')
                            ->join('developernotedeveloper as dvd_id','dvd_id.id','=','Developer')
                            ->join('developernotestatus as dvs_id','dvs_id.id','=','dvn_id.status')
                            ->select('ticketNo','title','task_no','dvn_id.id','dvc_id.name as creator','dvd_id.name as developer','dvs_id.status as dn_status')
                            ->where('flag','!=','0')
                            ->get();

        return view('backend.developer_note.index')->with($arr);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["developer"] = developer_note_developer::all();
        $arr["developerList"] = developer_note_developer::all();
        $arr["Testing"] = Developer_note_testers::all();
        $arr["creator"] = developer_note_creators::all();
        $arr["status"] = developer_note_status::all();
        return view('backend.developer_note.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, developer_note $DeveloperNoteCount)
    {
        $DeveloperNoteCount->ticketNo     = $request->ticketNo;
        $DeveloperNoteCount->title        = $request->title;
        $DeveloperNoteCount->task_no      = $request->task_no;
        $DeveloperNoteCount->Developer    = $request->Developer;
        $DeveloperNoteCount->description  = $request->description;
        $DeveloperNoteCount->created_by   = $request->created_by;
        $DeveloperNoteCount->updated_by   = $request->updated_by;
        $DeveloperNoteCount->tester       = $request->tester;
        $DeveloperNoteCount->test_review  = $request->test_review;
        $DeveloperNoteCount->status       = $request->status;
        $DeveloperNoteCount->flag         = "1";

        $DeveloperNoteCount->save();

        return redirect('DeveloperNoteCount')->with('message','Successfully Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $arr["developNote"] = developer_note::where('id',$id)->first();
        $arr["developer"] = developer_note_developer::all();
        $arr["developerList"] = developer_note_developer::all();
        $arr["Testing"] = Developer_note_testers::all();
        $arr["creator"] = developer_note_creators::all();
        $arr["status"] = developer_note_status::all();

        return view('backend.developer_note.view')->with($arr);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(developer_note $DeveloperNoteCount)
    {
        $arr["developNote"] = $DeveloperNoteCount;
        $arr["developer"] = developer_note_developer::all();
        $arr["developerList"] = developer_note_developer::all();
        $arr["Testing"] = Developer_note_testers::all();
        $arr["creator"] = developer_note_creators::all();
        $arr["status"] = developer_note_status::all();

        return view('backend.developer_note.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, developer_note $DeveloperNoteCount)
    {
        $DeveloperNoteCount->ticketNo     = $request->ticketNo;
        $DeveloperNoteCount->title        = $request->title;
        $DeveloperNoteCount->task_no      = $request->task_no;
        $DeveloperNoteCount->Developer    = $request->Developer;
        $DeveloperNoteCount->description  = $request->description;
        $DeveloperNoteCount->created_by   = $request->created_by;
        $DeveloperNoteCount->updated_by   = $request->updated_by;
        $DeveloperNoteCount->tester       = $request->tester;
        $DeveloperNoteCount->test_review  = $request->test_review;
        $DeveloperNoteCount->status       = $request->status;

        $DeveloperNoteCount->save();

        return redirect('DeveloperNoteCount')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        developer_note::destroy($id);
        return redirect('DeveloperNoteCount')->with('message','Successfully Deleted');
    }
}
