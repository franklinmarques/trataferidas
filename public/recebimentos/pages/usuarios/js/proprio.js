const baseUrl = document.querySelector('#base-url').value;
const formCadastro = document.querySelector('#form-cadastro-usuario');

$('#celular-usuario').mask("(99) 99999-9999");

formCadastro.addEventListener('submit', (e) => {
    e.preventDefault();
    salvar();
});

function salvar(){
    openModalSpinner();
    const nome = document.querySelector('#nome-usuario').value;
    const username = document.querySelector('#username').value;
    const email = document.querySelector('#email-usuario').value;
    const celular = document.querySelector('#celular-usuario').value;
    const senha = document.querySelector('#senha-usuario').value;
    const novaSenha = document.querySelector('#senha-usuario2').value;
    const confirmaNovaSenha = document.querySelector('#senha-usuario3').value;

    const form = new FormData();
    form.append('nome', nome);
    form.append('username', username);
    form.append('email', email);
    form.append('celular', celular);
    form.append('senha', senha);
    form.append('nova-senha', novaSenha);
    form.append('confirma-nova-senha', confirmaNovaSenha);

    fetch(baseUrl+"/processos/usuarios.php?op=atualizar-logado", {
        method: 'POST',
        body: form
    }).then((response) => {
        return response.json();
    }).then((response) => {
        closeModalSpinner();
        console.log(response);
        let msg = response.msg;
        if(response.success){
            alert(msg);
            window.location.href = baseUrl+"/pages/usuarios/proprio.php";
        }else{
            if(response.erros){
                msg = response.erros[0];  
            }
            alert(msg);
        }
    }).catch((error) => {
        closeModalSpinner();
        console.log(error);
        alert("Erro ao atualizar usuário!");
    });

}

