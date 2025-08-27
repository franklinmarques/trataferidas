const baseUrl = document.querySelector('#base-url').value;
let modalAtual = '';
let opcaoForm = '';
let produtoSelecionado = null;
let opcaoMenuSelecionada = null;

const modalFundo = document.querySelector('#modal-fundo');
const formPesquisar = document.querySelector('#form-filtros');
const btnLimpar = document.querySelector('#btn-limpar');
const btnModalFiltrosClose = document.querySelector('#modal-filtros-close');
const btnModalOpcoesClose = document.querySelector('#modal-opcoes-close');
const btnModalDetalhesClose = document.querySelector('#modal-detalhes-close');
const btnFiltros = document.querySelector('#btn-filtros');

let id = '';
let nome = '';
let valorInicial = '';
let valorFinal = '';
let dataInicial = '';
let dataFinal = '';
let status = '';

let limit = 10;
const admin = document.querySelector('#admin').value;
const idFiltro = document.querySelector('#filter-id');
const nomeFiltro = document.querySelector('#filter-nome');
const valorInicialFiltro = document.querySelector('#filter-valor-inicial');
const valorFinalFiltro = document.querySelector('#filter-valor-final');
const dataInicialFiltro = document.querySelector('#filter-data-inicial');
const dataFinalFiltro = document.querySelector('#filter-data-final');
const statusFiltro = document.querySelector('#filter-status');
const limitFiltro = document.querySelector('#filter-limit');

let inicio = true;
let page = 1;
let produtos = new Array();

$('#filter-valor-inicial').maskMoney({
    prefix:'R$ ',
    allowNegative: true,
    thousands:'.', decimal:',',
    affixesStay: true
});

$('#filter-valor-final').maskMoney({
    prefix:'R$ ',
    allowNegative: true,
    thousands:'.', decimal:',',
    affixesStay: true
});

$('#filter-data-inicial').datepicker({dateFormat: 'dd/mm/yy'});
$('#filter-data-final').datepicker({dateFormat: 'dd/mm/yy'});

formPesquisar.addEventListener('submit', (e) => {
    e.preventDefault();
    page = 1;
    limit = limitFiltro.value;
    closeModalFiltros();
    id = idFiltro.value;
    nome = nomeFiltro.value;
    valorInicial = limpaValor(valorInicialFiltro.value);
    valorFinal = limpaValor(valorFinalFiltro.value);
    dataInicial = convertData(dataInicialFiltro.value);
    dataFinal = convertData(dataFinalFiltro.value);
    status = statusFiltro.value;
    carregaTabela();
});

btnFiltros.addEventListener('click', (e) => {
    e.preventDefault();
    openModalFiltros();
});

btnModalFiltrosClose.addEventListener('click', (e) => {
    e.preventDefault();
    closeModalFiltros();
});

btnLimpar.addEventListener('click', () => {
    idFiltro.value = '';
    nomeFiltro.value = '';
    valorInicialFiltro.value = '';
    valorFinalFiltro.value = '';
    statusFiltro.value = '';
    dataInicialFiltro.value = '';
    dataFinalFiltro.value = '';
    limitFiltro.value = '10';
});

btnModalOpcoesClose.addEventListener('click', (e) => {
    e.preventDefault();
    closeModalOpcoes();
});

btnModalDetalhesClose.addEventListener('click', (e) => {
	e.preventDefault();
	closeModalDetalhes();
});

modalFundo.addEventListener('click', () => {
    switch(modalAtual){
        case 'opcoes':
            closeModalOpcoes();
        break;
        case 'detalhes':
            closeModalDetalhes();
        break;
        case 'filtros':
            closeModalFiltros();
        break;
    }

});

mensagem();
carregaTabela();

function openModalOpcoes(){
    modalAtual = 'opcoes';
    let testar = false;
    for(let i = 0; i < produtos.length; i++){
        if(parseInt(produtoSelecionado) == parseInt(produtos[i].id)){
            if(parseInt(produtos[i].status_cadastro_id) == 1){
                testar = true;
            }
            break;
        }
    }

    const modalOpcoesBtnTestar = document.querySelector('#modal-opcoes-btn-testar');
    if(testar){
        modalOpcoesBtnTestar.style.display = 'block';
    }else{
        modalOpcoesBtnTestar.style.display = 'none';
    }
    const modalOpcoes = document.querySelector('#modal-opcoes');
    modalFundo.style.display = 'block';
    modalOpcoes.classList.add('active');
}

function closeModalOpcoes(){
    const modalOpcoes = document.querySelector('#modal-opcoes');
    modalFundo.style.display = 'none';
    modalOpcoes.classList.remove('active');
    opcaoMenuSelecionada.classList.remove('active');
    modalAtual = '';
}

function openModalDetalhes(){
    modalAtual = 'detalhes';
    const modalDetalhes = document.querySelector('#modal-detalhes');
    modalFundo.style.display = 'block';
    modalDetalhes.classList.add('active');
}

function closeModalDetalhes(){
    modalAtual = '';
    opcaoForm = '';
    const modalDetalhes = document.querySelector('#modal-detalhes');
    const modalDetalhesBody = document.querySelector('#modal-detalhes-body');
    modalFundo.style.display = 'none';
    modalDetalhes.classList.remove('active');
    modalDetalhesBody.innerHTML = '';
}

function openModalFiltros(){
    modalAtual = 'filtros';
    const modalFiltros = document.querySelector('#modal-filtros-produtos');
    modalFundo.style.display = 'block';
    modalFiltros.classList.add('active');
}

function closeModalFiltros(){
    modalAtual = '';
    opcaoForm = '';
    const modalFiltros = document.querySelector('#modal-filtros-produtos');
    modalFundo.style.display = 'none';
    modalFiltros.classList.remove('active');
}

function testarProduto(cod){
    openModalSpinner();
    const linkTeste = document.querySelector('#link-testar');
    linkTeste.href = baseUrl+"/pages/vendas/comprar.php?cod="+cod;
    setTimeout(() => {
        closeModalSpinner();
        linkTeste.click();
    }, 1000);
}

function carregaTabela(){

    openModalSpinner();

    fetch(baseUrl+"/processos/produtos.php?op=carregar&id="+id+"&nome="+nome+"&valor-inicial="+valorInicial+"&valor-final="+valorFinal+"&data-inicial="+dataInicial+"&data-final="+dataFinal+"&status="+status+"&limit="+limit+"&page="+page)
    .then((response) => {
        return response.json();
    }).then((response) => {
        closeModalSpinner();
        console.log(response);
        let html = '';
        if(response.success){
            const registros = response.dados.registros;
            if(registros.length > 0){
                produtos = registros;
                registros.forEach((item, i) => {
                    html += "<tr>";
                    html += "<td data-label='Id'>"+item.id+"</td>";
					html += "<td data-label='Nome'>"+item.nome+"</td>";
                    html += "<td data-label='Valor'>R$ "+item.valor_formatado+"</td>";
                    html += "<td data-label='Status'>"+item.status_cadastro+"</td>";
                    html += "<td data-label='Ações' class='td-acoes'>";
                    html += "<input type='hidden' class='data-id' value='"+item.id+"' />";
                    html += "<div class='select-menu'>";
                    html += "<div class='select-btn' data-n='"+(i + 1)+"'>";
                    html += "<span class='sBtn-text'>Opções</span>";
                    html += "<i><img src='../assets/arrow_drop_down.svg' /></i>";
                    html += "</div>";
                    html += "<ul class='options'>";
    
                    html += "<li class='option btn-info'>";
                    html += "<i><img src='../assets/info.svg' /></i>";
                    html += "<span class='option-text'>Detalhes</span>";
                    html += "</li>";
    
                    html += "<li class='option btn-edit'>";
                    html += "<i><img src='../assets/edit.svg' /></i>";
                    html += "<span class='option-text'>Atualizar</span>";
                    html += "</li>";

                    if(parseInt(item.status_cadastro_id) == 1){
                        html += "<li class='option btn-teste' data-id='"+item.id+"'>";
                        html += "<i><img src='../assets/tablet_android.svg' /></i>";
                        html += "<span class='option-text'>Testar</span>";
                        html += "</li>";
                    }
                    
                    html += "<li class='option btn-remove'>";
                    html += "<i><img src='../assets/delete.svg' /></i>";
                    html += "<span class='option-text'>Excluir</span>";
                    html += "</li>";
                    
                    html += "</ul>";
                    html += "</div>";
    
                    html += "</td>";
                    html += "</tr>";
                    
                });
                paginar(page, limit, response.dados.paginate.total);
            }else{
                html = "<tr><td colspan='5' class='nao-encontrado' data-label='Result'><p>Não encontrado</p></td></tr>";
                paginar(1, limit, 0);
            }
           
        }else{
            html = "<tr><td colspan='5' class='nao-encontrado' data-label='Result'><p>"+response.msg+"</p></td></tr>";
            
            paginar(1, limit, 0);
            if(!inicio){
                alert(response.msg);
            }
            inicio = false;			
        }

        document.querySelector('#tbody').innerHTML = html;
        carregaAcoes();

    }).catch((error) => {
        closeModalSpinner();
        alert("Erro ao pesquisar produtos!");
        console.log(error);
    });
}

function paginar(atual, limit, total){
    const paginate = document.querySelector('.paginator');
    const links = paginacao(atual, limit, total, paginate);
    let a = document.querySelectorAll(".pagina");
    let i = 0;
    links.forEach(function(link){
        a[i].addEventListener('click', function(event){
            event.preventDefault();
            page = link;
            carregaTabela();
        });
        i++;
    }); 
}

function carregaAcoes(){

    const optionsMenu = document.querySelectorAll('.select-menu');

    const dataId = document.querySelectorAll('.data-id');
    const btnInfo = document.querySelectorAll('.btn-info');
    const btnEdita = document.querySelectorAll('.btn-edit');
    const btnTeste = document.querySelectorAll('.btn-teste');
    const btnRemove = document.querySelectorAll('.btn-remove');
    for(let i = 0; i < btnInfo.length; i++){

        const selectBtn = optionsMenu[i].querySelector('.select-btn'),
        options = optionsMenu[i].querySelectorAll('.option'),
        sBtn_text = optionsMenu[i].querySelector('.sBtn-text');
    
        selectBtn.addEventListener('click', () => {
            const dataN = parseInt(selectBtn.getAttribute('data-n'));
            optionsMenu.forEach((op) => {
                const selBtn = op.querySelector('.select-btn');
                const optionDataN = parseInt(selBtn.getAttribute('data-n'));
                if(dataN == optionDataN){
                    optionsMenu[i].classList.toggle('active');
                    produtoSelecionado = dataId[i].value;
                    opcaoMenuSelecionada = optionsMenu[i];
                    if(window.screen.width <= 500){
                        openModalOpcoes();
                    }
                }else{
                    op.classList.remove('active');
                }
            });
           
        });

        options.forEach((option) => {
            option.addEventListener('click', () => {
                optionsMenu[i].classList.remove('active');
                closeModalOpcoes();
            });
        });

        btnInfo[i].addEventListener('click', () => {
			detalharProduto(dataId[i].value);
        });
        btnEdita[i].addEventListener('click', () => {
            window.location.href = "editar.php?cod="+dataId[i].value;
        });
        btnRemove[i].addEventListener('click', () => {
            removeProduto(dataId[i].value);
        });
    }

    if(btnTeste.length > 0){
        btnTeste.forEach((btn) => {
            btn.addEventListener('click', () => {
                const cod = btn.getAttribute('data-id');
                testarProduto(cod);
            });
        });
    }

    const modalOpcoesBtnDetalhes = document.querySelector('#modal-opcoes-btn-detalhes');
    const modalOpcoesBtnAtualizar = document.querySelector('#modal-opcoes-btn-atualizar');
    const modalOpcoesBtnTestar = document.querySelector('#modal-opcoes-btn-testar');
    const modalOpcoesBtnExcluir = document.querySelector('#modal-opcoes-btn-excluir');

    modalOpcoesBtnDetalhes.addEventListener('click', () => {
        closeModalOpcoes();
		detalharProduto(produtoSelecionado);
    });
    modalOpcoesBtnAtualizar.addEventListener('click', () => {
        closeModalOpcoes();
        window.location.href = "editar.php?cod="+produtoSelecionado;
    });
    modalOpcoesBtnTestar.addEventListener('click', () => {
        closeModalOpcoes();
        testarProduto(produtoSelecionado);
    });
    modalOpcoesBtnExcluir.addEventListener('click', () => {
        closeModalOpcoes();
        removeProduto(produtoSelecionado);
    });
}

function detalharProduto(id){

    if(produtos.length > 0){
        let achou = false;
        for(let i = 0; i < produtos.length; i++){
            if(parseInt(id) == parseInt(produtos[i].id)){
                let html = "<p><strong>Id: </strong>"+produtos[i].id+"</p>";
                html += "<p><strong>Nome: </strong>"+produtos[i].nome+"</p>";
                html += "<p><strong>Valor: </strong>R$ "+produtos[i].valor_formatado+"</p>";
                html += "<p><strong>Status: </strong>"+produtos[i].status_cadastro+"</p>";
                html += "<p><strong>Criado em: </strong>"+produtos[i].data_criacao_br+"</p>";
                if(produtos[i].data_atualizacao != null){
                    html += "<p><strong>Atualizado em: </strong>"+produtos[i].data_atualizacao_br+"</p>";
                }
                if(admin == "S"){
                    html += "<p><strong>Criado por: </strong>"+produtos[i].usuario_criacao+"</p>";
                }
                const modalBody = document.querySelector('#modal-detalhes-body');
                modalBody.innerHTML = html;
                openModalDetalhes();
                achou = true;
                break;
            }
        }

        if(!achou){
            alert("Produto não encontrado");
        }

    }else{
        alert("Nenhum produto encontrado");
    }

   
}

function removeProduto(id){
    if(confirm("Tem certeza de que deseja remover o produto de id "+id+"\?")){
        openModalSpinner();
        fetch(baseUrl+"/processos/produtos.php?op=remover&cod="+id)
        .then((response) => {
            return response.json();
        }).then((response) => {
            console.log(response);
            if(response.success){
                carregaTabela();
            }else{
                closeModalSpinner();
            }
            alert(response.msg);
        }).catch((error) => {
            closeModalSpinner();
            alert("Erro ao remover produto!");
            console.log(error);
        });
    }
}



