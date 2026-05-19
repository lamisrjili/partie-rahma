<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO reclamations (objet_id, nom_etudiant, email, message, date_reclamation) VALUES (?, ?, ?, ?, CURDATE())");
    $stmt->execute([
        $_POST['objet_id'],
        $_POST['nom_etudiant'],
        $_POST['email'],
        $_POST['message']
    ]);

    header('Location: reclamations.php?message=ajoute');
    exit;
}

$stmt = $pdo->query("SELECT id, titre, lieu FROM objets WHERE statut = 'trouve' ORDER BY date_objet DESC, id DESC");
$objets = $stmt->fetchAll(PDO::FETCH_ASSOC);
$objetSelectionne = isset($_GET['objet_id']) ? (int) $_GET['objet_id'] : 0;
$pageTitle = 'Ajouter une reclamation';
require_once 'includes/header.php';
?>

<section class="section-title">
    <h2>Reclamer un objet trouve</h2>
    <a class="btn btn-secondary" href="reclamations.php">Retour aux reclamations</a>
</section>

<div class="card">
    <?php if (count($objets) === 0): ?>
        <p class="empty">Aucun objet trouve disponible pour une reclamation.</p>
    <?php else: ?>
        <form method="POST" onsubmit="return validerReclamation()">
            <label>
                Objet trouve *
                <select id="objet_id" name="objet_id">
                    <option value="">Choisir un objet</option>
                    <?php foreach ($objets as $objet): ?>
                        <option value="<?php echo $objet['id']; ?>" <?php echo $objetSelectionne === (int) $objet['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($objet['titre'] . ' - ' . $objet['lieu']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="form-grid">
                <label>
                    Nom etudiant *
                    <input type="text" id="nom_etudiant" name="nom_etudiant" placeholder="Votre nom">
                </label>

                <label>
                    Email *
                    <input type="email" id="email" name="email" placeholder="nom@tekup.tn">
                </label>
            </div>

            <label>
                Message *
                <textarea id="message" name="message" placeholder="Expliquez pourquoi cet objet vous appartient"></textarea>
            </label>

            <button class="btn" type="submit">Envoyer la reclamation</button>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
