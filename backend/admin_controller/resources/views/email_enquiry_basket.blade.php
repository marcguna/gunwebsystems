<!DOCTYPE html>
<html>
<title>Enquiry Basket Quote Requested</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<body>


<div>
    <h2>Enquiry Basket Quote Requested</h2>

    <h4>Dear {{$data2->ebd_name}},</h4>

    <p>Thank you for submitting an enquiry. One of our sales staff will be in contact with you shortly to discuss your enquiry and provide a quote.</p>


        <p>Name :  {{$data2->ebd_name}}</p>
        <p>Email : {{$data2->ebd_email}}</p>
        <p>State : {{$data2->ebd_state}}</p>
        <p>Company : {{$data2->ebd_company}}</p>
        <p>Contact : {{$data2->ebd_contact}}</p>
        <p>Address :{{$data2->ebd_address}}</p>
        <p>Quote Date : {{Carbon\Carbon::parse($data2->ebd_cart)->format('d-m-Y')}}</p></br>
        
        <p>Upload Logo : <a href="{{asset("public/new_logo_enquiry/".$data2->ebd_new_logo)}}" download>Download</a></p></br>

    <table style="border: 1px solid #000000; width: 100%!important;border-collapse: collapse;" border="1">
        <tr style="border:1px solid #000000;">
            <th>Quote Number</th>
            @if($pro_code_show != "OFF")<th style="max-width:100px;">Product Code</th>@endif
            @if($ref_code_show != "OFF")<th style="max-width:100px;">Product Ref Code</th>@endif
            <th style="max-width:100px;">Product Name</th>
            <th style="max-width:100px;">Print Colours</th>
            <th style="max-width:100px;">QTY</th>
            <th style="max-width:100px;">Required By</th>
            <th style="max-width:100px;">Required Notes</th>
        </tr>
        @foreach($data as $cartDetail)

        <tr style="border:1px solid #000000;width: 100%!important;text-align: center;">
            <td>{{$cartDetail->qn_number}}</td>
            @if($pro_code_show != "OFF")<td style="max-width:100px;">{{$cartDetail->eb_pro_code}} <a href="https://microaustralia.com.au/product-detail/{{$cartDetail->eb_pro_seo}}">Link</a></td>@endif
            @if($ref_code_show != "OFF")<td style="max-width:100px;">{{$reference_code}} <a href="https://microaustralia.com.au/product-detail/{{$cartDetail->eb_pro_seo}}">Link</a></td>@endif
            <td style="max-width:100px;">{{$cartDetail->eb_pro_name}} <a href="https://microaustralia.com.au/product-detail/{{$cartDetail->eb_pro_seo}}">Link</a></td>
            <td style="max-width:100px;">{{$cartDetail->eb_print_colours}}</td>
            <td style="max-width:100px;">{{$cartDetail->eb_pro_qty}}</td>
            <td style="max-width:100px;">{{$cartDetail->eb_requiredby}}</td>
            <td style="max-width:100px;">{{$cartDetail->eb_notes}}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
