<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DecorationImport;
use App\Imports\SubDecorationImport;
use App\Exports\DecorationExport;

use App\Decoration;
use App\Decoration_Price;

class DecoBulkUploadController extends Controller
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
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $import = new DecorationImport($request->deco_data_type);

        $DecorationCount = Excel::toArray($import, $request->file('deco_bulk_upload'));
        $totDecoCount = count($DecorationCount[0]);
        
        //$supplier = $DecorationCount[0][0]["supplier"];
        
        /*------ Begin DELETE Products with Supplier wise -------*/
            
            // DB::table('decoration')->delete();
            // DB::table('decoration')->delete();

        /*------ End DELETE Products with Supplier wise -------*/
        
        Excel::import($import, $request->file('deco_bulk_upload'));
        return redirect()->back()->with(['Success'=>'Excel File Successfully Uploaded','RowCount'=>$totDecoCount]);
        
    }
    
    public function subDecoImport(Request $request)
    {
        
        $import = new SubDecorationImport($request->deco_data_type);

        $DecorationCount = Excel::toArray($import, $request->file('deco_bulk_upload'));
        $totDecoCount = count($DecorationCount[0]);
        
        //$supplier = $DecorationCount[0][0]["supplier"];
        
        /*------ Begin DELETE Products with Supplier wise -------*/
            
            DB::table('decoration')->delete();
            DB::table('decoration')->delete();

        /*------ End DELETE Products with Supplier wise -------*/
        
        Excel::import($import, $request->file('deco_bulk_upload'));
        return redirect()->back()->with(['Success'=>'Excel File Successfully Uploaded','RowCount'=>$totDecoCount]);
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function DecoBulkExport()
    {
        $decoration = new DecorationExport;
        return Excel::download($decoration,'Decoration.csv');
    }

}
