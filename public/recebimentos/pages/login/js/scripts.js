const baseUrl = document.querySelector('#base-url').value;
const formLogin = document.querySelector('#form-login');

formLogin.addEventListener('submit', (e) => {
    e.preventDefault();
    logar();
});

function logar(){
    openModalSpinner();
    const username = document.querySelector('#username').value;
    const senha = document.querySelector('#senha').value;
    
    const form = new FormData();
    form.append('username', username);
    form.append('senha', senha);

    fetch(baseUrl+'/processos/usuarios.php?op=logar', {
        method: 'POST',
        body: form,
    }).then((response) => {
        return response.json();
    }).then((response) => {
        console.log(response);
        if(response.success){
			window.location.href = baseUrl+"/pages/vendas/index.php";
        }else{
            closeModalSpinner();
            alert(response.msg);
        }

    }).catch((error) => {
        closeModalSpinner();
        alert("Erro ao fazer login!");
        console.log(error);
    })
}
