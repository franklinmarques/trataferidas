<?php

namespace App\Controllers;

use App\Services\Controller;

class LocationController extends Controller
{
    public function getZipCode(): string
    {
        $zipCode = $this->request->getPost('cep', '');
        $formatedZipCode = preg_replace("/[^0-9\-]/", '', $zipCode);

        if (strlen($formatedZipCode) == 0) {
            return json_encode(['erro' => 'O CEP é obrigatório.']);
        }

        if (!preg_match('/^[0-9]{5}-[0-9]{3}$/', $formatedZipCode)) {
            return json_encode(['erro' => 'Formato inválido.']);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/$formatedZipCode/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLVERSION, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $result = json_decode(curl_exec($ch));
        curl_close($ch);

        if (isset($result->erro) or !isset($result->cep)) {
            return json_encode(['erro' => 'CEP não encontrado.']);
        }

        $data = [
            'zip_code' => $result->cep,
            'address' => $result->logradouro,
            'complement' => $result->complemento,
            'district' => $result->bairro,
            'city' => $result->localidade,
            'state' => $result->uf
        ];

        return json_encode($data);
    }

    public function getStates(): string
    {

        return '';
    }

    public function cities(): string
    {
        $id = $_GET['id'] ?? null;
        $uf = $_GET['uf'] ?? null;

        if ($uf === '1') {
            $statement = $this->pdo->prepare('SELECT city_name 
                                FROM tbl_cities
                                ORDER BY city_name');
            $statement->execute();
        } else {
            $statement = $this->pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_states b ON b.state_id = a.state_id
                                LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                WHERE b.state_id=? OR b.state_code=? 
                                ORDER BY c.state_id DESC, a.city_name');
            $statement->execute([$id, $uf]);
        }
        $result = $statement->fetchAll(\PDO::FETCH_ASSOC);

        $cities = '<option value="">Cidade</option>';
        foreach ($result as $row) {
            $cities .= '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>';
        }

        return json_encode(['cities' => $cities]);
    }

    public function cityByNames(): string
    {
        return '';
    }

    public function location(): string
    {
        return '';
    }
}