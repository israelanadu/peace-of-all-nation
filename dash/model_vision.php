<?php 
function visionsharing(string $head, string $body) {
	//Grab the database content
	$database_singleUser = "../asset/database_vision.txt";

	if (!$fp = fopen($database_singleUser, 'w')) 
		return false;
	if(fwrite($fp, "$head | $body") === FALSE) 
		return false;

	fclose($fp);
	return true;
}
?>