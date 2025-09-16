<?php
$visionFile = "./asset/database_vision.txt";
$visionsHTML = "";

// Open the file for reading
if ($fp = fopen($visionFile, 'r')) {
  // Read the file line by line
  while (($line = fgets($fp)) !== false) {
    $arrRet = explode("|", $line);

    // Extract data from $arrRet (assuming first 2 elements are head and body)
    $head = trim($arrRet[0]);
    $body = trim($arrRet[1]);

    // Concatenate HTML for a transaction entry
    $visionsHTML .= "<div class=\"container\" id=\"transactions\">";
    $visionsHTML .= "<div class=\"content\">";
    $visionsHTML .= "<h2>$head</h2>";
    $visionsHTML .= "<p>$body</p>";
    $visionsHTML .= "</div>";
    $visionsHTML .= "<section>";
    $visionsHTML .= "<nav class=\"img\">";
    $visionsHTML .= "<img src=\"./image/WhatsApp_Image_2024-07-28_at_11.43.23_4e466347-removebg-preview.png\" >";
    $visionsHTML .= "</nav>";
    $visionsHTML .= "</section>";
    $visionsHTML .= "</div> <br>";
  }


  // Close the file
  fclose($fp);
} else {
  // Handle the case where the file couldn't be opened
  echo "Error opening file: $visionFile";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peace Of All Nation</title>
    <link rel="stylesheet" href="./style/vision.css">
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
            <!-- <img src="./image/dad logo.png" alt=""> -->
            <h1>Unveiling the<br><span>Pastor's Vision</span></h1>
        </div>
    </div>
    <a href="tel:+234-803-308-5513"><nav class="contact"><img src="./image/Vector (2).png" alt=""></nav></a>
    <div class="vision_share">
    <p>Spoken Words</p>
        <h3>Vision And Message From The Founder </h3>
           <?php
           echo $visionsHTML
           ?>
           </div>
        <!-- <div class="content">
            <h2></h2>
            <p> </p>
        </div> -->
    </div>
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