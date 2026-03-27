<?php
require __DIR__ . '/config.php';

$faculteChoisie = trim($_GET['faculte'] ?? '');
$facultes = $conn->query('SELECT DISTINCT faculte FROM etudiants ORDER BY faculte ASC');

if ($faculteChoisie !== '') {
    $stmt = $conn->prepare('SELECT * FROM etudiants WHERE faculte = ? ORDER BY nom, postnom, prenom');
    $stmt->bind_param('s', $faculteChoisie);
    $stmt->execute();
    $etudiants = $stmt->get_result();
} else {
    $etudiants = $conn->query('SELECT * FROM etudiants ORDER BY faculte, nom, postnom, prenom');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des etudiants</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f2f4f8; }
        .box { background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #e8eef9; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Liste des etudiants par faculte</h1>
        <p><a href="index.php">Retour</a></p>
        <form method="get">
            <label>Filtrer par faculte :</label>
            <select name="faculte">
                <option value="">Toutes les facultes</option>
                <?php while ($fac = $facultes->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($fac['faculte']); ?>" <?php echo $faculteChoisie === $fac['faculte'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($fac['faculte']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Afficher</button>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Nom complet</th>
                <th>Faculte</th>
                <th>Option</th>
                <th>Dossier</th>
            </tr>
            <?php while ($row = $etudiants->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nom'] . ' ' . $row['postnom'] . ' ' . $row['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($row['faculte']); ?></td>
                    <td><?php echo htmlspecialchars($row['option_etude']); ?></td>
                    <td><?php echo htmlspecialchars($row['dossier_complet']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
