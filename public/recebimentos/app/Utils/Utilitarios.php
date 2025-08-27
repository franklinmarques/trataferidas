<?php

    namespace App\Utils;

    use App\Database\Tbls\TblProvedorPagamento;

    class Utilitarios {

        public static function gerarCodigoIdentificacaoTransacao($provedorPagamentoId, $tipoEntidadeId, $entidadePagamentoId){

            $timestamp = strtotime(date('Y-m-d H:i:s'));
            $codigoIdentificacao = null;

            switch($provedorPagamentoId){
                case TblProvedorPagamento::MERCADO_PAGO:
                    $codigoIdentificacao = "mp_{$tipoEntidadeId}_{$entidadePagamentoId}_".$timestamp;
                break;
            }

            return $codigoIdentificacao;
        }

        public static function extrairDadosCodigoIdentificacaoTransacao($codigoIdentificacao){

            $codigoIdentificacaoPartes = explode('_', $codigoIdentificacao);
            $provedorPagamentoId = null;
            switch($codigoIdentificacaoPartes[0]){
                case "mp":
                    $provedorPagamentoId = TblProvedorPagamento::MERCADO_PAGO;
                break;
            }

            $tipoEntidadeId = intval($codigoIdentificacaoPartes[1]);
            $entidadePagamentoId = intval($codigoIdentificacaoPartes[2]);
            $timestamp = $codigoIdentificacaoPartes[3];

            return [
                'provedorPagamentoId' => $provedorPagamentoId,
                'tipoEntidadeId' => $tipoEntidadeId,
                'entidadePagamentoId' => $entidadePagamentoId,
                'timestamp' => $timestamp 
            ];
        } 

    }

?>