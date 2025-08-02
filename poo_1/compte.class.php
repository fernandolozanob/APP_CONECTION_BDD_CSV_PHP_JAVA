<?php
	class Compte
	{

	//les attributs de l'état
	private $numero, $solde, $nom, $prenom;
	//le constructeur
	public function __construct ()
	{
		$this->numero=0;
		$this->solde=0;
		$this->nom="";
		$this->prenom="";

	}
	//les methodes
	public function renseigner($tab)
	{
		$this->numero=$tab['numero'];
		$this->solde=$tab['solde'];
		$this->nom=$tab['nom'];
		$this->prenom=$tab['prenom'];

	}
	public function afficher()
	{
		$aff="Le compte :".$this->nom.""."<br>Prenom : ".
		$this->prenom."<br/>Numero : ".
		$this->numero."<br/>Votre solde est de : ".$this->solde."€";
		return $aff;
	}
	//les getters and setters
}
?>