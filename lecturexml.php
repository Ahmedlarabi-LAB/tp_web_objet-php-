<?php

$xml = simplexml_load_file("data/commerce.xml");
if($xml==false){
    echo'il a pas lit le fichier xml';
}
 
echo '<table>';

 
foreach ($xml->children() as $categorie) {
    $nom_categorie = $categorie->getName(); 

  
    echo '<tr>';
    echo '  <th>' . $nom_categorie . '</th>';
    echo '</tr>';

     
    echo '<tr class="header-row">';
    echo '  <td>Nom</td>';
    echo '  <td>Origine</td>';
    echo '  <td>Prix</td>';
    echo '</tr>';

     
    foreach ($categorie->children() as $p) {
        echo '<tr>';
        echo '  <td>' . $p->nom . '</td>';
        echo '  <td>' . $p->origine . '</td>';
        echo '  <td>' . $p->prix_unitaire . '</td>';
        echo '</tr>';
    }
}

echo '</table>';
?>