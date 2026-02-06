<?php
session_start();
// Security headers
header("Content-Security-Policy: default-src 'self'; script-src 'self'");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");

$servername = "localhost";
$username = "webapp_user"; // In production, use: getenv('DB_USER')
$password = "change_me_in_production"; // In production, use: getenv('DB_PASS')
$db = "1ccb8097d0e9ce9f154608be60224c7c";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Log error server-side in production: error_log($e->getMessage());
    die("A database error occurred. Please try again later.");
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>SQL Injection</title>
	<link rel="shortcut icon" href="../Resources/hmbct.png" />
</head>
<body>

	<div style="background-color:#c9c9c9;padding:15px;">
      <button type="button" name="homeButton" onclick="location.href='../homepage.html';">Home Page</button>
      <button type="button" name="mainButton" onclick="location.href='sqlmainpage.html';">Main Page</button>
	</div>

	<div align="center">
	<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" method="post" >
		<p>Give me book's number and I give you book's name in my library.</p>
		Book's number : <input type="text" name="number">
		<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
		<input type="submit" name="submit" value="Submit">
	</form>
	</div>

<?php
	if (isset($_POST["submit"])) {
		if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
			die("Invalid request.");
		}

		$stmt = $pdo->prepare("SELECT bookname, authorname FROM books WHERE number = :number");
		$stmt->execute(['number' => $_POST['number']]);
		$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

		if (count($results) > 0) {
			foreach ($results as $row) {
				echo "<hr>";
				echo htmlspecialchars($row['bookname'], ENT_QUOTES, 'UTF-8') . " ----> " . htmlspecialchars($row['authorname'], ENT_QUOTES, 'UTF-8');
			}
		} else {
			echo "0 results";
		}
	}
?>

</body>
</html>
