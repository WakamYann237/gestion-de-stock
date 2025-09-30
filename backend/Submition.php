<?php
try{
    $database = new PDO('mysql:host=127.0.0.1;dbname=gestion_de_stock', 'root', '');
    $database->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(Exception $e){
    die('Error'.$e->getMessage());
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom         = $_POST['name'] ?? '';
    $categorie   = $_POST['categorie'] ?? '';
    $code        = $_POST['code'] ?? '';
    $prix        = $_POST['prix'] ?? '';
    $vente       = $_POST['vente'] ?? '';
    $quantite    = $_POST['quantite'] ?? '';
    $impot       = $_POST['impot'] ?? '';
    $emplacement = $_POST['emplacement'] ?? '';
    $fournisseur = $_POST['fournisseur'] ?? '';
    $cout        = $_POST['cout'] ?? '';
    $unite       = $_POST['unite'] ?? '';
    $achat       = $_POST['achat'] ?? '';
    $alerte      = $_POST['alerte'] ?? '';
    $type        = $_POST['type'] ?? '';
    $note        = $_POST['note'] ?? '';


    $imagePath = null;
    if (!empty($_FILES["fileInput"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imagePath = $targetDir . basename($_FILES["fileInput"]["name"]);
        move_uploaded_file($_FILES["fileInput"]["tmp_name"], $imagePath);
    }

    $sql = "INSERT INTO produits 
        (nom, categorie, code_barres_symbologie, prix, groupe_ventes, quantite, impot, emplacement, fournisseur, cout, unite, achat, alerte, type_impot, image, description) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssss",
        $nom, $categorie, $code, $prix, $vente, $quantite, $impot,
        $emplacement, $fournisseur, $cout, $unite, $achat, $alerte,
        $type, $imagePath, $note
    );

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success text-center fw-bold">✅ Produit enregistré avec succès !</div>';
    } else {
        $message = '<div class="alert alert-danger text-center fw-bold">❌ Erreur lors de l\'enregistrement : ' . $stmt->error . '</div>';
    }

    $stmt->close();
}

$conn->close();
?>
