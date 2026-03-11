<?php
session_start();
/* DATABASE CONFIGURATION */
define('DB_SERVER', '10.95.1.10');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'Kodemondo');
define('DB_DATABASE', 'autorizzazioni');
define("BASE_URL", "http://10.95.55.65/pmsp/GoogleAuth/"); // Eg. http://yourwebsite.com


function getDB() 
{
	$dbhost=DB_SERVER;
	$dbuser=DB_USERNAME;
	$dbpass=DB_PASSWORD;
	$dbname=DB_DATABASE;
	try {
	$dbConnection = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);	
	//$dbConnection->exec("set names utf8");
	$dbConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	return $dbConnection;
    }
    catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
	}

}
?>