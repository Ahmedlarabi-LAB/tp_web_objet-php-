
<?php
require_once("Utulisateur.php");
session_start();
if(isset($_SESSION["user"])){
    $user=unserialize($_SESSION["user"]);
    $utilisateur=new  Utulisateur("admin" ,"admin");
$temps_formate = $user->miseenformeTime();
$reveil = $user-> __wakeup();
 
echo '<h5>Utilisateur Object</h5>';
echo '<pre>';
print_r($user);
echo '</pre>';
 
echo $temps_formate;
$debug_array = [
    'login' => $user->getLogin(),
    'mdp'   => "admin",
    'user'  => $_SESSION["user"]
];
echo '<h5>Debug Array</h5>';
echo '<pre>';
print_r($debug_array);
echo '</pre>';

echo 'bonjour admin'; 
echo '<pre>';
echo $temps_formate;
echo '</pre>';
}
  

