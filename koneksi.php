<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'cinemas';
$port = '3306';

$connect = new mysqli($hostname,$username,$password,$database,$port);

if($connect->connect_error){
	echo "error";
}
else{
	echo "success";
}


?>