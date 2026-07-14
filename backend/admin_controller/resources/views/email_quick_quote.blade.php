
Hi Micromarketing Australia Team,</br>
<p>You have a new enquiry.</p>

<p>Requested Person Name           : {{$data['qqr_client']}}</p>
<p>Requested Person Email          : {{$data['qqr_client_email']}}</p>

@if($pro_code_show != "OFF")
    <p>Requested Product Code          : {{$data['qqr_pro_code']}} <a href="https://microaustralia.com.au/product-detail/{{$data['qqr_pro_seo']}}">Link</a></p>
@endif
@if($ref_code_show != "OFF")
    <p>Requested Product Ref Code          : {{$reference_code}} <a href="https://microaustralia.com.au/product-detail/{{$data['qqr_pro_seo']}}">Link</a></p>
@endif
<p>Requested Product Name          : {{$data['qqr_pro_name']}} <a href="https://microaustralia.com.au/product-detail/{{$data['qqr_pro_seo']}}">Link</a></p>
<p>Requested Quantity              : {{$data['qqr_qty']}}</p>
<p>Requested Print Color           : {{$data['qqr_print_color']}}</p>
<p>Requested Person Company        : {{$data['qqr_company']}}</p>
<p>Requested Person State          : {{$data['qqr_state']}}</p>
<p>Requested Person Contact Number : {{$data['qqr_contact']}}</p>
<p>Comments                        : {{$data['qqr_comments']}}</p>
