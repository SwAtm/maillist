<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deepvue_client {

    protected $CI;
    protected $whitelistedIps;

    public function __construct()
    {
        // Get CodeIgniter instance to access cache, config, and loader
        $this->CI =& get_instance();
        $this->whitelistedIps = array('157.50.168.179', '103.219.60.83', '106.221.199.75');
	}
	
	private function fetchCurrentPublicIp()
    {
        $ch = curl_init('https://api.ipify.org');
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
        ));

        $ip = trim((string) curl_exec($ch));
        $error = curl_error($ch);
        curl_close($ch);

        if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)||!empty($error)):
            return ['status'=>'failed', 'message'=>'Coud not fetch current IP'];
        else:
        
			return ['status'=>'success', 'message'=>$ip];
        
        endif;
    }
    
    public function verifyIp(){
	
	if('failed'==$this->fetchCurrentPublicIp()['status']):
		return ['status'=>'failed', 'message'=>'Coud not fetch current IP'];
	endif;
	$ip=$this->fetchCurrentPublicIp()['message'];
	if (in_array($ip, $this->whitelistedIps, true)):
		return ['status'=>'success'];
	else:
		return ['status'=>'failed', 'message'=>$ip.' not whitelisted'];
	endif;
}
	
	}
    
