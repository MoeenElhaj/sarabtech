<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
require_once('Classes/function.php');
$function = new Func();
$data = $function->getToken($_GET['header']);
$get = $function->getInfo($data[0],$data[1]);

if($_GET['geteway'] == "telr"){
	if(intval($_GET['price']) <0 && $get->Message->FirstName !=""){
		die("Error");
	}

	$crm = "https://api2.crmfalcon.net/api/";
	$crmAuth = ['api2','6YMPGP'];

	$client = new \GuzzleHttp\Client();

	$response = $client->request('POST', 'https://secure.telr.com/gateway/order.json', [
	  'body' => '{
	   "method":"create",
	   "store":30111,
	   "authkey":"jWmfb#HFKW~dqHbt",
	   "order":{
		  "lang":"ar",
		  "cartid":"'.time().rand(1111,9999).'",
		  "test":"0",
		  "amount":'.(floatval($_GET['price']) * 3.75).',
		  "currency":"SAR",
		  "description":"CustomerId: '.$data[0].'"
	   },
	   "return":{
		  "authorised":"https://pay.sarab-tech.io/thanks",
		  "declined":"https://pay.sarab-tech.io/declined",
		  "cancelled":"https://pay.sarab-tech.io/cancelled"
	   },
	   "customer":{
		  "email":"'.$get->Message->Email.'",
		  "phone":"'.$get->Message->PrimaryPhone.'",
		  "name":{
			 "title":"Mr",
			 "forenames":"'.$get->Message->FirstName.'",
			 "surname":"'.$get->Message->LastName.'"
		  },
		  "address":{
			 "line1":"jeddah",
			 "line2":"xxx",
			 "line3":"xxx",
			 "city":"jeddah",
			 "state":"xxx",
			 "country":"sa",
			 "areacode":"966"
		  },
		  "ref":"'.$data[0].'"
	   },
	   "extra":{
		  "extra1":"xxx",
		  "extra2":"xxx",
		  "extra3":"xxx"
	   }
	}',
	  'headers' => [
		'Content-Type' => 'application/json',
		'accept' => 'application/json',
	  ],
	]);

	 
	
	$output = json_decode($response->getBody());
	$payment_url = $output->order->url;
	if($payment_url !=""){ 
		header("Location: $payment_url");
	}else{
		echo "Error";
	}
}else if($_GET['geteway'] == "myfatoorah"){
	//echo $_GET['url'];
	//echo "myfatoorah";
}
?>


