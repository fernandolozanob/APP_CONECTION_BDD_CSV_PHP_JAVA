<?php
	class BDD
	{
		private $table, $id;
		private $unPdo;

		public function __construct($serveur, $bdd, $user,$mdp) 
		{
		try
			{
				$this->unPdo = new PDO("mysql:host=127.0.0.1;dbname=".$serveur.";dbname=".$bdd,$user,$mdp);

			}
			catch (Exception $e)
								{
      							  die('Erreur : ' . $e->getMessage());
								}
		}
		public function renseigner($table, $id) 
		{
			$this->table=$table;
			$this->id=$id;
		}
		public function selectAll()
		{
			$requete="SELECT * FROM ".$this->table.";";
			$select=$this->unPdo->prepare($requete);
			$select ->execute();
			$resultats=$select->fetchAll();
			return $resultats;
		}
		public function insert($tab)
		{
			$listeChamps=array();
			$listeValeurs=array();
			$donnees=array();
			foreach ($tab as $cle => $valeur) 
			{
				$listeChamps[]=$cle;
				$listeValeurs[]=":".$cle;
				$donnees[":".$cle]=$valeur;
			}
			$champs=implode(',', $listeChamps);
			$valeurs=implode(',', $listeValeurs);
			$requete="INSERT INTO ".$this->table
			."(".$champs.")"
			." VALUES (".$valeurs.");";
			$select=$this->unPdo->prepare($requete);
			$select ->execute($donnees);
			$resultats=$select->fetchAll();
			return $resultats;
		}
}
?>
