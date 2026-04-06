<style>
    input[type=text],
    select {
        width: 100%;
        padding: 12px 20px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input[type=submit] {
        width: 100%;
        background-color: #4CAF50;
        color: white;
        padding: 10px;
        margin: 8px 0;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type=submit]:hover {
        background-color: #45a049;
    }

    input[type=reset] {
        width: 100%;
        background-color: red;
        color: white;
        padding: 10px;
        margin: 8px 0;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type=reset]:hover {
        background-color: red;
    }

    #box {
        border-radius: 5px;
        background-color: #f2f2f2;
        padding: 20px;
        margin: 0px 200px 0px 200px;
    }

    .btn {
        position: relative;
        font-size: 17px;
        text-transform: uppercase;
        text-decoration: none;
        padding: 1em 2.5em;
        display: inline-block;
        border-radius: 6em;
        transition: all .2s;
        border: none;
        font-family: inherit;
        font-weight: 500;
        color: black;
        background-color: #99BC85;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .btn:active {
        transform: translateY(-1px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
    }

    .btn::after {
        content: "";
        display: inline-block;
        height: 100%;
        width: 100%;
        border-radius: 100px;
        position: absolute;
        top: 0;
        left: 0;
        z-index: -1;
        transition: all .4s;
    }

    .btn::after {
        background-color: #fff;
    }

    .btn:hover::after {
        transform: scaleX(1.4) scaleY(1.6);
        opacity: 0;
    }

    .selectBox {
        width: 500px;
    }

    .twatbutton {
        padding: 10px 20px;

        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        font-weight: 500;
        color: #000;
        background-color: #99BC85;
        border: none;
        border-radius: 45px;
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease 0s;
        cursor: pointer;
        outline: none;
    }

    .twatbutton:hover {
        background-color: #99BC85;
        box-shadow: 0px 15px 20px rgba(46, 229, 157, 0.4);
        color: #fff;
        transform: translateY(-5px);
    }

    .twatbutton:active {
        transform: translateY(-1px);
    }
</style>
</head>

<body>

    <?php
    include("nav.php");
    ?>




    <div class="jumbotron text-center topHeight">
        <h2>ကုန်ကျစရိတ် ခန့်မှန်းတွက်ချက်ရန်</h2>

    </div>
    <div id="box" class="p-5 mt-5">
        <form method="POST" action="caculateprice.php">

            <div class=" d-flex justify-content-between">
                <div class=" selectBox ">


                    <select class="form-select " aria-label="Default select example" name="country" id="countryId" onchange="getStateByCountry();" required>
                        <option selected value="">ခရိုင်ရွေးပါ</option>
                        <option value="">ပုသိမ် ခရိုင်</option>
                        <option value="">မြောင်းမြခရိုင်</option>
                        <option value="">မြန်အောင်ခရိုင်</option>
                        <option value="">ဖျာပုံခရိုင်</option>
                        <option value="">ကျုံပျော်ခရိုင်</option>

                    </select>
                </div>


                <div class="selectBox">


                    <select class="form-select " aria-label="Default select example" name="kind" id="countryId" onchange="getStateByCountry();">

                        <option selected class="">ပဲအမျိုးအစား ရွေးပါ</option>
                        <option name=" " value="မတ်ပဲ">မတ်ပဲ</option>
                        <option name=" " value="ပဲတီစိမ်း">ပဲတီစိမ်း</option>
                        <option name=" " value="မြေပဲ">မြေပဲ</option>
                        <option name=" " value="ဘိုကိတ်ပဲ">ဘိုကိတ်ပဲ</option>
                        <option name=" " value="စားတော်ပဲ">စားတော်ပဲ</option>
                        <option name=" " value="ပဲစင်းငုံ">ပဲစင်းငုံ</option>
                        <option name=" " value="ပဲထောပတ်">ပဲထောပတ်</option>
                        <option name=" " value="ပဲကြီး">ပဲကြီး</option>
                        <option name=" " value="ကုလားပဲ">ကုလားပဲ</option>
                        <option name=" " value="ပဲပုပ်">ပဲပုပ်</option>

                    </select>
                </div>
            </div>


            <div class="mb-2 mt-3">

                <input type="text" name="aca" class="form-control" id="exampleFormControlInput1" placeholder="ဧက">

            </div>

            <div class="mb-3">


                <input type="text" name="price" class="form-control" id="exampleFormControlInput1" placeholder="အလုပ်သမားခ">
            </div>



            <div class=" d-flex text-center">
                <input type="submit" class=" me-2  w-50  twatbutton" data-bs-toggle="modal" data-bs-target="#exampleModal" name="caculate" value="တွက်မည်">
                </input>

                <input type="reset" class=" me-2  w-50 twatbutton" data-bs-toggle="modal" data-bs-target="#exampleModal" name="caculate" value="ဖျက်မည်">
                </input>


        </form>
    </div>