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
		$arr_database[trim($arrRet[0])] == trim($arrRet[1]);
	}

	return $arr_database;
}

?>