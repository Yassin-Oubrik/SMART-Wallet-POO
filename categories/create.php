<?php

require_once "../check_auth.php";
require_once "../connexion.php";


$erreur = "";

// Vérifier si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    if ($name === "") {
        $erreur = "Le nom est obligatoire.";
    } else {
        // existe déjà
        $sql = "SELECT id
                FROM categories
                WHERE name = ?
                AND (user_id IS NULL OR user_id = ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $_SESSION["user_id"]);
        $stmt->execute();

        $result = $stmt->get_result();

        if (!empty($result)) {
            $erreur = "Cette catégorie existe déjà.";
        } else {
            $sql = "INSERT INTO categories (name, user_id)
                    VALUES (?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $name, $_SESSION["user_id"]);

            if ($stmt->execute()) {

                header("Location: index.php");
                exit;
            } else {

                $erreur = "Erreur lors de l'ajout.";
            }
        }

        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter une catégorie</title>

    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <div class="income-edit-page">

        <div class="income-edit-card">

            <div class="income-edit-header">
                <h1>Ajouter une catégorie</h1>
                <p>Créez une nouvelle catégorie personnelle.</p>
            </div>

            <?php if ($erreur !== ""): ?>
                <div class="income-edit-error">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="income-edit-field">

                    <label for="name">Nom de la catégorie</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        placeholder="Ex : Shopping"
                        required>

                </div>

                <button type="submit" class="category-create-submit">
                    Ajouter la catégorie
                </button>

            </form>

            <a href="index.php" class="income-edit-back">
                ← Retour aux catégories
            </a>

        </div>

    </div>

</body>

</html>