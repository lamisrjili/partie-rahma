<?php
$pageTitle = $pageTitle ?? 'TEK-UP Lost & Found';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div>
            <h1>TEK-UP Lost & Found</h1>
            <p>Gestion simple des objets perdus et trouves a l'universite</p>
        </div>
        <nav>
            <a href="objets_perdus.php">Objets perdus</a>
            <a href="ajouter_perdu.php">Declarer perdu</a>
            <a href="objets_trouves.php">Objets trouves</a>
            <a href="ajouter_trouve.php">Declarer trouve</a>
            <a href="reclamations.php">Reclamations</a>
            <a href="ajouter_reclamation.php">Reclamer</a>
        </nav>
    </header>
    <main class="container">
