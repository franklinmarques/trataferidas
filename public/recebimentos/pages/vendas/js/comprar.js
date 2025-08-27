const baseUrl = document.querySelector('#base-url').value;
const modalFundo = document.querySelector('#modal-fundo');
const formCompraProduto = document.querySelector('#form-compra-produto');
const online = document.querySelector('#online').value;

const produtoId = document.querySelector('#produto-id').value;
const comprador = document.querySelector('#comprador');
const email = document.querySelector('#email');
const phone = document.querySelector('#phone');
const cpf = document.querySelector('#cpf');
const formaPagamento = document.querySelector('#forma-pagamento');

let mercadopago = null;

const btnPixCopiar = document.querySelector('#btn-pix-copiar');
let arquivo = null;
let monitora = null;
let tempo = 0;
let expiracao = parseInt(document.querySelector('#pix-expiracao').value);
let pixPago = false;
let externalReference = null;
let paymentId = null;

$('#cpf').mask('999.999.999-99');
$('#phone').mask("(99) 99999-9999");

btnPixCopiar.addEventListener('click', (e) => {
    e.preventDefault();
    document.querySelector('#pix-copia-cola').select();
    document.execCommand('copy');
    alert("Copiado para área de transferência");
});

formCompraProduto.addEventListener('submit', (e) => {
    e.preventDefault();
    comprar();
});

function openPixModal(){
    const modalPixContent = document.querySelector('#modal-pix-content');
    modalFundo.style.display = 'block';
    modalPixContent.classList.add('active');
}

function closePixModal(){
    const modalPixContent = document.querySelector('#modal-pix-content');
    modalFundo.style.display = 'none';
    modalPixContent.classList.remove('active');
}

function comprar(){

    if(produtoId.trim() == ''){
        alert("Produto não identificado");
        return false;
    }
    if(comprador.value.trim() == ''){
        alert("Comprador não pode ser vazio");
        return false;
    }
    if(email.value.trim() == ''){
        alert("Email não pode ser vazio");
        return false;
    }
    if(phone.value.trim() == ''){
        alert("Celular não pode ser vazio");
        return false;
    }

    const form = new FormData();
    form.append('produto-id', produtoId);
    form.append('comprador', comprador.value);
    form.append('email', email.value);
    form.append('phone', phone.value);
    form.append('cpf', cpf.value);
    form.append('forma-pagamento', formaPagamento.value);

    openModalSpinner();

    fetch(baseUrl+"/processos/vendas.php?op=comprar", {
        method: 'POST',
        body: form
    }).then((response) => {
        return response.json();
    }).then((response) => {
        console.log(response);
        closeModalSpinner();
        if(response.success){
            switch(formaPagamento.value){
                case "checkout-pro":
                    mercadopago = new MercadoPago(response.dados.public_key, {
                        locale: 'pt-BR'
                    });
                    createCheckoutButton(response.dados.preference_id);
                    openModalCheckoutPro();
                break;
                case "pix":
                    paymentId = response.dados.payment_id;
                    openQrCodePix(response.dados);
                break;
            }
        }else{
            alert(response.msg);
        }

    }).catch((error) => {
        console.log(error);
        closeModalSpinner();
        alert("Erro ao comprar produto");
    });

}

function openModalCheckoutPro(){
    const modalCheckoutPro = document.querySelector('#modal-checkout-pro');
    modalFundo.style.display = 'block';
    modalCheckoutPro.classList.add('active');
    $(".shopping-cart").fadeOut(500);
    setTimeout(() => {
      $(".container_payment").show(500).fadeIn();
    }, 500);
}

function closeModalCheckoutPro(){
    $(".container_payment").fadeOut(500);
    setTimeout(() => {
      $(".shopping-cart").show(500).fadeIn();
    }, 500);
    $('#checkout-btn').attr("disabled", false);
    const modalCheckoutPro = document.querySelector('#modal-checkout-pro');
    modalFundo.style.display = 'none';
    modalCheckoutPro.classList.remove('active');
}

function createCheckoutButton(preferenceId) {
    // Initialize the checkout
    const bricksBuilder = mercadopago.bricks();
  
    const renderComponent = async (bricksBuilder) => {
      if (window.checkoutButton) window.checkoutButton.unmount();
      await bricksBuilder.create(
        'wallet',
        'button-checkout', // class/id where the payment button will be displayed
        {
          initialization: {
            preferenceId: preferenceId
          },
          callbacks: {
            onError: (error) => console.error(error),
            onReady: () => {}
          }
        }
      );
    };
    window.checkoutButton =  renderComponent(bricksBuilder);
  }
  
// Go back
document.getElementById("go-back").addEventListener("click", function () {
$(".container_payment").fadeOut(500);
setTimeout(() => {
    $(".shopping-cart").show(500).fadeIn();
}, 500);
$('#checkout-btn').attr("disabled", false);
});

function openQrCodePix(pix){
	
	let html = "<div id='img-qrcode'><img src='data:image/png;base64, "+pix.qr_code_img+"' /></div>";
	html += "<div class='pix-qrcode'><strong>Código copia e cola: </strong></div>";
            
    const modalPixBody = document.querySelector('#modal-pix-body');
    const modalPixBottom = document.querySelector('#modal-pix-bottom');
    const pixCopiaCola = document.querySelector('#pix-copia-cola');
    modalPixBody.innerHTML = html;
    pixCopiaCola.value = pix.qr_code
    modalPixBottom.style.display = 'block';
    
    arquivo = pix.arquivo_transacao;
    externalReference = pix.external_reference;

    openPixModal();
    if(online == "S"){
        monitoraPix();
    }else{        
        monitoraPix2();
    }
}

function monitoraPix(){
	
	monitora = setInterval(() => {
		
		fetch(baseUrl+"/resources/transacoes/"+arquivo)
		.then((response) => {
			return response.json();
		}).then((response) => {
			console.clear();
			console.log(response);
			if(response.success){
				clearInterval(monitora);
				pago();
			}else{
				tempo += 5;
			}
			
			if(tempo >= expiracao){
				clearInterval(monitora);
				console.log("Pix expirou!");
			}
			
		}).catch((error) => {
			tempo += 5;
			console.log(error);
		});
		
	} , 5000);
}

function monitoraPix2(){
	
	monitora = setInterval(() => {
		
		fetch(baseUrl+"/processos/mercado-pago.php?op=find-payment&payment_id="+paymentId)
		.then((response) => {
			return response.json();
		}).then((response) => {
			console.clear();
			console.log(response);
			if(response.success){
                const statusPagamentoId = response.dados.status_pagamento_id;
                if(statusPagamentoId == 2){
                    clearInterval(monitora);
				    pago();
                }else{
                    tempo += 5;
                }
			}else{
				tempo += 5;
			}
			
			if(tempo >= expiracao){
				clearInterval(monitora);
				console.log("Pix expirou!");
				//pago();
			}
			
		}).catch((e) => {
			tempo += 5;
			console.log(e.name+": "+e.message);
		});
		
	} , 5000);
}

function pago(){
	
	closePixModal();
	
	let html = "<div class='pix-pago'><img src='../assets/check_circle_green.svg' /></div>";
	html += "<h4 class='pix-pago-text'>Pago</h4>";

    const modalPixBody = document.querySelector('#modal-pix-body');
    const modalPixBottom = document.querySelector('#modal-pix-bottom');
   
    modalPixBody.innerHTML = html;
    modalPixBottom.style.display = 'none';
    
    openPixModal();
    
    pixPago = true;
    
    setTimeout(() => {
		window.location.href = baseUrl+"/pages/vendas/pagamento.php?payment_id="+paymentId+"&external_reference="+externalReference;
	}, 3000);
}
