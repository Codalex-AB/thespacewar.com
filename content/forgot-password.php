<?php
$title_tag = 'Forgot Password | TheSpaceWar.com';

if ($logged_in) {
    header("Location: /account/");
    die();
}


include(ROOT.'view/head.php');


if (isset($_POST['reset'])) {

    $pdo = PDOWrap::getInstance();

    $_POST['email'] = strtolower(trim($_POST['email']));

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        echo '<div class="error">Invalid email</div>';
    } else {
        $row = $pdo->run("SELECT * FROM users WHERE email = ? LIMIT 1", [$_POST['email']])->fetch();
    }
    if (!isset($row['id'])) {
        echo '<div class="error">No account with this email.</div>';

    } elseif ( get_cache('password_reset:email:'.$row['email'], 60*30) !== '') {
        echo '<div class="error">A password reset email has already been sent to '.$row['email'].' within the last 30 minutes.</div>';

    } elseif ( get_cache('password_reset:ip:'.$_SERVER['HTTP_CF_CONNECTING_IP'], 60*20) !== '' ) {
        echo '<div class="error">You have already done a password reset within the last 20 minutes. Please wait.</div>';

    } else {

        $limit = TIMESTAMP + (60*30);
        $hash = md5($row['email'].$row['password'].$limit.SECRET_SALT_PASSWORD_RESET);

        // store any non-empty value as a "flag"
        save_cache( 'password_reset:email:'.$row['email'], '1' );
        save_cache( 'password_reset:ip:'.$_SERVER['HTTP_CF_CONNECTING_IP'], '1' );

        $email_message  = "Your username is: ".$row['username']."\n\n";
        $email_message .= "Click the following link to reset your password:\n";
        $email_message .= "https://thespacewar.com/forgot-password?id=".$row['id']."&hash=".$hash."&limit=".$limit."\n\n";
        $email_message .= "The link expires in 30 minutes.\n\n";
        $email_message .= "Best regards,\nThe Space War\nhttps://thespacewar.com";

        send_email($row['email'], 'Reset your password', $email_message);

        echo '<div class="good">A password reset email has now been sent to '.$row['email'].'.<br>Click the link in the email to change your password.<br>The link is valid for 30 minutes.</div>';
        include(ROOT.'view/footer.php');
        die();
    }
}


if (isset($_POST['save'])) {

    $_POST['password'] = trim($_POST['password']);
    $_POST['password2'] = trim($_POST['password2']);

    if (!is_numeric($_POST['id']) || !is_numeric($_POST['limit']) || TIMESTAMP > $_POST['limit']) {
        echo '<div class="error">Invalid link. <a href="/forgot-password">Try again</a>.</div>';
        include(ROOT.'view/footer.php');
        die();
    }

    if ($_POST['password'] != $_POST['password2']) {
        echo '<div class="error">Your password was not the same as your repeat password. <a href="/forgot-password?id='.$_POST['id'].'&hash='.$_POST['hash'].'&limit='.$_POST['limit'].'">Try again</a>.</div>';
        include(ROOT.'view/footer.php');
        die();
    }

    $pdo = PDOWrap::getInstance();

    $row = $pdo->run("SELECT id, email, password FROM users WHERE id = ? LIMIT 1", [$_POST['id']])->fetch();
    if (!isset($row['id']) || $_POST['hash'] != md5($row['email'].$row['password'].$_POST['limit'].SECRET_SALT_PASSWORD_RESET)) {
        echo '<div class="error">Invalid link</div>';
        include(ROOT.'view/footer.php');
        die();
    }
    
    $new_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $pdo->run("UPDATE users SET password = ?, email_status = 2 WHERE id = ?", [$new_password, $_POST['id']]);

    echo '<div class="good">Your new password has been saved. <a href="/account/">login here</a>.</div>';
    include(ROOT.'view/footer.php');
    die();
}


?>

<h1><?= isset($_GET['id']) ? 'Change your password' : 'Forgot Password' ?></h1>

<form method="post" action="/forgot-password" class="form-panel">
<?php if (isset($_GET['id'])) { ?>
    <div class="form-field">
        <label for="reset-password">New password</label>
        <input id="reset-password" type="password" name="password" autocomplete="new-password" required minlength="5" aria-describedby="reset-password-hint">
        <span class="form-hint" id="reset-password-hint">Minimum 5 characters.</span>
    </div>
    <div class="form-field">
        <label for="reset-password-confirmation">Repeat new password</label>
        <input id="reset-password-confirmation" type="password" name="password2" autocomplete="new-password" required minlength="5">
    </div>
    <input type="hidden" name="id" value="<?=$_GET['id']?>">
    <input type="hidden" name="hash" value="<?=$_GET['hash']?>">
    <input type="hidden" name="limit" value="<?=$_GET['limit']?>">
    <input type="submit" name="save" value="Save new password">

<?php } else { ?>
    <div class="form-field">
        <label for="reset-email">Email</label>
        <input id="reset-email" type="email" name="email" autocomplete="email" required>
    </div>
    <button type="submit" name="reset" value="Send a password reset email">Send a password reset email</button>
<?php } ?>

</form>
</table>
