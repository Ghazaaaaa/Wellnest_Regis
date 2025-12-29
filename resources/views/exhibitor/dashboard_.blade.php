@extends('layouts.app')
@section('title')
  Exhibitor Registration - Indonesia International Halal Festival
@endsection


@section('styles')
  <link href={{asset('css/exhibitor/dashboard.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="mt-110" style="display: flex; flex-direction:row">      
<svg width="3013" height="3161" viewBox="0 0 3013 3161" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 50%; max-width:800px; height:auto">
  <g id="Group 110">
  <g id="Silvers 2">
  <g id="Group 61">
  <rect id="silver-1" x="4" y="399" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="silver-4" x="4" y="483" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="silver-2" x="88" y="399" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="silver-5" x="88" y="483" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="silver-3" x="172" y="399" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="silver-6" x="172" y="483" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 65">
  <rect id="Rectangle 310" x="1232" y="402" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324" x="1232" y="486" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320" x="1316" y="402" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325" x="1316" y="486" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323" x="1400" y="402" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326" x="1400" y="486" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 63">
  <rect id="Rectangle 310_2" x="618" y="401" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_2" x="618" y="485" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_2" x="702" y="401" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_2" x="702" y="485" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_2" x="786" y="401" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_2" x="786" y="485" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 66">
  <rect id="Rectangle 310_3" x="1846" y="404" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_3" x="1846" y="488" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_3" x="1930" y="404" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_3" x="1930" y="488" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_3" x="2014" y="404" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_3" x="2014" y="488" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 69">
  <rect id="Rectangle 310_4" x="2460" y="406" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_4" x="2460" y="490" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_4" x="2544" y="406" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_4" x="2544" y="490" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_4" x="2628" y="406" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_4" x="2628" y="490" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 81">
  <rect id="Rectangle 310_5" x="311" y="399" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_5" x="311" y="483" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_5" x="395" y="399" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_5" x="395" y="483" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_5" x="479" y="399" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_5" x="479" y="483" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 67">
  <rect id="Rectangle 310_6" x="1539" y="402" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_6" x="1539" y="486" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_6" x="1623" y="402" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_6" x="1623" y="486" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_6" x="1707" y="402" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_6" x="1707" y="486" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 64">
  <rect id="Rectangle 310_7" x="925" y="401" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_7" x="925" y="485" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_7" x="1009" y="401" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_7" x="1009" y="485" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_7" x="1093" y="401" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_7" x="1093" y="485" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 68">
  <rect id="Rectangle 310_8" x="2153" y="404" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_8" x="2153" y="488" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_8" x="2237" y="404" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_8" x="2237" y="488" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_8" x="2321" y="404" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_8" x="2321" y="488" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 70">
  <rect id="Rectangle 310_9" x="2767" y="406" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_9" x="2767" y="490" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_9" x="2851" y="406" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_9" x="2851" y="490" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_9" x="2935" y="406" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_9" x="2935" y="490" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  </g>
  <g id="Silvers 3">
  <g id="Group 98">
  <rect id="Rectangle 310_10" x="8" y="2995" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_10" x="8" y="3079" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_10" x="92" y="2995" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_10" x="92" y="3079" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_10" x="176" y="2995" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_10" x="176" y="3079" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 99">
  <rect id="Rectangle 310_11" x="1236" y="2998" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_11" x="1236" y="3082" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_11" x="1320" y="2998" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_11" x="1320" y="3082" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_11" x="1404" y="2998" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_11" x="1404" y="3082" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 100">
  <rect id="Rectangle 310_12" x="622" y="2997" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_12" x="622" y="3081" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_12" x="706" y="2997" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_12" x="706" y="3081" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_12" x="790" y="2997" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_12" x="790" y="3081" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 101">
  <rect id="Rectangle 310_13" x="1850" y="3000" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_13" x="1850" y="3084" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_13" x="1934" y="3000" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_13" x="1934" y="3084" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_13" x="2018" y="3000" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_13" x="2018" y="3084" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 102">
  <rect id="Rectangle 310_14" x="2464" y="3002" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_14" x="2464" y="3086" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_14" x="2548" y="3002" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_14" x="2548" y="3086" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_14" x="2632" y="3002" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_14" x="2632" y="3086" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 103">
  <rect id="Rectangle 310_15" x="315" y="2995" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_15" x="315" y="3079" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_15" x="399" y="2995" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_15" x="399" y="3079" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_15" x="483" y="2995" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_15" x="483" y="3079" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 104">
  <rect id="Rectangle 310_16" x="1543" y="2998" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_16" x="1543" y="3082" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_16" x="1627" y="2998" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_16" x="1627" y="3082" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_16" x="1711" y="2998" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_16" x="1711" y="3082" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 105">
  <rect id="Rectangle 310_17" x="929" y="2997" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_17" x="929" y="3081" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_17" x="1013" y="2997" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_17" x="1013" y="3081" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_17" x="1097" y="2997" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_17" x="1097" y="3081" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 106">
  <rect id="Rectangle 310_18" x="2157" y="3000" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_18" x="2157" y="3084" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_18" x="2241" y="3000" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_18" x="2241" y="3084" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_18" x="2325" y="3000" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_18" x="2325" y="3084" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 107">
  <rect id="Rectangle 310_19" x="2771" y="3002" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_19" x="2771" y="3086" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_19" x="2855" y="3002" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_19" x="2855" y="3086" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_19" x="2939" y="3002" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_19" x="2939" y="3086" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  </g>
  <g id="Silvers 1">
  <g id="Group 71">
  <rect id="Rectangle 310_20" x="2460" y="181" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_20" x="2460" y="265" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_20" x="2544" y="181" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_20" x="2544" y="265" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_20" x="2628" y="181" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_20" x="2628" y="265" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  <g id="Group 72">
  <rect id="Rectangle 310_21" x="2767" y="181" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 324_21" x="2767" y="265" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 320_21" x="2851" y="181" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 325_21" x="2851" y="265" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 323_21" x="2935" y="181" width="71" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  <rect id="Rectangle 326_21" x="2935" y="265" width="70" height="71" fill="white" stroke="#5D6460" stroke-width="8"/>
  </g>
  </g>
  <g id="Golds 1">
  <g id="Group 73">
  <rect id="Rectangle 326_22" x="7" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328" x="7" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327" x="124" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329" x="124" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 77">
  <rect id="Rectangle 326_23" x="1235" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_2" x="1235" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_2" x="1352" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_2" x="1352" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 74">
  <rect id="gold-5" x="314" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="gold-7" x="314" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="gold-6" x="431" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="gold-8" x="431" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 78">
  <rect id="Rectangle 326_24" x="1542" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_3" x="1542" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_3" x="1659" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_3" x="1659" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 75">
  <rect id="Rectangle 326_25" x="621" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_4" x="621" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_4" x="738" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_4" x="738" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 79">
  <rect id="Rectangle 326_26" x="1849" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_5" x="1849" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_5" x="1966" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_5" x="1966" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 76">
  <rect id="Rectangle 326_27" x="928" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_6" x="928" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_6" x="1045" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_6" x="1045" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 80">
  <rect id="Rectangle 326_28" x="2156" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_7" x="2156" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_7" x="2273" y="617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_7" x="2273" y="732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  </g>
  <g id="Golds 2">
  <g id="Group 82">
  <rect id="Rectangle 326_29" x="7" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_8" x="7" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_8" x="124" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_8" x="124" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 83">
  <rect id="Rectangle 326_30" x="1235" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_9" x="1235" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_9" x="1352" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_9" x="1352" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 84">
  <rect id="Rectangle 326_31" x="314" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_10" x="314" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_10" x="431" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_10" x="431" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 85">
  <rect id="Rectangle 326_32" x="1542" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_11" x="1542" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_11" x="1659" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_11" x="1659" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 86">
  <rect id="Rectangle 326_33" x="621" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_12" x="621" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_12" x="738" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_12" x="738" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 87">
  <rect id="Rectangle 326_34" x="1849" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_13" x="1849" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_13" x="1966" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_13" x="1966" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 88">
  <rect id="Rectangle 326_35" x="928" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_14" x="928" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_14" x="1045" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_14" x="1045" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 89">
  <rect id="Rectangle 326_36" x="2156" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_15" x="2156" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_15" x="2273" y="2261" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_15" x="2273" y="2376" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  </g>
  <g id="Golds 3">
  <g id="Group 90">
  <rect id="Rectangle 326_37" x="8" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_16" x="8" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_16" x="125" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_16" x="125" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 91">
  <rect id="Rectangle 326_38" x="1236" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_17" x="1236" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_17" x="1353" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_17" x="1353" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 92">
  <rect id="Rectangle 326_39" x="315" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_18" x="315" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_18" x="432" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_18" x="432" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 93">
  <rect id="Rectangle 326_40" x="1543" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_19" x="1543" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_19" x="1660" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_19" x="1660" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 94">
  <rect id="Rectangle 326_41" x="622" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_20" x="622" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_20" x="739" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_20" x="739" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 95">
  <rect id="Rectangle 326_42" x="1850" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_21" x="1850" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_21" x="1967" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_21" x="1967" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 108">
  <rect id="Rectangle 326_43" x="2468" y="2622" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_22" x="2468" y="2737" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_22" x="2585" y="2622" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_22" x="2585" y="2737" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 96">
  <rect id="Rectangle 326_44" x="929" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_23" x="929" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_23" x="1046" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_23" x="1046" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 97">
  <rect id="Rectangle 326_45" x="2157" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_24" x="2157" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_24" x="2274" y="2617" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_24" x="2274" y="2732" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  <g id="Group 109">
  <rect id="Rectangle 326_46" x="2775" y="2622" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 328_25" x="2775" y="2737" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 327_25" x="2892" y="2622" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  <rect id="Rectangle 329_25" x="2892" y="2737" width="117" height="117" fill="white" stroke="#B0933E" stroke-width="8"/>
  </g>
  </g>
  <rect id="platinum-3" x="7.5" y="1061.5" width="207" height="392" fill="white" stroke="#5C7A94" stroke-width="15"/>
  <rect id="platinum-2" x="7.5" y="1663.5" width="207" height="392" fill="white" stroke="#5C7A94" stroke-width="15"/>
  <g id="Diamonds 1">
  <rect id="Rectangle 329_26" x="324" y="995" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 330" x="627" y="995" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 331" x="934" y="995" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 341" x="1554" y="995" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 345" x="2168" y="995" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  </g>
  <g id="Diamonds 2">
  <rect id="diamond-4" x="322" y="1297" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="diamond-5" x="625" y="1297" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="diamond-6" x="932" y="1297" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 342" x="1552" y="1297" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 346" x="2166" y="1297" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  </g>
  <g id="Diamonds 3">
  <rect id="Rectangle 335" x="320" y="1599" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 336" x="623" y="1599" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 337" x="930" y="1599" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 343" x="1550" y="1599" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 347" x="2164" y="1599" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  </g>
  <g id="Diamonds 4">
  <rect id="Rectangle 338" x="320" y="1901" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 339" x="623" y="1901" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 340" x="930" y="1901" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 344" x="1550" y="1901" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  <rect id="Rectangle 348" x="2164" y="1901" width="214" height="214" fill="white" stroke="#158F8B" stroke-width="8"/>
  </g>
  <g id="Umkms 3">
  <rect id="Rectangle 310_22" x="2932.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 313" x="2711.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 311" x="2859.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 314" x="2638.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 312" x="2785.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 315" x="2564.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  </g>
  <g id="Umkms 2">
  <rect id="Rectangle 322" x="2211.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 340_2" x="2286.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 328_26" x="1769.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 334" x="1327.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 323_22" x="1990.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 329_27" x="1548.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="umkm-7" x="1106.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 324_22" x="2138.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 330_2" x="1696.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 336_2" x="1254.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 325_22" x="1917.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 331_2" x="1475.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="umkm-6" x="1033.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 326_47" x="2064.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 332" x="1622.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 338_2" x="1180.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 327_26" x="1843.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 333" x="1401.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="umkm-5" x="959.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  </g>
  <g id="Umkms 1">
  <rect id="Rectangle 317" x="237.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 319" x="164.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 320_22" x="311.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  <rect id="Rectangle 321" x="90.5" y="2.5" width="74" height="74" fill="white" stroke="#FF7D78" stroke-width="5"/>
  </g>
  </g>
  </svg>
  
        
  <div style="margin-inline: 20px">
    <h1>BOOTH SELECTED</h1>
    <h2 id="selected-booth-1">-</h2>
    <h3 id="size-selected-booth-1">Size: 0x0</h3>
    <p id="price-selected-booth-1">Rp. 0</p>
  </div>

</div>



@endsection


@section('scripts')
    <script src={{asset('js/konva.min.js')}}></script>
    <script src={{asset('js/exhibitor/booth.js')}}></script>
@endsection