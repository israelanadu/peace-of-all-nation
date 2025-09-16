<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style/about.css">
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
            <img src="./image/dad logo.png" alt="" class="bounces">
            <h1>JOIN OUR <br> <span>COMMUNITY</span></h1>
        </div>
    </div>
    <a href="tel:+234-803-308-5513"><nav class="contact"><img src="./image/Vector (2).png" alt=""></nav></a>
    <div class="members">
        <h2>Ministry Leaders</h2>
        <p> Embrace Growth, Participate in Our Transformative Community</p>
        <div class="cover">
            <div class="container" id="one">
                <div class="content">
                    <img src="./image/comma.svg" alt="">
                    <p>Mr. Anadu Israel, a seasoned software engineer with <span class="years">5</span> years of experience, has generously
                        dedicated his time to sharing his technical expertise with his church community. A passionate
                        environmentalist and graduate of the Federal University of Technology Owerri, Mr. Israel's
                        deep-rooted love for technology drives his commitment to making a positive impact.</p>
                    <h3> Anadu Israel </h3>
                </div>
                <div class="image">
                    <div class="img">
                        <img src="./image/studio_me_-removebg-preview (1).png" alt="">
                    </div>
                    <div class="ima">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                    </div>
                </div>
            </div>
            
            <div class="container active" id="two">
                <div class="content">
                    <img src="./image/comma.svg" alt="">
                    <p>Rev./Pastor Anadu Felix, a dedicated leader with over 10
                        years of pastoral experience, feels called by God to serve the community.
                        He is an ordained minister, having graduated from the Mountain of Fire Pastoral School.</p>
                    <h3>Anadu Felix</h3>
                </div>
                <div class="image">
                    <div class="img">
                        <img src="./image/WhatsApp_Image_2024-07-28_at_11.43.23_4e466347-removebg-preview.png" alt="">
                    </div>
                    <div class="ima">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                    </div>
                </div>
            </div>
            <div class="container" id="three">
                <div class="content">
                    <img src="./image/comma.svg" alt="">
                    <p>Miss Ozioma, the daughter of renowned prophet Anadu Felix, is following in her father's
                        footsteps, aspiring to become a prophetess. A qualified electrical engineer, Miss Ozioma is also
                        a dedicated relationship counselor and the chair of the Daycare Committee.
                    </p>
                    <h3> Anadu Ozioma</h3>
                </div>
                <div class="image">
                    <div class="img">
                        <img src="./image/Screenshot__599_-removebg-preview.png" alt="">
                    </div>
                    <div class="ima">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                        <img src="./image/star.svg" alt="">
                    </div>
                </div>
            </div>
        </div>
        <nav>
            <button onclick="Displayone()" id="first"></button>
            <button onclick="Displaytwo()" id="second"></button>
            <button onclick="Displaythree()" id="third"></button>
        </nav>
    </div>
    <script>
        const containerWrapper = document.querySelector('.members .cover');
        let currentContainer = containerWrapper.querySelector('.active');

        function blurAndSwitch() {
            const nextContainer = currentContainer.nextElementSibling || containerWrapper.querySelector('.container:first-child'); // Get next or first container

            // Apply blur effect to current container
            currentContainer.style.filter = 'blur(5px)'; // Adjust blur amount (larger value = more blur)

            // Remove blur after a delay and switch active container
            setTimeout(() => {
                currentContainer.style.filter = 'none';
                currentContainer.classList.remove('active');
                nextContainer.classList.add('active');
                currentContainer = nextContainer;
            }, 1000); // Adjust delay for blur duration (in milliseconds)
        }
        setInterval(blurAndSwitch, 5000);
    </script>
    <script>
        function Displayone() {
            const one = document.getElementById("one");
            const two = document.getElementById("two");
            const three = document.getElementById("three");
            const first = document.getElementById("first");
            const second = document.getElementById("second");
            const third = document.getElementById("third");


            one.style.opacity = "1";
            two.style.opacity = "0";
            three.style.opacity = "0";
            first.style.backgroundColor = "rgb(1, 61, 121)";
            second.style.backgroundColor = "rgb(217, 217, 217)";
            third.style.backgroundColor = "rgb(217, 217, 217)";
        }
        function Displaytwo() {
            const one = document.getElementById("one");
            const two = document.getElementById("two");
            const three = document.getElementById("three");
            const first = document.getElementById("first");
            const second = document.getElementById("second");
            const third = document.getElementById("third");


            one.style.opacity = "0";
            two.style.opacity = "1";
            three.style.opacity = "0";
            first.style.backgroundColor = "rgb(217, 217, 217)";
            second.style.backgroundColor = "rgb(1, 61, 121)";
            third.style.backgroundColor = "rgb(217, 217, 217)";
        }
        function Displaythree() {
            const one = document.getElementById("one");
            const two = document.getElementById("two");
            const three = document.getElementById("three");
            const first = document.getElementById("first");
            const second = document.getElementById("second");
            const third = document.getElementById("third");


            one.style.opacity = "0";
            two.style.opacity = "0";
            three.style.opacity = "1";
            first.style.backgroundColor = "rgb(217, 217, 217)";
            second.style.backgroundColor = "rgb(217, 217, 217)";
            third.style.backgroundColor = "rgb(1, 61, 121)";
        }
    </script>







    <div class="info">
        <section>
            <h2>3+</h2>
            <p>Years of existence</p>
        </section>
        <section>
            <h2>10+</h2>
            <p>Workers</p>
        </section>
        <section>
            <h2>50+</h2>
            <p>Members</p>
        </section>
    </div>





    <div class="about">
        <div class="float">
            <h3>Where It <br><span>Began</span> </h3>
        </div>
        <div class="content">
            <p>
                In the year 2022, a truth became impossible to ignore. Witnessing discord in our community and even
                within the church walls – places where love should be the very foundation – ignited a fire within me. It
                became clear that the message of God's love needed to be rekindled, not just in the world, but even in
                sacred spaces. <br><br>

                This ministry was born from that fire. We believe that through the transformative power of God's word,
                we can cultivate a community of peace and compassion, one heart at a time. Here, at our first and only
                house of worship, located at No. 9 Peter Eruteye Street, Mende, Maryland, we seek to heal divisions,
                bridge differences, and build a place where love truly resides. <br><br>

                Our journey has just begun, and as we establish our roots, we hold onto the unwavering hope that God
                will touch the hearts of people from all over the world. We believe that together, through your generous
                donations, we can uplift the peace and joy that should be brimming in the world through Christ. Your
                contribution, big or small, will be a testament to the unifying power of faith and will help us build a
                beacon of hope for generations to come.
            </p>
        </div>

    </div>
    <script>
        const triggerHeights = 1000; // Height at which the color changes (in pixels)

        window.addEventListener('scroll', function () {
            const scrolled = window.scrollY; // Get current scroll position
            if (scrolled >= triggerHeights) {
                document.body.style.backgroundColor = 'rgb(24, 24, 36)'; // Change to desired color
            } else {
                document.body.style.backgroundColor = 'rgb(255, 255, 255)'; // Reset to initial color
            }
        });
    </script>
    <div class="donate">
        <a href="./support.php"><button id="myButton">Donate To God</button></a>
    </div>
    <script>
        const button = document.getElementById("myButton");
        const scrollTrigger = 1950; // Adjust this value to your desired scroll position (in pixels)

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
<script>
                function updateAge() {
                    const spanElement = document.querySelector(".years");
                    const currentYear = new Date().getFullYear(); // Get the current year
                    const birthYear = 2022; // Replace with the actual birth year
                  
                    const age = currentYear - birthYear;
                    spanElement.textContent = age;
                  }
                  
                  // Call the function initially to set the age
                  updateAge();
                  
                  // Update the age every year on January 1st
                  setInterval(() => {
                    const currentDate = new Date();
                    if (currentDate.getMonth() === 0 && currentDate.getDate() === 1) {
                      updateAge();
                    }
                  }, 1000 * 60 * 60 * 24 * 365);
            </script>