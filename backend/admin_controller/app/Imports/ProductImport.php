<?php

namespace App\Imports;



use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

use App\product;
use App\product_line;
use App\quantity_break;
use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;
use App\supplier;
use App\Decoration;
use App\printed_type;
use App\from_price_temp;
use App\category_assign;

use App\sample_product;



class ProductImport implements ToModel,WithHeadingRow
{

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    private $rowCount = 0;


    public function model(array $row)
    {
        // Row fecting begin
        
        ++$this->rowCount;
        
        //$totCount = count(array($row));
        $rowNumber = array_values($row);

        $datafileRecord[] = array(
            'supplier' => $rowNumber[0],
            'Expr1001' => $rowNumber[1],
            'Item' => $rowNumber[2],
            'Name' => $rowNumber[3],
            'Long_Description' => $rowNumber[4],
            'Item_Colour' => $rowNumber[5],
            'Item_Size' => $rowNumber[6],
            'Q1' => $rowNumber[7],
            'P1' => $rowNumber[8],
            'Q2' => $rowNumber[9],
            'P2' => $rowNumber[10],
            'Q3' => $rowNumber[11],
            'P3' => $rowNumber[12],
            'Q4' => $rowNumber[13],
            'P4' => $rowNumber[14],
            'Q5' => $rowNumber[15],
            'P5' => $rowNumber[16],
            'Q6' => $rowNumber[17],
            'P6' => $rowNumber[18],
            'Q7' => $rowNumber[19],
            'P7' => $rowNumber[20],
            'Q8' => $rowNumber[21],
            'P8' => $rowNumber[22],
            'Made_of' => $rowNumber[23],
            'Sub_Catergory' => $rowNumber[24],
            'Isprinted1' => $rowNumber[25],
            'printtype' => $rowNumber[26],
            'Expr107' => $rowNumber[27],
            'image' => $rowNumber[28],
            'img2' => $rowNumber[29],
            'img3' => $rowNumber[30],
            'itemsinset' => $rowNumber[31],
            'iteminbox' => $rowNumber[32],
            'boxdim1' => $rowNumber[33],
            'boxdim2' => $rowNumber[34],
            'Expr1035' => $rowNumber[35],
            'boxdim3' => $rowNumber[36]
        );

        if(!empty($datafileRecord))
        {
            DB::table('product_details')->insertOrIgnore($datafileRecord);
        }
        
    }

}
