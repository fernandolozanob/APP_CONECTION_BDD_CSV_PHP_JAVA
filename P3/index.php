<?php include("compte.php"); ?> <?php include("bdd.php"); ?>
<meta charset="UTF-8">
<html>
    <body>
    <center>
    <h1> Gestion d'un compte </h1>
    <form method="POST" action="index.php">
    Numéro : <input type="text" name="numero" placeholder="Entrez votre numéro de compte"></br>
    Nom : <input type="text" name="nom" placeholder="Entrez votre Nom"></br>
    Prénom : <input type="text" name="prenom" placeholder="Entrez votre Prénom"></br>
    Solde : <input type="text" name="solde" placeholder="Entrez le solde de votre compte"></br>
    <input type="submit" name="Valider" value="Valider">
    <input type="reset" name="Annuler" value="Annuler">
    </form>
    <?php
    if(isset($_POST['Valider']))
    {
        $unCompte=new compte();
        $unCompte->renseigner($_POST);
        $tab=array();
        $tab=$unCompte->serialiser();
        
        BDD::getInstance("localhost", "banque", "root", "12345678");
        BDD::renseigner("compte","Personid");
        BDD::insert($tab);
        echo "<br/>insertion réussie";
    }
    ?>
    <br/><br/>
    ______________________________________________________
    <br/><br/>
    Dépôt d'une somme </br>
    <form method="POST" action="index.php">
    Montant à déposer :
    <input type="text" name="mt">
    <input type="submit" name="deposer" value="Déposer">
    </form>
    <br/><br/>
    ______________________________________________________
    <br/><br/>
    Retrait d'une somme </br>
    <form method="POST" action="index.php">
    Montant à retirer :
    <input type="text" name="mt">
    
    <input type="submit" name="retirer" value="Retirer">
    </form>
    
    <?php
    BDD::getInstance("localhost", "banque", "root", "12345678");
    BDD::renseigner("compte","Personid");
    $resultats=BDD::selectAll();

    foreach($resultats as $unResultat)
    {
        echo "<br/>--------------";
        echo "<br/>Numéro : ".$unResultat["numero"];
        echo "<br/>Nom : ".$unResultat["nom"];
        echo "<br/>Prénom : ".$unResultat["prenom"];
        echo "<br/>Solde : ".$unResultat["solde"];


        
    }
    ?>
    </center>
    </body>
</html>
