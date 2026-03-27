<?php
require __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM etudiants WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$etudiant = $result->fetch_assoc();
$stmt->close();

if (!$etudiant) {
    die('Etudiant introuvable.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recu d'inscription</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .recu { max-width: 700px; border: 1px solid #222; padding: 24px; }
        .actions { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="recu">
        <h2>Recu d'inscription - ISESOD</h2>
        <p><strong>Numero :</strong> <?php echo $etudiant['id']; ?></p>
        <p><strong>Nom complet :</strong> <?php echo htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['postnom'] . ' ' . $etudiant['prenom']); ?></p>
        <p><strong>Sexe :</strong> <?php echo htmlspecialchars($etudiant['sexe']); ?></p>
        <p><strong>Date de naissance :</strong> <?php echo htmlspecialchars($etudiant['date_naissance']); ?></p>
        <p><strong>Faculte :</strong> <?php echo htmlspecialchars($etudiant['faculte']); ?></p>
        <p><strong>Option :</strong> <?php echo htmlspecialchars($etudiant['option_etude']); ?></p>
        <p><strong>Telephone :</strong> <?php echo htmlspecialchars($etudiant['telephone']); ?></p>
        <p><strong>Dossier :</strong> <?php echo htmlspecialchars($etudiant['dossier_complet']); ?></p>
        <p><strong>Date inscription :</strong> <?php echo htmlspecialchars($etudiant['created_at']); ?></p>
    </div>
    <div class="actions">
        <button onclick="window.print()">Imprimer</button>
        <a href="inscription.php">Nouvelle inscription</a> |
        <a href="liste_etudiants.php">Voir la liste</a>
    </div>
</body>
</html>
