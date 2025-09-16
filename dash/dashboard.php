<?php
require "model_dash.php";
require "ctrl_dash.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["email"];
    $password = $_POST["password"];

    // Check if user is valid
    if (IsUserValid($username, $password)) {
        // Create session immediately
        createSession($username, 200);

        // Redirect to dashboard
        header("Location: ../dash/dashboard.php");
        exit;
    }else {
        ob_start(); // Start output buffering
        echo '<span class="error-message">Invalid username or password</span>';
        $error_message = ob_get_clean(); // Get the buffered content and clear the buffer
        header("Location: ../access/login.php?error=" . urlencode($error_message)); // Redirect with error message
        exit;
    }
}
if (isSessionValid(getSessionCookie(), 200)) {
    $contactFile = "../asset/database_contact_appointment.txt";
    $contactHTML = "";
    $emailToCheck = getSessionCookie(); 
    if ($fp = fopen($contactFile, 'r')) {
        // Read the file line by line
        while (($line = fgets($fp)) !== false) {
          $arrRet = explode("|", $line);
      
          // Extract data from $arrRet (assuming first 2 elements are head and body)
          $fullname = trim($arrRet[0]);
          $number = trim($arrRet[1]);
                
    
                // Concatenate HTML for a transaction entry
                $contactHTML .= "<p class=\"alert\" >";
                $contactHTML .= "<span class=\"one\">$fullname</span>";
                $contactHTML .= "<span class=\"two\">$number</span>";
                $contactHTML .= "</p> <br>";
                
            }
        // Close the file
  fclose($fp);
} else {
  // Handle the case where the file couldn't be opened
  echo "Error opening file: $contactFile";
}
    echo  <<<DASHHEADER
    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peace Of All Nation</title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <link rel="stylesheet" href="../font-awesome/css/font-awesome.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <img src="../image/dad logo.png" alt="" class="bounce">
        <h2>Dashboard</h2>
        <button onclick="window.location.href = '../index.php';"><a href="./logout.php">Log Out</a></button>
    </header>
    <nav><button onclick = "visionshare()" id ="vision">Vision</button>
    <button onclick = "contact()" id = "appoint">Appointment</button>
    </nav>
    <div>
        <section class="one">
        <h1>Vision</h1>
        <form action="./ctrl_vision.php" method="post">
            <label for="">Heading </label><br>
            <input type="text" name="head" placeholder="Make it short and simple" id="head"><br><br>
            <label for="">Body</label><br>
            <input type="text" name="body" id="body" placeholder="body"><br><br>
            <button>Submit</button>
        </form>
    </section>
    <section class="two">
        <h1>Appointment</h1>
        <p>$contactHTML</p>
    </section>
    </div>
    <footer>

    </footer>
</body>

</html>
DASHHEADER;
}
else { // Session not valid, clear session and redirect
    
    clearSession();
    header("Location: ../access/login.php");
    exit;
  }

?>
?>
<script>
    function visionshare(){
        const one = document.getElementById("vision")
        const ones = document.querySelector(".one")
        const two = document.getElementById("appoint")
        const twos = document.querySelector(".two")

        one.style.backgroundColor = "rgb(1, 174, 238)";
        one.style.color = "white";
        ones.style.display = "block";
        two.style.backgroundColor = "rgba(0, 0, 0, 0)";
        two.style.color = "rgba(0, 0, 0, 0.8)";
        twos.style.display =  "none";
    }
    function contact(){
        const one = document.getElementById("vision")
        const ones = document.querySelector(".one")
        const two = document.getElementById("appoint")
        const twos = document.querySelector(".two")

        one.style.backgroundColor = "rgba(0, 0, 0, 0)";
        one.style.color = "rgba(0, 0, 0, 0.8)";
        ones.style.display = "none";
        two.style.backgroundColor = "rgb(1, 174, 238)";
        two.style.color = "white";
        twos.style.display =  "block";
    }
</script>