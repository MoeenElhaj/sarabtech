<?php
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;

require_once("guzzle/vendor/autoload.php");


class Func {

	public function __construct() {
	
	}
	
	
	public function getInfo( $UserName,$Password ) {
		$resp = array();
		try {
		$crm = "https://api2.crmfalcon.net/api/";
		$crmAuth = ['api2','6YMPGP'];

		$client = $this->Client();
	
		$reqBody = [
			'UserName' =>  $UserName,
			'LeadSource' =>  "",
			'Password' => $this->strToHex($Password)
		];

		$response = $client->request('get',$crm.'Account/GetAccountInfo',[
		 'auth' => $crmAuth,
		 'json' => $reqBody
		]);

		$resp = $response->getBody();
		$resp = json_decode($resp);
			

 		return $resp;
			
		}catch (Exception $e) {
			return null;
		} finally {
			return $resp;
		}
		
	}
	
	public function setToken( $string ) {
		return $this->strToHex(base64_encode($string));
	}
	
		
	public function getToken( $string ) {
		return explode(":",(base64_decode($this->hexToStr($string))));
	}

	public function strToHex( $string ) {
		$hex = '';
		for ( $i = 0; $i < strlen( $string ); $i ++ ) {
			$ord     = ord( $string[ $i ] );
			$hexCode = dechex( $ord );
			$hex     .= substr( '0' . $hexCode, - 2 );
		}

		return strToUpper( $hex );
	}

	public function hexToStr( $hex ) {
		$string = '';
		for ( $i = 0; $i < strlen( $hex ) - 1; $i += 2 ) {
			$string .= chr( hexdec( $hex[ $i ] . $hex[ $i + 1 ] ) );
		}

		return $string;
	}
	
 
	public function subStr( $txt, $size = 25  ) {	
		$arr =explode(" ",strip_tags($txt));
		$str="";
		for($i= 0 ; $i < $size; ++$i){
			$str .=$arr[$i]." ";
		}
		return $str."..";
	}
	
	public function Client(){
		$h = new GuzzleHttp\Middleware();
		$s = new GuzzleHttp\HandlerStack();

		$container = [];
		$history = $h->history($container);
		$stack = $s->create();
		$stack->push($history);
		$client = new Client(['handler' => $stack]);

		return $client;
	}
	

	 
	public function check($type,$val){
		if(defined("$type"."Permission::$val")){
			if(constant("$type"."Permission::$val") == 1){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
public function ficon($x){
	$x = ftype($x);
	if($x== "doc" || $x== "docx"){
	echo "doc.png";
	}else if($x== "ppt" || $x== "pptx"){
	echo "ppt.png";
	}else if($x== "xls" || $x== "xlsx"){
	echo "xls.png";
	}else if($x== "pdf" || $x== "pdfx"){
	echo "pdf.png";
	}else if($x== "mp4" ){
	echo "mp4.png";
	}else if($x== "zip" ){
	echo "zip.png";
	}else if($x== "rar" ){
	echo "rar.png";
	}
}
public function removezero($x){
	$x= urlencode($x);
  	if(substr($x, 0,1) == "+"){
	$newtxt = substr($x, strlen($_SESSION['Ext'])+1,15);
	}else{
	if(substr($x, 0,1) == 0){
	$newtxt = substr($x, 1,15);
	}else{
	$newtxt = $x;
	}
	}
	return $newtxt;
}	
	
public function randtxt($length = 10,$sym=true) {
	if($sym == true){
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXQYZ!@#$%';
	}else{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXQYZ';
	}
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
	
	
public function randchar($length = 10) {
    $characters = 'abcdefghijklmnopqrstuvwxyz';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
	

public function get_client_ip() {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if(getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if(getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if(getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if(getenv('HTTP_FORWARDED'))
       $ipaddress = getenv('HTTP_FORWARDED');
    else if(getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

public function ftype($file){
	$ImageExt = substr($file, strrpos($file, '.'));
  	$ImageExt = str_replace('.','',$ImageExt);
return strtolower($ImageExt);
}
public function youtube($url){
$youtubeId = preg_replace('/^[^v]+v.(.{11}).*/', '$1', $url);
return $youtubeId; 
}	

 
public function getRealIpAddr(){
    if (!empty($_SERVER['HTTP_CLIENT_IP'])){
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
	
	
	
public function getOS() {

	$user_agent = $_SERVER['HTTP_USER_AGENT'];

	$os_platform = "Unknown OS Platform";

	$os_array = array(
		'/windows nt 10/i'      => 'Windows 10',
		'/windows nt 6.3/i'     => 'Windows 8.1',
		'/windows nt 6.2/i'     => 'Windows 8',
		'/windows nt 6.1/i'     => 'Windows 7',
		'/windows nt 6.0/i'     => 'Windows Vista',
		'/windows nt 5.2/i'     => 'Windows Server 2003/XP x64',
		'/windows nt 5.1/i'     => 'Windows XP',
		'/windows xp/i'         => 'Windows XP',
		'/windows nt 5.0/i'     => 'Windows 2000',
		'/windows me/i'         => 'Windows ME',
		'/win98/i'              => 'Windows 98',
		'/win95/i'              => 'Windows 95',
		'/win16/i'              => 'Windows 3.11',
		'/macintosh|mac os x/i' => 'Mac OS X',
		'/mac_powerpc/i'        => 'Mac OS 9',
		'/linux/i'              => 'Linux',
		'/ubuntu/i'             => 'Ubuntu',
		'/iphone/i'             => 'iPhone',
		'/ipod/i'               => 'iPod',
		'/ipad/i'               => 'iPad',
		'/android/i'            => 'Android',
		'/blackberry/i'         => 'BlackBerry',
		'/webos/i'              => 'Mobile'
	);

	foreach ( $os_array as $regex => $value ) {
		if ( preg_match( $regex, $user_agent ) ) {
			$os_platform = $value;
		}
	}

	return $os_platform;
}

public function getBrowser() {

	$user_agent = $_SERVER['HTTP_USER_AGENT'];

	$browser = "Unknown Browser";

	$browser_array = array(
		'/msie/i'      => 'Internet Explorer',
		'/firefox/i'   => 'Firefox',
		'/safari/i'    => 'Safari',
		'/chrome/i'    => 'Chrome',
		'/edge/i'      => 'Edge',
		'/opera/i'     => 'Opera',
		'/netscape/i'  => 'Netscape',
		'/maxthon/i'   => 'Maxthon',
		'/konqueror/i' => 'Konqueror',
		'/mobile/i'    => 'Handheld Browser'
	);

	foreach ( $browser_array as $regex => $value ) {
		if ( preg_match( $regex, $user_agent ) ) {
			$browser = $value;
		}
	}

	return $browser;
}


	
}
?>
