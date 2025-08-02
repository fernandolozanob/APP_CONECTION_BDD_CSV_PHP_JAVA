<?php
include("compte.class.php");


?>
<html>
	<body>
		<center>
			<meta charset="UTF-8">
			<h1>Gestion d'un compte</h1>
			<form method ="post" action="index.php">
				Numero: <input type ="text" name="numero"></br>
				Nom: <input type ="text" name="nom"></br>
				Prenom: <input type ="text" name="prenom"></br>
				Solde: <input type ="text" name="solde"></br>
				<input type="reset" name="Annuler" value="Annuler"></br>
				<input type="submit" name="Valider" value="Valider"></br>
			</form>

<?php
if(isset($_POST['Valider']))
{
	//instanciation d'un
	$unCompte= new Compte(); 
	$unCompte->renseigner($_POST);
	echo "<br/><u>Info compte</u><br>".$unCompte->afficher();


}
?>