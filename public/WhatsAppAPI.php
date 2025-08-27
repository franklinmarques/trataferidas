<?php

class WhatsAppAPI
{
    const string API_KEY = '';
    const string API_ENDPOINT = '';
    const ?string PHONE_NUMBER_ID = null;

    public function send($destinationPhoneNumber, $messageText): bool|string
    {
        $apiKey = self::API_KEY;
        $apiEndpoint = self::API_ENDPOINT; // Exemplo: 'https://api.example-whatsapp-provider.com/v1'
        $phoneNumberId = self::PHONE_NUMBER_ID; // Se aplicável

        $curl = curl_init();

        $postData = [
            'to' => $destinationPhoneNumber, // Ou 'recipient' ou outro campo dependendo da API
            'message' => $messageText,     // Ou 'text' ou 'body' dependendo da API
            // Outros parâmetros que a API pode exigir (por exemplo, tipo de mensagem, template ID, etc.)
        ];

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey, // Ou 'X-API-Key: ' . $apiKey, ou outro formato
            // Outros headers que a API pode exigir
        ];

        $url = $apiEndpoint;
        if ($phoneNumberId) {
            // Algumas APIs podem exigir o ID do seu número de telefone na URL
            $url = $apiEndpoint . '/' . $phoneNumberId . '/messages'; // Exemplo genérico
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST', // Geralmente é POST para enviar mensagens
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => $headers,
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return "cURL Error #: " . $err;
        }
        return $response; // Retorna a resposta da API (geralmente em JSON)
    }

    public function sendDefault(): void
    {
        // Exemplo de uso (você precisará adaptar com suas informações)
        $destinationPhoneNumber = '55' . ($_POST['phone'] ?? ''); // Número de telefone do destinatário com código do país
        $messageText = ($_POST['message'] ?? 'Olá! Esta é uma mensagem enviada da minha plataforma.');

        $response = $this->send($destinationPhoneNumber, $messageText);

        echo "Resposta da API: " . $response . "\n";

        // Você pode decodificar a resposta JSON para verificar o status do envio
        $responseData = json_decode($response, true);
        if (isset($responseData['status']) && $responseData['status'] === 'success') {
            echo "Mensagem enviada com sucesso!\n";
        } elseif (isset($responseData['error'])) {
            echo "Erro ao enviar mensagem: " . $responseData['error']['message'] . "\n";
        } else {
            echo "Resposta da API não reconhecida.\n";
        }
    }
}