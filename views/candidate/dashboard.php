<?php
require_once __DIR__ . '/../../core/Auth.php';
Auth::redirectIfNotRole('candidate');
?>
<h1>Dashboard Candidate</h1>
<p>Bienvenue Candidate !</p>
<a href="../../public/index.php?action=logout">Déconnexion</a>
