 <?php
session_start();
require_once("Utulisateur.php"); //

function verifier($login, $mdp) {
    $json = json_decode(file_get_contents("data/data2.json"));
    if($json->login == $login && $json->mdp == md5($mdp)){
        return true;
    }
    return false;
}

if(isset($_POST["password"]) && isset($_POST["login"])){
    $login = $_POST["login"];
    $mdp = $_POST["password"];
    
    if(verifier($login, $mdp)){
        
        $user = new Utulisateur($login, $mdp); 
        $_SESSION["user"] = serialize($user); 
        
        header("Location: index.php");
        exit();
    } else {
        header("Location: formulaire.php?erreur=1");
        exit();
    }
}
?>