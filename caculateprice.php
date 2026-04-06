<?php
include("nav.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <style type="text/css">
        table {
            width: 50% !important;
            padding: 80px !important;
            background-color: #e1f0dadb !important;
            background-size: 1600px 760px;
            background-position: bottom;



        }

        .wave {
            position: absolute;
            top: 50vh;
            z-index: -1;
        }

        .price-table {

            background-size: 1600px;

            background-repeat: no-repeat;

        }

        table td {
            text-align: end;
        }

        table th,
        td {
            padding: 17px 40px !important;

            background-color: transparent !important;
        }

        .top-m {
            margin-top: 135px;
        }

        .backbtn {
            background-color: #99BC85;
            padding: 7px 35px;


        }

        .back {
            padding-top: 5px !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid top-m price-table">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="option.php" class="btn btn-success backbtn ms-2"><i class="bi bi-caret-left-fill"></i> <span class="back">Back</span> </a>
            </div>
            <h3 class="text-black   fw-bold">ခန့်မှန်းကုန်ကျစရိတ်/အမြတ်ငွေတွက်ချက်မှု</h3>
            <h3></h3>
        </div>




        <div class=" d-flex justify-content-center ">
            <table class="table shadow ">




                <?php
                $con = mysqli_connect("localhost", "root", "", "beanpj");
                if (isset($_POST['caculate'])) {
                    // code...


                    $pel = $_POST['kind'];
                    $aca = $_POST['aca'];
                    $price = $_POST['price'];

                    if ($pel == 'မတ်ပဲ') {

                        $sql = "SELECT * FROM pelprice WHERE item='mattpal'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 100000 * $aca;
                        $myay = 100000 * $aca;
                        $say = 400000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 600000 * $aca;
                        $revenue = 1580000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
            <tr>
                <th>
                    မျိုးစေ့ကုန်ကျစရိတ်
                </th>
                <td>
                    ' . $myosae . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ထွန်စက်မောင်းခ
                </th>
                <td>
                ' . $htunset . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    မြေညှိခ
                </th>
                <td>
                ' . $myay . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                </th>
                <td>
                ' . $say . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    အလုပ်သမားခ
                </th>
                <td>
                ' . $alote . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                </th>
                <td>
                ' . $ahtwe . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                </th>
                <td>
                    <b>' . $kone . ' ကျပ်</b>
                </td>
            </tr>

            <tr>
                <th>
                    ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                </th>
                <td>
                    <b>' . $revenue . ' ကျပ်</b>
                </td>
            </tr>


            <tr>
                <th class=" fs-4 text-center">
                    ခန့်မှန်းအမြတ်ငွေ
                </th>
                <td class=" fs-4 ">
                    <b>' . $profit . ' ကျပ်</b>
                </td>
            </tr>




        ';
                    } elseif ($pel == 'မြေပဲ') {

                        $sql = "SELECT * FROM pelprice WHERE item='groundnut'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 250000 * $aca;
                        $revenue = 1250000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
            <tr>
                <th>
                    မျိုးစေ့ကုန်ကျစရိတ်
                </th>
                <td>
                    ' . $myosae . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ထွန်စက်မောင်းခ
                </th>
                <td>
                ' . $htunset . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    မြေညှိခ
                </th>
                <td>
                ' . $myay . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                </th>
                <td>
                ' . $say . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    အလုပ်သမားခ
                </th>
                <td>
                ' . $alote . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                </th>
                <td>
                ' . $ahtwe . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                </th>
                <td>
                    <b>' . $kone . ' ကျပ်</b>
                </td>
            </tr>

            <tr>
                <th>
                    ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                </th>
                <td>
                    <b>' . $revenue . ' ကျပ်</b>
                </td>
            </tr>


            <tr>
                <th class=" fs-4 text-center">
                    ခန့်မှန်းအမြတ်ငွေ
                </th>
                <td class=" fs-4 ">
                    <b>' . $profit . ' ကျပ်</b>
                </td>
            </tr>




        ';
                    } elseif ($pel == 'ဘိုကိတ်ပဲ') {

                        $sql = "SELECT * FROM pelprice WHERE item='bocate'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 300000 * $aca;
                        $revenue = 1200000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    } elseif ($pel == 'စားတော်ပဲ') {

                        $sql = "SELECT * FROM pelprice WHERE item='satawpal'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 300000 * $aca;
                        $revenue = 1520000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    } elseif ($pel == 'ပဲစင်းငုံ') {

                        $sql = "SELECT * FROM pelprice WHERE item='pelsinngon'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 400000 * $aca;
                        $revenue = 1980000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
            <tr>
                <th>
                    မျိုးစေ့ကုန်ကျစရိတ်
                </th>
                <td>
                    ' . $myosae . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ထွန်စက်မောင်းခ
                </th>
                <td>
                ' . $htunset . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    မြေညှိခ
                </th>
                <td>
                ' . $myay . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                </th>
                <td>
                ' . $say . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    အလုပ်သမားခ
                </th>
                <td>
                ' . $alote . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                </th>
                <td>
                ' . $ahtwe . ' ကျပ်
                </td>
            </tr>

            <tr>
                <th>
                    ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                </th>
                <td>
                    <b>' . $kone . ' ကျပ်</b>
                </td>
            </tr>

            <tr>
                <th>
                    ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                </th>
                <td>
                    <b>' . $revenue . ' ကျပ်</b>
                </td>
            </tr>


            <tr>
                <th class=" fs-4 text-center">
                    ခန့်မှန်းအမြတ်ငွေ
                </th>
                <td class=" fs-4 ">
                    <b>' . $profit . ' ကျပ်</b>
                </td>
            </tr>




        ';
                    } elseif ($pel == 'ပဲထောပတ်') {

                        $sql = "SELECT * FROM pelprice WHERE item='palhtawpat'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 400000 * $aca;
                        $revenue = 2080000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    } elseif ($pel == 'ပဲကြီး') {

                        $sql = "SELECT * FROM pelprice WHERE item='palkyi'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 400000 * $aca;
                        $revenue = 1740000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    } elseif ($pel == 'ကုလားပဲ') {

                        $sql = "SELECT * FROM pelprice WHERE item='kalapal'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 350000 * $aca;
                        $revenue = 1504000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    } elseif ($pel == 'ပဲပုပ်') {

                        $sql = "SELECT * FROM pelprice WHERE item='palpote'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 80000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 200000 * $aca;
                        $revenue = 880000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    } elseif ($pel == 'ပဲတီစိမ်း') {

                        $sql = "SELECT * FROM pelprice WHERE item='pelti'";
                        $query = mysqli_query($con, $sql);
                        while ($a = mysqli_fetch_assoc($query)) {
                            $pelprice = $a['price'];
                            // code...
                        }
                        $myosae = $pelprice * $aca;
                        $htunset = 60000 * $aca;
                        $myay = 60000 * $aca;
                        $say = 200000 * $aca;
                        $alote = $price * 30;
                        $ahtwe = 250000 * $aca;
                        $revenue = 1248000 * $aca;
                        $kone = $myosae + $htunset + $myay + $say + $alote + $ahtwe;
                        $profit = $revenue - $kone;
                        echo '
       
                        <tr>
                            <th>
                                မျိုးစေ့ကုန်ကျစရိတ်
                            </th>
                            <td>
                                ' . $myosae . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ထွန်စက်မောင်းခ
                            </th>
                            <td>
                            ' . $htunset . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                မြေညှိခ
                            </th>
                            <td>
                            ' . $myay . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ဆေးအမျိုးမျိုးကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $say . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                အလုပ်သမားခ
                            </th>
                            <td>
                            ' . $alote . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းအထွေထွေကုန်ကျစရိတ်
                            </th>
                            <td>
                            ' . $ahtwe . ' ကျပ်
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ခန့်မှန်းစုစုပေါင်းကုန်ကျစရိတ်
                            </th>
                            <td>
                                <b>' . $kone . ' ကျပ်</b>
                            </td>
                        </tr>
            
                        <tr>
                            <th>
                                ' . $aca . ' ဧကပျမ်းမျှအထွက်နှုန်းခန့်မှန်း၀င်ငွေ
                            </th>
                            <td>
                                <b>' . $revenue . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
                        <tr>
                            <th class=" fs-4 text-center">
                                ခန့်မှန်းအမြတ်ငွေ
                            </th>
                            <td class=" fs-4 ">
                                <b>' . $profit . ' ကျပ်</b>
                            </td>
                        </tr>
            
            
            
            
                    ';
                    }
                }
                ?>

            </table>
        </div>



    </div>

    <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="#99BC85" fill-opacity="0.8" d="M0,128L40,144C80,160,160,192,240,186.7C320,181,400,139,480,133.3C560,128,640,160,720,186.7C800,213,880,235,960,218.7C1040,203,1120,149,1200,117.3C1280,85,1360,75,1400,69.3L1440,64L1440,320L1400,320C1360,320,1280,320,1200,320C1120,320,1040,320,960,320C880,320,800,320,720,320C640,320,560,320,480,320C400,320,320,320,240,320C160,320,80,320,40,320L0,320Z"></path>
    </svg>
</body>

</html>