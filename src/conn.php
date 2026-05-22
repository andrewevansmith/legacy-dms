<?php

define('DB_USER', 'demo_user');
define('DB_PASS', 'change-me');
define('DB_HOST', 'localhost');
define('DB_NAME', 'legacy_dms');

$con = mysql_connect(DB_HOST, DB_USER, DB_PASS);
if ($con === FALSE) 
	echo '<p>Connection could not be established.</p>';
else 
{
	mysql_select_db(DB_NAME, $con);
}

?>
