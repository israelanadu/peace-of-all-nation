<?php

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

    clearSession();

    session_destroy();
    header("Location: ../index.php");


?>