<!DOCTYPE html>
<html>
<title>Midnight Cron Status Update</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<body>

<div>
    <h2>Cron Product update failier report (PromoWeb) </h2>

    <table style="border: 1px solid #000000; width: 100%!important;border-collapse: collapse;">
        <tr style="border:1px solid #000000;">
            <th>No</th>
            <th>Supplier</th>
            <th>Records</th>
            <th>Function</th>
            <th>Job Type</th>
            <th>Status</th>
        </tr>
        @foreach($data as $cartDetail)

        <tr style="border:1px solid #000000;width: 100%!important;text-align: center;">
            <td>{{$cartDetail->qn_number}}</td>
            <td>{{$cartDetail->eb_pro_code}} <a href="https://promowebsites.com.au/product-detail/{{$cartDetail->eb_pro_seo}}">Link</a></td>
            <td>{{$cartDetail->eb_pro_name}} <a href="https://promowebsites.com.au/product-detail/{{$cartDetail->eb_pro_seo}}">Link</a></td>
            <td>{{$cartDetail->eb_decoration}}</td>
            <td>{{$cartDetail->eb_requiredby}}</td>
            <td>{{$cartDetail->eb_notes}}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
