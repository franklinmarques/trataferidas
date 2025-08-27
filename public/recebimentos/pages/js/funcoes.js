function toggleMenu(){
    let toggle = document.querySelector('.toggle');
    let navigation = document.querySelector('.navigation');
    let main = document.querySelector('.main');
    const imgMenu = document.querySelector('.img-menu');
    const imgMenuClose = document.querySelector('.img-menu-close');
    toggle.classList.toggle('active');
    navigation.classList.toggle('active');
    main.classList.toggle('active');
    imgMenu.classList.toggle('active');
    imgMenuClose.classList.toggle('active');
}

function deslogar(){
	
	const baseUrl = document.querySelector('#base-url').value;
	
    fetch(baseUrl+"/processos/usuarios.php?op=deslogar")
    .then((response) => {
        return response.json();
    }).then((response) => {
        console.log(response);
        if(response.success){
            window.location.href = baseUrl+"/pages/login/index.php";
        }else{
            alert(response.msg);
        }
    }).catch((error) => {
		console.log(error);
		alert("Erro ao deslogar");
	});
}

function openModalSpinner(){
	const modalFundo = document.querySelector('#modal-fundo');
    const spinner = document.querySelector('.spinner');
    modalFundo.style.display = 'block';
    spinner.classList.add('active-spinner');
}

function closeModalSpinner(){
	const modalFundo = document.querySelector('#modal-fundo');
    const spinner = document.querySelector('.spinner');
    modalFundo.style.display = 'none';
    spinner.classList.remove('active-spinner');
}

function closeModalSpinnerAnimation(){
    const spinner = document.querySelector('.spinner');
    spinner.classList.remove('active-spinner');
}

function convertData(data){
    let retorno = '';
    try{
        if(data != '' && data != null){
            retorno = 'datainvalida';
            const partes = data.split('/');
            if(partes.length == 3){
                retorno = partes[2]+"-"+partes[1]+"-"+partes[0];
            }
            
        }
    }catch(error){
        console.log(error);
        retorno = 'datainvalida';
    }
   
    console.log('data: '+data+' '+retorno);
    return retorno;
}

function mensagem(){
    const tipo = document.querySelector('#tipo-msg').value;
    const texto = document.querySelector('#texto-msg').value;
    if(texto != ''){
        alert(texto);
    }
}

function limpaValor(valor){
    let result = valor.trim();
    if(result != ''){
        let result = valor.replace('.', '');
        result = result.replace(',', '.');
        result = result.replace('R$ ', '');
        return parseFloat(result);
    }

    return result;
}

function validaCep(cep){
    const pattern = /^[0-9]{5}-[0-9]{3}$/;
    if(!pattern.test(cep)){
        return false;
    }

    return true;
}

function consultaCep(cep){
    const baseUrl = document.querySelector('#base-url').value;
    return fetch(baseUrl+"/processos/utilitarios.php?op=consulta-cep&cep="+cep)
    .then((response) => {
        return response.json();
    });
}

function limpaCnpj(cnpj){
    cnpj = cnpj.replaceAll('.', '');
    cnpj = cnpj.replace('/', '');
    cnpj = cnpj.replace('-', '');
    return cnpj;
}

function consultaCnpj(cnpj){
    const baseUrl = document.querySelector('#base-url').value;
    return fetch(baseUrl+"/processos/utilitarios.php?op=consulta-cnpj&cnpj="+cnpj)
    .then((response) => {
        return response.json();
    });
}
