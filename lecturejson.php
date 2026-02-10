 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <a rel="stylesheet" href="style.css"></a>
    <title>Document</title>
 </head>
 <body>
    
 </body>
 </html>

 <?php

$donnees_brutes = file_get_contents("data/data.json");
$categories = json_decode($donnees_brutes, true);

echo "<pre>";
print_r($categories);
echo "</pre>";

echo "<hr>";

 
if (!empty($categories)) {
    echo '<table class="tableau-produits">';
    
    foreach ($categories as $nom_categorie => $produits) {
  
        echo '<tr class="cat-header"><th colspan="3">' . $nom_categorie . '</th></tr>';
        
       
        echo '<tr class="col-header">
                <td>Nom</td>
                <td>Origine</td>
                <td>Prix</td>
              </tr>';
        
       
        foreach ($produits as $p) {
            echo '<tr>
                    <td>' . $p['nom'] . '</td>
                    <td>' . $p['origine'] . '</td>
                    <td>' . $p['prix_unitaire'] . '</td>
                  </tr>';
        }
    }
    
    echo '</table>';
} else {
    echo "Aucun produit trouvé.";
}
?>
