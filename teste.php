<?php
require_once("Utulisateur.php");
 $login="prof";
 $mdp="prof";
 $user=new Utulisateur($login,$mdp);

 echo"<p>" .$user."<p>";
echo"<p>".$user->mdp."</p>";

echo"<p>".$user->information()."</p>";

$user->setLogin("admin");
$user->setMdp("admin");

$texte="tot";
$fp = fopen("data/texte.txt","a");
fwrite($fp,$texte);
fclose($fp);

$data=json_encode($user);
$fp=fopen("data/data2.json","w");
if($fp) {
    fwrite($fp,$data);
    fclose($fp);
    echo "<p>Fichier JSON créé avec succès</p>";
} else {
    echo "<p>Erreur : impossible de créer le fichier JSON</p>";
}

echo "<p>".$user->mdp."</p>";




