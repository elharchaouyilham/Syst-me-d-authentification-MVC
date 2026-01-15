<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body><?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <nav>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="../../public/index.php?action=logout">Déconnexion</a>
        <?php else: ?>
            <a href="../../public/index.php?action=login">Connexion</a> |
            <a href="../../public/index.php?action=register">Inscription</a>
        <?php endif; ?>
    </nav>
</header>

