<?php
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function post_field(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? $v : '';
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach (array_keys($values) as $key) {
        $values[$key] = post_field($key);
    }

    $name = trim($values['name']);
    $email = trim($values['email']);
    $message = trim($values['message']);

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Invalid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if (count($errors) === 0) {
        header('Location: success.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php" novalidate>
    <p>
      <label>Name <input type="text" name="name" value="<?= e($values['name']) ?>"></label>
      <?php if (isset($errors['name'])): ?>
        <span class="error"><?= e($errors['name']) ?></span>
      <?php endif; ?>
    </p>
    <p>
      <label>Email <input type="email" name="email" value="<?= e($values['email']) ?>"></label>
      <?php if (isset($errors['email'])): ?>
        <span class="error"><?= e($errors['email']) ?></span>
      <?php endif; ?>
    </p>
    <p>
      <label>Message <textarea name="message"><?= e($values['message']) ?></textarea></label>
      <?php if (isset($errors['message'])): ?>
        <span class="error"><?= e($errors['message']) ?></span>
      <?php endif; ?>
    </p>
    <button type="submit">Send</button>
  </form>
</body>
</html>