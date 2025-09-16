<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="Author" content="MK">
    <title>Peace Of All Nation</title>
    <link rel="icon" type="image/png" href="image/dad logo.png">
    <link rel="stylesheet" href="./style/index.css">
    <link rel="stylesheet" href="./font-awesome/css/font-awesome.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <img src="./image/dad logo.png" alt="" class="bounce">
        <a href="./index.php"><li>Home</li></a>
        <a href="./vision.php"><li>Vision</li></a>
        <a href="./support.php"><li>Support & Contact</li></a>
        <a href="./about.php"><li>About</li></a>
        <!-- <button class="toggle"><i class="fa fa-toggle-off"></i></button> -->
    </header>
    <div class="body">
        <div class="content">
            <img src="./image/dad logo.png" alt="">
            <h1>Peace Of <br>All <span><i class="fa fa-globe"></i> Nation</span></h1>
            <a href="./about.php"><button class="first">Join Us</button></a>
            <a href="./about.php"><button>Contact us</button></a>
        </div>
    </div>
    <a href="tel:+234-803-308-5513"><nav class="contact"><img src="./image/Vector (2).png" alt=""></nav></a>
    <div class="about">
        <div class="first">
            <section>
                <nav>
                    <img src="./image/download__19_-removebg-preview.png" alt="">
                </nav>
                <nav>
                    <img src="./image/Exploring_the_Evolution_of_Depression-removebg-preview.png" alt="">
                </nav>
            </section>
            <nav class="navigate">
                <h3>Lists</h3>
                <button onclick="DisplayService()">
                    <li class="active" id="ser"> <img src="./image/download__20_-removebg-preview.png" alt="">Services</li>
                </button>
                <button onclick="DisplayProgram()">
                    <li id="pro"> <img src="./image/Free_Vector___Conference_concept_illustration-removebg-preview.png"
                            alt="">Programs</li>
                </button>
                <button onclick="DisplayCare()">
                    <li id="car"> <img
                            src="./image/Premium_Vector___Good_little_kid_helping_friend_that_falling_on_the_floor-removebg-preview.png"
                            alt=""> Children care</li>
                </button>
                <li></li>
            </nav>

        </div>
        <div class="second">
            <div class="service" id="service">
                <nav><img src="./image/Screenshot (602).png" alt=""></nav>
                <nav><img src="./image/studio me .jpg" alt=""></nav>
                <nav><img src="./image/Screenshot (599).png" alt=""></nav>
                <nav><img src="./image/Screenshot (603).png" alt=""></nav>
                <h4>+3</h4>
                <h2 class="topic">Church Services</h2>
                <p>At our church, we believe in the transformative power of Jesus Christ. We're a welcoming community
                    passionate about sharing the message of hope, peace, and joy found in the Gospel. <br><br>
                    Join us for our weekly services .</p>

                <li class="head">
                    <h3>Sunday Service</h3>
                </li>
                <li>Start by 8:00AM - 12:00PM </li>

                <li class="head">
                    <h3>Monday Service</h3>
                </li>
                <li>Start by 7:00AM - 8:00AM</li><br>

                <li class="head">
                    <h3>Thursday Service</h3>
                </li>
                <li>Start by 6:00PM - 8:00PM </li>


            </div>
            <div class="service" id="program">
                <nav><img src="./image/Screenshot (602).png" alt=""></nav>
                <nav><img src="./image/studio me .jpg" alt=""></nav>
                <nav><img src="./image/Screenshot (599).png" alt=""></nav>
                <nav><img src="./image/Screenshot (603).png" alt=""></nav>
                <h4>+3</h4>
                <h2 class="topic">Special Programs</h2>
                <p>Seeking guidance? We offer programs for spiritual growth, including mentorship, liberation from
                    burdens, and baptism. If you're interested in learning more or connecting with faith, <br><br>
                    please contact us.</p>
                <form action="./index_info/ctrl_index.php" method="post">
                    <label for="">Full Name</label><br>
                    <input type="text" name="fullname" placeholder="full name"><br>
                    <label for="">Phone</label><br>
                    <input type="number" name="number" placeholder="09000000000"><br><br>
                    <button class="submit">Submit</button>
                </form>

            </div>
            <div class="service" id="care">
                <nav><img src="./image/Screenshot (602).png" alt=""></nav>
                <nav><img src="./image/Screenshot (600).png" alt=""></nav>
                <nav><img src="./image/Screenshot (601).png" alt=""></nav>
                <nav><img src="./image/Screenshot (603).png" alt=""></nav>
                <h4>+3</h4>
                <h2 class="topic">Day Care Service</h2>
                <p>Peace of All Nation Church offers a free daycare program for members, allowing them to work with
                    peace of mind. We're located at <br>
                  <span>   9 Peter Eruteye Street,<br> Mende Maryland,<br> Lagos. </span>
                    </p>
               <p>
                For those interested in learning more or supporting our ministry through donations,<br> please contact us.
               </p>
               <a href="tel:+234-803-308-5513"><button>Click Here</button></a>
            </div>

        </div>
        <div class="first l">
            <img src="./image/download (22).jpeg" alt="" id="img1">
            <img src="./image/download (21).jpeg" alt="" id="img2">
            <img src="./image/Kindergarten Activities for Volume.jpeg" alt="" id="img3">
        </div>
    </div>
    <script>
        function DisplayService() {
            const service = document.getElementById("service");
            const img1 = document.getElementById("img1");
            const ser = document.getElementById("ser");
            const program = document.getElementById("program");
            const img2 = document.getElementById("img2");
            const pro = document.getElementById("pro");
            const care = document.getElementById("care");
            const img3 = document.getElementById("img3");
            const car = document.getElementById("car");

            service.style.opacity = "1";
            service.style.display = "block";
            img1.style.opacity = "1";
            ser.style.borderLeft = "3px solid rgb(1, 61, 121)";
            ser.style.backgroundColor = "rgb(244, 243, 250)";
            program.style.opacity = "0";
            program.style.display = "none";
            img2.style.opacity = "0";
            pro.style.borderLeft = "0px solid rgb(1, 61, 121)";
            pro.style.backgroundColor = "rgba(0, 0, 0, 0)";
            care.style.opacity = "0";
            care.style.display = "none";
            img3.style.opacity = "0"; 
            car.style.borderLeft = "0px solid rgb(1, 61, 121)";
            car.style.backgroundColor = "rgba(0, 0, 0, 0)";
        }
        function DisplayProgram() {
            const service = document.getElementById("service");
            const img1 = document.getElementById("img1");
            const ser = document.getElementById("ser");
            const program = document.getElementById("program");
            const img2 = document.getElementById("img2");
            const pro = document.getElementById("pro");
            const care = document.getElementById("care");
            const img3 = document.getElementById("img3");
            const car = document.getElementById("car");

            service.style.opacity = "0";
            service.style.display = "none";
            img1.style.opacity = "0";
            ser.style.borderLeft = "0px solid rgb(1, 61, 121)";
            ser.style.backgroundColor = "rgba(0, 0, 0, 0)";
            program.style.opacity = "1";
            program.style.display = "block";
            img2.style.opacity = "1";
            pro.style.borderLeft = "3px solid rgb(1, 61, 121)";
            pro.style.backgroundColor = "rgb(244, 243, 250)";
            care.style.opacity = "0";
            care.style.display = "none";
            img3.style.opacity = "0"; 
            car.style.borderLeft = "0px solid rgb(1, 61, 121)";
            car.style.backgroundColor = "rgba(0, 0, 0, 0)";
        }
        function DisplayCare() {
            const service = document.getElementById("service");
            const img1 = document.getElementById("img1");
            const ser = document.getElementById("ser");
            const program = document.getElementById("program");
            const img2 = document.getElementById("img2");
            const pro = document.getElementById("pro");
            const care = document.getElementById("care");
            const img3 = document.getElementById("img3");
            const car = document.getElementById("car");

            service.style.opacity = "0";
            service.style.display = "none";
            img1.style.opacity = "0";
            ser.style.borderLeft = "0px solid rgb(1, 61, 121)";
            ser.style.backgroundColor = "rgba(0, 0, 0, 0)";
            program.style.opacity = "0";
            program.style.display = "none";
            img2.style.opacity = "0";
            pro.style.borderLeft = "0px solid rgb(1, 61, 121)";
            pro.style.backgroundColor = "rgba(0, 0, 0, 0)";
            care.style.opacity = "1";
            care.style.display = "block";
            img3.style.opacity = "1"; 
            car.style.borderLeft = "3px solid rgb(1, 61, 121)";
            car.style.backgroundColor = "rgb(244, 243, 250)";
        }
    </script>
    <script>
        const firstDiv = document.querySelector(".about .first");
        const scrollTriggers = 200; // Adjust this value to your desired scroll position (in pixels)

        window.addEventListener("scroll", function () {
            const scrolled = window.scrollY;

            if (scrolled >= scrollTriggers) {
                firstDiv.classList.add("animate"); // Add a class for animation
            } else {
                firstDiv.classList.remove("animate"); // Remove the class to stop animation
            }
        });
        const firstDivs = document.querySelector(".about .first.l");
        const scrollTriggerss = 200; // Adjust this value to your desired scroll position (in pixels)

        window.addEventListener("scroll", function () {
            const scrolled = window.scrollY;

            if (scrolled >= scrollTriggerss) {
                firstDivs.classList.add("animates"); // Add a class for animation
            } else {
                firstDivs.classList.remove("animates"); // Remove the class to stop animation
            }
        });
    </script>


    <div class="wings">
        <img src="./image/Browse_thousands_of_Raven_Logo_images_for_design_inspiration-removebg-preview.png" alt="">
    </div>


    <div class="headline">
        <section class="container one">
            <nav>
                <h2><span>Find Peace & Family,</span> Peace of All Nation Church Welcomes You</h2>
            </nav>
            <nav>
                <img src="./image/dad logo.png" alt="" class="bounces">
            </nav>
        </section>
        <section class="container two">
            <nav>
                <h2><span>Where Cultures Unite,</span> P.O.A.N Offers Spiritual Growth & Community</h2>
            </nav>
            <nav>
                <img src="./image/Free_Vector___Conference_concept_illustration-removebg-preview.png" alt=""
                    class="rotateBounce ">
            </nav>
        </section>
        <section class="container three">
            <nav>
                <h2><span>Grow in Faith, Grow Together,</span>Daycare Services at P.O.A.N</h2>
            </nav>
            <nav>
                <img src="./image/Premium_Vector___Little_kids_and_friend_play_with_toy_clay_plasticine-removebg-preview.png"
                    alt="" class="bounces">
            </nav>
        </section>

        <section class="container two">
            <nav>
                <h2><span>Seeking Peace?</span> Find Your Path With Us</h2>
            </nav>
            <nav>
                <img src="./image/Benefits-removebg-preview.png" alt="" class="rotateBounce">
            </nav>
        </section>
    </div>

    <script>
        const triggerColor = 1200; // Height at which the color changes (in pixels)

        window.addEventListener('scroll', function () {
            const scrolled = window.scrollY; // Get current scroll position
            if (scrolled >= triggerColor) {
                document.body.style.backgroundColor = 'rgb(255,255,255)'; // Change to desired color
            } else {
                document.body.style.backgroundColor = 'rgb(233, 234, 250)'; // Reset to initial color
            }
        });
    </script>
    <div class="video" id="myVideo">
        <video src="./video/0821 (1)(2).mp4" autoplay muted controls></video>
    </div>

    <script>
        const triggerHeights = 3800; // Height at which the color changes (in pixels)

        window.addEventListener('scroll', function () {
            const scrolled = window.scrollY; // Get current scroll position
            if (scrolled >= triggerHeights) {
                document.body.style.backgroundColor = 'rgb(24, 24, 36)'; // Change to desired color
            } else {
                document.body.style.backgroundColor = 'rgb(255, 255, 255)'; // Reset to initial color
            }
        });

        const div = document.getElementById("myVideo");

        window.addEventListener("scroll", function () {
            const scrolled = window.scrollY;

            if (scrolled >= triggerHeights) {
                div.style.width = "100%";
                div.style.left = "0%";

            } else {
                div.style.width = "90%";
                div.style.left = "5%";

            }
        });

    </script>
    <div class="line">
        <h3>God Of<br>
            <span>Peace Of All Nation</span>
        </h3>
        <li>Divine healer </li>
        <li>Joy Giver</li>
        <li class="one">Comforter</li>
        <li class="two">Protector</li>
        <li class="three">Miracle worker</li>
        <li class="four">King Of Kings</li>
        <li class="five">Realiable God</li>
        <li class="six">Heloyi</li>
        <li class="seven">His Name Goes on</li>
        <li></li>
    </div>
    <div class="script">
        <div class="one">
            <h4><img src="./image/download__22_-removebg-preview.png" alt="" class="bounce"> <span>Leviticus 26:6</span>
            </h4>
            <p>I will grant peace in the land, and you will lie down and no one will make you afraid. I will remove wild
                beasts from the land, and the sword will not pass through your country</p>
        </div>
        <div class="two">
            <h4><img src="./image/Christian_Cross_Vector_Art_PNG__Christian_Illustration_Of_Wooden_Cross_And_Shroud__Spring__Saint__Vector_PNG_Image_For_Free_Download-removebg-preview.png"
                    alt="" class="bounce"><span>John 3:16</span> </h4>
            <p>For God so loved the world that he gave his one and only Son, that whoever believes in him shall not
                perish but have eternal life</p>
        </div>
    </div>
    <div class="donate">
        <a href="./support.php"><button id="myButton">Donate To God</button></a>
    </div>
    <script>
        const button = document.getElementById("myButton");
        const scrollTrigger = 5800; // Adjust this value to your desired scroll position (in pixels)

        window.addEventListener("scroll", function () {
            const scrolled = window.scrollY;

            if (scrolled >= scrollTrigger) {
                button.style.width = "60%";

            } else {
                button.style.width = "80%";

            }
        });
    </script>
    
    <footer>
        <img src="./image/Un.png" alt="" class="bounces">
        <a href="./index.php"><li>Home</li></a>
        <a href="./vision.php"><li>Vision</li></a>
        <a href="./support.php"><li>Support & Contact</li></a>
        <a href="./about.php"><li>About</li></a>
        
        <p>@Peace Of All Nation | Created By <img src="./image/logome.png" alt=""></p>
    </footer>
    
</body>

</html>