<?php
include SRV_ROOT . 'general-library/database.php';

/*
Fetch Account Details
*/

if (isset($_SESSION['user_id'])) {

	$userId = $_SESSION['user_id'];

	$USER = $conn->prepare("SELECT firstName, lastName, userEmail FROM tblUser WHERE userId = :userId AND isDeleted != 1");
	$USER->bindParam(':userId', $userId, PDO::PARAM_INT);
	$USER->execute();
	$USER_DATA = $USER->fetch(PDO::FETCH_ASSOC);

	$userFirstName = $USER_DATA['firstName'];
	$userLastName  = $USER_DATA['lastName'];
	$userEmail  = $USER_DATA['userEmail'];

	$userFullName = $userFirstName . ' ' . $userLastName;
}

/*
	Account checker function
*/

function checkUser()
{
	if (!isset($_SESSION['user_id'])) {

		header('Location: ' . WEB_ROOT . 'login');
		exit;
	} else {
		include SRV_ROOT . 'general-library/database.php';

		$userId = $_SESSION['user_id'];

		$USER = $conn->prepare("SELECT firstName, lastName FROM tblUser WHERE userId = :userId AND isDeleted != 1");
		$USER->bindParam(':userId', $userId, PDO::PARAM_INT);
		$USER->execute();
		$USER_DATA = $USER->fetch(PDO::FETCH_ASSOC);

		$userFirstName = $USER_DATA['firstName'];
		$userLastName  = $USER_DATA['lastName'];

		$userFullName = $userFirstName . ' ' . $userLastName;
	}
}

/*
	Login function
*/

function makeLogin()
{
	include SRV_ROOT . 'general-library/database.php';

	$loginUserEmail    = $_POST['loginUserEmail'] ?? '';
	$loginUserPassword = $_POST['loginUserPassword'] ?? '';

	$today_date1 = date("Y-m-d H:i:s");

	// Email / Mobile empty
	if ($loginUserEmail === "") {
		return ["emailAddress" => null, "message" => "You must enter your email address or mobile number"];
	}

	// Password empty
	if ($loginUserPassword === "") {
		return ["emailAddress" => $loginUserEmail, "message" => "You must enter the password"];
	}

	// Secure prepared statement (login with userEmail or userContact)
	$CHECK = $conn->prepare("
        SELECT userId, userPassword 
        FROM tblUser 
        WHERE (userEmail = :email OR userContact = :contact) AND isDeleted != 1
    ");
	$CHECK->bindParam(':email', $loginUserEmail);
	$CHECK->bindParam(':contact', $loginUserEmail);
	$CHECK->execute();

	if ($CHECK->rowCount() === 0) {
		return ["emailAddress" => null, "message" => "Invalid email address or mobile number, please try again."];
	}

	$CHECK_DATA = $CHECK->fetch();
	$hashedPassword = $CHECK_DATA['userPassword'];

	// Verify password
	if (!password_verify($loginUserPassword, $hashedPassword)) {
		return ["emailAddress" => $loginUserEmail, "message" => "Invalid password, please try again."];
	}

	// Login success
	$_SESSION['user_id'] = $CHECK_DATA['userId'];

	// Generate token
	$rawToken        = bin2hex(random_bytes(32));
	$tokenHashed       = hash('sha256', $rawToken);
	$expirationDate  = date('Y-m-d H:i:s', strtotime('+30 days'));

	// Save token
	$INSERT_TOKEN = $conn->prepare("
        INSERT INTO sessionToken (userId, tokenHashed, expirationDate, dateAdded) 
        VALUES (:userId, :tokenHashed, :expirationDate, :dateAdded)
    ");
	$INSERT_TOKEN->execute([
		':userId'        => $CHECK_DATA['userId'],
		':tokenHashed'   => $tokenHashed,
		':expirationDate' => $expirationDate,
		':dateAdded'     => $today_date1
	]);

	// Cookie
	setcookie('remember_token', $rawToken, [
		'expires'  => time() + (10 * 365 * 24 * 60 * 60),
		'path'     => '/',
		'httponly' => true,
		'secure'   => true,
		'samesite' => 'Lax'
	]);

	// Update last login
	$LAST_LOGIN = $conn->prepare("UPDATE tblUser SET lastLogin = :lastLogin WHERE userId = :uid");
	$LAST_LOGIN->execute([
		':lastLogin' => $today_date1,
		':uid' => $CHECK_DATA['userId']
	]);

	// Redirect
	header('Location:' . WEB_ROOT . '');
	exit;
}


/*
	Logout function
*/

if (isset($_GET['logout'])) {
	makeLogout();
}

function makeLogout()
{
	include SRV_ROOT . 'general-library/database.php';

	if (isset($_SESSION['user_id'])) {
		$userId = $_SESSION['user_id'];

		// 1) If a remember_token cookie exists, delete its row from user_tokens
		if (isset($_COOKIE['remember_token'])) {
			$rawToken  = $_COOKIE['remember_token'];
			$tokenHashed = hash('sha256', $rawToken);

			$DELETE_TOKEN = $conn->prepare("DELETE FROM sessionToken WHERE userId = :userId AND tokenHashed = :tokenHashed");
			$DELETE_TOKEN->bindParam(':userId', $userId, PDO::PARAM_INT);
			$DELETE_TOKEN->bindParam(':tokenHashed', $tokenHashed, PDO::PARAM_STR);
			$DELETE_TOKEN->execute();
		}

		// 2) Unset all session variables and destroy the session
		$_SESSION = [];
		session_unset();
		session_destroy();

		// 3) Remove the PHP session cookie if it was set with cookies
		if (ini_get("session.use_cookies")) {
			$params = session_get_cookie_params();
			setcookie(
				session_name(),
				'',
				time() - 42000,
				$params["path"],
				$params["domain"],
				$params["secure"],
				$params["httponly"]
			);
		}

		setcookie('remember_token', '', time() - 3600, '/');
	}

	header('Location:' . WEB_ROOT . '');
	exit;
}
