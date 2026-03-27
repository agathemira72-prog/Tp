<?php
require __DIR__ . '/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $postnom = trim($_POST['postnom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $sexe = trim($_POST['sexe'] ?? '');
    $date_naissance = trim($_POST['date_naissance'] ?? '');
    $faculte = trim($_POST['faculte'] ?? '');
    $option_etude = trim($_POST['option_etude'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $dossier_complet = trim($_POST['dossier_complet'] ?? 'Non');

    if ($nom !== '' && $postnom !== '' && $prenom !== '' && $faculte !== '') {
        $stmt = $conn->prepare('INSERT INTO etudiants (nom, postnom, prenom, sexe, date_naissance, faculte, option_etude, telephone, dossier_complet) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssssss', $nom, $postnom, $prenom, $sexe, $date_naissance, $faculte, $option_etude, $telephone, $dossier_complet);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        header('Location: recu.php?id=' . $id);
        exit;
    } else {
        $message = 'Veuillez remplir les champs obligatoires.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle inscription</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f2f4f8; }
        .box { background: #fff; padding: 24px; border-radius: 10px; max-width: 760px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        form { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        input, select { padding: 10px; width: 100%; }
        .full { grid-column: 1 / -1; }
        button { padding: 12px 18px; background: #0b57d0; color: #fff; border: none; cursor: pointer; }
        .msg { color: #b00020; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Formulaire d'inscription</h1>
        <p><a href="index.php">Retour</a></p>
        <?php if ($message): ?>
            <p class="msg"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="postnom" placeholder="Postnom" required>
            <input type="text" name="prenom" placeholder="Prenom" required>
            <select name="sexe" required>
                <option value="">Sexe</option>
                <option value="Masculin">Masculin</option>
                <option value="Feminin">Feminin</option>
            </select>
            <input type="date" name="date_naissance" required>
            <input type="text" name="faculte" placeholder="Faculte" required>
            <input type="text" name="option_etude" placeholder="Option">
            <input type="text" name="telephone" placeholder="Telephone">
            <select name="dossier_complet" class="full" required>
                <option value="Oui">Dossier complet</option>
                <option value="Non">Dossier incomplet</option>
            </select>
            <button type="submit" class="full">Enregistrer l'inscription</button>
        </form>
    </div>
</body>
</html>
