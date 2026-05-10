<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home-Storage & Move</title>
    <?php include_once('includes/site-master.php') ?>
</head>
<body>
<?php include_once('includes/header.php') ?>
<!-- =========================banner=================== -->
    <section id="sub-banner" class="sub-banner">
        <div class="shape-1">
            <img src="images/ab-5.png" alt="">
        </div>
        <div class="shape-2">
            <img src="images/ab-4.png" alt="">
        </div>
        <!-- <div class="shape">
            <img src="images/sub.png" alt="">
        </div> -->
        <div class="contain">
            <div class="banner_cntnt">
                <div class="content">
                    <h1>Checkout</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- ============ -->
    <section id="detailProduct" class="sub_pages chk">
            <div class="contain">
                <form action="" method="post" autocomplete="off" id="payment-form">
                    <div class="flexRow flex">
                    <div class="col col1">
                    <div class="blk">
                                <h5>Please fill this form! Thank you for shopping by!</h5>
                                <div class="guset_user">
                                    <div class="_header">
                                        <h3>PERSONAL DETAILS</h3>
                                    </div>
                                    <div class="row formRow">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_fullname" name="" class="txtBox" value="" placeholder="Full Name" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="email" id="mem_guest" name="" class="txtBox" value="" placeholder="Email Address" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_phone" name="" class="txtBox" value="" placeholder="Phone Number" required="required">
                                            </div>
                                            
                                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_city" name="" class="txtBox" value="" placeholder="City" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="g_state" name="" class="txtBox" required="required">
                                                    <option value="">- Select State -</option>
                                                    <option value="1">Alabama</option><option value="2">Alaska</option><option value="3">Arizona</option><option value="4">Arkansas</option><option value="5">California</option><option value="6">Colorado</option><option value="7">Connecticut</option><option value="8">Delaware</option><option value="9">District of Columbia</option><option value="10">Florida</option><option value="11">Georgia</option><option value="12">Hawaii</option><option value="13">Idaho</option><option value="14">Illinois</option><option value="15">Indiana</option><option value="16">Iowa</option><option value="17">Kansas</option><option value="18">Kentucky</option><option value="19">Louisiana</option><option value="20">Maine</option><option value="21">Maryland</option><option value="22">Massachusetts</option><option value="23">Michigan</option><option value="24">Minnesota</option><option value="25">Mississippi</option><option value="26">Missouri</option><option value="27">Montana</option><option value="28">Nebraska</option><option value="29">Nevada</option><option value="30">New Hampshire</option><option value="31">New Jersey</option><option value="32">New Mexico</option><option value="33">New York</option><option value="34">North Carolina</option><option value="35">North Dakota</option><option value="36">Ohio</option><option value="37">Oklahoma</option><option value="38">Oregon</option><option value="39">Pennsylvania</option><option value="40">Rhode Island</option><option value="41">South Carolina</option><option value="42">South Dakota</option><option value="43">Tennessee</option><option value="44">Texas</option><option value="45">Utah</option><option value="46">Vermont</option><option value="47">Virginia</option><option value="48">Washington</option><option value="49">West Virginia</option><option value="50">Wisconsin</option><option value="51">Wyoming</option>   
                                                </select>
                                            </div> -->
                                            
                                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="g_zip" class="txtBox" value="" placeholder="Zip" required="required">
                                            </div> -->
                                        
                                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="g_country" name="" class="txtBox" required="required">
                                                    <option value="">- Select Country -</option>
                                                    <option value="United States">United States</option>   
                                                </select>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="g_state" name="" class="txtBox" required="required">
                                                    <option value="">- Select State -</option>
                                                    <option value="1">Alabama</option><option value="2">Alaska</option><option value="3">Arizona</option><option value="4">Arkansas</option><option value="5">California</option><option value="6">Colorado</option><option value="7">Connecticut</option><option value="8">Delaware</option><option value="9">District of Columbia</option><option value="10">Florida</option><option value="11">Georgia</option><option value="12">Hawaii</option><option value="13">Idaho</option><option value="14">Illinois</option><option value="15">Indiana</option><option value="16">Iowa</option><option value="17">Kansas</option><option value="18">Kentucky</option><option value="19">Louisiana</option><option value="20">Maine</option><option value="21">Maryland</option><option value="22">Massachusetts</option><option value="23">Michigan</option><option value="24">Minnesota</option><option value="25">Mississippi</option><option value="26">Missouri</option><option value="27">Montana</option><option value="28">Nebraska</option><option value="29">Nevada</option><option value="30">New Hampshire</option><option value="31">New Jersey</option><option value="32">New Mexico</option><option value="33">New York</option><option value="34">North Carolina</option><option value="35">North Dakota</option><option value="36">Ohio</option><option value="37">Oklahoma</option><option value="38">Oregon</option><option value="39">Pennsylvania</option><option value="40">Rhode Island</option><option value="41">South Carolina</option><option value="42">South Dakota</option><option value="43">Tennessee</option><option value="44">Texas</option><option value="45">Utah</option><option value="46">Vermont</option><option value="47">Virginia</option><option value="48">Washington</option><option value="49">West Virginia</option><option value="50">Wisconsin</option><option value="51">Wyoming</option>   
                                                </select>
                                            </div> -->
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_city" name="" class="txtBox" value="" placeholder="City" required="required">
                                            </div>
                                            <!-- <div>
                                                <div class="lblBtn col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <input type="checkbox" id="g_same_address">
                                                    <label for="g_same_address">
                                                    Billing Address and Shipping Address Same.</label>
                                                </div>
                                            </div>
                                        
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="" name="" class="txtBox" value="" placeholder="Full Name" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="email" id="" name="" class="txtBox" value="" placeholder="Email Address" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="" name="" class="txtBox" value="" placeholder="Phone Number" required="required">
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="" class="txtBox" value="" placeholder="Shipping Address" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="" name="" class="txtBox" value="" placeholder="City" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="" name="" class="txtBox" required="required">
                                                    <option value="">- Select State -</option>
                                                    <option value="1">Alabama</option><option value="2">Alaska</option><option value="3">Arizona</option><option value="4">Arkansas</option><option value="5">California</option><option value="6">Colorado</option><option value="7">Connecticut</option><option value="8">Delaware</option><option value="9">District of Columbia</option><option value="10">Florida</option><option value="11">Georgia</option><option value="12">Hawaii</option><option value="13">Idaho</option><option value="14">Illinois</option><option value="15">Indiana</option><option value="16">Iowa</option><option value="17">Kansas</option><option value="18">Kentucky</option><option value="19">Louisiana</option><option value="20">Maine</option><option value="21">Maryland</option><option value="22">Massachusetts</option><option value="23">Michigan</option><option value="24">Minnesota</option><option value="25">Mississippi</option><option value="26">Missouri</option><option value="27">Montana</option><option value="28">Nebraska</option><option value="29">Nevada</option><option value="30">New Hampshire</option><option value="31">New Jersey</option><option value="32">New Mexico</option><option value="33">New York</option><option value="34">North Carolina</option><option value="35">North Dakota</option><option value="36">Ohio</option><option value="37">Oklahoma</option><option value="38">Oregon</option><option value="39">Pennsylvania</option><option value="40">Rhode Island</option><option value="41">South Carolina</option><option value="42">South Dakota</option><option value="43">Tennessee</option><option value="44">Texas</option><option value="45">Utah</option><option value="46">Vermont</option><option value="47">Virginia</option><option value="48">Washington</option><option value="49">West Virginia</option><option value="50">Wisconsin</option><option value="51">Wyoming</option>   
                                                </select>
                                            </div>
                                            
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="" class="txtBox" value="" placeholder="Zip" required="required">
                                            </div>
                                        
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="" name="" class="txtBox" required="required">
                                                    <option value="">- Select Country -</option>
                                                    <option value="United States">United States</option>   
                                                </select>
                                            </div> -->
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="" class="txtBox" value="" placeholder="Postcode" required="required">
                                            </div>
                                            
                                        </div>
                                    
                                </div>

                            </div>
                            <div class="blk">
                                
                                <div class="guset_user">
                                    <div class="_header">
                                        <h3>BILLING DETAILS</h3>
                                    </div>
                                    <div class="row formRow">
                                            <div>
                                                <div class="lblBtn col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <input type="checkbox" id="g_same_address">
                                                    <label for="g_same_address">
                                                    Are Billing and Personal details Same?</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_fullname" name="" class="txtBox" value="" placeholder="Full Name" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="email" id="mem_guest" name="" class="txtBox" value="" placeholder="Email Address" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_phone" name="" class="txtBox" value="" placeholder="Phone Number" required="required">
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="g_add1" class="txtBox" value="" placeholder="Billing Address" required="required">
                                            </div>

                                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_city" name="" class="txtBox" value="" placeholder="City" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="g_state" name="" class="txtBox" required="required">
                                                    <option value="">- Select State -</option>
                                                    <option value="1">Alabama</option><option value="2">Alaska</option><option value="3">Arizona</option><option value="4">Arkansas</option><option value="5">California</option><option value="6">Colorado</option><option value="7">Connecticut</option><option value="8">Delaware</option><option value="9">District of Columbia</option><option value="10">Florida</option><option value="11">Georgia</option><option value="12">Hawaii</option><option value="13">Idaho</option><option value="14">Illinois</option><option value="15">Indiana</option><option value="16">Iowa</option><option value="17">Kansas</option><option value="18">Kentucky</option><option value="19">Louisiana</option><option value="20">Maine</option><option value="21">Maryland</option><option value="22">Massachusetts</option><option value="23">Michigan</option><option value="24">Minnesota</option><option value="25">Mississippi</option><option value="26">Missouri</option><option value="27">Montana</option><option value="28">Nebraska</option><option value="29">Nevada</option><option value="30">New Hampshire</option><option value="31">New Jersey</option><option value="32">New Mexico</option><option value="33">New York</option><option value="34">North Carolina</option><option value="35">North Dakota</option><option value="36">Ohio</option><option value="37">Oklahoma</option><option value="38">Oregon</option><option value="39">Pennsylvania</option><option value="40">Rhode Island</option><option value="41">South Carolina</option><option value="42">South Dakota</option><option value="43">Tennessee</option><option value="44">Texas</option><option value="45">Utah</option><option value="46">Vermont</option><option value="47">Virginia</option><option value="48">Washington</option><option value="49">West Virginia</option><option value="50">Wisconsin</option><option value="51">Wyoming</option>   
                                                </select>
                                            </div> -->
                                            
                                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="g_zip" class="txtBox" value="" placeholder="Zip" required="required">
                                            </div> -->
                                        
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="g_country" name="" class="txtBox" required="required">
                                                    <option value="">- Select Country -</option>
                                                    <option value="United States">United States</option>   
                                                </select>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="g_state" name="" class="txtBox" required="required">
                                                    <option value="">- Select State -</option>
                                                    <option value="1">Alabama</option><option value="2">Alaska</option><option value="3">Arizona</option><option value="4">Arkansas</option><option value="5">California</option><option value="6">Colorado</option><option value="7">Connecticut</option><option value="8">Delaware</option><option value="9">District of Columbia</option><option value="10">Florida</option><option value="11">Georgia</option><option value="12">Hawaii</option><option value="13">Idaho</option><option value="14">Illinois</option><option value="15">Indiana</option><option value="16">Iowa</option><option value="17">Kansas</option><option value="18">Kentucky</option><option value="19">Louisiana</option><option value="20">Maine</option><option value="21">Maryland</option><option value="22">Massachusetts</option><option value="23">Michigan</option><option value="24">Minnesota</option><option value="25">Mississippi</option><option value="26">Missouri</option><option value="27">Montana</option><option value="28">Nebraska</option><option value="29">Nevada</option><option value="30">New Hampshire</option><option value="31">New Jersey</option><option value="32">New Mexico</option><option value="33">New York</option><option value="34">North Carolina</option><option value="35">North Dakota</option><option value="36">Ohio</option><option value="37">Oklahoma</option><option value="38">Oregon</option><option value="39">Pennsylvania</option><option value="40">Rhode Island</option><option value="41">South Carolina</option><option value="42">South Dakota</option><option value="43">Tennessee</option><option value="44">Texas</option><option value="45">Utah</option><option value="46">Vermont</option><option value="47">Virginia</option><option value="48">Washington</option><option value="49">West Virginia</option><option value="50">Wisconsin</option><option value="51">Wyoming</option>   
                                                </select>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="g_city" name="" class="txtBox" value="" placeholder="City" required="required">
                                            </div>
                                            <!-- <div>
                                                <div class="lblBtn col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <input type="checkbox" id="g_same_address">
                                                    <label for="g_same_address">
                                                    Billing Address and Shipping Address Same.</label>
                                                </div>
                                            </div>
                                        
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="" name="" class="txtBox" value="" placeholder="Full Name" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="email" id="" name="" class="txtBox" value="" placeholder="Email Address" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="" name="" class="txtBox" value="" placeholder="Phone Number" required="required">
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="" class="txtBox" value="" placeholder="Shipping Address" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" id="" name="" class="txtBox" value="" placeholder="City" required="required">
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="" name="" class="txtBox" required="required">
                                                    <option value="">- Select State -</option>
                                                    <option value="1">Alabama</option><option value="2">Alaska</option><option value="3">Arizona</option><option value="4">Arkansas</option><option value="5">California</option><option value="6">Colorado</option><option value="7">Connecticut</option><option value="8">Delaware</option><option value="9">District of Columbia</option><option value="10">Florida</option><option value="11">Georgia</option><option value="12">Hawaii</option><option value="13">Idaho</option><option value="14">Illinois</option><option value="15">Indiana</option><option value="16">Iowa</option><option value="17">Kansas</option><option value="18">Kentucky</option><option value="19">Louisiana</option><option value="20">Maine</option><option value="21">Maryland</option><option value="22">Massachusetts</option><option value="23">Michigan</option><option value="24">Minnesota</option><option value="25">Mississippi</option><option value="26">Missouri</option><option value="27">Montana</option><option value="28">Nebraska</option><option value="29">Nevada</option><option value="30">New Hampshire</option><option value="31">New Jersey</option><option value="32">New Mexico</option><option value="33">New York</option><option value="34">North Carolina</option><option value="35">North Dakota</option><option value="36">Ohio</option><option value="37">Oklahoma</option><option value="38">Oregon</option><option value="39">Pennsylvania</option><option value="40">Rhode Island</option><option value="41">South Carolina</option><option value="42">South Dakota</option><option value="43">Tennessee</option><option value="44">Texas</option><option value="45">Utah</option><option value="46">Vermont</option><option value="47">Virginia</option><option value="48">Washington</option><option value="49">West Virginia</option><option value="50">Wisconsin</option><option value="51">Wyoming</option>   
                                                </select>
                                            </div>
                                            
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="" class="txtBox" value="" placeholder="Zip" required="required">
                                            </div>
                                        
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <select id="" name="" class="txtBox" required="required">
                                                    <option value="">- Select Country -</option>
                                                    <option value="United States">United States</option>   
                                                </select>
                                            </div> -->
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12  ">
                                                <input type="text" name="" id="" class="txtBox" value="" placeholder="Postcode" required="required">
                                            </div>
                                            
                                        </div>
                                    
                                </div>

                            </div>
                        </div>
                    <div class="col col2">
                            <div class="blk">
                                <div class="_header">
                                    <h3>Your Order</h3>
                                </div>
                                <div class="inner-1">
                        <div class="content">
                            <div class="vidBlk popBtn" data-popup="video" style="background-image: url('images/wh.png')"></div>
                            <h4>What's Included</h4>
                            <ul class="list-me">
                                <li>High Converting Script</li>
                                <li>Powerful Voice-Over</li>
                                <li>​Engaging Animation</li>
                                <li>​Music & SFX</li>
                                <li>2 X Revisions</li>
                                <li>4+ Weeks Delivery</li>
                                <li>Custom Graphics</li>
                            </ul>
                            <div class="price-plan">
                                <p>
                                    <strong>$698</strong></p>
                            </div>
                            
                            
                        </div>
                    </div>
                            </div>
                            <div class="blk">
                                <div class="_header">
                                    <h3>Payment Method</h3>
                                </div>
                                <div class="creditCard">
                                    <div class="flex flex-2 headCredit cardSecBar">
                                        <div class="inner">
                                            <div class="lblBtn text-left">
                                                <input type="radio" id="card1" tabindex="1" name="card" checked="">
                                                <label for="card1">Credit Card</label>
                                            </div>
                                        </div>
                                        <div class="inner">
                                            <ul class="text-right">
                                                <li><img src="images/card1.svg" alt=""></li>
                                                <li><img src="images/card2.svg" alt=""></li>
                                                <li><img src="images/card3.svg" alt=""></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="flex flex-2 cardSec">
                                        <div class="inner">
                                            <input type="text" name="" placeholder="Card Number" value="" class="txtBox">
                                        </div>
                                        <div class="inner">
                                            <input type="text" name="" placeholder="Card Holder" value="" class="txtBox">
                                        </div>
                                        <div class="inner">
                                            <input type="text" id="dp1606474773409" name="" class="txtBox datepicker hasDatepicker" placeholder="Expiry (mm/dd/yy)">
                                        </div>
                                        <div class="inner">
                                            <input type="text" id="" name="" class="txtBox" placeholder="CVC ?">
                                            <div class="info">
                                                    <i class="fa fa-question"></i>
                                                    <div class="infoTip">3-digit security code usually found on the back of your card. American Express cards have a 4-digit code located on the front.</div>
                                                </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-2 headCredit paypalSecBar">
                                        <div class="inner">
                                            <div class="lblBtn text-left">
                                                <input type="radio" id="card2" tabindex="1" name="card">
                                                <label for="card2">Pay Pal</label>
                                            </div>
                                        </div>
                                        <div class="inner">
                                        </div>
                                    </div>
                                    <div class="paypalSec text-center">
                                        <div class="ico"><img src="images/card-out.svg" alt=""></div>
                                        <p>After clicking "Complete order", you will be redirected to PayPal to complete your purchase securely.</p>
                                    </div>

                                    

                                </div>
                                <div class="sq-field text-center">
                                    <button type="submit" class="webBtn" id="sq-creditcard">Pay Now</button>
                                    <div class="total">
                                        <ul>
                                            <li><span>Total:</span></li>
                                            <li>$698</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                        
                    </div>
                </form>
            </div>
    </section>
<?php include_once('includes/footer.php') ?>
</body>
</html>