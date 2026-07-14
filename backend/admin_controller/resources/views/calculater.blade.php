
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no" />
    <title>customCal</title>
    
    @php $url = explode('/',request()->url()); @endphp
    
    <link rel="canonical" href="https://promowebsites.com.au/{!! $url[3] !!}">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.19.0/axios.min.js" integrity="sha256-S1J4GVHHDMiirir9qsXWc8ZWw74PHHafpsHp5PXtjTs=" crossorigin="anonymous"></script>

    <!-- CSS alertify js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme alertify js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
    <!-- JavaScript alertify -->
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <!--<link rel="stylesheet" href="{{asset('assets/bootstrap/css/bootstrap.min.css')}}" />-->
    <link rel="stylesheet" href="{{asset('assets/bootstrap/css/custom.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/mystyle.css')}}" />
    <script src="{{asset('assets/vue/vue.min.js')}}" ></script>
    
    <style>
        ul.nav.nav-tabs a {
    font-size: 17px;
}
.container {
    text-align: left;
}
p {
    max-width: initial !important;
}

.additionaDecAddBtn {
    width: 100px;
    height: 30px;
    border-radius: 6px;
}

.addOtherChargeBtn {
    width: 40%;
    height: 30px;
    margin-top: 6px;
    border-radius: 6px;
}

#decTable th {
    color: #000 !important;
    background-color: #f9f9f9;
}
#decTable td {
    color: #000 !important;
    background-color: #f9f9f9;
}
    </style>
</head>

<body style="font-size: 14px;border-radius: 10px; margin:5px;" onload="">

@foreach($suppResult as $sT)
@endforeach
{{--{{ var_dump($sT->supp_margin) }}--}}
@foreach($sysMasterResult as $sMR)
@endforeach

@foreach($sysMasterResultDecMUp as $sMRDM)
@endforeach

@foreach($sysMasterResultLogoSUp as $sMRLS)
@endforeach

@foreach($sysMasterResultTaxRate as $sMRTR)
@endforeach

@foreach($sysMasterResultFreight as $sMRF)
@endforeach

@foreach($sysMasterResultFreightPer as $sMRFP)
@endforeach

<form action="{{route('EnquiryBasket')}}" method="POST" >
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <div class="container" id="myCalculator" >
        <div class="row topTwoRow">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Product Name</label></div>
    
            <div class="col-md-6 col-lg-4">
                <input type="text" class="form-control-lg" id="txtProductName" value="{{$productResult->product_name}}" />
                <input type="text" class="form-control-lg" id="txtProductSupp" value="{{$productResult->prod_supplier_code}}" />
            </div>
    
                <div class="col"><label class="col-form-label">Code: {{$pId}} </label></div>
        </div>
    </div>
    <div class="container">
        <div class="row topTwoRow">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Product Desc</label></div>
            <div class="col-md-6 col-lg-6"><textarea class="form-control-lg" id="txtProductDec">{{$productResult->prod_long_description}}</textarea></div>
            <div class="col-lg-3"><button class="btn btn-primary" type="button" style="font-size: 14px;">SUPPLIER INFO</button></div>
        </div>
    </div>
    
    <div class="container">
        <div class="row otherRows" id="QTYLevel">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Load Price from Product Qty Level<br /></label></div>
            <div class="col-md-6"><select style="border-radius: 5px;" id="qtyLevel" name="cus_calc_qty" @change="changeQtyLevel($event)">
    {{--                <optgroup label="QTY LeMarkup Ratevel">--}}
                        <option :level="0" :qty="0" :price="0">QTY Level</option>
                        <option v-for="QL in qtyLevel" :level="QL.level"  :qty="QL.qty" :price="QL.price">@{{ QL.qty }}</option>
                    </optgroup>
                </select>
                <button type="button" class="btn btn-primary" id="reset_page_data">RESET DATA</button>
            </div>
            <p><span>Selected QTY Level: @{{ selectedqtyLevel  }}-{{$dId}}</span></p>
        </div>
    </div>
    <div class="container">
        <div class="row otherRows" >
            <div class="col-md-3"><label class="col-form-label">Markup Rate</label></div>
    
            <div class="col-md-3 col-lg-4 col-xl-5">
                <input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" id="txtSupMargin" value="{{$sT->supp_margin}}"   @keyup="supMarginChange($event)"/>
                <input type="hidden" id="txtSupMarginHidden" value="{{$sT->supp_margin}}" />
            </div>
            <div class="col-md-3 col-lg-3 col-xl-3 MarginPerc1">
                <select id="marginPerc1" style="border-radius: 5px;" @change="changeMarginPerc1($event)">
                    <optgroup label="Margin">
                      <option v-for="i in 100" :value='i'>@{{i}}</option>
                    </optgroup>
                </select><label>%</label>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row otherRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Quantity</label></div>
            <div class="col-md-6"><input type="text" id="txtQuantity" style="border: 1px solid #b1a2a2;border-radius: 5px;" value="1" @keyup="changeQuantity()"/></div>
        </div>
        <div class="row otherRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Item Cost</label></div>
            <div class="col-lg-3 col-xl-3">
                <input type="text" id="txtItemCost" @keyup="costChange($event)" style="border: 1px solid #b1a2a2;border-radius: 5px;" />
                <input type="hidden" id="txtItemCostHidden" style="border: 1px solid #b1a2a2;border-radius: 5px;" />
            </div>
            <div class="col-lg-2 col-xl-2"><label class="col-form-label">Discount % </label></div>
            <div class="col-xl-4"><input id="discountTxt" type="text" @keyup="generateDiscountAmount($event)" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
        </div>
    </div>
    <div class="container">
        <div class="row otherRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Items Marked up</label></div>
            <div class="col-lg-3" style="border-radius: 5px;border: 1px none #b1a2a2 ;"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" id="txtItemMarkUp" disabled /></div>
            <div class="col-lg-1"></div>
            <div class="col-lg-3"></div>
        </div>
    </div>
    <div class="container">
        <div class="row groupRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Freight</label></div>
            <div class="col-md-6 col-lg-3"><input id="txtFreight" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled  /><label>(Unit)</label></div>
            <div class="col-lg-2"><label class="col-form-label">Freight cost in $</label></div>
            <div class="col"><input id="txtFreightCost" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" @keyup="changeFreightCost($event)"/><label>(Total)</label></div>
        </div>
    </div>
    <div class="container">
        <div class="row groupRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Freight with Markup</label></div>
            <div class="col-lg-3"><input id="txtFeightWithMarkup" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
            <div class="col-lg-2"><label class="col-form-label">Freight Sell      $</label></div>
            <div class="col"><input id="txtFreightSell" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Total)</label></div>
        </div>
    </div>
    <div class="container">
        <div class="row groupRows" id="FreightMarginPerc">
            <div class="col-md-6 col-lg-3"></div>
            <div class="col-md-6 col-lg-4"><input id="txtFreightMarkup" @keyup="changeFreightMarkUp($event)" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" value="{{$sMR->sysm_value}}" /><label>Markup for Freight</label></div>
            <div class="col-lg-1"></div>
            <div class="col" ><select id="FreightMargin"  style="border-radius: 5px;" @change="changeFreightMarginPerc($event)">
    
                        <option :value="0">Margin</option>
                        <option v-for="j in 100" :value='j'>@{{j}}</option>
    
                </select><label>%</label></div>
        </div>
    </div>
    <div class="container" id="decorationTable">
        <div class="row otherRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Decoration Type</label></div>
            <div class="col-md-6 col-lg-9">
                <div id="decTabs">
                    <ul role="tablist" class="nav nav-tabs">
                        <li role="presentation" id="decDefaultTabDiv" class="nav-item"><a id="decDefaultTab" role="tab" data-toggle="tab" class="nav-link active" href="#tab-1" style="color: var(--blue);">Selected List</a></li>
                        <li role="presentation" class="nav-item"><a role="tab" id="decorationTabs_2" data-toggle="tab" class="nav-link" href="#tab-2">Import Decoration</a></li>
                        <li role="presentation" class="nav-item"><a role="tab" id="decorationTabs_3" data-toggle="tab" class="nav-link" href="#tab-3">Add New</a></li>
                    </ul>
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="tab-1">
    {{--                        <p>Content for tab 1.</p>--}}
                            {{--/*---------- Tab-1 Start -----------*/--}}
                            <table class="table table-striped table-bordered" id="decTable">
                                <thead>
                                <tr>
                                    <th scope="col">Decoration</th>
                                    <th scope="col">Unit Cost</th>
                                    <th scope="col">Setup</th>
                                    <th scope="col">Edit</th>
                                    <th scope="col">Remove</th>
                                </tr>
                                </thead>
                                <tbody id="decInner">
                                <!--<tr>
                                    <th scope="row">1</th>
                                    <td><input type="text" id="unitCost[]" value="" disabled></td>
                                    <td><input type="text" id="setUpCharge[]" value="" disabled></td>
                                    <td><a href="#">Edit</a></td>
                                    <td><a href="#">Delete</a></td>
                                </tr>-->
                                </tbody>
                            </table>
                            {{--/*---------- Tab-1 End-----------*/--}}
    
                            <!--decoration price finalized-->
                            <input type="hidden" id="totalDecorationPrices" />
                            <input type="hidden" id="totalDecorationSetupPrice" />
                            <!--<input type='hidden' id='decTableRowCounter' value='0' />-->
                            <!--<button type="button" class="btn btn-primary" id="finalizedDecorationPriceAndSetup" style="display: none;">Finaliz the Decoration</button>-->
    
                        </div>
                        <div role="tabpanel" class="tab-pane" id="tab-2">
                            <div class="mainDecSelect">
                                <input type="ds" id="decorationCode" value="{{ $product->prod_decoration_type }}" style="display: none;" />
                                <textarea id="decorationListString" style="display: none;" >{{ $decorationlistString_cus_calc }}</textarea>
                                <h5>Select a Decoration</h5>
                                <select name="decoration" id="decoration_calc">
                                    <option value="">Select a decoration</option>
                                    <option v-for="DL in decorationList" :label="DL.Label" :value="DL.code">@{{ DL.Label }}</option>
                                </select>
                                <button type="button" class="additionaDecAddBtn" id="addAdditionalDecBtn" >
                                    ADD
                                </button>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane" id="tab-3">
                            <div class="mainDecSelect">
                                <h5>Add Other Charges</h5>
                                <label for="">Supplier Reference:</label>
                                <select name="decoration_sup" id="decoration_sup" >
                                    <option value="">Select a decoration</option>
                                    <option v-for="DL in decoration_sup" :label="DL.Label" :value="DL.code">@{{ DL.Label }}</option>
                                </select>
                                <br>
                                <label for="">Description or Item Name:</label>
                                <input type="text" id="dec_name" >
                                <br>
                                <label for="">Unit Value:</label>
                                <input type="number" id="unitValue" value="0.00" />
                                <br>
                                <label for="">Flat Charge:</label>
                                <input type="number" id="flatCharge" value="0.00" /><span>(for all quantities)</span>
                                <br>
                                <!--<button type="button" id="add_other_changes" >ADD OTHER CHARGES</button>-->
                                <button type="button" class="addOtherChargeBtn" id="newCustomDecorationCreation" >ADD OTHER CHARGES</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row otherRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Decoration Total</label></div>
            <div class="col-md-6 col-lg-3"><input type="text" id="decTotalTxtDis" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /></div>
        </div>
        <div class="row otherRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Decoration Marked up</label></div>
            <div class="col-md-6 col-lg-3 col-xl-3"><input type="text" id="decMarkUpTxtDis" style="border: 1px solid #b1a2a2;border-radius: 5px;" value="0" disabled /></div>
            <div class="col-lg-2 col-xl-2"><label class="col-form-label">Markup for Decoration</label></div>
            <div class="col-lg-2 col-xl-2" style="padding-left: 0;"><input type="text" id="decoratioMarkUpTxt" name="decoratioMarkUpTxt" @keyup="changeDecMarkVue()" value="" style="border: 1px solid #b1a2a2;border-radius: 5px;"  /></div>
            <div class="col MarginPerc3"><select name="decoratioMarkUpPerc" id="decoratioMarkUpPerc" style="border-radius: 5px;" @change="changeDecPerc();">
                    <optgroup label="Margin">
                        <option v-for="n in 100" :value='n'>@{{n}}</option>
    
                    </optgroup>
                </select><label>%</label></div>
        </div>
    </div>
    <div class="container">
        <div class="row groupRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Logo Setup</label></div>
            <div class="col-md-6 col-lg-3"><input id="logoSetUpUnitTxtDis" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
            <div class="col-lg-2"><label class="col-form-label">Setup Cost in $</label></div>
            <div class="col"><input type="text" id="setUpCostTotalDis" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Total)</label></div>
        </div>
        <div class="row groupRows">
            <div class="col-md-6 col-lg-3"><label class="col-form-label">Setup with Markup</label></div>
            <div class="col-lg-3"><input id="setUpWithMarkUpTxtDis" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" value="0" disabled /><label>(Unit)</label></div>
            <div class="col-lg-2"><label class="col-form-label">Setup Sell       $</label></div>
            <div class="col"><input id="setUpSellTxtDis" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled/><label>(Total)</label></div>
        </div>
        <div class="row groupRows">
            <div class="col-md-6 col-lg-3"></div>
            <div class="col-md-6 col-lg-4" style="border: 1px solid #b1a2a2;border-radius: 5px;"><input name="setUpMarkUPTxt" id="setUpMarkUPTxt" value="{{$sMRLS->sysm_value}}" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" @keyup="changeSetUpMarkVue()" /><label>Markup for Setup</label></div>
            <div class="col-lg-1"></div>
            <div class="col MarginPerc4">
                <select id="setUpPer" name="setUpPer" @change="changeSetUpPercVue()" style="border-radius: 5px;">
                    <optgroup label="Margin">
                        @for($z=1; $z<=100; $z++)
                        <option  value="{{$z}}">{{$z}}</option>
                        @endfor
                    </optgroup>
                </select><label>%</label></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">Tax Rate</label></div>
            <div class="col-lg-6"><input type="text" id="taxRateTxtDis" value="{{$sMRTR->sysm_value}}" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">Freight Rate</label></div>
            <div class="col-lg-6"><input type="text" id="freightRateTxtDis" value="{{$sMRF->sysm_value}}" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">Ex Sell Price</label></div>
            <div class="col-lg-2"><input id="sellPriceIncTaxTxt_hidden" type="hidden" /><input id="exSellPriceTxt" name="exSellPriceTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
            <div class="col-lg-3"><input type="checkbox" id="updateSellPrice" onclick="updateSellPrice()" /><label>Update Sell Price ?</label></div>
            <div class="col-lg-2"><input id="exSellPriceTotalTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;"  disabled/><label>(Total)</label></div>
            <div class="col"><button class="btn btn-primary" type="button" style="font-size: 14px;" onclick="finalValuesInit_after_recalculate()">Price Re-Cal</button></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">Sell price inc Tax</label></div>
            <div class="col-lg-5"><input id="sellPriceIncTaxTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
            <div class="col-lg-4"><input id="sellPriceIncTaxTotalTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Total)</label></div>
        </div>
        <div class="row"></div>
        <div class="row">
            <div class="col otherRows"><label class="col-form-label"><strong>GP information</strong></label></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">Gross profit</label></div>
            <div class="col-lg-5"><input type="text" name="total_gp_txt" id="total_gp_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">GP %</label></div>
            <div class="col-lg-5"><input type="text" name="gp_percentage_txt" id="gp_percentage_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>%</label></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">GP Info on Product</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_product_unit_txt" id="gp_for_product_unit_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_product_tot_txt" id="gp_for_product_tot_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
            <div class="col-lg-3"><label>Item Unit Cost</label><input type="text" id="unit_cost_text" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">GP info on Decoration</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_decoration_unit_txt" id="gp_for_decoration_unit_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_decoration_tot_txt" id="gp_for_decoration_tot_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
            <div class="col-lg-3"><label>Decoration Unit Cost</label><input type="text" name="decoration_unit_without_margin_txt" id="decoration_unit_without_margin_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">GP info on Freight markup</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_freight_markup_unit_txt" id="gp_for_freight_markup_unit_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_freight_markup_tot_txt" id="gp_for_freight_markup_tot_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
            <div class="col-lg-3"><label>Freight Unit Cost</label><input type="text" name="freight_unit_without_margin_txt" id="freight_unit_without_margin_txt"  style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"><label class="col-form-label">GP info on Logo Setup markup</label></div>
            <div class="col-lg-3"><input type="text" name="gp_for_setup_markup_unit_txt" id="gp_for_setup_markup_unit_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
            <div class="col-lg-3" style="border-radius: 5px;border: 1px none #b1a2a2 ;"><input name="gp_for_setup_markup_tot_txt" id="gp_for_setup_markup_tot_txt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
            <div class="col-lg-3"><label>Setup Unit Cost</label><input type="text" name="setup_unit_without_margin_txt" id="setup_unit_without_margin_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-3"></div>
            <div class="col-lg-3"></div>
            <div class="col-lg-3" style="border-radius: 5px;border: 1px none #b1a2a2 ;"></div>
            <div class="col-lg-3"><label><Strong>Total Item Cost:</Strong></label><input type="text" name="total_item_cost_before_margin_txt" id="total_item_cost_before_margin_txt" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
        </div>
        <div class="row otherRows">
            <div class="col-lg-9"></div>
            <div class="col-lg-3">
                <input type="hidden" name="proCode" value="{{$pId}}" />
                <input type="hidden" name="proSeo" value="{{$product->prod_seo_title}}">
                <button type="submit" class="btn btn-success" name="cus_calc_add_to_cart" >ADD TO ENQUIRY CART</button>
            </div>
        </div><br>
</form>
    <div class="row">
 
        <script type = "text/javascript">
            @foreach($suppResult as $sR)
                @endforeach


                markup = '{{$sR->supp_margin}}'
                varmarginPerc2 = '{{ $sMR->sysm_value }}'
            new Vue({
                el: "#QTYLevel",
                data: {
                    qtyLevel: [

                            @foreach($qtyResult as $qtyTable )
                            @if($qtyTable->quab_quantity !=0)
                        {level: '{{ $qtyTable->quab_quantity_break_level }}', qty: '{{ $qtyTable->quab_quantity }}',price:'{{$qtyTable->quab_price}}' },
                        @endif
                        @endforeach

                    ],
                    selectedqtyLevel: null
//disQuantity: null

                },
                methods: {
                    // multipleHandler: function () {
                    //     //this.changeQtyLevel()
                    //     //this.changeMarginPerc1()
                    //     },
                    changeQtyLevel: function (event) {
                        this.selectedqtyLevel = event.target.options[event.target.options.selectedIndex].getAttribute('level') +"-"+ event.target.options[event.target.options.selectedIndex].getAttribute('qty') +"-"+ event.target.options[event.target.options.selectedIndex].getAttribute('price')
                        quantiry = event.target.options[event.target.options.selectedIndex].getAttribute('qty')
                        Vue.set(txtQuantity, 'value',quantiry )
                        price = event.target.options[event.target.options.selectedIndex].getAttribute('price')
                        Vue.set(txtItemCost, 'value',price )
                        Vue.set(txtItemCostHidden, 'value',price )
                        itemmarkup = price * markup

                        Vue.set(txtSupMargin, 'value', markup)
                        //vmSupMargin = markup
                        Vue.set(txtItemMarkUp, 'value', parseFloat(itemmarkup).toFixed(2))
                        margin = (((itemmarkup-price)/itemmarkup)*100).toFixed(2)
                        setMargin = parseInt(margin)
                        marginPerc1.value = setMargin


                        /*-----------Freight Changes-----------*/
                        varFreightCost = document.getElementById('txtFreightCost').value;
                        varQty = document.getElementById('txtQuantity').value;
                        fMarkup_value = document.getElementById('txtFreightMarkup').value;
                        txtFreightSell.value = (varFreightCost * fMarkup_value).toFixed(2)
                        txtFreight.value = (varFreightCost/varQty).toFixed(2)
                        txtFeightWithMarkup.value = (txtFreightSell.value/varQty).toFixed(2)
                        //console.log(setMargin)

                        // console.log(event.target.options[event.target.options.selectedIndex].getAttribute('qty'));
                    }

                }
            });

            new Vue({
                el: "#decoration_calc",
                data: {
                    decorationList: [
                        @if(sizeof($decorationlist_cus_calc)>0)
                        @foreach($decorationlist_cus_calc as $decoration => $values)
                            {Label: '{{ $values["decoration_name"] }}', code: '{{ $values["decoration_code"] }}'},
                        @endforeach
                        @endif
                    ]
                },
                methods: {
                }
            });

            new Vue({
                el: "#decoration_sup",
                data: {
                    decoration_sup: [
                        @foreach($supplierlist as $supplier )
                            {Label: '{{ $supplier->supp_name }}', code: '{{ $supplier->supp_code }}'},
                        @endforeach
                    ]
                },
                methods: {
                    show: function(){
                        // alert(12);
                    }
                }
            });
        </script>

    </div>

<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="{{asset('assets/bootstrap/js/bootstrap.min.js')}}"></script>
<script type = "text/javascript" src="{{asset('assets/vue/customCalculator.js')}}" ></script>

<script>
    $(document).ready(function() {
    /*---------------------------------*/

        var rate = $("#txtSupMargin").val();
        var markup_decimal_value = rate;
        var hold_value = markup_decimal_value * 100;
        var hold_value2 = hold_value - 100;
        var new_margin_percentate = (hold_value2 / markup_decimal_value).toFixed();

        if (isNaN(rate)) {
            return 0;
        }

        if (!isFinite(rate)) {
            return 0;
        }

        // alert(new_margin_percentate);
        $("#marginPerc1").val(new_margin_percentate);

        /*---------------------------------*/
        /*var rate = $("#txtFreightMarkup").val();
        if(rate != 0){
            var markup_decimal_value = rate;
            var hold_value = markup_decimal_value * 100;
            var hold_value2 = hold_value - 100;
            var new_margin_percentate = (hold_value2 / markup_decimal_value).toFixed();
        } else {
            var new_margin_percentate = "35";
        }

        if (isNaN(rate)) {
            return 0;
        }

        if (!isFinite(rate)) {
            return 0;
        }

        if(new_margin_percentate == 0){
            $("#FreightMargin").val(1);
        } else {
            $("#FreightMargin").val(new_margin_percentate);
        }*/
        $("#FreightMargin").val({{ $sMRFP->sysm_value }});
        update_markup_using_margin_value({{ $sMRFP->sysm_value }}, "txtFreightMarkup");
    });
    
    function update_markup_using_margin_value(obj,obj2){
    	margin_value = parseInt(obj);
    	retail_lavel = 100;
    	buffer_value = retail_lavel - margin_value;
    	markup_percentage = ((retail_lavel / buffer_value)-1);
    	markup_value = isMoney(((100 + markup_percentage*100)/100),2);
    	
    	document.getElementById(obj2).value = markup_value;
    }
</script>

    <script type="text/javascript">
        // Department Change
        $('#qtyLevel').change(function(){
                // Department id
                var qty = $(this).val();
                var pId = "{{$pId}}";
                var dId = "{{$dId}}";
                var suppcode = $("#txtProductSupp").val();
                var qtyLevel = $('option:selected', this).attr('level');
                console.log(qtyLevel);
                
                // decoration markup for level
                $.ajax({
                    // url: "{{ route('calculaterView/decListShow') }}?supplier=" + pId + "&qty=" + qty + "&dId=" + dId,
                    url: "{{ route('calculaterView/decMarginForQtyLevel') }}?supplier="+ suppcode +"&qtyLevel="+ qtyLevel,
                    type: 'get',
                    dataType: 'json',
                    success: function(response)  {
                        // console.log(response);
                        $('#decoratioMarkUpTxt').val(response.decMarginForQtyLevel)
                        decPer = getMarginOutOfMarkup(response.decMarginForQtyLevel);
                        $("#decoratioMarkUpPerc").val(decPer);
                    },
                    error: function(response){
                        // alert(response);
                        console.log(response);
                    }
                });
                
                var decorationListString = $("#decorationListString").val();
                var qtyForDec = $('option:selected', '#qtyLevel').attr('qty');
                var decTableRowCounter = $("#decTableRowCounter").val();
                decorationListString = JSON.parse(decorationListString);
                $('.decInnerEle').remove();
                
                var selectedDecFromList = $("#decorationCode").val().split(",");
                $.ajax({
                    url: "{{ route('calculaterView/decListShow') }}?proId=" + pId + "&qty=" + qty + "&dId=" + selectedDecFromList[0] + "&supplierCode=" + suppcode,
                    type: 'get',
                    dataType: 'json',
                    success: function(response)  {
                        // console.log(response);
                        $('#decInner').html(response.success);
                    },
                    error: function(response){
                        console.log(response);
                    }
                });
                
                // $("#decTableRowCounter").val(decTaybleRowCounter);
                
                addingNewDecToList();
            });
            
        function arraySearchToDecInde(selected_decorations,key,val) {
            var result = "notfound";
            for( var i = 0, len = selected_decorations.length; i < len; i++ ) {
                // return selected_decorations[i]["decoration_code"];
                // return val;
                console.log(val);
                console.log(selected_decorations[i][key]);
                if( String(selected_decorations[i][key]).trim() == String(val).trim() ) {
                    result = i;break;
                } else continue;
            }return result;
        }
        
        function arraySearchToDecPrice(decoration, qty){
            var result = "notfound1";
            for (const [key, value] of Object.entries(decoration)) {
                if(value === qty){
                    result = key;break;
                } else continue;
            }
            return result;
        }
        

        $('#addAdditionalDecBtn').click(function(){
            var decLabel = $('option:selected', '#decoration').attr('Label');
            var decKey = $("#decoration").val();
            var decorationCode = $("#decorationCode").val();
            $("#decorationCode").val(decorationCode + "|" + decKey);
            var decorationListString = $("#decorationListString").val();
            var qtyForDec = $('option:selected', '#qtyLevel').attr('qty');
            var pcodeForDec = $("#decoration").val();
            var decTableRowCounter = $("#decTableRowCounter").val();
            
            if(decKey==""){
                alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please select a decoration.');
                return false;
            } if(qtyForDec==0){
                alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please select a product quantity.');
                return false;
            }
            decorationListString = JSON.parse(decorationListString);
            
            // $('.decInnerEle').remove(); // I commented this line because this will remove the existing add new decoration row (08may2023)
            
            var selectedDecFromList = $("#decoration_calc").val();
            // jQuery.each( selectedDecFromList, function( i, val ) {
                if(selectedDecFromList != ""){
                    var getDecArrayKeyByCode = arraySearchToDecInde(decorationListString, "decoration_code", selectedDecFromList);console.log(decorationListString);
                    var getDecArraykeyByQty = arraySearchToDecPrice(decorationListString[getDecArrayKeyByCode], qtyForDec);
                    
                    var getPriceNumber = getDecArraykeyByQty.replace(/\D/g, "");
                    
                    var htmlRow = "<tr id=\"editRowId_"+ decTableRowCounter +"\">";
                    htmlRow += "<th scope=\"row\">"+ decorationListString[getDecArrayKeyByCode]["decoration_name"] +"<input type=\"hidden\" id=\"decorationCodeUni_"+ decTableRowCounter +"\" value=\""+ decorationListString[getDecArrayKeyByCode]["decoration_code"] +"\"> <input type=\"hidden\" name=\"decoName[]\" id=\"decoName[]\" value=\""+ decorationListString[getDecArrayKeyByCode]["decoration_name"] +"\" /> </th>";
                    htmlRow += "<td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_"+ decTableRowCounter +"\" value=\""+ decorationListString[getDecArrayKeyByCode]["p"+getPriceNumber] +"\" disabled> <input type=\"hidden\" name=\"\" id=\"unitCostHidden_"+ decTableRowCounter +"\" value=\""+ decorationListString[getDecArrayKeyByCode]["p"+getPriceNumber] +"\" /> </td>";
                    htmlRow += "<td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_"+ decTableRowCounter +"\" value=\""+ decorationListString[getDecArrayKeyByCode]["setup_change"] +"\" disabled> <input type=\"hidden\" name=\"\" id=\"setUpChargeHidden_"+ decTableRowCounter +"\" value=\""+ decorationListString[getDecArrayKeyByCode]["setup_change"] +"\" /> </td>";
                    htmlRow += "<td id=\"editColId_"+ decTableRowCounter +"\"><button id=\"edit_"+ decTableRowCounter +"\" onclick=\"editDec("+ decTableRowCounter +")\">Edit</button></td>";
                    htmlRow += "<td><button onclick=\"deleteRow("+ decTableRowCounter +")\">Delete</button></td>";
                    htmlRow += "</tr>";

                    $('#decInner').append(htmlRow);
                    decTableRowCounter++;
                }

            $("#decTableRowCounter").val(decTableRowCounter);
            alertify.success('Decoration Added Successfully!');
            addingNewDecToList();
            
            // activating the default decoration tab
            $(".nav-link").removeClass("active");
            $(".nav-item").removeClass("active");
            $(".tab-pane").removeClass("active");
            $("#decDefaultTab").addClass("active");
            $("#decDefaultTabDiv").addClass("active");
            $("#tab-1").addClass("active");
        });

        $(document).ready(function() {
            decMark = $("#decoratioMarkUpTxt").val();
            decPer = getMarginOutOfMarkup(decMark);
            if(decPer == 0){
                $("#decoratioMarkUpPerc").val('1');
            } else {
                $("#decoratioMarkUpPerc").val(decPer);
            }

            logoSetMark = $("#setUpMarkUPTxt").val();
            logoSetPer = getMarginOutOfMarkup(logoSetMark);
            $("#setUpPer").val(logoSetPer);


        });
        
        // discount calculation
        new Vue({
                el: '#discountTxt',
                data:{},
                methods: {
                    generateDiscountAmount: function(event)
                    {
                        rate = event.target.value;
                        txtItemCost = $("#txtItemCost").val();
                        txtItemCostHiddenOriginal = $("#txtItemCostHidden").val();
                        
                        var qtyForDec = $('option:selected', '#qtyLevel').attr('qty');
                        if(qtyForDec==0){
                            alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please select a product quantity.');
                            $("#discountTxt").val(0);
                            return false;
                        }
                        
                        if(rate<0 || rate>100) {
                            alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'The Value Should be withing 0 to 100');
                            $("#discountTxt").val(0);
                            $("#txtItemCost").val(txtItemCostHiddenOriginal);
                            finalValuesInit();
                            cal_total_gp();
                            return false;
                        }
                        remain = 100-rate;
                        txtItemCost = txtItemCostHiddenOriginal*remain/100;
                        $("#txtItemCost").val(txtItemCost.toFixed(2));
                        finalValuesInit();
                        cal_total_gp();
                    }
                }
            });
        
        function addingNewDecToList(){
            var qtyForDec = $('option:selected', '#qtyLevel').attr('qty');
            var decorationMarkup = $("#decoratioMarkUpTxt").val();
            var logoSetMark = $("#setUpMarkUPTxt").val();
            var decTotalVal="",  logoSetupCalc="", getherDecPrice=0.00, getherDecSetup=0.00;
            
            // get all decoration price
            for(var i=$("#decTableRowCounter").val(); i>=0; i--){
                if(typeof $("#unitCost_" + i).val() !== 'undefined' && $("#unitCost_" + i).val()){
                    if($("#unitCost_" + i).val() == 0)continue;
                    getherDecPrice += Number($("#unitCost_" + i).val());
                    getherDecSetup += Number($("#setUpCharge_" + i).val());
                } else continue;
            }
            
            decTotalVal = (Number(getherDecPrice) * Number(decorationMarkup)).toFixed(2);
            logoSetupCalc = Number(getherDecSetup) / Number(qtyForDec) * Number(logoSetMark);
            
            if(decTotalVal == "" || decTotalVal == 0) decTotalVal = 0.00;
            if(logoSetupCalc == "" || logoSetupCalc == 0) logoSetupCalc = 0.00;
            
            $("#decTotalTxtDis").val(Number(getherDecPrice).toFixed(2));
            // $("#decMarkUpTxtDis").val( Number(decTotalVal).toFixed(2) );
            $("#setUpCostTotalDis").val(Number(getherDecSetup).toFixed(2));
            $("#logoSetUpUnitTxtDis").val(Number(logoSetupCalc).toFixed(2));
            $("#setUpWithMarkUpTxtDis").val(Number(logoSetupCalc).toFixed(2));
            
            logoNsetUpInit();
            finalValuesInit();
            cal_total_gp();
        }

        function changeDecMark()
        {
            decMark = $("#decoratioMarkUpTxt").val();
            decPer = getMarginOutOfMarkup(decMark);
            $("#decoratioMarkUpPerc").val(decPer);
            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
        }

        function changeDecPerc()
        {
            decPerc = $("#decoratioMarkUpPerc").val();
            //alert(decPerc);
            decMark = getMarkupOutOfMargin(decPerc);
            $("#decoratioMarkUpTxt").val(decMark);
            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
        }

        function changeSetUpMark()
        {
            decMark = $("#setUpMarkUPTxt").val();
            decPer = getMarginOutOfMarkup(decMark);
            if(decPer == 0){
                $("#setUpPer").val(1);
            } else {
                $("#setUpPer").val(decPer);
            }
            
            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
        }

        function changeSetUpPerc()
        {
            decPerc = $("#setUpPer").val();
            //alert(decPerc);
            decMark = getMarkupOutOfMargin(decPerc);
            $("#setUpMarkUPTxt").val(decMark);
            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();

        }

        function decNsetUpInit()
        {
            // var decTotal = $("#decTotalHidden").val();
            // $("#decTotalTxtDis").val(decTotal);
            
            // var decTotalWMargine = $("#decTotalHidden").val() * $("#decoratioMarkUpTxt").val();
            var decTotalWMargine = $("#decTotalTxtDis").val() * $("#decoratioMarkUpTxt").val();
            $("#decMarkUpTxtDis").val(decTotalWMargine);
        }

        function logoNsetUpInit()
        {
            setUpTotal = $("#setUpCostTotalDis").val();
            logoSetUpUnit = setUpTotal/$("#txtQuantity").val();
            logoSetUpUnit = logoSetUpUnit.toFixed(2);
            $("#logoSetUpUnitTxtDis").val(logoSetUpUnit);

            logoSetUpWMarkUp = $("#logoSetUpUnitTxtDis").val() * $("#setUpMarkUPTxt").val();
            $("#setUpWithMarkUpTxtDis").val(logoSetUpWMarkUp.toFixed(2));

            setUpSell = $("#setUpCostTotalDis").val() * $("#setUpMarkUPTxt").val();
            $("#setUpSellTxtDis").val(setUpSell);

        }

        function finalValuesInit()
        {
            //discount = $("#discountTxt").val();
           freightWithMarkUp = $("#txtFeightWithMarkup").val();
           itemWithMarkUp = $("#txtItemMarkUp").val();
           decWithMarkUp = $("#decMarkUpTxtDis").val();
           setUpWithMarkUp = $("#setUpWithMarkUpTxtDis").val();

           exSellPrice = parseFloat(setUpWithMarkUp) + parseFloat(decWithMarkUp) + parseFloat(itemWithMarkUp) + parseFloat(freightWithMarkUp);
           exSellPrice = exSellPrice.toFixed(2);
           $("#exSellPriceTxt").val(exSellPrice);
           $("#sellPriceIncTaxTxt_hidden").val(exSellPrice);

           sellPriceIncTax = exSellPrice * $("#taxRateTxtDis").val();
           sellPriceIncTax = sellPriceIncTax.toFixed(2);
           $("#sellPriceIncTaxTxt").val(sellPriceIncTax);

           exSellPriceTotal = exSellPrice * $("#txtQuantity").val();
           $("#exSellPriceTotalTxt").val(exSellPriceTotal);

           sellPriceIncTaxTotal = ( $("#exSellPriceTxt").val() * $("#taxRateTxtDis").val() ) * $("#txtQuantity").val();
            sellPriceIncTaxTotal = sellPriceIncTaxTotal.toFixed(2);
           $("#sellPriceIncTaxTotalTxt").val(sellPriceIncTaxTotal);
        }

        function finalValuesInit_after_recalculate()
        { 
            var rate = $("#txtSupMargin").val();
            var SellPrice = $("#exSellPriceTxt").val();
            var oldSellPrice = $("#sellPriceIncTaxTxt_hidden").val();
            var txtItemCost = $("#txtItemCost").val();
            // var oldSellPrice = $("#sellPriceIncTaxTxt_hidden").val();
            
            
            var marginRate = (parseFloat(SellPrice) - parseFloat(oldSellPrice)) + parseFloat(rate);
            var percentage = getMarginOutOfMarkup(marginRate);

            $("#txtSupMargin").val(marginRate);
            // $('#marginPerc1 option[value='+ percentage +']').attr('selected','selected');
            $("#marginPerc1").val(percentage);

            sellPriceIncTax = SellPrice * $("#taxRateTxtDis").val();
            sellPriceIncTax = sellPriceIncTax.toFixed(2);
            $("#sellPriceIncTaxTxt").val(sellPriceIncTax);

            exSellPriceTotal = SellPrice * $("#txtQuantity").val();
            $("#exSellPriceTotalTxt").val(exSellPriceTotal);

            // item markup price
            $("#txtItemMarkUp").val(parseFloat(txtItemCost*marginRate).toFixed(2));

            sellPriceIncTaxTotal = ( $("#exSellPriceTxt").val() * $("#taxRateTxtDis").val() ) * $("#txtQuantity").val();
            sellPriceIncTaxTotal = sellPriceIncTaxTotal.toFixed(2);
            $("#sellPriceIncTaxTotalTxt").val(sellPriceIncTaxTotal);
            
            $("#sellPriceIncTaxTxt_hidden").val(SellPrice)
            cal_total_gp();
        }
        
        $("#add_other_changes").click(function(){ //not fully completed. have to match mpsv2 and implement // check newCustomDecorationCreation
            var decoration_sup = $("#decoration_sup").val();
            var dec_name = $("#dec_name").val();
            var unitValue = $("#unitValue").val();
            var flatCharge = $("#flatCharge").val();
            $.ajax({
                url: "{{ route('calculaterView/createNewDecoration') }}?decoration_sup=" + decoration_sup + '&dec_name=' + dec_name + '&unitValue' + unitValue + '&flatCharge' +flatCharge,
                type: 'get',
                dataType: 'json',
                beforeSend:function(){
                    $("#add_other_changes").append('<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true" id="addAdditionalDecBtnLoding"></span> <span class="sr-only" id="addAdditionalDecBtnLoding">Loading...</span>');
                },
                success: function(response)  {
                    $('#decInner').append(response.success)
                    decNsetUpInit();
                    logoNsetUpInit();
                    finalValuesInit();
                    $('#add_other_changes').find('span').remove()
                    
                },
                error: function(response){
                    console.log(response);
                }
            });
        });
        
        function isMoney(theNumber,decimalPlaces){
            if(theNumber=="" || isNaN(theNumber)){
                return "0" 
            }
        
            var dpto10 = Math.pow(10,decimalPlaces) 
            theNumber  = theNumber*dpto10/dpto10 
            theNumber  = theNumber.toFixed(decimalPlaces)
            return theNumber;
        }
        
        function new_load_all_unit_prices_before_margin_calculate(){
            if (document.getElementById('txtItemCost').value!='') {
        		item_cost1_txt_before_margin = document.getElementById('txtItemCost').value;
        	}else{
        		item_cost1_txt_before_margin = 0;
        	}
        	if (document.getElementById('decTotalTxtDis').value!='') {
        		decoration_cost1_txt_before_margin = document.getElementById('decTotalTxtDis').value;
        	}else{
        		decoration_cost1_txt_before_margin = 0;
        	}
        	if (document.getElementById('logoSetUpUnitTxtDis').value!='') {
        		logosetup_unit_txt_before_margin = document.getElementById('logoSetUpUnitTxtDis').value;
        	}else{
        		logosetup_unit_txt_before_margin = 0;
        	}
        	if (document.getElementById('txtFreight').value!='') {
        		marginfreight_unit_txt_before_margin = document.getElementById('txtFreight').value;
        	}else{
        		marginfreight_unit_txt_before_margin = 0;
        	}
        	document.getElementById('unit_cost_text').value = item_cost1_txt_before_margin;
        	document.getElementById('decoration_unit_without_margin_txt').value = decoration_cost1_txt_before_margin;
        	document.getElementById('setup_unit_without_margin_txt').value = logosetup_unit_txt_before_margin;
        	document.getElementById('freight_unit_without_margin_txt').value = marginfreight_unit_txt_before_margin;
        
        	total_unit_value_before_margin_cal = isMoney(parseFloat(item_cost1_txt_before_margin) + parseFloat(decoration_cost1_txt_before_margin) + parseFloat(logosetup_unit_txt_before_margin) + parseFloat(marginfreight_unit_txt_before_margin),2);
        	document.getElementById('total_item_cost_before_margin_txt').value = total_unit_value_before_margin_cal;
        }
        
        $("#newCustomDecorationCreation").click(function(){  
            // refer add_other_changes()
            var cusSupplier = $("#decoration_sup").val();
            var cusDecNamer = $("#dec_name").val();
            var cusDecUnitPrice = $("#unitValue").val();
            var cusDecFlatCharge = $("#flatCharge").val(); 
            var decTableRowCounter = $("#decTableRowCounter").val();
            var qtyForDec = $('option:selected', '#qtyLevel').attr('qty');
            
            if(cusSupplier==""){
                alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please select a decoration Supplier.');
                return false;
            } if(cusDecNamer==""){
                alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please add decoration Name.');
                return false;
            } if(cusDecUnitPrice<=0){
                alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please add decoration Unit Price.');
                return false;
            } if(cusDecFlatCharge<=0){
                alertify.alert('<i class="fa fa-exclamation-triangle alertity-warning-alert" aria-hidden="true"></i> Notification Alert', 'Please add decoration Flat Charge.');
                return false;
            }
            
            var htmlRow = "<tr class=\"decInnerEle\" id=\"editRowId_"+ decTableRowCounter +"\">";
            htmlRow += "<th scope=\"row\">"+ cusDecNamer +"<input type=\"hidden\" id=\"decorationCodeUni_"+ decTableRowCounter +"\" value=\"\"><input type=\"hidden\" name=\"decoName[]\" id=\"decoName[]\" value=\""+ cusDecNamer +"\" /></th>";
            htmlRow += "<td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_"+ decTableRowCounter +"\" value=\""+ cusDecUnitPrice +"\" disabled> <input type=\"hidden\" name=\"\" id=\"unitCostHidden_"+ decTableRowCounter +"\" value=\""+ cusDecUnitPrice +"\" /> </td>";
            htmlRow += "<td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_"+ decTableRowCounter +"\" value=\""+ cusDecFlatCharge +"\" disabled> <input type=\"hidden\" name=\"\" id=\"setUpChargeHidden_"+ decTableRowCounter +"\" value=\""+ cusDecFlatCharge +"\" /> </td>";
            htmlRow += "<td id=\"editColId_"+ decTableRowCounter +"\"><button id=\"edit_"+ decTableRowCounter +"\" onclick=\"editDec("+ decTableRowCounter +")\">Edit</button></td>";
            htmlRow += "<td><button onclick=\"deleteRow("+ decTableRowCounter +")\">Delete</button></td>";
            htmlRow += "</tr>";
            
            $('#decInner').append(htmlRow);
            $("#decTableRowCounter").val(++decTableRowCounter);
            addingNewDecToList();
            //addingNewDecToList(cusDecUnitPrice, cusDecFlatCharge, qtyForDec);
            alertify.success('Decoration Successfully Created!');
            
            // activating the default decoration tab
            $(".nav-link").removeClass("active");
            $(".nav-item").removeClass("active");
            $(".tab-pane").removeClass("active");
            $("#decDefaultTab").addClass("active");
            $("#decDefaultTabDiv").addClass("active");
            $("#tab-1").addClass("active");
        });
          
        function cal_total_gp(){
        	//--cal gp for item
        	var item_markup_txt = document.getElementById('txtItemMarkUp').value;
        
        	var item_cost1_txt = document.getElementById('txtItemCost').value;
        
        	var main_qty_txt = document.getElementById('txtQuantity').value;	
        	
        	if((document.getElementById('discountTxt').value!='') && (parseFloat(document.getElementById('discountTxt').value)>0)){
        
        	//check_numeric(document.getElementById('discountTxt'));
        
        	var client_discount_txt_value = document.getElementById('discountTxt').value;
        
        	var item_markup_txt = isMoney(parseFloat(item_markup_txt) - (parseFloat(item_markup_txt) * parseFloat(client_discount_txt_value) / 100),2);
        
        
        	}
        
        	var item_gp_for_unit = item_markup_txt-item_cost1_txt;
        
        
        	var item_gp_for_total = parseFloat(item_gp_for_unit*main_qty_txt);	
        
        
        	//--cal gp for decoration --//
        
        
        	var decoration_markup_txt = document.getElementById('decMarkUpTxtDis').value;
        
        	var decoration_cost1_txt = document.getElementById('decTotalTxtDis').value;	
        
        
        	var decoration_gp_for_unit = decoration_markup_txt-decoration_cost1_txt;
        
        	var decoration_gp_for_total = parseFloat(decoration_gp_for_unit*main_qty_txt);
        
        
        	//--- new 20-09-2018 calculate GP for new product freight markup value (for QCA)
        	var freight_with_markup_txt = document.getElementById('txtFeightWithMarkup').value;
        
        	var marginfreight_unit_txt = document.getElementById('txtFreight').value;
        
        	var freight_markup_percentage = parseFloat(document.getElementById('FreightMargin').value);
        
        	//freight_with_markup_gp_for_unit = isMoney(((marginfreight_unit_txt/100) * freight_markup_percentage),2);	
        
        
        	var freight_with_markup_gp_for_unit = freight_with_markup_txt-marginfreight_unit_txt;
        	
        
        	var freight_with_markup_gp_for_total = parseFloat(freight_with_markup_gp_for_unit*main_qty_txt);
        
        	if (freight_with_markup_gp_for_unit <= 0) {
            	document.getElementById('gp_for_freight_markup_unit_txt').value = 0;
            	document.getElementById('gp_for_freight_markup_tot_txt').value = 0;
        	}else {
            	document.getElementById('gp_for_freight_markup_unit_txt').value = isMoney(freight_with_markup_gp_for_unit,2);
            	document.getElementById('gp_for_freight_markup_tot_txt').value = isMoney(freight_with_markup_gp_for_total,2);
        	}
        
        
        
        	//--- new 20-09-2018 calculate GP for new logo setup markup value (for QCA)
        
        	var logo_setup_with_markup_txt = document.getElementById('setUpWithMarkUpTxtDis').value;
        	var logosetup_unit_txt = document.getElementById('logoSetUpUnitTxtDis').value;
        	var logo_setup_markup_percentage = parseFloat(document.getElementById('setUpPer').value);
        	
        	logo_setup_with_markup_gp_for_unit = isMoney(((logosetup_unit_txt/100) * logo_setup_markup_percentage),2);
        // 	var logo_setup_with_markup_gp_for_unit = logo_setup_with_markup_txt-logosetup_unit_txt;
        
        	var logo_setup_with_markup_gp_for_total = parseFloat(logo_setup_with_markup_gp_for_unit*main_qty_txt);
        
        	if (logo_setup_with_markup_gp_for_unit <= 0) {
            	document.getElementById('gp_for_setup_markup_unit_txt').value = 0;
            	document.getElementById('gp_for_setup_markup_tot_txt').value = 0;
        	}else {
            	document.getElementById('gp_for_setup_markup_unit_txt').value = isMoney(logo_setup_with_markup_gp_for_unit,2);
            	document.getElementById('gp_for_setup_markup_tot_txt').value = isMoney(logo_setup_with_markup_gp_for_total,2);
        	}
        
        
        	// -- calculate total GP
        
        
        	//total_gp_of_item_and_decoration = isMoney(parseFloat(item_gp_for_total + decoration_gp_for_total),2);
        
        	//--new total after adding product freight markup and logo setup markup gps 20-09-2018 - QCA request
        	var total_gp_of_item_and_decoration = isMoney(parseFloat(item_gp_for_total + decoration_gp_for_total + freight_with_markup_gp_for_total + logo_setup_with_markup_gp_for_total),2);
        
        	
        
        	//document.getElementById('total_gp_txt').value = total_gp_of_item_and_decoration;	
        
        
        	document.getElementById('total_gp_txt').value = total_gp_of_item_and_decoration;	
        
        
        	//--cal GP percentage% value -- (added 16-04-2010)
        
        
        	//--calculate gp for product (GP Information on Product)
        
        
        	//item_markup_txt_value = document.getElementById('item_markup_txt').value;
        
        	//item_cost1_txt_value = document.getElementById('item_cost1_txt').value;	
        
        
        	var decoration_markup_txt_value = document.getElementById('decMarkUpTxtDis').value;
        
        	var decoration_cost1_txt_value = document.getElementById('decTotalTxtDis').value;	
        
        
        	var gp_for_product_unit_txt_value = item_markup_txt-item_cost1_txt;
        
        
        	var gp_for_decoration_unit_txt_value = decoration_markup_txt_value-decoration_cost1_txt_value;			
        	//-- gp for product
        	
        	document.getElementById('gp_for_product_unit_txt').value = isMoney(gp_for_product_unit_txt_value,2);
        
        
        	document.getElementById('gp_for_product_tot_txt').value = isMoney((isMoney(gp_for_product_unit_txt_value,2) * document.getElementById('txtQuantity').value),2);
        
        
        	//-- gp of decoration
        if (gp_for_decoration_unit_txt_value <= 0) {
        
        
        	document.getElementById('gp_for_decoration_unit_txt').value = 0;
        
        
        	document.getElementById('gp_for_decoration_tot_txt').value = 0;		
        
        
        }else {	document.getElementById('gp_for_decoration_unit_txt').value = isMoney(gp_for_decoration_unit_txt_value,2);
        
        	document.getElementById('gp_for_decoration_tot_txt').value = isMoney((isMoney(gp_for_decoration_unit_txt_value,2) * document.getElementById('txtQuantity').value),2);
        }
        
        
        
        
        
        
        
        	//--take final sell price for unit inc GST
        
        	var final_sell_unit_price = document.getElementById('exSellPriceTxt').value;	
        
        
        	//-- calculate GP percentage
        
        
        	//gp_for_product_and_decoration_unit_value = parseFloat(isMoney(gp_for_product_unit_txt_value,2))+parseFloat(isMoney(gp_for_decoration_unit_txt_value,2));
        
        	var gp_for_product_and_decoration_unit_value = parseFloat(isMoney(gp_for_product_unit_txt_value,2))+parseFloat(isMoney(gp_for_decoration_unit_txt_value,2))+parseFloat(isMoney(freight_with_markup_gp_for_unit,2))+parseFloat(isMoney(logo_setup_with_markup_gp_for_unit,2));
        
        
        
        	
        
        	//alert(gp_for_product_and_decoration_unit_value);	
        
        
        	var gp_percentage_txt_value = (gp_for_product_and_decoration_unit_value/final_sell_unit_price)*100;
        
        	document.getElementById('gp_percentage_txt').value = isMoney(gp_percentage_txt_value,2)+'%';
        
        //new_load_all_unit_prices_before_margin_calculate();	
        
            
            $("#unit_cost_text").val(item_cost1_txt)
            $("#decoration_unit_without_margin_txt").val(decoration_cost1_txt)
            $("#freight_unit_without_margin_txt").val(marginfreight_unit_txt)
            $("#setup_unit_without_margin_txt").val(logosetup_unit_txt)
            $("#total_item_cost_before_margin_txt").val(parseFloat((Number(item_cost1_txt) + Number(decoration_cost1_txt) + Number(marginfreight_unit_txt) + Number(logosetup_unit_txt)), 2))
        }
        
        function update_markup_using_margin_value(obj,obj2){
        	margin_value = parseInt(obj);
        	retail_lavel = 100;
        	buffer_value = retail_lavel - margin_value;
        	markup_percentage = ((retail_lavel / buffer_value)-1);
        	markup_value = isMoney(((100 + markup_percentage*100)/100),2);
        	
        	document.getElementById(obj2).value = markup_value;
        }
        
        $('#reset_page_data').click(function() {
            var currentURL = window.location.href;
            // location.reload(currentURL + "/customcalc");
            // location.reload(true);
            window.location.replace(currentURL + "/customcalc");
        });
        
        
    </script>
</div>

</body>

</html>

