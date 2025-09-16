<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peace Of All Nation</title>
    <link rel="stylesheet" href="./style/support.css">
    <link rel="stylesheet" href="./font-awesome/css/font-awesome.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <img src="./image/Un.png" alt="" class="bounce">
        <a href="./index.php"><li>Home</li></a>
        <a href="./vision.php"><li>Vision</li></a>
        <a href="./support.php"><li>Support & Contact</li></a>
        <a href="./about.php"><li>About</li></a>
        <!-- <button class="toggle"><i class="fa fa-toggle-off"></i></button> -->
    </header>
    <div class="body">
        <div class="image">
            <img src="./image/Donate_for_Ukraine_2D_illustration-removebg-preview (1).png" alt="">
        </div>
        <div class="content">
            <h1>Together We Can Help </h1>
            <h3>Donate To Help The Growth Of The Church</h3>
            <p>Peace of All Nations Church relies on the kindness of individuals like you. Your contribution helps us
                expand our ministries and provide valuable services like our free daycare program, enriching the lives
                of children and families.</p>
        </div>

    </div>
    <a href="tel:+234-803-308-5513"><nav class="contact"><img src="./image/Vector (2).png" alt=""></nav></a>
    <div class="donate">
        <button>
            <div class="content first" onclick="Displayone()">
                <img src="./image/Free_Photo___Gold_coin_naira_nigeria_currency_money_icon_sign_or_symbol_business_and_financial_exchange_3D_background_illustration-removebg-preview.png"
                    alt="" class="bounces">
                <h2>Nigerian Naira Donations</h2>
                <p>(NGN)</p>
            </div>
        </button>
        <button class="sec">
            <div class="content" onclick="Displaytwo()">
                <img src="./image/Premium_Photo___Dollar_Sign_Isolated_Dolar_symbol_on_Round_green_icon_3D_rendering-removebg-preview.png"
                    alt="" class="bounces">
                <h2>International Donations</h2>
                <p>(USD, EUR, GBP etc.)</p>
            </div>
        </button>
        <button class="third" onclick="Displaythree()">
            <div class="content ">
                <img src="./image/5_Most_Budding_Cryptocurrencies_to_Look_for_in_2023-removebg-preview.png" alt=""
                    class="bounces">
                <h2>Cryptocurrency</h2>
                <p>(BTC, ETH, TRON, BNB)</p>
            </div>
        </button>
    </div>




    <div class="trans">
        <div id="local" class="details">
            <h3>Account Details</h3>
            <h2>1215945944</h2>
            <p>Zenith Bank</p>
            <p>Peace of all nations international</p>
            <p>Thank You</p>
        </div>
        <div id="domiliciary" class="details">
            <h3>Account Details</h3>
            <h2>5071941492</h2>
            <p>Zenith Bank</p>
            <p>Peace of all nations international</p>
            <p>Thank You</p>
        </div>


        <div id="containers">
           <section id="method">
                    <button onclick="TetherTron()">
                        <div class="head">
                            <nav>
                                <img src="./image/289b1c64-e847-4a66-8a47-cac8116b0399.jpg" alt="" class="main">
                                <img src="./image/Tron (TRX) Logo PNG Vector (SVG) Free Download.jpg" alt=""
                                    class="sub">
                            </nav>
                            <h2>Tether(USDT TRC20)</h2>
                            <span>Recommended</span>
                        </div>
                        <p>
                            Processing time <span>Instant - 1 day</span><br>
                        </p>
                    </button>
                </section>
                <section id="method" class="space">
                    <button onclick="TetherETH()">
                        <div class="head">
                            <nav>
                                <img src="./image/289b1c64-e847-4a66-8a47-cac8116b0399.jpg" alt="" class="main">
                                <img src="./image/Wrapped Ether (WETH) Logo PNG Vector (SVG) Free Download.jpg" alt=""
                                    class="sub">
                            </nav>
                            <h2>Tether(USDT ERC20)</h2>
                            <span>Recommended</span>
                        </div>
                        <p>
                            Processing time <span>Instant - 1 day</span><br>
                        </p>
                    </button>
                </section>
                <section id="method">
                    <button onclick="Bitcoin()">
                        <div class="head">
                            <nav>
                                <img src="./image/BITCION.jpg" alt="" class="main">
                            </nav>
                            <h2>Bitcoin(BTC)</h2>
                        </div>
                        <p>
                            Processing time <span>Instant - 1 day</span><br>
                        </p>
                    </button>
                </section>
                <section id="method" class="space">
                    <button onclick="Tron()">
                        <div class="head">
                            <nav>
                                <img src="./image/Tron (TRX) Logo PNG Vector (SVG) Free Download.jpg" alt=""
                                    class="main">
                            </nav>
                            <h2>Tron</h2>
                        </div>
                        <p>
                            Processing time <span>Instant - 1 day</span><br>
                        </p>
                    </button>

                </section>

        </div>

    </div>
    <script>
        function Displayone() {
            const one = document.getElementById("local");
            const two = document.getElementById("domiliciary");
            const three = document.getElementById("containers");
          
            
    
            one.style.opacity = "1";
            two.style.opacity = "0";
            three.style.opacity = "0";
            one.style.display = "block";
            two.style.display = "none";
            three.style.display = "none";

        }
        function Displaytwo() {
            const one = document.getElementById("local");
            const two = document.getElementById("domiliciary");
            const three = document.getElementById("containers");
            
    
            one.style.opacity = "0";
            two.style.opacity = "1";
            three.style.opacity = "0";
            one.style.display = "none";
            two.style.display = "block";
            three.style.display = "none";
        }
        function Displaythree() {
            const one = document.getElementById("local");
            const two = document.getElementById("domiliciary");
            const three = document.getElementById("containers");
            
    
            one.style.opacity = "0";
            two.style.opacity = "0";
            three.style.opacity = "1";
            one.style.display = "none";
            two.style.display = "none";
            three.style.display = "block";
        }
    </script>
    <footer>
        <img src="./image/dad logo.png" alt="" class="bounces">
        <a href="./index.php"><li>Home</li></a>
        <a href="./vision.php"><li>Vision</li></a>
        <a href="./support.php"><li>Support & Contact</li></a>
        <a href="./about.php"><li>About</li></a>
        <p>@Peace Of All Nation | Created By <img src="./image/Untitled-1EWE.png" alt=""></p>
    </footer>

</body>

</html>