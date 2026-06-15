<?php
function verificaValor ($valor){
    if($valor > 0){
        return "Positivo";
    }else{
        return "Negativo";
    }
}

echo verificaValor(10);
?>