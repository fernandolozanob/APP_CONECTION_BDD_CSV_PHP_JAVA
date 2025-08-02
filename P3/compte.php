<?php
    class Compte
    {
        //attribut
        private $numero, $solde, $nom, $prenom;
        
        //constructeur
        public function __construct()
        {
            $this->numero = 0;
            $this->solde = 0;
            $this->nom = "";
            $this->prenom = "";
        }
        
        //methode
        public function renseigner($tab)
        {
            $this->numero = $tab['numero'];
            $this->solde = $tab['solde'];
            $this->nom = $tab['nom'];
            $this->prenom = $tab['prenom'];
        }
        public function serialiser()
        {
            $tab['numero']=$this->numero;
            $tab['solde']=$this->solde;
            $tab['nom']=$this->nom;
            $tab['prenom']=$this->prenom;
            return $tab;


        }
        public function afficher()
        {
            $aff= "Le compte : ".$this->nom." ".$this->prenom.
            "<br/> Numéro :".$this->numero.
            "<br/> Votre solde est de : ".$this->solde;
            return $aff;
        }
        
        public function deposer($mt)
        {
            $this->solde += $mt;
        }
        
        public function retirer($mt)
        {
            if($mt>$this->solde) return "Impossible de retirer, solde insufisant.";
            else
            {
                $this->solde -= $mt;
                return "Retrait effectué avec succès.";
            }
        }
        
        //getters setters
        public function getSolde()
        {
            return $this->solde;
        }
        public function setSolde($solde)
        {
            $this->solde = $solde;
        }
        public function getNom()
        {
            return $this->nom;
        }
        public function setNom($nom)
        {
            $this->nom = $nom;
        }
        public function getNumero()
        {
            return $this->numero;
        }
        public function setNumero($numero)
        {
            $this->numero = $numero;
        }
        public function getPrenom()
        {
            return $this->prenom;
        }
        public function setPrenom($prenom)
        {
            $this->prenom = $prenom;
        }
        
    }
?>
