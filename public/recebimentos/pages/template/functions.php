<?php

    require_once("../../vendor/autoload.php");
    use App\Utils\MensagemUtil;
    use App\Utils\Config;
    use App\Utils\UsuarioLogin;

    function navigation(){

        ?>

            <input type="hidden" id="base-url" value="<?php echo Config::getBaseUrl(); ?>" />
             <div class="navigation">
                <ul>
                    <li>
                        <a href="#">
                            <span class="icon">
                                <img src="../assets/team_dashboard.svg" />
                            </span>
                            <span class="title"><h2>Payments</h2></span>
                        </a>
                    </li>
                    <li>
                        <a href="../produtos/index.php">
                            <span class="icon">
                                <img src="../assets/inventory_2.svg" />
                            </span>
                            <span class="title">Produtos</span>
                        </a>
                    </li>
                    <li>
                        <a href="../vendas/index.php">
                            <span class="icon">
                                <img src="../assets/shopping_cart.svg" />
                            </span>
                            <span class="title">Vendas</span>
                        </a>
                    </li>
                    <li>
                        <a href="../api/index.php">
                            <span class="icon">
                                <img src="../assets/power.svg" />
                            </span>
                            <span class="title">Api</span>
                        </a>
                    </li>
                    <li>
                        <a href="" id="btn-signout">
                            <span class="icon">
                                <img src="../assets/logout.svg" />
                            </span>
                            <span class="title">Sign out</span>
                        </a>
                    </li>
                </ul>
            </div>

        <?php
    }

    function topBar(){
        ?>

            <div class="top-bar">
                <div class="toggle" id="btn-toggle-menu">
                    <img class="img-menu" src="../assets/menu.svg" />
                    <img class="img-menu-close" src="../assets/close.svg" />
                </div>
                <div class="user">
                    <a href="../usuarios/proprio.php">
                        <img src="../assets/account_circle.svg" />
                    </a>
                </div>
            </div>

        <?php
    }

    function mensagem(){
        $msgUtil = new MensagemUtil;
        $msg = $msgUtil->get();
        echo("<input type='hidden' id='tipo-msg' value='{$msg['tipo']}' />");
        echo("<input type='hidden' id='texto-msg' value='{$msg['texto']}' />");
    }

?>

