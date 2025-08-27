<?php

    namespace App\Controllers;

    class ErroController {

        public function getPage($result){

            echo("<div style='margin: 50px auto; width: 70%; text-align: center; padding-top: 10px; padding-bottom: 10px; font-size: 28px;'>");
            echo("<strong>{$result['msg']}</strong>");
            if(isset($result['erro'])){
                echo($result['erro']);
            }
            echo("</div>");

        }

    }

?>