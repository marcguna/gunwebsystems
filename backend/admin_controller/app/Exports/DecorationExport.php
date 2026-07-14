<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\DB;

use App\Decoration;
use App\Decoration_Price;

class DecorationExport implements FromCollection,WithHeadings
{

    public function headings(): array
    {
        // TODO: Implement headings() method.
        return [
            "Decoration code",
            "Decoration name",
            "Main decoration",
            "Priority",
            "Rank",
            "Setup Charge",
            "Shown_to_clients",
            "A2",
            "B2",
            "A3",
            "B3",
            "A4",
            "B4",
            "A5",
            "B5",
            "A6",
            "B6",
            "A7",
            "B7",
            "A8",
            "B8",
            "A9",
            "B9",
            "SUP",
            "Show Calc",
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $deco = DB::table('decoration')
                        ->join('decoration_price','decp_print_type','=','deco_print_type')
                        ->select('deco_print_type','deco_name','deco_prod_code','deco_priority','deco_rank','deco_logo_setup_charge','deco_is_shown_to_clients','decp_quantity','decp_price','deco_supp_code')
                        ->where('deco_flag','=','1')->orderBy('deco_print_type','ASC')->get();

        $i=0;
        $j=0;
        $pcode="";
        $qtyCount=8;
        $breakPrice=9;

        foreach ($deco as $key=>$value)
        {

            if ($pcode != $value->deco_print_type) {

                $deco_one [$i][0] = $value->deco_print_type;
                $deco_one [$i][1] = $value->deco_name;
                $deco_one [$i][2] = $value->deco_prod_code;
                $deco_one [$i][3] = $value->deco_priority;
                $deco_one [$i][4] = $value->deco_rank;
                $deco_one [$i][5] = $value->deco_logo_setup_charge;
                $deco_one [$i][6] = $value->deco_is_shown_to_clients;

                $deco_one [$i][$qtyCount]=$value->decp_quantity;
                $deco_one [$i][$breakPrice]=$value->decp_price;

                $pcode=$value->deco_print_type;
                $qtyCount = $qtyCount + 2;
                $breakPrice = $breakPrice + 2;
                $j = $i;
                $i++;

            } else {
                    $deco_one [$j][$qtyCount]=$value->decp_quantity;
                    $deco_one [$j][$breakPrice]=$value->decp_price;

                $qtyCount = $qtyCount + 2;
                $breakPrice = $breakPrice + 2;

            }

        }

        return collect($deco_one);
    }

}
