@extends('layouts.mainFronend')

@section('content')

    <style type="text/css">
        .item-box {
            width: 30% !important;
            padding: 12px;
        }
        .item-box .prices {
            margin: 28px 0 7px !important;
            min-height: 29px !important;
        }

        @media (max-width: 680px){
            .item-box {
                width: 100% !important;
            }
            .item-box .prices {
                font-size: 19px !important;
            }
        }

        .item-box .picture {
            box-shadow: none !important;
            border: 1px solid #bdb8b8 !important;
        }
    </style>
    <div class="master-wrapper-content">
        <div class="ajax-loading-block-window" style="display: none">
            <div class="loading-image">
            </div>
        </div>
        <div class="master-column-wrapper">
            <div class="center-2">
                <div class="page category-page">
                    <div class="breadcrumb">
                        <ul>
                            <li>
                                <a href="./" title="Home">Home</a>
                                <span class="delimiter">/</span>
                            </li>
                            <li>
                                <strong class="current-item">News</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="page-body">
                        <div class="product-filters">
                        </div>
                        <div class="product-grid">
                            <div class="item-grid">
                                <div class="item-box">
                                    <div class="product-item">
                                        <div class="picture">
                                            <a href="" title="">
                                                <img alt="" src="./images/1899212.jpg" title="" />
                                            </a>
                                            <h2 class="product-title">
                                                <p>Car Vent Mount Mobile Phone Holder</p>
                                            </h2>
                                        </div>

                                    </div>
                                </div>
                                <div class="item-box">
                                    <div class="product-item">
                                        <div class="picture">
                                            <a href="" title="">
                                                <img alt="" src="./images/1899212.jpg" title="" />
                                            </a>
                                            <h2 class="product-title">
                                                <p>Car Vent Mount Mobile Phone Holder</p>
                                            </h2>
                                        </div>

                                    </div>
                                </div>
                                <div class="item-box">
                                    <div class="product-item">
                                        <div class="picture">
                                            <a href="" title="">
                                                <img alt="" src="./images/1899212.jpg" title="" />
                                            </a>
                                            <h2 class="product-title">
                                                <p>Car Vent Mount Mobile Phone Holder</p>
                                            </h2>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="side-2">
                <div class="block filter-block block-category-navigation">
                    <div class="title" style=" margin-bottom: 2px; ">
                        <strong>Product Search</strong>
                    </div>
                    <input type="text" name="" style=" width: 100%; " placeholder="Enter keyword(s)">
                    <select id="" name="" style=" width: 100%; margin-bottom: 2px;">
                        <option selected="selected" value="">Sub Categories List</option>
                            <option value="">Sub Cate</option>
                    </select>
                    <select id="" name="" style=" width: 100%; margin-bottom: 2px;">
                        <option selected="selected" value="">Price Range</option>
                        <option>Test</option>
                    </select>
                    <button class="btn btn-primary" type="submit" style=" margin-right: 20px; background: #adadad; border: none;">GO</button>
                    <button class="btn btn-primary" type="submit" style=" background: transparent; color: #000; border: none; font-weight: 600; ">RESET</button>
                </div>
                <div class="block block-category-navigation">
                    <div class="title">
                        <strong>Categories</strong>
                    </div>
                    <div class="listbox">
                        <ul class="list">

                                <li class="">
                                    <a id="showHideMenu" style=" padding-left: 0; "><i class="fa fa-play" aria-hidden="true" style=" background: #b8aed3; padding: 3px 6px; color: #fff; border-radius: 75px; width: 16px; font-size: 9px; text-align: center; height: 16px; "></i>
                                        Top Cat
                                    </a>
                                    <ul id="sub-menu-1">
                                        <li class="">
                                            <a id="showHideMenu2">Sub Cate</a>
                                                 <ul id="sub-menu-2">
                                                     <li class=""><a>Main Pro</a></li>
                                                 </ul>
                                        </li>
                                    </ul>
                                </li>

                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
