<?php
session_start();

if (isset($_SESSION["login"])) {
    header("Location: panel.php");
    exit;
}

$login = $_COOKIE["login"] ?? "";
$blad = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = $_POST["login"] ?? "";
    $haslo = $_POST["haslo"] ?? "";

    if ($login === "admin" && $haslo === "1234") {
        $_SESSION["login"] = $login;

        if (isset($_POST["zapamietaj"])) {
            setcookie("login", $login, time() + (7 * 24 * 60 * 60), "/");
        } else {
            setcookie("login", "", time() - 3600, "/");
        }

        header("Location: panel.php");
        exit;
    } else {
        $blad = "Błędny login lub hasło!";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
</head>
<body>
    <h1>Logowanie</h1>

    <?php if ($blad !== ""): ?>
        <p style="color: red;"><?php echo htmlspecialchars($blad); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label for="login">Login:</label>
        <input type="text" id="login" name="login"
               value="<?php echo htmlspecialchars($login); ?>" required>
        <br><br>

        <label for="haslo">Hasło:</label>
        <input type="password" id="haslo" name="haslo" required>
        <br><br>

        <label>
            <input type="checkbox" name="zapamietaj"
                <?php echo isset($_COOKIE["login"]) ? "checked" : ""; ?>>
            Zapamiętaj mnie
        </label>
        <br><br>

        <button type="submit">Zaloguj się</button>
    </form>
</body>
</html>
