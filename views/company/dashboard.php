<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::redirectIfNotRole('company');
?>
<h1>Dashboard Company</h1>
<p>Bienvenue Company !</p>
<a href="../../public/index.php?action=logout">Déconnexion</a>
