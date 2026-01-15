<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::redirectIfNotRole('admin');
?>
<h1>Dashboard Admin</h1>
<p>Bienvenue Admin !</p>
<a href="../../public/index.php?action=logout">Déconnexion</a>
