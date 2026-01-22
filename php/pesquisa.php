<?php //Nataniel
require_once("custom/php/common.php");

//Verificar login e capability
if(!is_user_logged_in() || !current_user_can("search")){
    echo "<p>Não tem autorização para aceder a esta página.</p>";
    exit;
}

//Ler estado de execução (GET ou POST)
$estado = isset($REQUEST["estado"])?$REQUEST["estado"] : "";

//Array com os atributos da tabela child que vamos permitir usar
$child_attributes = [
    "name" => "Nome",
    "birth_date" => "Data de nascimento",
    "tutor_name" => "Enc. de educação",
    "tutor_phone" => "Telefone do Enc.",
    "tutor_email" => "e-mail"
];

if ($estado == ""){

    echo "<h3><strong>Pesquisa - escolher item</strong></h3>";

    //Tipos de item
    $query_tipos = "SELECT id, name
                    FROM item_type";

    $result_tipos = mysqli_query($link, $query_tipos);

    if(!$result_tipos){
        die("Erro na consulta") . mysqli_error($link);
    }

    //lista principal
    echo "<ul>";

    while($tipo = mysqli_fetch_array($result_tipos)){

        $tipo_id = $tipo["id"];
        $tipo_nome = htmlspecialchars($tipo["name"]);

        //itens deste tipo
        $query_itens ="SELECT id, name
                       FROM item
                       WHERE item.item_type_id =" . $tipo["id"];

        $result_itens = mysqli_query($link, $query_itens);

        if (!$result_itens) {
            die("Erro na consulta: " . mysqli_error($link));
        }

        // se este tipo não tem itens, não mostra nada
        if (mysqli_num_rows($result_itens) == 0) {
            continue;
        }

        echo "<li style='margin-top: 20px; margin-bottom: 15px; font-weight: normal;'><strong>" . htmlspecialchars($tipo_nome) . "</strong>";

        //lista segundária
        echo "<ul>";

        while($item = mysqli_fetch_array($result_itens)){

           $item_id = $item["id"];
           $item_nome = htmlspecialchars($item["name"]);

           //link para o estado "escolha"
            $link_item = "pesquisa?estado=escolha&ite={$item_id}";

            //formato: [nome]
            echo "<li><a href='{$link_item}'>[{$item_nome}]</a></li>";
        }

        echo "</ul>";
        echo "</li>";
    }
    echo "</ul>";
} elseif($estado == "escolha"){
    if(!isset($_GET[ite])){
        echo "<p>Item não especificado.</p>";
        voltar_atras();
        exit;
    }

    $item_id = intval($_GET["ite"]);

    

}
?>