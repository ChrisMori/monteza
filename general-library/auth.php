<?php
if (isset($_SESSION['user_id'])) {
    return;
}

if (isset($_COOKIE['remember_token'])) {
    $rawToken  = $_COOKIE['remember_token'];
    $tokenHashed = hash('sha256', $rawToken);
    $dateAdded = date('Y-m-d H:i:s');

    $CHECK = $conn->prepare("SELECT userId FROM sessionToken WHERE tokenHashed = :tokenHashed AND expirationDate > NOW() LIMIT 1");
    $CHECK->bindParam(':tokenHashed', $tokenHashed, PDO::PARAM_STR);
    $CHECK->execute();

    if ($CHECK_DATA = $CHECK->fetch(PDO::FETCH_ASSOC)) {
        $userId = $CHECK_DATA['userId'];
        $_SESSION['user_id'] = $userId;

        // Rotate token (important for security)
        $newRawToken  = bin2hex(random_bytes(32));
        $newTokenHashed = hash('sha256', $newRawToken);
        $newExpires   = date('Y-m-d H:i:s', strtotime('+30 days'));

        // Insert new token
        $INSERT_NEW_TOKEN = $conn->prepare("INSERT INTO sessionToken (userId, tokenHashed, expirationDate, dateAdded) 
                                                    VALUES (:userId, :tokenHashed, :expirationDate, :dateAdded)");
        $INSERT_NEW_TOKEN->bindParam(':userId', $userId, PDO::PARAM_INT);
        $INSERT_NEW_TOKEN->bindParam(':tokenHashed', $newTokenHashed, PDO::PARAM_STR);
        $INSERT_NEW_TOKEN->bindParam(':expirationDate', $newExpires,  PDO::PARAM_STR);
        $INSERT_NEW_TOKEN->bindParam(':dateAdded', $dateAdded, PDO::PARAM_STR);
        $INSERT_NEW_TOKEN->execute();

        // Delete old token
        $DELETE_OLD_TOKEN = $conn->prepare("DELETE FROM sessionToken WHERE tokenHashed = :oldTokenHashed");
        $DELETE_OLD_TOKEN->bindParam(':oldTokenHashed', $tokenHashed, PDO::PARAM_STR);
        $DELETE_OLD_TOKEN->execute();

        // Update cookie
        setcookie('remember_token', $newRawToken, [
            'expires'  => time() + (10 * 365 * 24 * 60 * 60),
            'path'     => '/',
            'httponly' => true,
            'secure'   => true,
            'samesite' => 'Lax'
        ]);
    } else {
        // If token is invalid or expired, clear cookie
        setcookie('remember_token', '', time() - 3600, '/');
    }
}
