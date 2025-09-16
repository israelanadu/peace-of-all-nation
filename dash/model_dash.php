<?php
function Isuservalid(string $username, string $password) {
    $dataArr = loadDatabase("../asset/database.txt");

	if (array_key_exists($username, $dataArr)) {
		if ($dataArr[$username] == $password){
            
			return true;
		}
	}
	return false;
    
}

function loadDatabase(string $databaseFile) {
	//open file and and content
	$dataFile = fopen($databaseFile, "r");
	$out = array();
	while(!feof($dataFile)) {
		$out[] = fgets($dataFile);
	}
	fclose($dataFile);

	$arr_database = array();
	foreach ($out as $line) {
		$arrRet = explode ("|", $line);
		$arr_database[trim($arrRet[0])] = trim($arrRet[1]);
	}

	return $arr_database;
}
function createSession(string $userName, int $duration) {
  $sessionCookieName = "POANs";
  $sessionCookieVal  = $userName;
  $sessionCookieTimeout = time() + ($duration * 60);

  // Write user and timestamp to the session database (append with timestamp)
  $sessionDatabase = "../asset/database_multi_session.txt";
  $userData = "$userName | " . time() . PHP_EOL;
  file_put_contents($sessionDatabase, $userData, FILE_APPEND);

  // Set session cookie
  setcookie($sessionCookieName, $sessionCookieVal, $sessionCookieTimeout, '/');

  return time();
}

// Function to clear session for a user (including database cleanup)

function clearSession() {
    // Get the current user's session cookie value
    $sessionCookieName = "POANs";
    $sessionCookieVal = isset($_COOKIE[$sessionCookieName]) ? $_COOKIE[$sessionCookieName] : "";

    // Ensure session cookie value is not empty
    if (empty($sessionCookieVal)) {
        return false; // No session to clear
    }

    // Load existing session data
    $sessionDatabase = "../asset/database_multi_session.txt";
    $sessionData = file($sessionDatabase);
    if ($sessionData === false) {
        // Error handling if unable to read the session database file
        return false;
    }

    // Filter out the session data for the current user
    $filteredData = [];
    foreach ($sessionData as $data) {
        [$user, $timestamp] = explode(" | ", $data);
        if (trim($user) !== $sessionCookieVal) {
            $filteredData[] = $data;
        }
    }

    // Write back the filtered session data
    $fp = fopen($sessionDatabase, 'w');
    if ($fp === false) {
        // Error handling if unable to open the session database file for writing
        return false;
    }
    foreach ($filteredData as $data) {
        fwrite($fp, $data);
    }
    fclose($fp);

    // Clear session cookie
    $sessionCookieTimeout = 1;
    setcookie($sessionCookieName, "", time() - $sessionCookieTimeout, '/');

    return true;
}


// Function to get the username from session cookie
function getSessionCookie() {
  $sessionCookieName = "POANs";
  return isset($_COOKIE[$sessionCookieName]) ? $_COOKIE[$sessionCookieName] : false;
}

// Function to check if session is valid for a user
function isSessionValid(string $userName, int $mins) {
  $sessionCookieName = "POANs";
    // Check if session cookie exists and matches the user
    if (!isset($_COOKIE[$sessionCookieName]) || $_COOKIE[$sessionCookieName] !== $userName)
        return false;

    // Load session database and retrieve user's timestamp
    $sessionDatabase = "../asset/database_multi_session.txt";
    $userData = file($sessionDatabase);
    $loadedTimestamp = 0; // Initialize $loadedTimestamp
    foreach ($userData as $data) {
        [$user, $timestamp] = explode(" | ", $data);
        if (trim($user) === $userName) {
            $loadedTimestamp = trim($timestamp);
            break;
        }
    }

    // Calculate time difference
    $timeDiff = time() - $loadedTimestamp;
    $diff_in_mins = $timeDiff / 60;

    // Check if session is still valid
    return $diff_in_mins <= $mins;
}




?>