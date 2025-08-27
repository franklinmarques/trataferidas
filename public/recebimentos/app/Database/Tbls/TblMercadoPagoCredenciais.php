<?php

    namespace App\Database\Tbls;

    class TblMercadoPagoCredenciais {

        private $id;
        private $publicKey;
        private $accessToken;
        private $ambiente;
        private $usuarioId;
        private $dataCriacao;
        private $dataAtualizacao;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->publicKey = $form['public_key'];
            $this->accessToken = $form['access_token'];
            $this->ambiente = $form['ambiente'];
            $this->usuarioId = $form['usuario_id'];
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'public_key' => $this->publicKey,
                'access_token' => $this->accessToken,
                'ambiente' => $this->ambiente,
                'usuario_id' => $this->usuarioId,
                'data_criacao' => $this->dataCriacao,
                'data_atualizacao' => $this->dataAtualizacao
            ];
        }

        public function setId($id){
            $this->id = $id;
            return $this;
        }

        public function getId(){
            return $this->id;
        }

        public function setPublicKey($publicKey){
            $this->publicKey = $publicKey;
            return $this;
        }

        public function getPublicKey(){
            return $this->publicKey;
        }

        public function setAccessToken($accessToken){
            $this->accesstoken = $accessToken;
            return $this;
        }

        public function getAccessToken(){
            return $this->accessToken;
        }

        public function setAmbiente($ambiente){
            $this->ambiente = $ambiente;
            return $this;
        }

        public function getAmbiente(){
            return $this->ambiente;
        }

        public function setUsuarioId($usuarioId){
            $this->usuarioId = $usuarioId;
            return $this;
        }

        public function getUsuarioId(){
            return $this->usuarioId;
        }

        public function setDataCriacao($dataCriacao){
            $this->dataCriacao = $dataCriacao;
            return $this;
        }

        public function getDataCriacao(){
            return $this->dataCriacao;
        }

        public function setDataAtualizacao($dataAtualizacao){
            $this->dataAtualizacao = $dataAtualizacao;
            return $this;
        }

        public function getDataAtualizacao(){
            return $this->dataAtualizacao;
        }

    }

?>