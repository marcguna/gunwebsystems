<!DOCTYPE html>
<html>
<head>
    <title>Page Title</title>
    <style>
        #invoice{
            padding: 30px;
        }

        .invoice {
            position: relative;
            background-color: #FFF;
            min-height: 680px;
            padding: 15px;
        }

        .invoice header {
            padding: 10px 0;
            margin-bottom: 20px;
        }

        .invoice .company-details {
            text-align: left;
            margin-top: -20%;
            font-size: 12px;
        }

        .invoice .company-details .name {
            margin-top: 0;
            margin-bottom: 0;
        }

        .invoice .contacts {
            margin-bottom: 20px;
        }

        .invoice .invoice-to {
            text-align: left;
        }

        .invoice .invoice-to .to {
            margin-top: 0;
            margin-bottom: 0;
        }

        .invoice .invoice-details {
            text-align: right;
            margin-top: -8%;
        }

        .invoice .invoice-details .invoice-id {
            margin-top: 0;
            color: #3989c6;
        }

        .invoice main {
            padding-bottom: 50px;
        }

        .invoice main .thanks {
            margin-top: -100px;
            font-size: 2em;
            margin-bottom: 50px;
        }

        .invoice main .notices {
            padding-left: 6px;
            border-left: 6px solid #3989c6;
        }

        .invoice main .notices .notice {
            font-size: 1.2em;
        }

        .invoice table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px;
            font-size: 14px !important;
        }

        .invoice table td,.invoice table th {
            padding: 15px;
            background: #eee;
            border-bottom: 1px solid #fff;
        }

        .invoice table th {
            white-space: nowrap;
            font-weight: 400;
            font-size: 16px;
        }

        .invoice table td h3 {
            margin: 0;
            font-weight: 400;
            color: #3989c6;
            font-size: 1.2em;
        }

        .invoice table .qty,.invoice table .total,.invoice table .unit {
            text-align: right;
            font-size: 1.2em;
        }

        .invoice table .no {
            color: #fff;
            font-size: 12px;
            background: #3989c6;
        }

        .invoice table .unit {
            background: #ddd;
        }

        .invoice table .total {
            background: #3989c6;
            color: #fff;
        }

        .invoice table tbody tr:last-child td {
            border: none;
        }

        .invoice table tfoot td {
            background: 0 0;
            border-bottom: none;
            white-space: nowrap;
            text-align: right;
            padding: 10px 20px;
            font-size: 1.2em;
            border-top: 1px solid #aaa;
        }

        .invoice table tfoot tr:first-child td {
            border-top: none;
        }

        .invoice table tfoot tr:last-child td {
            color: #3989c6;
            font-size: 1.4em;
            border-top: 1px solid #3989c6;
        }

        .invoice table tfoot tr td:first-child {
            border: none;
        }

        .invoice footer {
            width: 100%;
            text-align: center;
            color: #777;
            border-top: 1px solid #aaa;
            padding: 8px 0;
        }

        @media print {
            .invoice {
                font-size: 11px!important;
                overflow: hidden!important;
            }

            .invoice footer {
                position: absolute;
                bottom: 10px;
                page-break-after: always;
            }

            .invoice>div:last-child {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>

<div id="invoice">

    <div class="invoice overflow-auto">
        <div style="min-width: 600px">
            <header>
                <div class="row">
                    <div class="col">
                        <a target="_blank" href="#">
                            <!--<img src="frontend_assets/images/1899212.jpg" data-holder-rendered="true" style="width: 150px;margin-left: 78%;"/>-->
                        </a>
                    </div>
                    <div class="col company-details">
                        <div>Address: Suite 1, First Floor, 4A Campbell Cres, Terrigal NSW 2260</div>
                        <div>Mailing Address: Suite 1, First Floor, 4A Campbell Cres, Terrigal NSW 2260</div>
                        <div>help@gunwebsystems.com.au</div>
                        <div>+61 02 4302 0160</div>
                    </div>
                </div>
            </header>
            <main>
                <div class="row contacts">
                    <div class="col invoice-to">
                        <div class="text-gray-light">INVOICE TO:</div>
                        <h2 class="to">{{$orderDeatils->qn_number}}</h2>
                    </div>
                    <div class="col invoice-details">
                        <div class="date">Request Person Details: </div>
                        <div class="date">{{$orderDeatils->ebd_company}}</div>
                        <div class="date">{{$orderDeatils->ebd_name}}</div>
                        <div class="date">{{$orderDeatils->ebd_contact}}</div>
                        <div class="date">{{$orderDeatils->ebd_email}}</div>
                    </div>
                </div>
                <table border="0" cellspacing="0" cellpadding="0">
                    <thead>
                    <tr>
                        <th class="text-left">Product Code</th>
                        <th class="text-left">Supplier</th>
                        <th class="text-right">Product Name</th>
                        <th class="text-right">Print Colours</th>
                        <th class="text-right">QTY</th>
                        <th class="text-right">Price</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($orderBasket as $ob)
                        <tr>
                            <td class="no">{{$ob->eb_pro_code}}</td>
                            <td class="text-left">
                                {{$ob->supp_name}}
                            </td>
                            <td class="text-left">
                                {{$ob->eb_pro_name}}
                            </td>
                            <td class="text-left">
                                {{$ob->eb_print_colours}}
                            </td>
                            <td class="unit">{{$ob->eb_pro_qty}}</td>
                            <td class="total">${{$ob->eb_pro_price}}</td>
                        </tr>
                       
                            <tr>
                                <td>Required by</td>
                                <td colspan="5">{{$ob->eb_requiredby}}</td>
                            </tr>
                            <tr>
                                <td>Notes</td>
                                <td colspan="5">{{$ob->eb_notes}}</td>
                            </tr>
                    @endforeach
                        


                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="2"></td>
                        <td colspan="3">Sub-Total :</td>
                        <td>${{$orderDeatils->ebd_sub_tot}}</td>
                    </tr>
                    
                    <tr>
                        <td colspan="2"></td>
                        <td colspan="3">Total :</td>
                        <td>${{$orderDeatils->ebd_total}}</td>
                    </tr>

                    </tfoot>
                </table>

            </main>
            <footer>
                    <div style="font-weight: bold;text-align: left;color: #000000;"> Payment : {{$orderDeatils->ebd_payment_type}} </br></div>
                    <div style="font-weight: bold;text-align: left;color: #000000;"> Transaction ID : {{$orderDeatils->ebd_transaction_id}} </br></div>
                    <div style="font-weight: bold;text-align: left;color: #000000;"> Payment Status : {{$orderDeatils->ebd_payment_status}} </br></div>
            </footer>
        </div>
        <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
        <div></div>
    </div>
</div>

</body>
</html>
