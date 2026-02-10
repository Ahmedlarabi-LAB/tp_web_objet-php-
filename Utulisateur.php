<?php

class Utulisateur
{
public $login;
public $mdp;
public $timestamp;
public function __construct($login, $mdp){
    $this->login = $login;
    $this->mdp = md5($mdp);
    $this->timestamp = time();

}

    /**
     * @return mixed
     */
    public function getLogin()
    {
        return $this->login;
    }

    /**
     * @param mixed $login
     */
    public function setLogin($login)
    {
        $this->login = $login;
    }

    /**
     * @return mixed
     */
    public function getMdp()
    {
        return $this->mdp;
    }

    /**
     * @param mixed $mdp
     */
    public function setMdp($mdp)
    {
        $this->mdp = md5($mdp);
    }

     public function __destruct(){
          // Ne rien afficher lors de la destruction de l'objet
      }

     public function __toString(){
        return "<p><b>Login:$this->login </b>
            et <b>MDP:$this->mdp</b></p>";
             }

public function __sleep()
{
     return array('login','mdp','timestamp');
}

public function __wakeup(){
        echo"<p> c'est l'heure de se reveiller </p>";
}

public function miseenformeTime()
{

    setlocale(LC_ALL, 'fr_FR.UTF-8');
    $format = date("l, d-m-Y H:i:s", $this->timestamp);
    return (strftime($format, $this->timestamp));
}
public function information(){
        $datecreation=$this->miseenformeTime();
        return("$this->login- $this->mdp -  cree le :$datecreation");
}


}