<?php 

public function importCsv(){	
		if($_POST['import'] == 1) {
			$json 	= array('return'=>false, 'errors'=>array(), 'orders'=>array());
			$files	= array();
			
			$tempFile = isset($_FILES['uploadFile']) ?
				$_FILES['uploadFile'] : array(
					'tmp_name' => null,
					'name' => null,
					'size' => null,
					'type' => null,
					'error' => null
				);
				
			if( ($tempFile['error'] == 0) && ($tempFile['size'] > 0) ) {
				$upl = new Upload($this->app, $tempFile, _TEMP_DIR_.'mercanet/', '777', array('csv'));
				if($upl->start()) {
					$json['return'] 	= true;
				}
			}
			
			if($this->app->user()->hasMessage('uploadError')) {
				$json['errors'][] = $this->app->user()->getMessages('uploadError');
				$this->app->user()->cleanMessage('uploadError');   
			} else {
				$json['file'] = $tempFile['name'];
				$file = fopen(_TEMP_DIR_.'mercanet/'.$tempFile['name'], 'r');
				
				$x = 0;
				while($datas = fgetcsv($file, 4000, ';')) {
					
					if(!is_numeric($datas[0]) && ($x <= 0))
						continue;
						
					if(	is_numeric($datas[0]) && ($customer = new CustomerEntity($this->app, $datas[0]))	&& $customer->exists() ) {	
						$x++;			
						$orders[$x] = new OrderShopEntity($this->app);						
						$orders[$x]->changeCustomer($customer);						
						$orders[$x]->shipping 	= (empty($datas[2]) ||	!is_numeric($datas[2])) ? 'colissimo' : 'mondialrelay';						
						$orders[$x]->relais_id 	= $datas[2];
						// pts fidé
						// code promo
					} else {
						$cpt[$x] += $orders[$x]->addProducts(new ProductEntity($this->app, $datas[1]), $datas[2]);
					}
				}
				
				if(empty($orders)) {
					$json['errors'][] 	= 'Aucune commande dans le fichier.';
					$json['return'] 	= false;
				} else {
					foreach($orders as $key=>$order) {
						$json['orders'][] = array(	'id'		=> '',
													'customer'	=> $order->cid.' - '.$order->cname,
													'shipping'	=> $order->shipping,
													'qty'		=> $cpt[$key],
													'total'		=> ''
												);
					}
				}
				
				fclose($file);
			}
			   
			echo '<script type="text/javascript">window.top.window.uploadEnd('.json_encode($json).');</script>';	
			return true;
		} else {	
			$page = new Page($this->app, 'importOrders');
			$page->addVar('bodyClass', 'importOrders');
			$page->js_files[] 	= _THEME_JS_DIR_.'jquery.func.order.js';
					
			$page->css_files[_THEME_CSS_DIR_.'orders.css'] = 'screen';
			$page->display();
		}
	}




	/* Exporter un archive */
		public function exportcsv() {
		$oid = (!empty($_GET['oid']))
			? $_GET['oid']
			: ((!empty($_POST['check']) && is_array($_POST['check']) )
				? $_POST['check']
				: null);
				
		$type = $_GET['type'];
		
		if(empty($oid))
			return false;
		
		$out_cvs .= 'id;b_name;b_company;b_company;b_street;b_suburb;b_cp;b_city;b_country;s_name;s_company;s_company;s_street;s_suburb;s_cp;s_city;s_country;email;date_purchased;cphone;source;';
		$out_cvs .= "\n";

		foreach($oid as $id) {
			switch($type) {
				case 'shop':
					$order = new OrderShopEntity($this->app, $id);
				break;
				case 'market':
					$order = new OrderMarketEntity($this->app, $id);				
				break;
				default:
					continue;
			}
			if(!$order->exists())
				continue;
				
			$order->loadInfos();
			
			$values = array($order->id,
							$order->b_name,
							$order->b_company,
							$order->b_company,
							$order->b_street,
							$order->b_suburb,
							$order->b_cp,
							$order->b_city,
							$order->b_country,
							$order->s_name,
							$order->s_company,
							$order->s_company,
							$order->s_street,
							$order->s_suburb,
							$order->s_cp,
							$order->s_city,
							$order->s_country,
							$order->email,
							$order->date_purchased,
							$order->cphone,
							$order->source,
							
							);
			
			foreach($values as $oValue) {
				$out_cvs .= $oValue.';';
			}
			$out_cvs .= "\n";	
		}

		header("Content-type: application/vnd.ms-excel");
		header("Content-disposition: csv" . date("Y-m-d") . ".csv");
		header( "Content-disposition: filename=commandes.csv");
		//echo '<pre>';
		print $out_cvs;
		//echo '<pre>';
		
		exit;
	}