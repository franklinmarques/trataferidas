const baseUrl = document.querySelector('#base-url').value;
const formSalvaCredenciais = document.querySelector('#form-salva-credenciais');

formSalvaCredenciais.addEventListener('submit', (e) => {
    e.preventDefault();
    salvar();
});

function salvar(){

    const publicKey = document.querySelector('#public-key').value;
    const accessToken = document.querySelector('#access-token').value;
    const ambiente = document.querySelector('#ambiente').value;

    if(publicKey.trim() == ""){
        alert("Public Key não pode ser vazio");
        return false;
    }

    if(accessToken.trim() == ""){
        alert("Access Token não pode ser vazio");
        return false;
    }

    if(ambiente.trim() == ""){
        alert("Ambiente não pode ser vazio");
        return false;
    }

    const form = new FormData();
    form.append('public-key', publicKey);
    form.append('access-token', accessToken);
    form.append('ambiente', ambiente);

    openModalSpinner();

    fetch(baseUrl+"/processos/mercado-pago.php?op=salvar-credenciais", {
        method: 'POST',
        body: form
    }).then((response) => {
        return response.json();
    }).then((response) => {
        closeModalSpinner();
        console.log("Salvar credenciais");
        console.log(response);
        alert(response.msg);
    }).catch((error) => {
        console.log(error);
        closeModalSpinner();
        alert("Erro ao salvar credenciais");
    });

}