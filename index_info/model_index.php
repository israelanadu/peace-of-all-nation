<?php 
function registercontact(string $userName, string $number) {
	//Grab the database content
	$database_singleUser = "../asset/database_contact_appointment.txt";

	if (!$fp = fopen($database_singleUser, 'w')) 
		return false;
	if(fwrite($fp, "$userName | $number") === FALSE) 
		return false;

	fclose($fp);
	return true;
}
?>