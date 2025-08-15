<?php
	session_start(); //starts the session
	if($_SESSION['user']){ //checks if user is logged in
	}
	else{
		header("location:index.php"); // redirects if user is not logged in
	}
	if($_SERVER['REQUEST_METHOD'] == "GET")
	{
		mysql_connect("http://csolution7.myspan.in/", "myspn_18983259","rishabh@123") or die(mysql_error()); //Connect to server
		mysql_select_db("myspn_18983259_mm
") or die("Cannot connect to database"); //Connect to database
		$id = $_GET['id'];
		mysql_query("DELETE FROM list WHERE id='$id'");
		header("location: home.php");
	}
?>