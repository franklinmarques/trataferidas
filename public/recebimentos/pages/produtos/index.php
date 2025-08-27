<?php

	require_once("../../vendor/autoload.php");
	session_start();

	use App\Controllers\ProdutoController;
	use App\Controllers\ErroController;
    use App\Utils\Config;
	
	$controller = new ProdutoController();
	
	$result = $controller->getPageIndex();
	
	if($result['success']){

		$admin = $result['dados']['admin'];
        $statusLista = $result['dados']['statusLista'];

?>  
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		
		
		<link rel="stylesheet" href="../css/navigation.css">
		<link rel="stylesheet" href="../css/modal.css">
		<link rel="stylesheet" href="../css/spinner.css">
		<link rel="stylesheet" href="../css/modal-info.css">
		<link rel="stylesheet" href="../css/modal-opcoes.css">
		<link rel="stylesheet" href="../css/modal-filtros.css?id=2">
        <link rel="stylesheet" href="../css/form.css">
		<link rel="stylesheet" href="../css/table.css">
		<link rel="stylesheet" href="../css/dropdown.css">
		<link rel="stylesheet" href="../css/paginacao.css">
		<link rel="stylesheet" href="../css/styles.css">
		<link rel="stylesheet" href="css/styles.css">

        <!-- Css datepicker -->
		<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

        <!-- Máscaras -->
        <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
        <script type="text/javascript" src="../js/libs/jquery.maskMoney.min.js"></script>
        <script type="text/javascript" src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
		
		<script type="text/javascript" src="../js/funcoes.js?id=1"></script>
		<script type="text/javascript" src="../js/paginacao.js"></script>
		
		<title>Produtos</title>
	</head>
	<body>
		
		<div id="modal-fundo"></div>
		<div class="spinner"></div>

		<input type="hidden" id="admin" name="admin" value="<?php echo($admin); ?>" />
		<a href="" id="link-testar" target="_blank"></a>

		<div id="modal-opcoes" class="modal-opcoes">
            <div class="modal-opcoes-head">
                <a href="" id="modal-opcoes-close" class="modal-opcoes-close" type="button">&times;</a>
            </div>
            <div class="modal-opcoes-body">
                <div id="modal-opcoes-btn-detalhes" class="modal-opcao">
                    <div class="modal-opcao-img-box">
                        <img alt="Detalhes" src="../assets/info.svg" />
                    </div>
                    <div class="modal-opcao-text-box">Detalhes</div>
                </div>
				<div id="modal-opcoes-btn-atualizar" class="modal-opcao">
                    <div class="modal-opcao-img-box">
                        <img alt="Editar" src="../assets/edit.svg" />
                    </div>
                    <div class="modal-opcao-text-box">Editar</div>
                </div>
				<div id="modal-opcoes-btn-testar" class="modal-opcao">
                    <div class="modal-opcao-img-box">
                        <img alt="Testar" src="../assets/tablet_android.svg" />
                    </div>
                    <div class="modal-opcao-text-box">Testar</div>
                </div>
                <div id="modal-opcoes-btn-excluir" class="modal-opcao">
                    <div class="modal-opcao-img-box">
                        <img alt="Excluir" src="../assets/delete.svg" />
                    </div>
                    <div class="modal-opcao-text-box">Excluir</div>
                </div>
               
            </div>
        </div>

		<div id="modal-detalhes" class="modal-info">
            <div class="modal-info-head">
                <a href="" id="modal-detalhes-close" class="modal-info-close">&times;</a>
            </div>
            <div id="modal-detalhes-body" class="modal-info-body">
			</div>
        </div>
        
        <div id="modal-filtros-produtos" class="modal-filtros">
			<div class="modal-filtros-box">
				<div class="modal-filtros-head">
					<a href="" id="modal-filtros-close">&times;</a>
				</div>
                <form id="form-filtros">
                    <div class="form-campos">
						<div class="input-box-col-2">
                            <div class="input-box">
                                <span class="filter-title">Id</span>
                                <input type="number" id="filter-id" placeholder="Id" />
                            </div>
							<div class="input-box">
                                <span class="filter-title">Status</span>
                                <select id="filter-status" name="filter-status">
									<option value="">-- Selecione --</option>
                                    <?php
                                        foreach($statusLista as $status){
                                            echo("<option value='{$status['id']}'>{$status['descricao']}</option>");
                                        }
                                    ?>
                                </select>
                            </div>
						</div>
                        <div class="input-box">
                            <span class="filter-title">Nome</span>
                            <input type="text" id="filter-nome" placeholder="Nome" />
                        </div>
                        <div class="input-box-col-2">
                            <div class="input-box">
								<span class="filter-title">Valor Inicial</span>
								<input type="text" id="filter-valor-inicial" name="filter-valor-inicial" placeholder="0.00" />
							</div>
                            <div class="input-box">
								<span class="filter-title">Valor Final</span>
								<input type="text" id="filter-valor-final" name="filter-valor-final" placeholder="0.00" />
							</div>
                        </div>
                        <div class="input-box-col-2">
                            <div class="input-box">
                                <span class="filter-title">Data Inicial</span>
                                <input type="text" id="filter-data-inicial" name="filter-data-inicial" readonly />
                            </div>
                            <div class="input-box">
                                <span class="filter-title">Data Final</span>
                                <input type="text" id="filter-data-final" name="filter-data-final" readonly />
                            </div>
                        </div>
                        <div class="input-box-col-2">
                            <div class="input-box">
								<span class="filter-title">Qtd. por pág</span>
								<select id="filter-limit" name="filter-limit">
									<option value="10">10</option>
									<option value="20">20</option>
									<option value="30">30</option>
									<option value="40">40</option>
									<option value="50">50</option>
								</select>
							</div>
                        </div>
					
					</div>

					<div class="modal-button-box">
						<div class="btn-box-bottom">
							<button id="btn-limpar" type="button">Limpar</button>
						</div>
						<div class="btn-box-bottom">
							<button id="btn-pesq" type="submit">Pesquisar</button>
						</div>
					</div>
                           
                </form>
			</div>
		</div>
		
		<div class="container">
			<?php
				require_once("../template/functions.php");
				navigation();
				mensagem();
			?>
			
			<div class="main">
				
				<?php topBar(); ?>
				
				<div class="details">
					<div class="details-box">
						<div class="details-header">
							<h2>Produtos</h2>
							<div class="details-btn-box-right">
								<a id="btn-filtros" class="btn btn-filtros">Filtros</a>
								<a href="cadastrar.php" id="btn-novo" class="btn btn-novo">Novo</a>
							</div>
						</div>
						<table class="table-conteudo">
							<thead id="thead">
								<th>ID</th>
								<th>NOME</th>
								<th>VALOR</th>
								<th>STATUS</th>
								<th>AÇÕES</th>
							</thead>
							<tbody id="tbody">
							</tbody>
						</table>
						<div class="paginator">
						</div>
					</div>
				</div>
				
			</div>
		</div>
		
		<script type="text/javascript" src="../js/auxiliares.js"></script>
		<script type="text/javascript" src="js/scripts.js?id=8"></script>
	</body>
</html>
<?php 
	}else{
        $erroController = new ErroController;
        $erroController->getPage($result);
	}
?>

