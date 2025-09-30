<?php

try {
    $database = new PDO('mysql:host=127.0.0.1;dbname=gestion_de_stock', 'root', '');
    $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

$message = '';
if (isset($_POST['envoyer'])) {

    $nom         = $_POST['name'];
    $categorie   = $_POST['categorie'];
    $code        = $_POST['code'];
    $prix        = $_POST['prix'];
    $vente       = $_POST['vente'];
    $quantite    = $_POST['quantite'];
    $impot       = $_POST['impot'];
    $emplacement = $_POST['emplacement'];
    $fournisseur = $_POST['fournisseur'];
    $cout        = $_POST['cout'];
    $unite       = $_POST['unite'];
    $achat       = $_POST['achat'];
    $alerte      = $_POST['alerte'];
    $type        = $_POST['type'];
    $note        = $_POST['note'];

    // Gestion de l'upload d'image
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
        (nom, categorie_id, code_barres_symbologie, prix, groupe_ventes_id, quantite, impot_id, emplacement_id, fournisseur_id, cout, unite_produit,unite_achat, alerte_stock, type_impot, image, description) 
        VALUES ( :nom, :categorie, :code, :prix, :vente, :quantite, :impot, :emplacement, :fournisseur, :cout, :unite, :achat, :alerte, :type, :image, :note)";

    $stmt = $database->prepare($sql);

    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':categorie', $categorie);
    $stmt->bindParam(':code', $code);
    $stmt->bindParam(':prix', $prix);
    $stmt->bindParam(':vente', $vente);
    $stmt->bindParam(':quantite', $quantite);
    $stmt->bindParam(':impot', $impot);
    $stmt->bindParam(':emplacement', $emplacement);
    $stmt->bindParam(':fournisseur', $fournisseur);
    $stmt->bindParam(':cout', $cout);
    $stmt->bindParam(':unite', $unite);
    $stmt->bindParam(':achat', $achat);
    $stmt->bindParam(':alerte', $alerte);
    $stmt->bindParam(':type', $type);
    $stmt->bindParam(':image', $imagePath);
    $stmt->bindParam(':note', $note);
    
    try {
        $stmt->execute();
        $message = '<div class="alert alert-success text-center fw-bold">✅ Produit enregistré avec succès !</div>';
    } catch (Exception $e) {
        $message = '<div class="alert alert-danger text-center fw-bold">❌ Erreur : ' . $e->getMessage() . '</div>';
    }

    
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Creation des produits</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="" style="background-color: rgb(230, 226, 226);">
  <div class="bg-white shadow-lg border p-4 d-flex" style="position: fixed; width: 6000px;z-index: 100;">
    <div class="d-flex flex-row gap-5">
        <div class="d-flex flex-row gap-1">
            <img src="./public/logo.png" alt="logo" width="100" height="100"/>
            <h1 class="fw-bold fs-2 py-4" style="font-style: italic;">FlowStock</h1>
        </div>
    <div class="py-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 16 16"><!-- Icon from Bootstrap Icons by The Bootstrap Authors - https://github.com/twbs/icons/blob/main/LICENSE.md --><path fill="currentColor" fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/></svg>
    </div>
    <div class="">
        <div style="position: absolute; left: 1200px;" class="py-3">
            <button type="button" class="btn btn-outline-primary fw-bold m-2 shadow-lg" style="width: 70px; height: 50px;">POS</button>

            <svg class="m-2" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 16 16"><!-- Icon from Bootstrap Icons by The Bootstrap Authors - https://github.com/twbs/icons/blob/main/LICENSE.md --><path fill="currentColor" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m7.5-6.923c-.67.204-1.335.82-1.887 1.855A8 8 0 0 0 5.145 4H7.5zM4.09 4a9.3 9.3 0 0 1 .64-1.539a7 7 0 0 1 .597-.933A7.03 7.03 0 0 0 2.255 4zm-.582 3.5c.03-.877.138-1.718.312-2.5H1.674a7 7 0 0 0-.656 2.5zM4.847 5a12.5 12.5 0 0 0-.338 2.5H7.5V5zM8.5 5v2.5h2.99a12.5 12.5 0 0 0-.337-2.5zM4.51 8.5a12.5 12.5 0 0 0 .337 2.5H7.5V8.5zm3.99 0V11h2.653c.187-.765.306-1.608.338-2.5zM5.145 12q.208.58.468 1.068c.552 1.035 1.218 1.65 1.887 1.855V12zm.182 2.472a7 7 0 0 1-.597-.933A9.3 9.3 0 0 1 4.09 12H2.255a7 7 0 0 0 3.072 2.472M3.82 11a13.7 13.7 0 0 1-.312-2.5h-2.49c.062.89.291 1.733.656 2.5zm6.853 3.472A7 7 0 0 0 13.745 12H11.91a9.3 9.3 0 0 1-.64 1.539a7 7 0 0 1-.597.933M8.5 12v2.923c.67-.204 1.335-.82 1.887-1.855q.26-.487.468-1.068zm3.68-1h2.146c.365-.767.594-1.61.656-2.5h-2.49a13.7 13.7 0 0 1-.312 2.5m2.802-3.5a7 7 0 0 0-.656-2.5H12.18c.174.782.282 1.623.312 2.5zM11.27 2.461c.247.464.462.98.64 1.539h1.835a7 7 0 0 0-3.072-2.472c.218.284.418.598.597.933M10.855 4a8 8 0 0 0-.468-1.068C9.835 1.897 9.17 1.282 8.5 1.077V4z"/></svg>
            <svg class="m-2" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 16 16"><!-- Icon from Bootstrap Icons by The Bootstrap Authors - https://github.com/twbs/icons/blob/main/LICENSE.md --><path fill="currentColor" d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742c-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6"/></svg>
        </div>
        <div class="d-flex flex-row gap-4 py-4" style="position: absolute; left: 1400px;">
            <img src="./public/admin.jpg" alt="photo admin" width="40" height="48"/>
            <div class="d-flex flex-column">
                <h1 class="fw-bold" style="font-size: 18px;">WAKAM YANN</h1>
                <p style="color: rgb(121, 121, 122);">Admin</p>
            </div>
            <div class="py-2">
                <button type="button" class="border bg-primary rounded-2" style="width: 40px; height: 40px;color: white;"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16"><!-- Icon from Bootstrap Icons by The Bootstrap Authors - https://github.com/twbs/icons/blob/main/LICENSE.md --><g fill="currentColor"><path d="M8 4.754a3.246 3.246 0 1 0 0 6.492a3.246 3.246 0 0 0 0-6.492M5.754 8a2.246 2.246 0 1 1 4.492 0a2.246 2.246 0 0 1-4.492 0"/><path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115z"/></g></svg></button>
            </div>
        </div>
    </div>
</div>
</div>
<div class="d-flex flex-column gap-5" style="position: absolute; top: 200px;left: 80px;">
    <div class="d-flex flex-row">
        <h1 class="fw-bold color-primary" style="font-size: 25px;">Créer des produits</h1>
        <div class="d-flex flex-row gap-2" style="position: relative; left: 1170px;">
            <a href="./dashboard.html" style="cursor: pointer;" class="fw-bold">Tableau de bord</a>
            <p style="color: rgb(143, 141, 141);" class="fw-bold"> / Créer des produits</p>
        </div>
    </div>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="d-flex flex-row gap-5">
        <div class="d-flex gap-5 flex-column">
        <div>
            <label for="name" class="fw-bold">Nom du produit</label>
            <input type="text" id="name" name="name" class="form-control" required placeholder="Inscrire le nom du produit" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="categorie" class="fw-bold">Catégorie</label>
            <select class="form-select" id="categorie" required name="categorie" style="width: 450px; height: 50px;">
                <option value="Choisi la categorie">Choisi la categorie</option>
                <option value="1" >Électronique</option>
                <option value="2">Alimentaire</option>
                <option value="3" >Textile</option>
                <option value="4">Bureau</option>
            </select>
        </div>
        <div>
            <label for="code" class="fw-bold">Code à barres Symbologie</label>
            <select class="form-select" id="code" required name="code" style="width: 450px; height: 50px;">
                <option value="Choisi le Code à barres Symbologie">Choisi la categorie</option>
                <option value="QR Code" id="QR Code">QR Code</option>
                <option value="EAN-13" id="EAN-13">EAN-13</option>
                <option value="UPC-A" id="UPC-A">UPC-A</option>
                <option value="Code 39" id="Code 39">Code 39</option>
                <option value="Code 128" id="Code 128">Code 128</option>
            </select>
        </div>
        <div>
            <label for="prix" class="fw-bold">Prix du produit</label>
            <input type="number" id="prix" name="prix" class="form-control" required placeholder="Inscrire le prix du produit" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="vente" class="fw-bold">Groupe des ventes</label>
            <input type="number" id="vente" name="vente" class="form-control" required placeholder="Choisi le Groupe des ventes" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="quantite" class="fw-bold">Quantité de produit</label>
            <input type="number" id="quantite" name="quantite" class="form-control" required placeholder="01" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="impot" class="fw-bold">Impôt de l'ordre</label>
            <input type="number" id="impot" name="impot" class="form-control" required placeholder="%" style="width: 450px; height: 50px;">
        </div>
    </div>
    <div class="d-flex gap-5 flex-column">
        <div>
            <label for="emplacement" class="fw-bold">Emplacement</label>
            <input type="number" id="emplacement" name="emplacement" class="form-control" required placeholder="Inscrire l'emplacement du produit dans l'Entrepôt" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="fournisseur" class="fw-bold">Fournisseur</label>
            <input type="number" id="fournisseur" name="fournisseur" class="form-control" required placeholder="Inscrire l'identifiant du fournisseur du produit" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="cout" class="fw-bold">Coût du produit</label>
            <input type="number" id="cout" name="cout" class="form-control" required placeholder="Inscrire le Coût du produit" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="unite" class="fw-bold">Unité de produits</label>
            <input type="text" id="unite" name="unite" class="form-control" required placeholder="Inscrire l'Unité du produit" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="achat" class="fw-bold">Unité d'achat</label>
            <input type="text" id="achat" name="achat" class="form-control" required placeholder="Inscrire l'Unité d'achat" style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="alerte" class="fw-bold">Alerte stockée</label>
            <input type="number" id="alerte" name="alerte" class="form-control" placeholder="0" required style="width: 450px; height: 50px;">
        </div>
        <div>
            <label for="type" class="fw-bold">Type d'impôt</label>
            <select class="form-select" id="type" name="type" style="width: 450px; height: 50px;" required>
                <option value="inclusive" id="inclusive">Inclusive</option>
                <option value="exclusive" id="exclusive">Exclusive</option>
            </select>
        </div>
    </div>
    <style>
  .upload-zone {
    border: 2px dashed #ccc;
    border-radius: 10px;
    padding: 40px;
    text-align: center;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .upload-zone:hover {
    background-color: #f8f9fa;
  }

  .upload-zone input[type="file"] {
    display: none; /* cache le vrai input */
  }

  .upload-zone i {
    font-size: 50px;
    color: #6c757d;
  }

  .upload-zone p {
    margin: 10px 0 0;
    color: #6c757d;
  }
</style>
<div class="d-flex flex-column gap-5 py-3">
    <div>
        <h1 class="fw-bold" style="font-size: 18px;">Telecharger l'image du produit</h1>
    <div class="upload-zone border p-4 bg-white" style="width: 600px; height: 300px;" onclick="document.getElementById('fileInput').click();">
  <div style="border: 2px dashed gray; padding: 55px;">
    <i class="bi bi-file-earmark-arrow-up"></i>
  <p>Faites glisser et déposer vos fichiers ici<br>
     ou <span style="color:#0d6efd; font-weight:bold;">sélectionnez</span></p>
  <input type="file" id="fileInput" name="fileInput" multiple accept=".jpg, .jpeg, .png">
  </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    </div>
<div class="d-flex flex-column">
    <label for="note" class="fw-bold">Description</label>
    <textarea name="note" id="note" style="resize: none;" rows="16" cols="40" placeholder="Écrivez votre texte ici..."></textarea>
</div>
</div>
</div>
<button type="submit" class="btn btn-outline-primary fw-bold m-2 shadow-lg" style="width: 290px; height: 80px;" name="envoyer" id="envoyer">Soumettre des produits</button>
</form>  
</div>
<footer class="border p-4 bg-primary" style="position: absolute; top: 1280px; width: 1800px;">
  <img src="./public/logo.png" alt="logo">
</footer>
</body>
</html>