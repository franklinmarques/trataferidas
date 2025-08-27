function paginacao(atual, limit, totalRegistros, divPaginacao){
    let links = new Array();
    let htmlCode = "<ul class='pagination'>";
    if(limit > 0){
        atual = parseInt(atual); 
        let colunas = 5;

        let paginas = Math.ceil(totalRegistros/limit);
        let fim;
        
        if((atual * limit) >= totalRegistros){
            fim = totalRegistros;
        }else{
            fim = atual * limit;
        } 
            
        const linhas = Math.ceil(paginas/colunas);
            
        let pagina_inicial;
        let pagina_final;
        let final_bloco;
        let linha;
        let i;
        
        for(i = 1; i <= linhas; i++){
            
            final_bloco = i * colunas;
            
            if(final_bloco >= atual){
                
                pagina_inicial = ((i - 1) * colunas) + 1;
                
                if(final_bloco >= paginas){
                    pagina_final = paginas;
                }else{
                    pagina_final = final_bloco;
                }
                
                linha = i;
                break;
                
            }
        }

        let num;
            
        for(i = pagina_inicial; i <= pagina_final; i++){
            
            if(i == pagina_inicial){
                
                if(i > colunas){
                    htmlCode += "<li><a class='pagina' href=''><<<</a></li>";
                    num = i - 1;
                    links.push(num);
                }
            }
            
            if(i == atual){
                htmlCode += "<li><a class='pagina active' href=''>"+i+"</a></li>";
                num = i;
                links.push(num);
            }else{
                htmlCode += "<li><a class='pagina' href=''>"+i+"</a></li>";
                num = i;
                links.push(num);
            }
            
            if(i == pagina_final){
                if(i < paginas){
                    htmlCode += "<li><a class='pagina' href=''>>>></a></li>";
                    num = i + 1;
                    links.push(num);
                }
            }
            
        }
            
        htmlCode += "</li>";
                
    }else{
        htmlCode += "<li><a class='pagina active' href=''>1</a></li>";
        links.push(1);
    }
    divPaginacao.innerHTML = htmlCode;
    return links;
        
}
