<?php 
/*
<---------------------------Create document Csv since php array -------------->
$tab= array('prenom'=>array('maria','carlos','fernando','ALeja'), 
			 'nom'=>array('lozano','bazurdo','gonzales', 'garcia'),
			'sexe'=>array('F','M','M','F')); 
if(isset($_GET['exporte'])):
	header('Content-type: application/vnd.ms-excel');
	header('Content-disposition: attachment; filename= text.csv'); 
	echo 'Nom;Prenom;Sexe'."\n"; 
				$i=0 ; 
				foreach ($tab['nom'] as $key ){
					echo $key.";".$tab['prenom'][$i].";".$tab['sexe'][$i].";\n"; 
					$i ++ ; 
				}
			exit; 
endif; 
<--------------------------------------------------------------------------->
*/



/*
<---------------------------Create document  dtd / xml since php array -------------->
	echo '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">'."\n";
		echo '<html>'."\n";
		echo '<head>'."\n";
		echo '<title>Batch printing, using frames (invoice.php :: 2 pages)</title>'."\n";
		echo '</head>'."\n";
		echo '<frameset rows="'.$frameset_rows.'" border="0">'."\n";
		foreach($tab as $key => $value) {		
			echo "\t".'<frame src="'.$key.'?oID='.$key.'" name="'.$key.'"/>'."\n";
		}
		echo '</frameset>'."\n";
		echo '</html>'."\n";

<--------------------------------------------------------------------------->
*/


/*
<--------------------------- conexion à la base donnees  -------------->
class Database {
	private static $instance = NULL;
	
	private function __construct() {
	}
	
	public static function Connect($host=db::_HOST, $user=db::_USER, $pass=db::_PASS, $dbase=db::_BASE, $type='mysql') {
		if(self::$instance == NULL) {
			$_dsn 		= $type.':dbname='.$dbase.';host='.$host;
			$_user 		= $user;			
			$_password 	= $pass;
			
			try {
				self::$instance = new PDO($_dsn, $_user, $_password);
				self::$instance->exec('SET NAMES "utf8"');
			} catch (PDOException $e) {
				$_dsn_bak 		= $type.':dbname='.db::_BASE_BAK.';host='.db::_HOST_BAK;
				$_user_bak 		= db::_USER_BAK;			
				$_password_bak 	= db::_PASS_BAK;
				try {
					self::$instance = new PDO($_dsn_bak, $_user_bak, $_password_bak);
					self::$instance->exec('SET NAMES "utf8"');
				} catch (PDOException $e) {
					self::$instance = NULL;
				}
			}
		}
		return self::$instance;
	}
	
	public static function Destroy() {
		self::$instance = NULL;
	}

	public static function insert($table, $values) {
		$db = self::Connect();
		$req = 'INSERT INTO '.$table.' (';foreach($values as $key => $value)
			$req .= $key.',';
		$req = substr($req, 0, -1);
		$req .= ') VALUES(';

		$prepare = array();
		$prepError = '';
		foreach($values as $key => $value) {
			$prepError .= '"'.str_replace('"', '&quot;', $value).'",';
			$req .= ':'.$key.',';
			$prepare[':'.$key] = stripslashes(str_replace('"', '&quot;', $value));
		}

		$req = substr($req, 0, -1);
		$req .= ');';

		$stm = $db->prepare($req);
		//$result = $db->exec($req);
		$result = $stm->execute($prepare);
		if(!$result)
		{
			mail('leonardo@trend-corner.com', 'erreur insertion bdd', $req.' '.$prepError.' '.print_r($values, true));
		}
		return $result;
	}
	public static function update($table, $values, $primary) {
		$db = self::Connect();
		$req = 'UPDATE '.$table.' SET ';
		foreach($values as $key => $value)
			$req .= $key.' = "'.stripslashes(str_replace('"', '&quot;', $value)).'", ';
		$req = substr($req, 0, -2);
		if((!empty($primary)) && (is_array($primary))) {
			$req .= ' WHERE 1';
			foreach($primary as $prim)
				$req .= ' AND '.$prim['field'].' = "'.$prim['value'].'"';
		}
		$req .= ';';
		return $db->exec($req);
	}
}

<--------------------------------------------------------------------------->
