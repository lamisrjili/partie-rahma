<?php
require_once 'config/database.php';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM reclamations WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: reclamations.php?message=supprime');
    exit;
}

$sql = "SELECT r.*, o.titre AS objet_titre, o.lieu, o.statut
        FROM reclamations r
        JOIN objets o ON r.objet_id = o.id
        ORDER BY r.date_reclamation DESC, r.id DESC";
$stmt = $pdo->query($sql);
$reclamations = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Reclamations';
require_once 'includes/header.php';
?>

<section class="section-title">
    <h2>Reclamations</h2>
    <a class="btn" href="ajouter_reclamation.php">Ajouter une reclamation</a>
</section>

<?php if (isset($_GET['message'])): ?>
    <div class="message">Operation effectuee avec succes.</div>
<?php endif; ?>

<input class="search" type="text" id="recherche" placeholder="Rechercher par objet, etudiant, email ou lieu...">

<?php if (count($reclamations) === 0): ?>
    <p class="empty">Aucune reclamation pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Objet</th>
                <th>Etudiant</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Statut objet</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reclamations as $reclamation): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($reclamation['objet_titre']); ?></strong><br>
                        Lieu: <?php echo htmlspecialchars($reclamation['lieu']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($reclamation['nom_etudiant']); ?></td>
                    <td><?php echo htmlspecialchars($reclamation['email']); ?></td>
                    <td><?php echo htmlspecialchars($reclamation['message']); ?></td>
                    <td><?php echo htmlspecialchars($reclamation['date_reclamation']); ?></td>
                    <td><span class="statut"><?php echo htmlspecialchars($reclamation['statut']); ?></span></td>
                    <td>
                        <a class="btn btn-danger" href="reclamations.php?delete=<?php echo $reclamation['id']; ?>" onclick="return confirmerSuppression()">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
