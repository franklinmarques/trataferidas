const baseUrl = document.querySelector('#base-url').value;
let modalAtual = '';
let opcaoForm = '';
let vendaSelecionada = null;
let opcaoMenuSelecionada = null;

const modalFundo = document.querySelector('#modal-fundo');
const btnModalDetalhesClose = document.querySelector('#modal-detalhes-close');
const formPesquisar = document.querySelector('#form-filtros');
const btnLimpar = document.querySelector('#btn-limpar');
const btnModalFiltrosClose = document.querySelector('#modal-filtros-close');
const btnModalOpcoesClose = document.querySelector('#modal-opcoes-close');
const btnFiltros = document.querySelector('#btn-filtros');

let id = '';
let statusPagamento = '';
let produto = '';
let comprador = '';
let email = '';
let valorInicial = '';
let valorFinal = '';
let dataInicial = '';
let dataFinal = '';

let limit = 10;
const idFiltro = document.querySelector('#filter-id');
const statusPagamentoFiltro = document.querySelector('#filter-status-pagamento');
const produtoFiltro = document.querySelector('#filter-produto');
const compradorFiltro = document.querySelector('#filter-comprador')
const emailFiltro = document.querySelector('#filter-email');
const valorInicialFiltro = document.querySelector('#filter-valor-inicial');
const valorFinalFiltro = document.querySelector('#filter-valor-final');
const dataInicialFiltro = document.querySelector('#filter-data-inicial');
const dataFinalFiltro = document.querySelector('#filter-data-final');
const limitFiltro = document.querySelector('#filter-limit');

let inicio = true;
let page = 1;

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
    id = idFiltro.value;
    statusPagamento = statusPagamentoFiltro.value;
    produto = produtoFiltro.value;
    comprador = compradorFiltro.value;
    email = emailFiltro.value;
    valorInicial = limpaValor(valorInicialFiltro.value);
    valorFinal = limpaValor(valorFinalFiltro.value);
    dataInicial = convertData(dataInicialFiltro.value);
    dataFinal = convertData(dataFinalFiltro.value);
    carregaTabela();
    closeModalFiltros();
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
    statusPagamentoFiltro.value = '';
    produtoFiltro.value = '';
    compradorFiltro.value = '';
	emailFiltro.value = '';
    valorInicialFiltro.value = '';
    valorFinalFiltro.value = '';
    dataInicialFiltro.value = '';
    dataFinalFiltro.value = '';
    limitFiltro.value = '10';
});

btnModalOpcoesClose.addEventListener('click', (e) => {
    e.preventDefault();
    closeModalOpcoes();
});

modalFundo.addEventListener('click', () => {
    switch(modalAtual){
        case 'opcoes':
            closeModalOpcoes();
        break;
        case 'filtros':
            closeModalFiltros();
        break;
    }

});

carregaTabela();

function openModalOpcoes(){
    modalAtual = 'opcoes';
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

function openModalFiltros(){
    modalAtual = 'filtros';
    const modalFiltros = document.querySelector('#modal-filtros');
    modalFundo.style.display = 'block';
    modalFiltros.classList.add('active');
}

function closeModalFiltros(){
    modalAtual = '';
    opcaoForm = '';
    const modalFiltros = document.querySelector('#modal-filtros');
    modalFundo.style.display = 'none';
    modalFiltros.classList.remove('active');
}

function carregaTabela(){

    openModalSpinner();

    fetch(baseUrl+"/processos/vendas.php?op=carregar&id="+id+"&status-pagamento="+statusPagamento+"&produto="+produto+"&comprador="+comprador+"&email="+email+"&valor-inicial="+valorInicial+"&valor-final="+valorFinal+"&data-inicial="+dataInicial+"&data-final="+dataFinal+"&limit="+limit+"&page="+page)
    .then((response) => {
        return response.json();
    }).then((response) => {
        closeModalSpinner();
        console.log(response);
        let html = '';
        if(response.success){
            const registros = response.dados.registros;
            if(registros.length > 0){
                
                registros.forEach((item, i) => {
                    html += "<tr>";
                    html += "<td data-label='Id'>"+item.id+"</td>";
					html += "<td data-label='Produto'>"+item.produto_nome+"</td>";
                    html += "<td data-label='Comprador'>"+item.comprador+"</td>";
                    html += "<td data-label='Valor'>R$ "+item.valor_formatado+"</td>";
                    html += "<td data-label='Data'>"+item.data_criacao_br+"</td>";
                    html += "<td data-label='Status'>"+item.status_pagamento+"</td>";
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
                html = "<tr><td colspan='7' class='nao-encontrado' data-label='Result'><p>Não encontrado</p></td></tr>";
                paginar(1, limit, 0);
            }
           
        }else{
            html = "<tr><td colspan='7' class='nao-encontrado' data-label='Result'><p>"+response.msg+"</p></td></tr>";
            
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
        alert("Erro ao pesquisar vendas!");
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

    const btnInfo = document.querySelectorAll('.btn-info');
    const btnRemove = document.querySelectorAll('.btn-remove');
    const dataId = document.querySelectorAll('.data-id');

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
                    vendaSelecionada = dataId[i].value;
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
			window.location.href = baseUrl+"/pages/vendas/detalhar.php?cod="+dataId[i].value;
        });
        btnRemove[i].addEventListener('click', () => {
            removeVenda(dataId[i].value);
        });
    }

    const modalOpcoesBtnDetalhes = document.querySelector('#modal-opcoes-btn-detalhes');
    const modalOpcoesBtnExcluir = document.querySelector('#modal-opcoes-btn-excluir');

    modalOpcoesBtnDetalhes.addEventListener('click', () => {
        closeModalOpcoes();
		window.location.href = baseUrl+"/pages/vendas/detalhar.php?cod="+vendaSelecionada;
    });
    modalOpcoesBtnExcluir.addEventListener('click', () => {
        closeModalOpcoes();
        removeVenda(vendaSelecionada);
    });
}

function removeVenda(id){
    if(confirm("Tem certeza de que deseja remover a venda de id "+id+"\?")){
        openModalSpinner();
        fetch(baseUrl+"/processos/vendas.php?op=remover&cod="+id)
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
            alert("Erro ao remover venda!");
            console.log(error);
        });
    }
}
