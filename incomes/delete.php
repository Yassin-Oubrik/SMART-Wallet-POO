
<?php

require_once "../check_auth.php";
require_once "../connexion.php";


// Vérifier la méthode HTTP
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_var(!$_POST['id'],FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}
//supprimer li dija connect
$sql = "DELETE FROM transactions
        WHERE id = ?
        AND user_id = ?
        AND type = 'income'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();
$stmt->close();
header("Location: index.php");
exit;

?>
