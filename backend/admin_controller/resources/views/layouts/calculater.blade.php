
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no" />
    <title>customCal</title>
    <link rel="stylesheet" href="{{asset('assets/bootstrap/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/bootstrap/css/custom.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/mystyle.css')}}" />
    <script src="{{asset('assets/vue/vue.min.js')}}" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.19.0/axios.min.js" integrity="sha256-S1J4GVHHDMiirir9qsXWc8ZWw74PHHafpsHp5PXtjTs=" crossorigin="anonymous"></script>

    <!-- CSS alertify js -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme alertify js -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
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

<div class="container" id="myCalculator" >
    <div class="row topTwoRow">
        <div class="col-md-6 col-lg-3"><label class="col-form-label">Product Name</label></div>
        @foreach($productResult as $pR)
        <div class="col-md-6 col-lg-4"><input type="text" class="form-control-lg" id="txtProductName" value="{{$pR->product_name}}" /></div>
        @endforeach
            <div class="col"><label class="col-form-label">Code: {{$pId}} </label></div>
    </div>
</div>
<div class="container">
    <div class="row topTwoRow">
        <div class="col-md-6 col-lg-3"><label class="col-form-label">Product Desc</label></div>
        <div class="col-md-6 col-lg-4"><textarea class="form-control-lg" id="txtProductDec">{{$pR->prod_long_description}}</textarea></div>
        <div class="col-lg-3"><button class="btn btn-primary" type="button" style="font-size: 14px;">SUPPLIER INFO</button></div>
    </div>
</div>


<div class="container">
    <div class="row otherRows" id="QTYLevel">
        <div class="col-md-6 col-lg-3"><label class="col-form-label">Load Price from Product Qty Level<br /></label></div>
        <div class="col-md-6"><select style="border-radius: 5px;" id="qtyLevel" @change="changeQtyLevel($event)">
{{--                <optgroup label="QTY LeMarkup Ratevel">--}}
                    <option :level="0" :qty="0" :price="0">QTY Level</option>
                    <option v-for="QL in qtyLevel" :level="QL.level" :qty="QL.qty" :price="QL.price">@{{ QL.qty }}</option>
                </optgroup>
            </select></div>
        <p><span>Selected QTY Level: @{{ selectedqtyLevel  }}-{{$dId}}</span></p>
    </div>
</div>
<div class="container">
    <div class="row otherRows" >
        <div class="col-md-3"><label class="col-form-label">Markup Rate</label></div>

        <div class="col-md-3 col-lg-4 col-xl-5"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" id="txtSupMargin" value="{{$sT->supp_margin}}"   @keyup="supMarginChange($event)"/></div>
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
        <div class="col-lg-3 col-xl-3"><input type="url" id="txtItemCost" @keyup="costChange($event)" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
        <div class="col-lg-2 col-xl-2"><label class="col-form-label">Discount % </label></div>
        <div class="col-xl-4"><input id="discountTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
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
            <div>
                <ul role="tablist" class="nav nav-tabs">
                    <li role="presentation" class="nav-item"><a role="tab" data-toggle="tab" class="nav-link active" href="#tab-1" style="color: var(--blue);">Selected List</a></li>
                    <li role="presentation" class="nav-item"><a role="tab" data-toggle="tab" class="nav-link" href="#tab-2">Import Decoration</a></li>
                    <li role="presentation" class="nav-item"><a role="tab" data-toggle="tab" class="nav-link" href="#tab-3">Add New</a></li>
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



                    </div>
                    <div role="tabpanel" class="tab-pane" id="tab-2">
                        <div class="mainDecSelect">
                            <h5>Select a Decoration</h5>
                            <select name="decoration" id="decoration">
                                <option value="">Select a decoration</option>
                                <option v-for="DL in decorationList" :label="DL.Label" :value="DL.code">@{{ DL.Label }}</option>
                            </select>
                            <button type="button" id="addAdditionalDecBtn" >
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
                            <button type="button" id="add_other_changes" >ADD OTHER CHARGES</button>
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
        <div class="col-md-6 col-lg-3 col-xl-3"><input type="text" id="decMarkUpTxtDis" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /></div>
        <div class="col-lg-2 col-xl-2"><label class="col-form-label">Markup for Decoration</label></div>
        <div class="col-lg-2 col-xl-2"><input type="text" id="decoratioMarkUpTxt" name="decoratioMarkUpTxt" @keyup="changeDecMarkVue()" value="{{$sMRDM->sysm_value}}" style="border: 1px solid #b1a2a2;border-radius: 5px;"  /></div>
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
        <div class="col-lg-3"><input id="setUpWithMarkUpTxtDis" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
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
        <div class="col"><input type="text" id="taxRateTxtDis" value="{{$sMRTR->sysm_value}}" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">Freight Rate</label></div>
        <div class="col"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">Ex Sell Price</label></div>
        <div class="col-lg-2"><input id="sellPriceIncTaxTxt_hidden" type="hidden" /><input id="exSellPriceTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
        <div class="col-lg-3"><input type="checkbox" id="updateSellPrice" onclick="updateSellPrice()" /><label>Update Sell Price ?</label></div>
        <div class="col-lg-2"><input id="exSellPriceTotalTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;"  disabled/><label>(Total)</label></div>
        <div class="col"><button class="btn btn-primary" type="button" style="font-size: 14px;" onclick="finalValuesInit_after_recalculate()">Price Re-Cal</button></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">Sell price inc Tax</label></div>
        <div class="col-lg-5"><input id="sellPriceIncTaxTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Unit)</label></div>
        <div class="col"><input id="sellPriceIncTaxTotalTxt" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" disabled /><label>(Total)</label></div>
    </div>
    <div class="row"></div>
    <div class="row">
        <div class="col otherRows"><label class="col-form-label"><strong>GP information</strong></label></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">Gross profit</label></div>
        <div class="col"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">GP %</label></div>
        <div class="col"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>%</label></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">GP Info on Product</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
        <div class="col-lg-3"><label>Item Unit Cost</label><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">GP info on Decoration</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
        <div class="col-lg-3"><label>Decoration Unit Cost</label><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">GP info on Freight markup</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
        <div class="col-lg-3"><label>Freight Unit Cost</label><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"><label class="col-form-label">GP info on Logo Setup markup</label></div>
        <div class="col-lg-3"><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Unit)</label></div>
        <div class="col-lg-3" style="border-radius: 5px;border: 1px none #b1a2a2 ;"><input  id="txtGPLSM" type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;" /><label>(Quantity)</label></div>
        <div class="col-lg-3"><label>Setup Unit Cost</label><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
    </div>
    <div class="row otherRows">
        <div class="col-lg-3"></div>
        <div class="col-lg-3"></div>
        <div class="col-lg-3" style="border-radius: 5px;border: 1px none #b1a2a2 ;"></div>
        <div class="col-lg-3"><label><Strong>Total Item Cost:</Strong></label><input type="text" style="border: 1px solid #b1a2a2;border-radius: 5px;float: right;" /></div>
    </div>
    <div class="row">
<!-- JavaScript alertify -->
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>    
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
                        itemmarkup = markup * price

                        Vue.set(txtSupMargin, 'value', markup)
                        //vmSupMargin = markup
                        Vue.set(txtItemMarkUp, 'value', itemmarkup.toFixed(2))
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
                el: "#decoration",
                data: {
                    decorationList: [
                        @foreach($decorationlist as $decoration )
                            {Label: '{{ $decoration->deco_name }}', code: '{{ $decoration->deco_print_type }}'},
                        @endforeach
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
                        alert(12);
                    }
                }
            });


        </script>

    </div>

<script type = "text/javascript" src="{{asset('assets/vue/customCalculator.js')}}" ></script>
<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="{{asset('assets/bootstrap/js/bootstrap.min.js')}}"></script>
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
        var rate = $("#txtFreightMarkup").val();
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
        $("#FreightMargin").val(new_margin_percentate);
    });
</script>

    <script type="text/javascript">
        // $(document).ready(function(){
            // Department Change
            $('#qtyLevel').change(function(){
                // Department id
                var qty = $(this).val();
                var pId = "{{$pId}}";
                var dId = "{{$dId}}";
                // var dId = "101638C9B";
                //alert(pId);
                $.ajax({
                    url: "{{ route('calculaterView/decListShow') }}?proId=" + pId + "&qty=" + qty + "&dId=" + dId,
                    type: 'get',
                    dataType: 'json',
                    success: function(response)  {
                        $('#decInner').append(response.success)

                        decNsetUpInit();
                        logoNsetUpInit();
                        finalValuesInit();
                    },
                    error: function(response){
                        alert('2');
                        alert(response);
                    }
                });
            });
        // });

        $('#addAdditionalDecBtn').click(function(){
            var decKey = $("#decoration").val();
            $.ajax({
                url: "{{ route('calculaterView/decListShowByDecKey') }}?decKey=" + decKey,
                type: 'get',
                dataType: 'json',
                beforeSend:function(){
                    $("#addAdditionalDecBtn").append('<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true" id="addAdditionalDecBtnLoding"></span> <span class="sr-only" id="addAdditionalDecBtnLoding">Loading...</span>');
                },
                success: function(response)  {
                    $('#decInner').append(response.success)
                    decNsetUpInit();
                    logoNsetUpInit();
                    finalValuesInit();
                    $('#addAdditionalDecBtn').find('span').remove()
                    alertify.success('Decoration Added Successfully!');
                },
                error: function(response){
                    alert(response);
                }
            });
        });

        $(document).ready(function() {
            decMark = $("#decoratioMarkUpTxt").val();
            decPer = getMarginOutOfMarkup(decMark);
            $("#decoratioMarkUpPerc").val(decPer);

            logoSetMark = $("#setUpMarkUPTxt").val();
            logoSetPer = getMarginOutOfMarkup(logoSetMark);
            $("#setUpPer").val(logoSetPer);


        });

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
            $("#setUpPer").val(decPer);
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
            decTotal = $("#decTotalHidden").val();
            $("#decTotalTxtDis").val(decTotal);
            setUpTotal = $("#setUpTotalHidden").val();
            $("#setUpCostTotalDis").val(setUpTotal);

            decTotalWMargine = decTotal * $("#decoratioMarkUpTxt").val();
            $("#decMarkUpTxtDis").val(decTotalWMargine);
        }

        function logoNsetUpInit()
        {

            setUpTotal = $("#setUpTotalHidden").val();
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
            discount = $("#discountTxt").val();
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

           sellPriceIncTaxTotal = sellPriceIncTax * $("#txtQuantity").val();
            sellPriceIncTaxTotal = sellPriceIncTaxTotal.toFixed(2);
           $("#sellPriceIncTaxTotalTxt").val(sellPriceIncTaxTotal);
        }

        function finalValuesInit_after_recalculate()
        {
            var rate = $("#txtSupMargin").val();
            var SellPrice = $("#exSellPriceTxt").val();
            var oldSellPrice = $("#sellPriceIncTaxTxt_hidden").val();
            var txtItemCost = $("#txtItemCost").val();
            var oldSellPrice = $("#sellPriceIncTaxTxt_hidden").val();
            
            
            var marginRate = (parseFloat(SellPrice) - parseFloat(oldSellPrice)) + parseFloat(rate);
            var percentage = getMarginOutOfMarkup(marginRate);

            $("#txtSupMargin").val(marginRate);
            $('#marginPerc1 option[value='+ percentage +']').attr('selected','selected');

            sellPriceIncTax = SellPrice * $("#taxRateTxtDis").val();
            sellPriceIncTax = sellPriceIncTax.toFixed(2);
            $("#sellPriceIncTaxTxt").val(sellPriceIncTax);

            exSellPriceTotal = SellPrice * $("#txtQuantity").val();
            $("#exSellPriceTotalTxt").val(exSellPriceTotal);
            
            // item markup price
            $("#txtItemMarkUp").val(parseFloat(marginRate*txtItemCost).toFixed(2));

            sellPriceIncTaxTotal = sellPriceIncTax * $("#txtQuantity").val();
            sellPriceIncTaxTotal = sellPriceIncTaxTotal.toFixed(2);
            $("#sellPriceIncTaxTotalTxt").val(sellPriceIncTaxTotal);
        }
        
        $("#add_other_changes").click(function(){ //not fully completed. have to match mpsv2 and implement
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
                    alertify.success('Decoration Successfully Created!');
                },
                error: function(response){
                    alert(response);
                }
            });
        });
          

        
    </script>
</div>

</body>

</html>

