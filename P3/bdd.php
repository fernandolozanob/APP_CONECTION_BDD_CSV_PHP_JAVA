<?php
    class BDD
    {
        private static $table, $id;
        private static $unPdo;

        
        
        private function __construct(){}
        
        
        
        
        public static function getInstance($serveur, $bdd, $user,$mdp){
            
            if(!(self::$unPdo instanceof PDO)){
               return self::$unPdo = new PDO("mysql:host=127.0.0.1;dbname=".$serveur.";dbname=".$bdd,$user,$mdp);
            }
            
            return self::$unPdo;
        }
        
        
        public static function renseigner($table, $id)
        {
            self::$table=$table;
            self::$id=$id;
        }
        
        public static function selectAll()
        {
            static $requete="SELECT * FROM ".self::$table.";";
            static $select=self::$unPdo->prepare($requete);
            $select ->execute();
            static $resultats=$select->fetchAll();
            return $resultats;
        }
        
        public static function insert($tab)
        {
            static $listeChamps=array();
            static $listeValeurs=array();
            static $donnees=array();
            
            foreach ($tab as $cle => $valeur)
            {
                $listeChamps[]=$cle;
                $listeValeurs[]=":".$cle;
                $donnees[":".$cle]=$valeur;
            }
            
            static $champs=implode(',', $listeChamps);
            static $valeurs=implode(',', $listeValeurs);
            
            $requete="INSERT INTO ".self::$table
            ."(".$champs.")"
            ." VALUES (".$valeurs.");";
            
            static $select=self::$unPdo->prepare($requete);
            $select ->execute($donnees);
            static $resultats=$select->fetchAll();
            return $resultats;
        }
}
?>
