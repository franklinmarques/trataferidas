const baseUrl = document.querySelector('#base-url').value;
const formCadastroProduto = document.querySelector('#form-cadastro-produto');

$('#valor').maskMoney({
    prefix:'R$ ',
    allowNegative: true,
    thousands:'.', decimal:',',
    affixesStay: true
});

formCadastroProduto.addEventListener('submit', (e) => {
    e.preventDefault();
    cadastrar();
});

function cadastrar(){

    const nome = document.querySelector('#nome').value;
    let valor = document.querySelector('#valor').value;
    const status = document.querySelector('#status').value;

    if(valor == "R$ 0,00" || valor == ""){
        alert("Valor não pode ser zerado ou vazio");
        return false;
    }

    valor = limpaValor(valor);

    console.log("Valor: "+valor);

    const form = new FormData();
    form.append('nome', nome);
    form.append('valor', valor);
    form.append('status', status);

    openModalSpinner();

    fetch(baseUrl+"/processos/produtos.php?op=cadastrar", {
        method: 'POST',
        body: form
    }).then((response) => {
        return response.json();
    }).then((response) => {
        closeModalSpinner();
        console.log("Cadastro de produto");
        console.log(response);
        if(response.success){
            window.location.href = baseUrl+"/pages/produtos/index.php";
        }else{
            alert(response.msg);
        }
    }).catch((error) => {
        console.log(error);
        closeModalSpinner();
        alert("Erro ao cadastrar produto");
    });

}