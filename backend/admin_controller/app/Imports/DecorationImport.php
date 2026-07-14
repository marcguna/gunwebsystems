<?php

namespace App\Imports;

use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

use App\Decoration;
use App\Decoration_Price;

class DecorationImport implements ToModel,WithHeadingRow
{
    /**
    * @param array $row
    */
    
    private $dataImport=null;
    
    public function __construct($dataImport)
    {
        $this->dataImport=$dataImport;
    }

    public function model(array $row)
    {
        $rowNumber = array_values($row);
        

            /*----- Begin Trendz Decoration Inserting Query -----*/
            
            $selectDeco = Decoration::where('deco_print_type',$rowNumber[0])->first();
            
            //dd($selectDeco);
            
            if(empty($selectDeco))
            {
                //dd($selectDeco->deco_print_type);
                $insert_data[] = array(
                    'deco_print_type'           => $rowNumber[0],
                    'deco_supp_code'            => $rowNumber[23],
                    'deco_name'                 => $rowNumber[1],
                    'deco_logo_setup_charge'    => $rowNumber[5],
                    'deco_main_type'            => $rowNumber[2],
                    'deco_is_main_type'         => "0",
                    'deco_priority'             => $rowNumber[3],
                    'deco_rank'                 => $rowNumber[4],
                    'deco_is_shown_to_clients'  => $rowNumber[6],
                );
        
                if(!empty($insert_data))
                {
                    DB::table('decoration')->insert($insert_data);
                }
        
                /*----- End Trendz Decoration Inserting Query -----*/
        
                /*------  Begin Trendz Decoration Quantity Break assigning query ------*/
                
                $qtyIndexCount = 7;
                $priIndexCount = 8;
                for($q=1;$q<=8;$q++)
                {
                    $insertQty[] = array(
                        'decp_print_type'     => $rowNumber[0],
                        'decp_prod_code'      => $rowNumber[2],
                        'decp_supp_code'      => $rowNumber[23],
                        'decp_qty_break_leve' =>  $q,
                        'decp_quantity'       => $rowNumber[$qtyIndexCount],
                        'decp_price'          => $rowNumber[$priIndexCount],
                    );
                    $qtyIndexCount+=2;
                    $priIndexCount+=2;
                }
        
                if(!empty($insertQty))
                {
                    DB::table('decoration_price')->insert($insertQty);
                }
                
                /*------  End Trendz Decoration Quantity Break assigning query ------*/
            }else
            {
                
                DB::table('decoration_price')->where('decp_print_type',$rowNumber[0])->delete();
                
                Decoration::where('deco_print_type', '=', $rowNumber[0])
                ->update([
                    'deco_supp_code'            => $rowNumber[23],
                    'deco_name'                 => $rowNumber[1],
                    'deco_logo_setup_charge'    => $rowNumber[5],
                    'deco_main_type'            => $rowNumber[2],
                    'deco_is_main_type'         => "0",
                    'deco_priority'             => $rowNumber[3],
                    'deco_rank'                 => $rowNumber[4],
                    'deco_is_shown_to_clients'  => $rowNumber[6],
                ]);
                
                $qtyIndexCount = 7;
                $priIndexCount = 8;
                for($q=1;$q<=8;$q++)
                {
                    $insertQty[] = array(
                        'decp_print_type'     => $rowNumber[0],
                        'decp_prod_code'      => $rowNumber[2],
                        'decp_supp_code'      => $rowNumber[23],
                        'decp_qty_break_leve' =>  $q,
                        'decp_quantity'       => $rowNumber[$qtyIndexCount],
                        'decp_price'          => $rowNumber[$priIndexCount],
                    );
                    $qtyIndexCount+=2;
                    $priIndexCount+=2;
                }
        
                if(!empty($insertQty))
                {
                    DB::table('decoration_price')->insert($insertQty);
                }
            }

    }
}
