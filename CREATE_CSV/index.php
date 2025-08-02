<?php 
<?php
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

?>

















<!--
<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<form action="index.php" method="post"> 
<label for='select'>savez vouz  les prenom des villes de : </label><br/>
	<select name="choix" id="select">
	<option value="france">France</option>
	<option value="italie">Italie</option>
	<option value="espagne">Espagne</option>
	</select>	
	<br/>
	<input type="submit" name="submit" value="Envoyer" >
</form>
<p>
</p>
</body>
</html>
--<?php/* 
$reponse=isset($_POST['submit'])?true:null; 
if($reponse):
$pay=array(
	'italie'=>array('Rome'=>array('population'=>'nest pas tres grande ','economie'=>'20%','lengue'=>'italienne'),
					'venise'=>array('population'=>'est tres turistique','economie'=>'60%','lengue'=>'italienne'),
					'Florence'=>array('population'=>'la mayoirite sont nativos','economie'=>'80%','lengue'=>'italienne')),
	'france'=>array('Paris'=>array('population'=>'es muy cosmopolita','economie'=>'451111','lengue'=>'french'),
					'Marseille'=>array('population'=>'es un poco peligrosa','economie'=>'55541','lengue'=>'french'),
					'Bordeaux'=>array('population'=>'es hermoso pero pequeno','economie'=>'445587','lengue'=>'french')), 
	'espagne'=>array(
		'Madrid'=>array('population'=>'es la capital de espagne ','economie'=>'568225','lengue'=>'espanol'),
		'Barcelona'=>array('population'=>'hay muchos turistas','economie'=>'568225','lengue'=>'espanol'),
		'Alicante'=>array('population'=>'no se donde queda la verdad','economie'=>'568225','lengue'=>'espanol')),);



switch ($_POST['choix']):

	case 'france':	

								foreach ($pay['france'] as $key => $value):
										echo '<center>'; 
										echo '<pre>'; 		
										echo '<p style="color:red"">'.$key . ' </p>'; 
										echo '</pre>'; 
										foreach ($value as $if => $val):
										echo '<pre>'; 		
										echo $if . ' = ' . $val ; 
										echo '</pre>'; 
										endforeach; 
										endforeach;
		break;
		case 'italie':	

							foreach ($pay['italie'] as $key => $value):
										echo '<center>'; 
										echo '<pre>'; 		
										echo '<p style="color:blue"">'.$key . ' </p>'; 
										echo '</pre>'; 
										foreach ($value as $if => $val):
										echo '<pre>'; 		
										echo $if . ' = ' . $val ; 
										echo '</pre>'; 
										endforeach;
										endforeach	;	
		break;
			case 'espagne':
								foreach ($pay['espagne'] as $key => $value):

										echo '<center>'; 
										echo '<pre>'; 		
										echo '<p style="color:violet"">'.$key . ' </p>'; 
										echo '</pre>'; 

										foreach ($value as $if => $val):

										echo '<pre>'; 		
										echo $if . ' = ' . $val ; 
										echo '</pre>'; 
										endforeach; 
										endforeach; 										
		break;
endswitch; 
endif;

?>

*/







