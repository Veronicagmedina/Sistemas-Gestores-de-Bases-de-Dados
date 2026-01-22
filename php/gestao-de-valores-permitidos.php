<?php //Nataniel
require_once("custom/php/common.php");

//Verificar login e capability
if(!is_user_logged_in() || !current_user_can("manage_allowed_values")){
    echo "<p>Não tem autorização para aceder a esta página.</p>";
    exit;
}

//Ler o estado de execução (GET ou POST)
$estado = isset($_REQUEST["estado"]) ? $_REQUEST["estado"] : "";

if($estado === ""){

    //todos os subitens cujo tipo de valor é enum
    $query_subitens_enum = "
        SELECT subitem.id AS subitem_id,
        subitem.name AS subitem_name,
        item.name AS item_name
        FROM subitem
        JOIN item ON subitem.item_id = item.id
        WHERE subitem.value_type = 'enum'
        ORDER BY item.name ASC, subitem.name ASC";

    $result_subitens_enum = mysqli_query($link, $query_subitens_enum);

    if(!$result_subitens_enum){
        die("Erro na consulta: " . mysqli_error($link));
    }

    //Se não há subitens com o tipo enum
    if(mysqli_num_rows($result_subitens_enum) == 0){
        echo "<p>Não há subitems especificados cujo tipo de valor seja enum. Especificar primeiro novo(s) item(s) e depois voltar a esta opção.</p>";
    } else {
        echo "<table>
                <thead>
                    <tr>
                        <th style='text-align: left'>item</th>
                        <th style='text-align: left'>id</th>
                        <th style='text-align: left'>subitem</th>
                        <th style='text-align: left'>id</th>
                        <th style='text-align: left'>valores permitidos</th>
                        <th style='text-align: left'>estado</th>
                        <th style='text-align: left'>ação</th>
                    </tr>
                </thead>
                <tbody>";

        while($sub = mysqli_fetch_assoc($result_subitens_enum)){

            $subitem_id = $sub["subitem_id"];
            $subitem_nome = $sub["subitem_name"];
            $item_nome = $sub["item_name"];

            //Query para valores permitidos deste subitem
            $query_valores = "
            SELECT id, value, state
            FROM subitem_allowed_value
            WHERE subitem_id = $subitem_id
            ORDER BY value ASC";

            $result_valores = mysqli_query($link, $query_valores);

            if(!$result_valores){
                die("Erro na consulta: " . mysqli_error($link));
            }

            $num_valores = mysqli_num_rows($result_valores);

            //link do subitem para o estado = introdução&subitem = x
            $link_subitem = "gestao-de-valores-permitidos?estado=introducao&subitem=".$subitem_id;
            $subitem_link_html="<a href='". $link_subitem . "'>[" . htmlspecialchars($subitem_nome) . "]</a>";

            if($num_valores == 0){
                //não há valores permitidos definidos para este subitem
                echo "<tr>";
                echo "<td>" .htmlspecialchars($item_nome) . "</td>";
                echo "<td>" . $subitem_id . "</td>";
                echo "<td>" . $subitem_link_html . "</td>";
                echo "<td colspan='4'>Não há valores permitidos definidos</td>";
                echo "</tr>";
            } else{

                //há um ou mais valores permitidos para este subitem
                while($valor = mysqli_fetch_assoc($result_valores)){
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($item_nome) . "</td>";
                    echo "<td>" . $subitem_id . "</td>";
                    echo "<td>" . $subitem_link_html . "</td>";
                    echo "<td>" . $valor["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($valor["value"]) . "</td>";
                    echo "<td>" . htmlspecialchars($valor["state"]) . "</td>";
                    echo "<td> 
                        <a href='edicao-de-dados?estado=editar&tipo=subitem_allowed_value&id={$valor["id"]}'>[editar]</a>
                        <a href='edicao-de-dados?estado=desativar&tipo=subitem_allowed_value&id={$valor["id"]}'>[desativar]</a>
                        <a href='edicao-de-dados?estado=apagar&tipo=subitem_allowed_value&id={$valor["id"]}'>[apagar]</a>
                          </td>";
                    echo "</tr>";
                }
            }
        }

        echo "</tbody></table>";
    }
}
elseif($estado === "introducao"){

    //guardar numaa variavel de sessao chamada subitem_id
    if(isset($_REQUEST["subitem"])){
        $_SESSION["subitem_id"] = intval($_REQUEST["subitem"]);
    }

    if(!isset($_SESSION["subitem_id"])){
        echo "<p>Subitem não especificado!</p>";
        voltar_atras();
        exit;
    }

    $subitem_id = $_SESSION["subitem_id"];

    echo "<h3><strong>Gestão de valores permitidos - introdução</strong></h3>";
    echo "<p style='color: red; font-weight: bold; '>* Obrigatório</p>";

    echo "<form action='' method='POST'>";
    echo "<label>Valor: <span stryle='color:red; '>*</span></label>";
    echo "<input type='text' name='valor'><br></br>";

    echo "<input type='hidden' name='estado' value='inserir'>";
    echo "<input type='submit' value='Inserir valor permitido'>";
    echo "</form>";
}
elseif($estado === "inserir"){
    echo "<h3><strong>Gestão de valores permitidos - inserção</strong></h3>";

    $valor = isset($_POST["valor"]) ? trim($_POST["valor"]) : "";
    $subitem_id = isset($_SESSION["subitem_id"]) ? intval($_SESSION["subitem_id"]) : 0;

    $mensagem_erro = [];

    if($valor === ""){
        $mensagem_erro[] = "O campo 'Valor' é obrigatório.";
    }
    if($subitem_id <= 0){
        $mensagem_erro[] = "Subitem inválido.";
    }

    if(!empty($mensagem_erro)){
        echo "<p>Ocorreram os seguintes erros:</p>";
        echo "<ul>";
        foreach($mensagem_erro as $erro){
            echo "<li>" . $erro . "</li>";
        }
        echo "</ul>";
        voltar_atras();
        exit;
    }

    //Construir a string SQL para INSERT na subitem_allowed_values
    $query_inserir = sprintf(
        "INSERT INTO subitem_allowed_value (subitem_id, value, state)
                VALUES (%d, '%s', 'active')",
        $subitem_id,
        mysqli_real_escape_string($link , $valor)
    );

    if(mysqli_query($link, $query_inserir)){

        echo "<p>Inseriu o valor permitido: <b>" .  htmlspecialchars($valor) . "</b></p>";
        echo "<p>Inseriu os dados de novo valor permitido com sucesso.</p>";
        echo "<p>Clique em Continuar para avançar.</p>";

        echo "<form action='gestao-de-valores-permitidos' method='GET'>";
        echo "<input type='submit' value='Continuar'>";
        echo "</form>";
    } else{
        echo "<p>Erro ao inserir dados: " . mysqli_error($link) . "</p>";
    }

}
else{
    echo "<p>Estado inválido.</p>";
}
?>