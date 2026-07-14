/* Customer Calculator function - By Fayaz Mooseen (Textus Technologies) */
new Vue({
    el: '.MarginPerc1',
    data: {
        selected: ''
    },
    methods: {
        changeMarginPerc1: function ()
        {
            margin =  event.target.options[event.target.options.selectedIndex].getAttribute('value')
            //markup = (parseInt(MarginPerc1)+100)/100
            //alert(margin);
            //margin = txtSupMargin.value
            if (!margin || margin === '0') {
                return 0;
            }

            var margin_value = parseInt(margin);
            var retail_lavel = 100;
            var buffer_value = retail_lavel - margin_value;
            var markup_percentage = ((retail_lavel / buffer_value) - 1);
            var markup_value = ((100 + markup_percentage * 100) / 100).toFixed(2);


            if (isNaN(markup_value)) {
                return 0;
            }

            if (!isFinite(markup_value)) {
                return 0;
            }

            //return markup_value;



            Vue.set(txtSupMargin, 'value', markup_value)
            markup = markup_value
            //vmSupMargin = markup
            //console.log(MarginPerc1)

            // //this.selectedqtyLevel = event.target.options[event.target.options.selectedIndex].getAttribute('level') +"-"+ event.target.options[event.target.options.selectedIndex].getAttribute('qty') +"-"+ event.target.options[event.target.options.selectedIndex].getAttribute('price')
            // //quantiry = event.target.options[event.target.options.selectedIndex].getAttribute('qty')
            // quantiry = Vue.get('txtQuantity')
            // price = Vue.get('txtItemCost')
            //price = vm.txtItemCost
            price = document.querySelector("input[id=txtItemCost]").value
            itemmarkup = markup * price
            //alert(itemmarkup);
            // Vue.set(txtSupMargin, 'value', markup)
            // //vmSupMargin = markup
            Vue.set(txtItemMarkUp, 'value', itemmarkup.toFixed(2))
            // //margin = (((itemmarkup-price)/itemmarkup)*100).toFixed(2)
            // //setMargin = parseInt(margin)
            // //marginPerc1.value = setMargin

            /*-----------Freight Changes-----------*/
            // varFreightCost = document.getElementById('txtFreightCost').value;
            // varQty = document.getElementById('txtQuantity').value;
            // fMarkup_value = document.getElementById('txtFreightMarkup').value;
            // txtFreightSell.value = (varFreightCost * fMarkup_value).toFixed(2)
            // txtFreight.value = (varFreightCost/varQty).toFixed(2)
            // txtFeightWithMarkup.value = (txtFreightSell.value/varQty).toFixed(2)

            txtFreight.value            = (txtFreightCost.value/txtQuantity.value).toFixed(2)
            txtFeightWithMarkup.value   = (txtFreightSell.value/txtQuantity.value).toFixed(2)
            txtFreightSell.value        = (txtFeightWithMarkup.value * txtQuantity.value).toFixed(2)

            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
            cal_total_gp();
        }
    }
})

new Vue({
    el: '#txtItemCost',
    data: {},
    methods: {
        costChange: function(event) {

            price = event.target.value
            markup = document.querySelector("input[id=txtSupMargin]").value
            itemmarkup = markup * price
            // alert(itemmarkup);
            // Vue.set(txtSupMargin, 'value', markup)
            // //vmSupMargin = markup
            Vue.set(txtItemMarkUp, 'value', itemmarkup.toFixed(2))

            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
            cal_total_gp();
        }
        }
})

/*----------------FREIGHT SECTION-------------*/

new Vue({
    el: '#txtFreightCost',
    data: {},
    methods: {
        changeFreightCost: function (event) {
            // varFreightCost = event.target.value;
            // varQty = document.getElementById('txtQuantity').value;
            // varFreightMarkup = document.getElementById('txtFreightMarkup').value;

            // txtFreightSell.value = (varFreightCost * varFreightMarkup).toFixed(2)
            // txtFreight.value = (varFreightCost/varQty)
            // txtFeightWithMarkup.value = (txtFreightSell.value/varQty)
            // // console.log(varFreightCost+'-'+varQty)

            txtFreightSell.value        = (txtFreightMarkup.value * txtFreightCost.value).toFixed(2)
            txtFreight.value            = (txtFreightCost.value/txtQuantity.value).toFixed(2)
            txtFeightWithMarkup.value   = (txtFreightSell.value/txtQuantity.value).toFixed(2)

            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
            cal_total_gp();
        }
    }
});

new Vue({
    el: '#FreightMargin',
    data: {},
    methods: {
        changeFreightMarginPerc : function(event) {
            margin = event.target.options[event.target.options.selectedIndex].getAttribute('value')

            //alert(margin);
            if (!margin || margin === '0') {
                return 0;
            }

            var fMargin_value = parseInt(margin);
            var fRetail_lavel = 100;
            var fBuffer_value = fRetail_lavel - fMargin_value;
            var fMarkup_percentage = ((fRetail_lavel / fBuffer_value) - 1);
            var fMarkup_value = ((100 + fMarkup_percentage * 100) / 100).toFixed(2);


            if (isNaN(fMarkup_value)) {
                return 0;
            }

            if (!isFinite(fMarkup_value)) {
                return 0;
            }

            if(fMarkup_value == 0){
                Vue.set(txtFreightMarkup, 'value', 1);
            } else {
                Vue.set(txtFreightMarkup, 'value', fMarkup_value);
            }

            varFreightCost = document.getElementById('txtFreightCost').value;
            varQty = document.getElementById('txtQuantity').value;
            txtFreightSell.value = (varFreightCost * fMarkup_value).toFixed(2)
            txtFreight.value = (varFreightCost/varQty).toFixed(2)
            txtFeightWithMarkup.value = (txtFreightSell.value/varQty).toFixed(2)

        }
    }
})


new Vue({
    el: '#txtFreightMarkup',
    data: {},
    methods: {
        changeFreightMarkUp : function(event) {
            rate = varFreightCost = document.getElementById('txtFreightMarkup').value;

            if (!rate || rate === '0') {
                Vue.set(FreightMargin, 'value', 1)
                return 0;
            }

            var fMarkup_decimal_value = rate;
            var fHold_value = fMarkup_decimal_value * 100;
            var fHold_value2 = fHold_value - 100;
            var fNew_margin_percentate = (fHold_value2 / fMarkup_decimal_value).toFixed();

            if (isNaN(rate)) {
                Vue.set(FreightMargin, 'value', 1)
                return 0;
            }

            if (!isFinite(rate)) {
                Vue.set(FreightMargin, 'value', 1)
                return 0;
            }

            //return fNew_margin_percentate;

            //return markup_value;
            if(fNew_margin_percentate == 0){
                Vue.set(FreightMargin, 'value', 1);
            } else {
                Vue.set(FreightMargin, 'value', fNew_margin_percentate);
            }

            varFreightCost = document.getElementById('txtFreightCost').value;
            varQty = document.getElementById('txtQuantity').value;
            fMarkup_value = document.getElementById('txtFreightMarkup').value;
            txtFreightSell.value = (varFreightCost * fMarkup_value).toFixed(2)
            txtFreight.value = (varFreightCost/varQty).toFixed(2)
            txtFeightWithMarkup.value = (txtFreightSell.value/varQty).toFixed(2)

        }
    }
})

// new Vue({
//     el: '#txtFreightCost',
//     data: {},
//     methods: {
//         costChange: function(event) {
//
//             price = event.target.value
//             markup = document.querySelector("input[id=txtSupMargin]").value
//             itemmarkup = markup * price
//             // alert(itemmarkup);
//             // Vue.set(txtSupMargin, 'value', markup)
//             // //vmSupMargin = markup
//             Vue.set(txtItemMarkUp, 'value', itemmarkup.toFixed(2))
//         }
//     }
// })
/*---------------------------------------------------*/

new Vue({
    el: '.MarginPerc3',
    data: {
        selected: ''
    }
})

// new Vue({
//     el: '#txtGPLSM',
//     data: {},
//     created() {
//         console.log('Component is created')
//
//         alert('Component is created')
//         this.changeMarginPerc1()
//     },
//     computed() {
//         console.log('Component is mounted')
//         alert('Component is mounted')
//
//     }
// })



new Vue({
    el : '#myCalculator',
    data: {
        productName : this.$productName,
        productDescription : this.$productDescription,
        // productCode : "P3200_BIZ" //this.$productCode
        productCode : this.$productCode
    }
});

new Vue({
    el: '#txtSupMargin',
    data:{},
    methods: {
        supMarginChange: function(event)
        {
            rate = event.target.value
            selectMarginPerc1 = document.getElementById('marginPerc1');
            // itemmarkup = (markup * price).toFixed(2)
            // Vue.set(txtItemMarkUp,'value',itemmarkup)
            // varmarginPerc1 = Number(((itemmarkup-price)/itemmarkup)*100).toFixed(0);
            //
            // varmarginPerc1 = varmarginPerc1
            // console.log(varmarginPerc1)
            // if(varmarginPerc1 == 0)
            //     varmarginPerc1=1

            if (!rate || rate === '0') {
                selectMarginPerc1.value = 1;
                return 0;
            }

            var markup_decimal_value = rate;
            var hold_value = markup_decimal_value * 100;
            var hold_value2 = hold_value - 100;
            var new_margin_percentate = (hold_value2 / markup_decimal_value).toFixed();

            if (isNaN(rate)) {
                selectMarginPerc1.value = 1;
                return 0;
            }

            if (!isFinite(rate)) {
                selectMarginPerc1.value = 1;
                return 0;
            }

            // return new_margin_percentate;
            if(new_margin_percentate == 0){
                selectMarginPerc1.value = 1;
            } else {
               selectMarginPerc1.value = new_margin_percentate; 
            }
            

            // alert();
            price = document.querySelector("input[id=txtItemCost]").value
            markup = document.querySelector("input[id=txtSupMargin]").value
            itemmarkup = markup * price
            // alert(itemmarkup);
            // Vue.set(txtSupMargin, 'value', markup)
            // //vmSupMargin = markup
            Vue.set(txtItemMarkUp, 'value', itemmarkup.toFixed(2))


            /*-----------Freight Changes-----------*/
            varFreightCost = document.getElementById('txtFreightCost').value;
            varQty = document.getElementById('txtQuantity').value;
            fMarkup_value = document.getElementById('txtFreightMarkup').value;
            txtFreightSell.value = (varFreightCost * fMarkup_value).toFixed(2)
            txtFreight.value = (varFreightCost/varQty).toFixed(2)
            txtFeightWithMarkup.value = (txtFreightSell.value/varQty).toFixed(2)

            decNsetUpInit();
            logoNsetUpInit();
            finalValuesInit();
            cal_total_gp();
        }
    }
});

new Vue({
    el: '#txtQuantity',
    data: {},
    methods:
            {
                changeQuantity: function () {
                    /*-----------Freight Changes-----------*/
                    // varFreightCost = document.getElementById('txtFreightCost').value;
                    // varQty = document.getElementById('txtQuantity').value;
                    // fMarkup_value = document.getElementById('txtFreightMarkup').value;
                    //alert(txtQuantity.value)
                    txtFreight.value            = (txtFreightCost.value/txtQuantity.value).toFixed(2)
                    txtFeightWithMarkup.value   = (txtFreightSell.value/txtQuantity.value).toFixed(2)
                    txtFreightSell.value        = (txtFeightWithMarkup.value * txtQuantity.value).toFixed(2)

                    decNsetUpInit();
                    logoNsetUpInit();
                    finalValuesInit();
                    cal_total_gp();
                }

            }
});


new Vue({
    el: '#decoratioMarkUpTxt',
    data: {},
    methods:
        {
            changeDecMarkVue: function () {
                changeDecMark()
            }

        }
});

new Vue({
    el: '#setUpMarkUPTxt',
    data: {},
    methods:
        {
            changeSetUpMarkVue: function () {
                changeSetUpMark()
            }

        }
});

new Vue({
    el: '#setUpPer',
    data: {},
    methods:
        {
            changeSetUpPercVue: function () {
                changeSetUpPerc()
            }

        }
});


function updateSellPrice()
{
    if($("#updateSellPrice").prop("checked") == true) {
        $("#exSellPriceTxt").prop("disabled", false);
    }
    else
    {
        $("#exSellPriceTxt").prop("disabled", true);
    }
}


function editDec(rowId) {
    $("#unitCost_"+rowId).prop("disabled",false);
    $("#setUpCharge_"+rowId).prop("disabled",false);
    $("#edit_"+rowId).remove();
    $("#editColId_"+rowId).append("<button id=\"update_"+rowId+"\" onclick=\"updateDec("+rowId+")\">Update</button>");
}

function updateDec(rowId) {
    $("#unitCost_"+rowId).prop("disabled",true);
    $("#setUpCharge_"+rowId).prop("disabled",true);
    $("#update_"+rowId).remove();
    $("#editColId_"+rowId).append("<button id=\"edit_"+rowId+"\" onclick=\"editDec("+rowId+")\">Edit</button>");
    addingNewDecToList();
}

function deleteRow(rowId) {
    var rowCounter = $("#decTableRowCounter").val();
    $("#decTableRowCounter").val(Number(rowCounter)-Number(1));
    $("#editRowId_"+rowId).remove();
    addingNewDecToList();
}



/*
     * Get markup multiplier (rate) out of margin percentage
     * example: if you pass "36" it will return "1.56" as markup multiplier (rate)
     * @returns {float}
     */
function getMarkupOutOfMargin(margin) {

    if (!margin || margin === '0') {
        return 0;
    }

    var margin_value = parseInt(margin);
    var retail_lavel = 100;
    var buffer_value = retail_lavel - margin_value;
    var markup_percentage = ((retail_lavel / buffer_value) - 1);
    var markup_value = ((100 + markup_percentage * 100) / 100).toFixed(2);


    if (isNaN(markup_value)) {
        return 0;
    }

    if (!isFinite(markup_value)) {
        return 0;
    }

    return markup_value;

}

/*
 * Get margin percentage out of markup multiplier (rate)
 * example: if you pass "1.56" it will return "36" as margin percentage
 * @returns {integer}
 */
function getMarginOutOfMarkup(rate) {

    if (!rate || rate === '0') {
        return 0;
    }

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

    return new_margin_percentate;

}
//selectMarginPerc2 = document.getElementById('optFreightMargin');
// optFreightMargin.value = varmarginPerc2
// txtFreightMarkup.value = ((Number(varmarginPerc2)+100)/100).toFixed(2)
//console.log(varmarginPerc2)


// var descorationApp = new Vue({
//     el:'#decorationTable',
//     data:{
//
//     },
//     methods:{
//         fetchAllData:function(){
//             axios.post('cusCalcdecorationList',{
//             action:'fetchAll'
//             }).then(function (respose) {
//                 descorationApp.allData = respose.data;
//             });
//         }
//     },
// });

