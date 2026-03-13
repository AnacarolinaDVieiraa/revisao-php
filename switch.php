<?php

$perfil = "admin";
switch  ($perfil){
    case "admin":
        echo "Acesso Total";
        break;
        case "editor":
        echo "Pode editar conteudo";
        break;
        default:
        echo "Acesso Visitante";
}