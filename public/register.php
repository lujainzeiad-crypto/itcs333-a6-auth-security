<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';

require_once __DIR__ . '/../src/csrf.php';

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate($_POST['csrf_token'] ?? null)) {

        http_response_code(403);

        exit('Invalid CSRF token.');

    }

    $username = $_POST['username'] ?? '';

    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {

        $error = 'Username and password are required.';

    } elseif (user_find($username) !== null) {

        $error = 'That username is already taken.';

    } elseif (!user_create($username, $password)) {

        $error = 'Could not create the account.';

    } else {

        header('Location: login.php', true, 302);

        exit;

    }

}

?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
<h1>Register</h1>
<?php if ($error !== ''): ?>
<p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="post" action="register.php">
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
<label>Username <input name="username" required></label><br>
<label>Password <input type="password" name="password" required></label><br>
<button type="submit">Register</button>
</form>
</body></html>
