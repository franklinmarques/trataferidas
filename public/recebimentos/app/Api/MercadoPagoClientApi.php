<?php

	namespace App\Api;

	use App\Utils\Config;
	
	class MercadoPagoClientApi {
	
		private $baseUrl;
		private $publicKey;
		private $accessToken;
		
		public function __construct(){
			$this->baseUrl = "https://api.mercadopago.com";
		}
		
		public function setPublicKey($publicKey){
			$this->publicKey = $publicKey;
			return $this;
		}
		
		public function setAccessToken($accessToken){
			$this->accessToken = $accessToken;
			return $this;
		}
		
		public function findPayment($dataId){
		
			$endpoint = $this->baseUrl."/v1/payments/".$dataId;
			
			$headers = [
				"Authorization: Bearer ".$this->accessToken
			];
			
			$ch = curl_init();
			
			curl_setopt_array($ch, [
				CURLOPT_URL => $endpoint,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'GET',
				CURLOPT_HTTPHEADER => $headers
			]);
			
			$response = curl_exec($ch);
			curl_close($ch);
			
			return json_decode($response, true);
		}

		public function createPreference($externalReference, $entidadeId, $comprador, $email, $phone, $description, $quantity, $price){

			$endpoint = $this->baseUrl."/checkout/preferences";

			$headers = [
				"Content-Type: application/json",
				"Authorization: Bearer ".$this->accessToken
			];

			$request = [
				'external_reference' => $externalReference,
				'auto_return' => "approved",
				'back_urls' => [
					'success' => Config::getUrlRaiz()."/pages/vendas/pagamento.php",
                	'failure' => Config::getUrlRaiz()."/pages/vendas/falha.php?cod=".$entidadeId,
                	'pending' => Config::getUrlRaiz()."/pages/vendas/pagamento.php",
				],
				'expires' => false,
				'items' => [
				  [
					'id' => $entidadeId,
					'title' => $description,
					'description' => $description,
					'picture_url' => null,
					'category_id' => "virtual_goods",
					'quantity' => $quantity,
					'currency_id' => "BRL",
					'unit_price' => $price
				  ]
				],
				'marketplace_fee' => null,
				'metadata' => null,
				'payer' => [
					'name' => $comprador,
					'email' => $email,
					'phone' => [
						'number' => $phone
					]
				],
				'payment_methods' => [
				  'excluded_payment_types' => [
					['id' => "ticket"]
				  ]
				]
			];

			if(ONLINE){
				$request['notification_url'] = Config::getUrlRaiz()."/processos/mercado-pago.php?op=webhook";
			}

			$ch = curl_init();
			
			curl_setopt_array($ch, [
				CURLOPT_URL => $endpoint,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode($request),
				CURLOPT_HTTPHEADER => $headers
			]);
			
			$response = curl_exec($ch);
			curl_close($ch);
			
			return json_decode($response, true);
		}

		public function createPayment($externalReference, $method, $entidadeId, $comprador, $email, $phone, $cpf, $description, $quantity, $price){

			$endpoint = $this->baseUrl."/v1/payments";

			$headers = [
				"Content-Type: application/json",
				"X-Idempotency-Key: ".$externalReference,
				"Authorization: Bearer ".$this->accessToken
			];

			$cpf = preg_replace('/[^0-9]/', '', (string) $cpf);
			$eventDate = strval(date('Y-m-d'))."T".strval(date('H:i:s')).".000".FUSO_HORARIO;
			$payerArray = explode(' ', $comprador);
			$firstName = $comprador;
			$lastName = null;
			$numPayerNames = count($payerArray);
			if($numPayerNames > 1){
				$firstName = $payerArray[0];
				$lastName = $payerArray[$numPayerNames - 1];
			}

			$request = [
				'callback_url' => Config::getUrlRaiz()."/pages/vendas/pagamento.php",
				'additional_info' => [
				  'items' => [
					[
					  'id' => $entidadeId,
					  'title' => $description,
					  'description' => $description,
					  'picture_url' => null,
					  'category_id' => "virtual_goods",
					  'quantity' => $quantity,
					  'unit_price' => $price,
					  'type' => "digital",
					  'event_date' => $eventDate,
					  'warranty' => false
					]
				  ],
				  'payer' => [
					'first_name' => $firstName,
					'last_name' => $lastName,
					'phone' => [
					  'number' => $phone
					]
				  ]
				 
				],
				'binary_mode' => false,
				'capture' => true,
				'description' => $description,
				'external_reference' => $externalReference,
				'installments' => 1,
				'payer' => [
				  'entity_type' => "individual",
				  'type' => "customer",
				  'email' => $email,
				  'identification' => [
					'type' => "CPF",
					'number' => $cpf
				  ]
				],
				'payment_method_id' => $method,
				'statement_descriptor' => $description,
				'transaction_amount' => $price
			];

			if(ONLINE){
				$request['notification_url'] = Config::getUrlRaiz()."/processos/mercado-pago.php?op=webhook";
			}

			//ainda não confirmado
			if($method == "credit_card"){
				$request['capture'] = false;
				$request['issuer_id'] = "Falta descobrir";
				$request['token'] = "Falta descobrir";
			}

			$ch = curl_init();
			
			curl_setopt_array($ch, [
				CURLOPT_URL => $endpoint,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode($request),
				CURLOPT_HTTPHEADER => $headers
			]);
			
			$response = curl_exec($ch);
			curl_close($ch);
			
			return json_decode($response, true);
		}
		
	}

?>
