<?php

    error_reporting(E_ALL);
    ini_set('display_errors', ($_ENV['AMBIENTE'] ?? '') == 'prod' ? 1 : 0);
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: *');
    header('Access-Control-Allow-Headers: *');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');
    setlocale(LC_TIME, 'pt_BR.UTF-8');
    date_default_timezone_set('America/Sao_Paulo');

    //ambiente desenvolvimento(desenv), produção(prod)
    const AMBIENTE = "prod";
    const ONLINE = true;//alterar para true quando estiver em um servidor online

    //Variáveis de ambiente de desenvolvimento
    const DBNAME_DESENV = "payment_service_mercado_pago";//nome do banco de dados
    const DB_HOST_DESENV = "localhost";//host do banco de dados
    const DB_USER_DESENV = "root";//usuário do banco de dados
    const DB_PASSWORD_DESENV = "root";//senha do banco de dados
    const BASE_URL_DESENV = "/projetos/payment-service-mercado-pago-uniconta";//complemento após a url padrão do seu servidor onde o sistema está instalado
    const URL_RAIZ_DESENV = "http://localhost/projetos/payment-service-mercado-pago-uniconta";//url raiz onde o sistema foi instalado
    const TRANSACOES_DIR_DESENV = "C://laragon/www/projetos/payment-service-mercado-pago-uniconta/resources/transacoes";//diretório onde são armazenados os arquivos de notificação do pix

    //Variáveis de ambiente de produção
    const DBNAME = "abcbr304_trataferidas_recebimentos";
    const DB_HOST = "162.240.168.203";
    const DB_USER = "abcbr304_jobsfre";
    const DB_PASSWORD = "g6P7ygy3C9uberab@314";
//    const BASE_URL = "/recebimentos";
    const URL_RAIZ = "https://trataferidas.com.br/recebimentos";
    const TRANSACOES_DIR = "/public_html/trataferidas.com.br/public/recebimentos/resources/transacoes";
    
    //Variáveis de ambiente globais
    const SESSION_KEY = "mercado_pago";
    const PIX_EXPIRACAO = 3600;//tempo em segundos que o pix será monitorado após ser criado na página
    const FUSO_HORARIO = "-3:00";

?>

