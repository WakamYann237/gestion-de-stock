<?php
try{
    $database = new PDO('mysql:host=127.0.0.1;dbname=gestion_de_stock', 'root', '');
    $database->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(Exception $e){
    die('Error'.$e->getMessage());
}
 $res = $database->query('SELECT * FROM produits')
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des produits</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="bg-white shadow-lg border p-4 d-flex" style="position: fixed; width: 6000px;z-index: 100;">
    <div class="d-flex flex-row gap-5">
        <div class="d-flex flex-row gap-1">
            <img src="../frontend/public/logo.png" alt="logo" width="100" height="100"/>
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
            <img src="../frontend/public/admin.jpg" alt="photo admin" width="40" height="48"/>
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
    <div class="card p-2 p-5 d-flex flex-column bg-white shadow-lg px-5 overflow-auto gap-3" style="position: absolute; top: 250px; left:30px; width: 1720px;">
    <h1 class="fw-bold" style="font-size: 25px;">Ventes récentes</h1>
      <div class="d-flex flex-row gap-5 justify-content-between">
        <h1 class="" style="font-size: 19px;">IMAGE</h1>
        <h1 class="" style="font-size: 19px;">NAME</h1>
        <h1 class="" style="font-size: 19px;">CODE</h1>
        <h1 class="" style="font-size: 19px;">CATÉGORIE</h1>
        <h1 class="" style="font-size: 19px;">MARQUES</h1>
        <h1 class="" style="font-size: 19px;">PRIX</h1>
        <h1 class="" style="font-size: 19px;">UNITÉ</h1>
        <h1 class="" style="font-size: 19px;">QUANTITÉ</h1>
        <h1 class="" style="font-size: 19px;">ACTION</h1>
      </div>
      <hr width="1700px"/>
      <?php
        while($row = $res->fetch()){
        echo '<div class="d-flex flex-row justify-content-between">';
        echo '<a href="#" style="cursor: pointer;"><p style="font-size: 16px; color: blue;" class="fw-bold">' . $row['image'] . '</p></a>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['nom'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['id'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['categorie_id'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['fournisseur_id'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['prix'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['quantite'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold">'.$row['unite_produit'].'</p>';
        echo '<p style="font-size: 16px; color: gray;" class="fw-bold"></p>';
        echo '</div><hr width="1700px"/>';
    }
    ?>
      </div>
      
  </div>
  
</body>
</html>