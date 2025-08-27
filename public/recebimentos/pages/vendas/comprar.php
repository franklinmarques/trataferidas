<?php

	require_once("../../vendor/autoload.php");
	session_start();

	use App\Controllers\VendasController;
	use App\Controllers\ErroController;
	
	$controller = new VendasController();
	
	$result = $controller->getPageComprar();
	
	if($result['success']){

        $produto = $result['dados']['produto'];
        $online = $result['dados']['online'];

?>  
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		
		<link rel="stylesheet" href="../css/navigation.css">
		<link rel="stylesheet" href="../css/modal.css">
        <link rel="stylesheet" href="../css/modal-filtros.css">
		<link rel="stylesheet" href="../css/spinner.css">
        <link rel="stylesheet" href="../css/form.css">
		<link rel="stylesheet" href="css/mercado-pago.css?id=1">
		<link rel="stylesheet" href="css/modal-pix.css?id=2">

		<!-- Máscaras -->
		<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
		<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>
        <script type="text/javascript" src="../js/libs/jquery.maskMoney.min.js"></script>

		<!-- Mercado Pago -->
        <script src="https://sdk.mercadopago.com/js/v2"></script>
				
		<script type="text/javascript" src="../js/funcoes.js"></script>
		
		<title>Comprar Produto</title>
	</head>
	<body>
		
		<div id="modal-fundo"></div>
		<div class="spinner"></div>
		<input type="hidden" id="pix-expiracao" name="pix-expiracao" value="<?php echo(PIX_EXPIRACAO); ?>" />
		
		<div id="modal-pix-content">
            <div id="modal-pix-head">
                <h3 id="pix-title">QRCODE PIX</h3>
            </div>
            <div id="modal-pix-body"></div>
            <div id="modal-pix-bottom">
                <input id="pix-copia-cola" placeholder="Código copia e cola" readonly/>
                <button type="button" id="btn-pix-copiar">copiar</button>
            </div>
        </div>
		
		<div class="container">
			<?php
				require_once("../template/functions.php");
				navigation();
			?>
			
			<div class="main">
				
				<?php topBar(); ?>
				
				<div class="form-container">
                    <div class="form-box">
                        <div class="form-header">
                            <h2>Comprar Produto</h2>
                        </div>
                        <form id="form-compra-produto" autocomplete="off">
                            <input type="hidden" id="online" name="online" value="<?php echo($online); ?>" />
                            <div class="form-campos">
                                <input type="hidden" id="produto-id" name="produto-id" value="<?php echo($produto['id']); ?>" />
                                <div class="input-box">
									<span class="campo-title">Nome</span>
									<input type="text" id="nome" name="nome" value="<?php echo($produto['nome']); ?>" placeholder="" maxlength="100" readonly />
								</div>
                                <div class="input-box">
									<span class="campo-title">Comprador</span>
									<input type="text" id="comprador" name="comprador" maxlength="150" required />
								</div>
                                <div class="input-box">
									<span class="campo-title">Email</span>
									<input type="text" id="email" name="email" maxlength="50" required />
								</div>
                                <div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">CPF</span>
										<input type="text" id="cpf" name="cpf" placeholder="999.999.999-99" maxlength="14" />
									</div>
                                    <div class="input-box">
										<span class="campo-title">Celular</span>
										<input type="text" id="phone" name="phone" placeholder="(99) 99999-9999" maxlength="15" />
									</div>
								</div>
                                <div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">Valor</span>
										<input type="text" id="valor" name="valor" value="<?php echo($produto['valor']); ?>" placeholder="0.00" readonly />
									</div>
                                    <div class="input-box">
										<span class="campo-title">Forma de pagamento</span>
                                        <select id="forma-pagamento" name="forma-pagamento">
                                            <option value="checkout-pro">Checkout Pro</option>
                                            <option value="pix">Pix</option>
                                        </select>
									</div>
								</div>
                            </div>

                            <div class="button-box" style="margin-top: 70px;">
                                <button id="btn-salvar" type="submit">Confirmar</button>
                            </div>
                    
                        </form>
                    </div>
                </div>

            </div>
				
			</div>
		</div>

		<div id="modal-checkout-pro" class="modal-filtros">
            <main>
                <!-- Shopping Cart -->
                <section class="shopping-cart dark">
                    <div class="container" id="container">
                        <div class="block-heading">
                        <h2>Shopping Cart</h2>
                        <p>Checkout Pro integration of Mercado Pago</p>
                        </div>
                        <div class="content">
                        <div class="row">
                            <div class="col-md-12 col-lg-8">
                            <div class="items">
                                <div class="product">
                                <div class="info">
                                    <div class="product-details">
                                    <div class="row justify-content-md-center">
                                        <!--<div class="col-md-3">
                                        <img class="img-fluid mx-auto d-block image" alt="Image of a product" src="img/product.png">
                                        </div>-->
                                        <div class="col-md-4 product-detail">
                                        <h5>Product</h5>
                                        <br class="product-info">
                                        <br>
                                        <b>Description: </b><span id="product-description"><?php echo($produto['nome']); ?></span><br>
                                        <b>Price:</b> <span id="unit-price"> <?php echo($produto['valor']); ?></span>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-4">
                            <div class="summary">
                            <h3>Cart</h3>
                            <div class="summary-item"><span class="text">Subtotal</span><span class="price" id="cart-total"> <?php echo($produto['valor']); ?></span>
                            </div>
                            <button class="btn btn-primary btn-lg btn-block" id="checkout-btn">Checkout</button>
                            </div>
                        </div>
                        </div>
                    </div>
                </section>
                <!--payment-->
                <section class="payment-form dark">
                    <div class="container_payment">
                        <div class="block-heading">
                            <h3>Checkout Payment</h3>
                            <p>Mercado Pago integration</p>
                        </div>
                        <div class="form-payment">
                            <div class="products">
                                <h2 class="title">Product</h2>
                                <div class="item">
                                    <span class="price" id="summary-price"></span>
                                    <p id="item-name" class="item-name"><?php echo($produto['nome']); ?></p>
                                </div>
                                <div class="total">Total<span class="price" id="summary-total"> <?php echo($produto['valor']); ?></span></div>
                            </div>
                            <div class="payment-details">
                                <div class="form-group col-sm-12">
                                    <br>
                                    <div id="button-checkout"></div>
                                    <br>
                                    <a id="go-back">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 10 10" class="chevron-left">
                                        <path fill="#009EE3" fill-rule="nonzero" id="chevron_left"
                                            d="M7.05 1.4L6.2.552 1.756 4.997l4.449 4.448.849-.848-3.6-3.6z"></path>
                                        </svg>
                                        Go Back
                                    </a>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </section>
                <!-- footer -->
            </main>
           
        </div>
		
		<script type="text/javascript" src="../js/auxiliares.js"></script>
		<script type="text/javascript" src="js/comprar.js?id=6"></script>
	</body>
</html>
<?php 
    }else{
        $erroController = new ErroController;
        $erroController->getPage($result);
	}
?>
