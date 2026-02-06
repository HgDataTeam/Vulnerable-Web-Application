<?php
session_start();
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: strict-origin-when-cross-origin");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SETUP</title>
<link rel="shortcut icon" href="Resources/hmbct.png" />
</head>
<body>
  <link rel="stylesheet" href="Resources/button.css">
  <div class="button" align="center" style="background-color:#757575;padding:10px;border-radius:80px 80px 0px 0px">
    <button type="button" name="homepagebutton" onclick="location.href='homepage.html'">Home Page</button>
  </div>
  </link>
  <div align="center" style="background-color:#c9c9c9;padding:150px;">

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
      <label style="font-size:24px;font-family:'Georgia'">Create Database:&ensp;</label>
      <input type="submit" name="submit" value="Enter" style="padding:8px;font-family:'Georgia'"></form>

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
      <label style="font-size:24px;font-family:'Georgia'">Restore Database:</label>
      <input type="submit" name="submit1" value="Enter" onclick="return confirm('This will DELETE and recreate the database. Are you sure?');" style="padding:8px;font-family:'Georgia'"></form>
  </div>

<div align="center" style="background-color:#afafaf;padding:60px;border-radius:0px 0px 80px 80px">
<?php

// In production, load from environment variables:
// $dbhost = getenv('DB_HOST');
// $dbuser = getenv('DB_USER');
// $dbpass = getenv('DB_PASS');
$dbhost = 'localhost';
$dbuser = 'webapp_user';
$dbpass = 'change_me_in_production';

if (isset($_POST["submit"])) {
   if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
       die("Invalid request.");
   }

   $conn = mysqli_connect($dbhost, $dbuser, $dbpass);

   if (!$conn) {
      // In production: error_log('Database connection failed: ' . mysqli_connect_error());
      die('A database error occurred. Please contact the administrator.');
   }
   else
   echo 'Connected successfully  </br>';
   create_database($conn);
   create_tables($conn, "1ccb8097d0e9ce9f154608be60224c7c");
   mysqli_close($conn);
}
if (isset($_POST["submit1"])) {
   if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
       die("Invalid request.");
   }

   $conn = mysqli_connect($dbhost, $dbuser, $dbpass);

   if ($conn) {
   	echo "Connected successfully <br>";
   }
   else {
      // In production: error_log('Database connection failed: ' . mysqli_connect_error());
      die('A database error occurred. Please contact the administrator.');
   }

   remove_database($conn);
   create_database($conn);
   create_tables($conn, "1ccb8097d0e9ce9f154608be60224c7c");
   mysqli_close($conn);
}



function create_database($conn){
   $sql = 'CREATE Database 1ccb8097d0e9ce9f154608be60224c7c';
   $retval = mysqli_query( $conn, $sql);

   if(! $retval ) {
      // In production: error_log('Could not create database: ' . mysqli_error($conn));
      die('A database error occurred. Please contact the administrator.');
   }

   echo "Database 1ccb8097d0e9ce9f154608be60224c7c created successfully </br>";
}

function create_tables($conn, $db_name){
   $sql = 'CREATE TABLE books( '.
      'number INT NOT NULL , '.
      'bookname VARCHAR(50) NOT NULL, '.
      'authorname VARCHAR(50) NOT NULL)';
   mysqli_select_db($conn,$db_name);
   $retval = mysqli_query( $conn , $sql);

   if(! $retval ) {
      // In production: error_log('Could not create table: ' . mysqli_error($conn));
      die('A database error occurred. Please contact the administrator.');
   }
    #-------------------------------------------------
   echo "Table books created successfully </br>";

   $sql = 'CREATE TABLE flags( '.
      'flag VARCHAR(50) NOT NULL)';
   mysqli_select_db($conn, $db_name);
   $retval = mysqli_query(  $conn , $sql );

   if(! $retval ) {
      // In production: error_log('Could not create table: ' . mysqli_error($conn));
      die('A database error occurred. Please contact the administrator.');
   }

   echo "Table flags created successfully </br>";
   #---------------------------------------------------
   $sql = 'CREATE TABLE secret( '.
      'username VARCHAR(56) NOT NULL , '.
      'password VARCHAR(255) NOT NULL)';
   mysqli_select_db($conn,$db_name);
   $retval = mysqli_query(   $conn, $sql );

   if(! $retval ) {
      // In production: error_log('Could not create table: ' . mysqli_error($conn));
      die('A database error occurred. Please contact the administrator.');
   }

   echo "Table secret created successfully </br>";
   #---------------------------------------------------
   $sql = 'CREATE TABLE users( '.
      'firstname VARCHAR(50) NOT NULL , '.
      'lastname VARCHAR(50) NOT NULL, '.
      'username  VARCHAR(50) NOT NULL, '.
      'password   VARCHAR(255) NOT NULL )';
   mysqli_select_db($conn, $db_name);
   $retval = mysqli_query( $conn , $sql);

   if(! $retval ) {
      // In production: error_log('Could not create table: ' . mysqli_error($conn));
      die('A database error occurred. Please contact the administrator.');
   }

   echo "Table users created successfully </br>";
   #---------------------------------------------------

   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (1, "SILMARILLION", "J.R.R TOLKIEN")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (2, "DUNE", "FRANK HERBERT")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (3, "THE HUNGER GAMES", "SUZANNE COLLINS")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (4, "HARRY POTTER \AND THE ORDER OF THE PHONEIX", "J.K ROWLING")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (5, "TO KILL A MOCKINGBIRD", "HARPER LEE")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (6, "TWILIGHT", "STEPHEINE MEYER")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO books (number, bookname, authorname) VALUES (7, "THE MICE MAN", "GEORGE COCKCROFT")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   #--------------------------------------------------------------------------------------------

   $sql = 'INSERT INTO flags (flag) VALUES ("You hacked me!")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $sql = 'INSERT INTO flags (flag) VALUES ("SQL Injection is easy?")';
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }

   #----------------------------------------------------------------------------------------------

   $hashed_admin = password_hash('password', PASSWORD_BCRYPT);
   $sql = "INSERT INTO secret (username, password) VALUES ('admin', '$hashed_admin')";
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }

   #--------------------------------------------------------------------------------------------------

   $hashed_password = password_hash('password', PASSWORD_BCRYPT);
   $sql = "INSERT INTO users (firstname, lastname, username, password) VALUES ('John','Doe', 'Admin', '$hashed_password')";
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $hashed_white = password_hash('White', PASSWORD_BCRYPT);
   $sql = "INSERT INTO users (firstname, lastname, username, password) VALUES ('Alice','Carrol', 'Rabbit', '$hashed_white')";
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $hashed_batmobile = password_hash('Batmobile', PASSWORD_BCRYPT);
   $sql = "INSERT INTO users (firstname, lastname, username, password) VALUES ('Bruce','Batman', 'Alfred', '$hashed_batmobile')";
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
   $hashed_ifyoucan = password_hash('IfY0UC4N', PASSWORD_BCRYPT);
   $sql = "INSERT INTO users (firstname, lastname, username, password) VALUES ('Dare','Devil', 'HackMe', '$hashed_ifyoucan')";
   if (mysqli_query($conn, $sql)) {
   echo "New record created successfully </br>";
   }
   else {
   // In production: error_log('Insert failed: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
}

function remove_database($conn){
   $sql = 'DROP DATABASE 1ccb8097d0e9ce9f154608be60224c7c';
   $retval = mysqli_query($conn, $sql);
   if($retval){
   echo "<br>The database deleted successfully.<br>";
   }
   else{
   // In production: error_log('Could not drop database: ' . mysqli_error($conn));
   echo "A database error occurred. Please contact the administrator.";
   }
}

?>
</div>
  <img src="Resources/hmb.png" align="left" style="width:40%" alt="HummingbirdsCyberTeam">
  <img src="Resources/gazicyber.jpg" align="right" style="width:15%" alt="GaziCyber">

</body>
</html>
