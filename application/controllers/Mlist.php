<?php
class Mlist extends CI_Controller{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('url');
		$this->load->library('grocery_CRUD');
		$this->output->enable_profiler(TRUE);
		$this->load->library('session');
		$this->load->model('mlist_model');
		$this->load->model('city_model');
		$this->load->model('state_model');
		$this->load->model('district_model');
		$this->load->model('country_model');
		$this->load->helper('pdf_helper');
		$this->load->model('Mlist_model');
		$this->load->model('id_type_model');
		//$this->load->model('token_model');
		$this->load->library('form_validation');	
		//$this->load->library('deepvue_client');
		$this->load->model('skey_model');
}

	public function list_admin()
	{
		
		$crud = new grocery_CRUD();
		$crud->set_table('mlist')
		     ->set_subject('Recepient')
			 ->columns('id', 'name', 'add1', 'add2', 'city', 'phone1', 'phone2', 'id_no')
			 ->display_as('id','Id')
 			 ->display_as('name','Name')
			 ->display_as('add1', 'Address1')
			 ->display_as('add2', 'Address2')
			 ->display_as('city', 'City')
			 ->display_as('phone1', 'Phone')
			 ->unset_clone()
			 ->unset_delete()
			 ->unset_add()
			 ->required_fields('name','city','dist','state','country')
			 ->field_type('panname', 'readonly')
			 ->field_type('id_name', 'readonly')	
			 ->field_type('id_no', 'readonly')
			 ->field_type('id_code', 'readonly')		
			 ->field_type('panchecked', 'readonly')		
			 //->field_type('pin', 'invisible')
			 ->field_type('city','dropdown', $this->city_model->list_all())
			 ->field_type('state','dropdown', $this->state_model->list_all())
			 ->field_type('dist','dropdown', $this->district_model->list_all())
			 ->field_type('country','dropdown', $this->country_model->list_all())
			 ->field_type('deleted','dropdown', array('Y'=>'Yes', 'N'=>'No'))
			 ->field_type('send','dropdown', array('Y'=>'Yes', 'N'=>'No'))
			 ->field_type('initiated','dropdown', array('Y'=>'Yes', 'N'=>'No'))
			 ->field_type('japayajna','dropdown', array('Y'=>'Yes', 'N'=>'No'))
			 ->field_type('lang','dropdown', array('K'=>'Kannada', 'E'=>'English'))
			 ->callback_column('name',array($this,'_callback_change_color'))
			 ->callback_column('id_no',array($this,'_callback_getid'))
			 ->add_action('receipt',base_url(IMGPATH.'rupee1.png'),'receipts/radd')
			 ->callback_before_insert(array($this,'toupper'))
			 ->callback_before_update(array($this,'toupper'));
			 //if id name is 'not available', id number should not be required, else it should be required.
			 /*
			 $id_no_req = $this->input->post('id_name')=='NOT AVAILABLE'?'':'|required';
			 $crud->set_rules('id_name', 'ID Name', 'trim');
			 $crud->set_rules('id_no', 'ID Number', 'trim'.$id_no_req);
			 */
			 //$crud->set_rules('id_no', 'ID Number', 'callback_idcheck');
			 //$crud->set_rules('city', 'City', 'calback_checkcity', array('checkcity'=>'Country is India and given City is name of  a country'));
			 //$crud->set_rules('dist', 'District', 'callback_checkdistrict', array('checkdistrict'=>'Country is India and given District is name of a country'));
			 //$crud->set_rules('state', 'State', 'callback_checkstate', array('checkstate'=>'Country is India and given State  is name of a country'));
			
			
			// Call render function
               $output = $crud->render();

			
               
		$output->extra="<table width = 100% bgcolor=pink><tr><td align = center><a href = ".site_url('mlist/mlistaddwopan').">Add Recepient wo PAN</a href></td><td align = center><a href = ".site_url('mlist/mlistaddpan').">Add Recepient with PAN</a href></td></tr></table>";			
			
			//$output = $crud->render();
			$this->_example_output_extra($output);                
			
			
	}



	function _example_output($output = null)
	{
		$this->load->view('templates/header');
		$this->load->view('our_template.php',$output);    
		$this->load->view('templates/footer');
	}    
	
	function _example_output_extra($output = null)
	{
		$this->load->view('templates/header');
		$this->load->view('our_template_extra.php',$output);    
		$this->load->view('templates/footer');
	}    
	
	public function toupper($post_array)
	{
	foreach ($post_array as $k=>$v):
	$post_array[$k]=strtoupper($post_array[$k]);
	$post_array[$k]=str_replace(',', '', $post_array[$k]);
	$post_array[$k]=str_replace('#', 'No', $post_array[$k]);
	$post_array[$k]=str_replace(':', '', $post_array[$k]);
	$post_array[$k]=str_replace('\'', '', $post_array[$k]);
	$post_array[$k]=str_replace('"', '', $post_array[$k]);
	endforeach;
	$post_array['id_code']=$this->id_type_model->get_code_from_name($post_array['id_name']);
	$post_array['id_no']=str_replace(' ','',$post_array['id_no']);
	return $post_array;
	}
	
	public function _callback_change_color($value, $row)
	{
	$det=$this->Mlist_model->get_details($row->id);
	if ("Y"==$det['deleted']):
	return '<span style="color:red">'.$value.'</span>';
	else:
	return $value;
	endif;
	}
	
	public function _callback_getid($value, $row){
	if ($row->id_no!=''):
	return $value;
	else:
	return "<a href = ".site_url('Mlist/getid/'.$row->id).">Add id</a>";
	endif;
	}
	/*
	public function idreq($str){
	if ($this->input->post('id_name') == 'NOT AVAILABLE'):
		if ($str!=''):
			$this->form_validation->set_message('idreq', 'ID number not allowed for NOT AVAILABLE id name');
			return false;
		else:
			return true;
		endif;
	elseif ($str==''):
		$this->form_validation->set_message('idreq', 'ID Number cannot be blank');
		return false;
	else:
		return true;
	endif;
	
	}
	*/
	public function  getid($id){
	$this->session->id=$id;
	$this->form_validation->set_rules('idno', 'ID_No', 'callback_checkidno');	
	//$this->form_validation->set_rules('pan', 'PAN', 'callback_checkpan');	
		if ($this->form_validation->run()==false):
			$this->load->view('templates/header');
			$this->load->view('mlist/getid');
			$this->load->view('templates/footer');
		else:
			$idno=strtoupper($_POST['idno']);
			//adhaar
			if(strlen($idno)==12):
				$toupdate=array ('id_name'=>'ADHAAR', 'id_no'=>$idno, 'id_code'=>2);
				$this->load->view('templates/header');
				if ($this->Mlist_model->update_idno($toupdate, $this->session->id)):
				echo "ID updated";
				else:
				echo "ID not updated";
				endif;
				unset ($this->session->id);
				$this->load->view('templates/footer');
			
			//pan
			else:
				$this->load->view('templates/header');
				//$timest=$this->token_model->getall();
				//echo "<br>".$_POST['pan']."<br>";
				//$pan=strtoupper($_POST['idno']);
				//get sec_key
				$sec_key=$this->skey_model->getall()['sec_key'];
				/*if(strtotime($timest['timestamp'])+86400<time()):
					//token is invalid. Get new token
					$cid=$timest['cid'];
					$skey=$timest['skey'];
					if ($atoken=$this->gettoken($cid, $skey)):
					$tokenupdate=array('atoken'=>$atoken);
					$this->token_model->updatetoken($tokenupdate);	
					else:
					//failed to fetch token
					$this->load->view('templates/header');
					echo "Falied to fetch token";
					$this->load->view('templates/footer');		
					endif;
				else:
					//token is valid.
					$atoken=$timest['atoken'];
					$cid=$timest['cid'];
					$skey=$timest['skey'];
				endif;*/	
				$data=$this->getpan($idno, $sec_key);
				if($data['name']!='Error fetching name'):
				$this->load->view('mlist/mlistaddpan3', $data);	
				$this->load->view('templates/footer');		
				else:
				$this->session->set_flashdata('message', 'Error fetching name. Pl check id no: '. $data['pan'].' '.$data['error']);
				redirect('mlist/getid/'.$id);
				endif;
			endif;
		endif;		
		
	}
	
	
	public function checkidno($idno){
		if (''==trim($idno) or empty($idno)):
		$this->form_validation->set_message('checkidno', 'ID no Cannot be blank');
		return false;
		elseif(!preg_match('[^[A-Z]{5}[0-9]{4}[A-Z]{1}$]', trim(str_replace(' ','',strtoupper($idno)))) and !preg_match('[^[0-9]{12}$]', trim(str_replace(' ','',$idno)))):
		$this->form_validation->set_message('checkidno', 'ID no pattern not matching');
		return false;
		elseif($this->mlist_model->panexists($idno)):
		$this->form_validation->set_message('checkidno', 'PAN/Adhaar Already Exists');
		return false;
		else:
		return true;
		endif;
			
	
	}
	
	public function update_idno(){
	$idno=$this->input->post('pan');
	$panname=$this->input->post('name');
	$toupdate=array ('id_name'=>'PAN', 'id_no'=>$idno, 'id_code'=>1, 'panchecked'=>'Y', 'panname'=>$panname);
	if ($this->Mlist_model->update_idno($toupdate, $this->session->id)):
	echo "ID updated";
	else:
	echo "ID not updated";
	endif;
	unset ($this->session->id);
	$this->load->view('templates/footer');
	}
	
	public function checkcity($str){
	
	if ($this->input->post('country')=='INDIA'):
		if ($this->country_model->findname($str)):
		return false;
		else:
		return true;
		endif;
	else:
		return true;
	endif;	
}

	public function checkdistrict($str){
	
	if ($this->input->post('country')=='INDIA'):
		if ($this->country_model->findname($str)):
		return false;
		else:
		return true;
		endif;
	else:
		return true;
	endif;	

}
	
	public function checkstate($str){
	
	if ($this->input->post('country')=='INDIA'):
		if ($this->country_model->findname($str)):
		return false;
		else:
		return true;
		endif;
	else:
		return true;
	endif;	
	
	
	
	
	
	
	}
	public function check_length()
	{
	$list=$this->mlist_model->list_all();
	$chkname = array();
	$chkadd1 = array();
	$chkadd2 = array();
	$chkadd3 = array();
	$chkadd4 = array();
	$chkcity = array();
	$chkphone1 = array();
	$chkphone2 = array();
	
	foreach ($list as $k=>$v):
		$lenname=strlen($v['name']);
		if ($lenname>30):
			$chkname[$v['id']]=$lenname;
		endif;
		
		$lenadd1=strlen($v['add1']);
		if ($lenadd1>35):
			$chkadd1[$v['id']]=$lenadd1;
		endif;
		
		$lenadd2=strlen($v['add2']);
		if ($lenadd2>35):
			$chkadd2[$v['id']]=$lenadd2;
		endif;
		
		$lenadd3=strlen($v['add3']);
		if ($lenadd3>35):
			$chkadd3[$v['id']]=$lenadd3;
		endif;
		
		$lenadd4=strlen($v['add4']);
		if ($lenadd4>35):
			$chkadd4[$v['id']]=$lenadd4;
		endif;
		
		$lencity=strlen($v['city']);
		if ($lencity>25):
			$chkcity[$v['id']]=$lencity;
		endif;
		
		$lenphone1=strlen($v['phone1']);
		if ($lenphone1>30):
			$chkphone1[$v['id']]=$lenphone1;
		endif;
		
		$lenphone2=strlen($v['phone2']);
		if ($lenphone2>30):
			$chkphone2[$v['id']]=$lenphone2;
		endif;
	endforeach;
	
	$check=array('name'=>$chkname, 'add1'=>$chkadd1, 'add2'=>$chkadd2, 'add3'=>$chkadd3,'add4'=>$chkadd4, 'city'=>$chkcity, 'phone1'=>$chkphone1, 'phone2'=>$chkphone2);
	foreach ($check as $k=>$v):
		echo "<pre>";
		if (count($v)>0):
			print_r($k);
			echo "<br>";
			print_r($v);
		else:
			echo "All ".$k." within range<br>";
		endif;
	endforeach;
	echo "<br><a href=".site_url('login/home').">Go Home</a>";
	
}
	
	public function list_guest()
	{
	$crud = new grocery_CRUD();
		$crud->set_table('mlist')
			 ->columns('id', 'name', 'add1', 'add2', 'city')
			 ->display_as('id','Id')
 			 ->display_as('name','Name')
			 ->display_as('add1', 'Address1')
			 ->display_as('add2', 'Address2')
			 ->display_as('city', 'City')
			 ->add_action('receipt',base_url(IMGPATH.'rupee1.png'),'receipts/radd')
			 ->unset_edit()
			 ->unset_delete()
			 ->unset_add();
			 $output = $crud->render();
			$this->_example_output($output);                
		
	
	}
	
		public function labels_blore()
		{
		$data['addresses']=$this->mlist_model->getblore();
		$data['place']='Bangalore';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");
		
		
		}
		
		
		
		public function labels_bgm()
		{
		$data['addresses']=$this->mlist_model->getbgm();
		$data['place']='Belgaum';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");

		}
		
		public function labels_bgm_dist()
		{
		$data['addresses']=$this->mlist_model->getbgm_dist();
		$data['place']='Belgaum_Dist';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");

		}
		
		public function labels_northkarn()
		{
		$dist=array('BELAGAVI', 'BELGAUM', 'BAGALKOT', 'BELLARY', 'DHARWAD', 'GADAG', 'GULBARGA', 'VIJAYAPUR', 'KALABURGI', 'BIDAR', 'KOPPAL', 'JAMAKHANDI', 'VIJAYANAGAR', 'VIJAPUR(KAR)', 'BIJAPUR');
		$data['addresses']=$this->mlist_model->getnorthkarn($dist);
		$data['place']='North_Karnataka';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");

		}
		
		public function labels_kar_wo_northkarn()
		{
		$dist=array('BELAGAVI', 'BELGAUM', 'BAGALKOT', 'BELLARY', 'DHARWAD', 'GADAG', 'GULBARGA', 'VIJAYAPUR', 'KALABURGI', 'BIDAR', 'KOPPAL', 'JAMAKHANDI', 'VIJAYANAGAR', 'VIJAPUR(KAR)', 'BIJAPUR');
		$data['addresses']=$this->mlist_model->getkar_wo_northkarn($dist);
		$data['place']='Karnataka_wo_North_Karnataka';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");

		}
		
		public function labels_kar()
		{
		$data['addresses']=$this->mlist_model->getkar();
		$data['place']='Karnataka';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");

		}	
		
		
		public function labels_ind()
		{
		$data['addresses']=$this->mlist_model->getindia();
		$data['place']='India';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");	
			
		}	
	
		public function labels_kar_wo_blore_bgm()
		{
		$data['addresses']=$this->mlist_model->getkar_wo_blore_bgm();
		$data['place']='Karnataka without Blore and Belgaum';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");	
			
		}	

		public function labels_ind_wo_karnataka()
		{
		$data['addresses']=$this->mlist_model->getind_wo_karnataka();
		$data['place']='India without Karnataka';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");	
			
		}	
		
		public function labels_bpp()
		{
		$data['addresses']=$this->mlist_model->get_bpp();
		$data['place']='Bhava Prachar Parishad';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");	
			
		}	
		
		
		public function labels_rkmk()
		{
		$data['addresses']=$this->mlist_model->get_rkmk();
		$data['place']='RKM Karnataka Centers';
		$this->load->view('mlist/lables',$data);
		$this->load->view('templates/header');
		$this->output->append_output("Labels printed at ".SAVEPATH."<a href=".site_url('login/home').">Go Home</a href>");	
			
		}	

		public function mlistaddwopan() {
		
		
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('city', 'City Name', 'required');
		$this->form_validation->set_rules('dist', 'District Name', 'required');
		$this->form_validation->set_rules('state', 'State Name', 'required');
		$this->form_validation->set_rules('country', 'Country Name', 'required');
		$this->form_validation->set_rules('id_no', 'ID No', 'callback_idcheck');
		$idtype= $this->id_type_model->list_all();
		
		//remove pan
		foreach ($idtype as $idt):
		if ($idt == "PAN"):
		unset ($idtype[$idt]);
		endif;
		endforeach;
		unset($idt);
		$data['idtype']= $idtype;
		$data['yesno'] = array('Y'=>'Yes', 'N'=>'No');
		$data['city_india'] = $this->city_model->get_name_indian();
		$data['city_non_india'] = $this->city_model->get_name_non_indian();
		//new
		if ($this->form_validation->run()==false):
			$this->load->view('templates/header');
			$this->load->view('mlist/mlistaddwopan', $data);
			$this->load->view('templates/footer');
		else:
			//all ok, prep
			//all cap
			$data=$_POST;
			foreach ($data as $k=>$v):
				$data[$k] = strtoupper($v);
			endforeach;
			//id no, code
			$data['id_code'] = $this->id_type_model->get_code_from_name($data['id_name']);
			$data['id_no']=str_replace(' ','',$data['id_no']);
			
			//if city, district, state, country are new, add to resp tables
			//city dropdown is coming from city table. No need to check and add to city table.
			/*
			if (!$this->city_model->findname($data['city'])):
				$city['name'] = $data['city'];
				$this->city_model->add($city);
			endif;	*/
			
			if (!$this->district_model->findname($data['dist'])):
				$dist['name'] = $data['dist'];
				$this->district_model->add($dist);
			endif;	
			
			if (!$this->state_model->findname($data['state'])):
				$state['name'] = $data['state'];
				$this->state_model->add($state);
			endif;	
			
			if (!$this->country_model->findname($data['country'])):
				$country['name'] = $data['country'];
				$this->country_model->add($country);
			endif;	
			//add to mlist
			$this->mlist_model->add($data);
			echo "Data added successfully";
			$this->load->view('templates/footer');
		endif;
			
		}
		
		
		public function idcheck($str){
			$str=str_replace(' ','',$str);
			$str=strtoupper($str);
			if ($this->input->post('id_name')=='NOT AVAILABLE' and $str!==''):
				$this->form_validation->set_message('idcheck', 'You cannot have ID No for Not available ID Type');
				return false;
			elseif ($this->input->post('id_name')!=='NOT AVAILABLE' and $str==''):
				$this->form_validation->set_message('idcheck', 'Please provide ID No');
				return false;	
			/*elseif ($this->input->post('id_name')=='PAN' and !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',$str)):
				$this->form_validation->set_message('idcheck', 'PAN Pattern mismatch');
				return false;*/		
			elseif ($this->input->post('id_name')=='ADHAAR' and !preg_match('/^[0-9]{12}$/',$str)):
				$this->form_validation->set_message('idcheck', 'ADHAAR Pattern mismatch');
				return false;			
			else:
			//$this->input->post('id_no')=$str;
			return true;
			endif;
		}
		
		public function mlistaddpan($pan=''){
		$this->form_validation->set_rules('pan', 'PAN', 'callback_checkpan');	
		//$this->form_validation->set_rules('pan', 'PAN', 'callback_checkpan');	
		if ($this->form_validation->run()==false):
			$this->load->view('templates/header');
			$this->load->view('mlist/mlistaddpan');
			$this->load->view('templates/footer');
		else:
			$this->load->view('templates/header');
			//$timest=$this->token_model->getall();
			//echo "<br>".$_POST['pan']."<br>";
			$sec_key=$this->skey_model->getall()['sec_key'];
			$pan=strtoupper($_POST['pan']);
			/*if(strtotime($timest['timestamp'])+86400<time()):
				//token is invalid. Get new token
				$cid=$timest['cid'];
				$skey=$timest['skey'];
				if ($atoken=$this->gettoken($cid, $skey)):
				$tokenupdate=array('atoken'=>$atoken);
				$this->token_model->updatetoken($tokenupdate);	
				else:
				//failed to fetch token
				$this->load->view('templates/header');
				echo "Falied to fetch token";
				$this->load->view('templates/footer');		
				endif;
			else:
				//token is valid.
				$atoken=$timest['atoken'];
				$cid=$timest['cid'];
				$skey=$timest['skey'];
			endif;	*/
			$data=$this->getpan($pan, $sec_key);
		
			if($data['name']!='Error fetching name'):
			$this->load->view('mlist/mlistaddpan1', $data);	
			$this->load->view('templates/footer');		
			else:
			$this->session->set_flashdata('message', 'Error fetching name. Pl check id no: '. $data['pan']. ' '.$data['error']);
			redirect('mlist/mlistaddpan');
			endif;
		
		endif;		
						
	}
		public function gettoken($cid, $skey){
				
				// Generated by curl-to-PHP: http://incarnate.github.io/curl-to-php/
				$ch = curl_init();

				curl_setopt($ch, CURLOPT_URL, 'https://production.deepvue.tech/v1/authorize');
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($ch, CURLOPT_POST, 1);
				curl_setopt($ch, CURLOPT_POSTFIELDS, "client_id=$cid&client_secret=$skey");

				$headers = array();
				$headers[] = 'Accept: application/json';
				$headers[] = 'Content-Type: application/x-www-form-urlencoded';
				curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

				$result = curl_exec($ch);
				if (curl_errno($ch)) {
					//echo 'Error:' . curl_error($ch);
					return false;
				} else {
					//echo $result;
					return json_decode($result)->access_token;
				}
				curl_close($ch);
				}
				
		public function getpan($pan, $sec_key){
				//check if ip is whitelisted
				/*if('failed'==$this->deepvue_client->verifyIp()['status']):
					$message=$this->deepvue_client->verifyIp()['message'];
					//$this->load->view('templates/header');
					//$this->load->view('templates/footer');
					$this->session->set_flashdata('message', $message);
					redirect('login/home');
				endif;	*/
				// Generated by curl-to-PHP: http://incarnate.github.io/curl-to-php/
					$ch = curl_init();

					curl_setopt($ch, CURLOPT_URL, "https://www.gstinapi.in/v1/pan/{$pan}/verify?level=basic");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
					curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');


					$headers = array();
					//$headers[] = "Authorization: Bearer $atoken";
					$headers[] = "x-api-Key: $sec_key";
					$headers[] = "Accept: application/json";
					curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

					$result = curl_exec($ch);
					$json = json_decode($result, true);
					$payload = $json['data'] ?? $json;
					if (!is_array($payload)):
					// Non-JSON response (such as a Cloudflare 502/503/504 HTML page)
						$data['error'] = $httpCode >= 500
						? "Provider gateway error (HTTP {$httpCode}). Please try again later."
						: 'Unexpected non-JSON response from verification service.';
						$data['name']='Error fetching name';
					elseif (empty($payload['success']) || empty($payload['verified'])):
						$data['error'] = $payload['note'] ?? $payload['error'] ?? 'Verification failed';
						$data['name']='Error fetching name';
					else:
						$data['error'] = '';
						$data['name']=$payload['name'];
					endif;
						//echo "<br>".$result;
						$data['pan']=$pan;
						
					
					curl_close($ch);
				return $data;
				//$this->load->view('templates/header');	
						
		}

		public function checkpan ($pan){
		if (trim($pan)==''):
			$this->form_validation->set_message('checkpan', 'PAN cannot be blank');
				return false;
		elseif(!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',strtoupper($pan))):
				$this->form_validation->set_message('checkpan', 'PAN Pattern mismatch');
				return false;
		elseif($this->mlist_model->panexists($pan)):
				$this->form_validation->set_message('checkpan', 'PAN Already Exists');
				return false;
		else:
		return true;
		endif;
		}
		
		public function mlistaddpan1()
		{
		$data['pan']=$this->input->post('pan');	
		$data['name']=$this->input->post('name');
		$data['yesno'] = array('Y'=>'Yes', 'N'=>'No');
		$data['city_india'] = $this->city_model->get_name_indian();
		$data['city_non_india'] = $this->city_model->get_name_non_indian();
		if ($this->input->post('city')):
		$this->form_validation->set_rules('city', 'City Name', 'required');
		$this->form_validation->set_rules('dist', 'District Name', 'required');
		$this->form_validation->set_rules('state', 'State Name', 'required');
		$this->form_validation->set_rules('country', 'Country Name', 'required');	
		endif;
		//new
		if ($this->form_validation->run()==false):
			$this->load->view('templates/header');
			$this->load->view('mlist/mlistaddpan2', $data);
			$this->load->view('templates/footer');
		else:
			//all ok, prep
			//all cap
			$data=$_POST;
			foreach ($data as $k=>$v):
				$data[$k] = strtoupper($v);
			endforeach;
			//id no, code
			$data['id_code'] = "1";
			$data['id_no']=$data['pan'];
			$data['id_name']="PAN";
			$data['panchecked']="Y";
			$data['panname']=$data['name'];
			unset($data['pan']);
			//if city, district, state, country are new, add to resp tables
			//city dropdown is coming from city table. No need to check and add to city table.
			/*
			if (!$this->city_model->findname($data['city'])):
				$city['name'] = $data['city'];
				$this->city_model->add($city);
			endif;	*/
			
			if (!$this->district_model->findname($data['dist'])):
				$dist['name'] = $data['dist'];
				$this->district_model->add($dist);
			endif;	
			
			if (!$this->state_model->findname($data['state'])):
				$state['name'] = $data['state'];
				$this->state_model->add($state);
			endif;	
			
			if (!$this->country_model->findname($data['country'])):
				$country['name'] = $data['country'];
				$this->country_model->add($country);
			endif;	
			//add to mlist
			$this->mlist_model->add($data);
			echo "Data added successfully";
			$this->load->view('templates/footer');
		endif;
		
		}

}
?>
