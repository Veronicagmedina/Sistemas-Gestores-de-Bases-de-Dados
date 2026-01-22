<?php //veronica
require_once("custom/php/common.php");

echo '<link rel="stylesheet" href="' . get_site_url() . '/custom/css/veronica.css">';

if (is_user_logged_in())
{
    if (current_user_can("manage_items"))
    {
        echo "<div class='admin-ui'>";

        if (!isset($_REQUEST["estado"]))
        {
            echo "<div class='ui-card'>
                    <div class='ui-table-wrap'>
                      <table class='ui-table'>
                        <thead>
                          <tr>
                            <th><strong>Tipo de item</strong></th>
                            <th><strong>ID</strong></th>
                            <th><strong>Nome do item</strong></th>
                            <th><strong>Estado</strong></th>
                            <th><strong>Ação</strong></th>
                          </tr>
                        </thead>
                        <tbody>
                 ";

            $query_tipo_item = "
               SELECT id, name
               FROM item_type
               ORDER BY name ASC";

            $result_tipo_item = mysqli_query($link, $query_tipo_item);

            while ($tipo_item = mysqli_fetch_assoc($result_tipo_item))
            {
                $query_itens = "
                   SELECT id, name, state
                   FROM item
                   WHERE item_type_id = " . $tipo_item['id'] . "
                   ORDER BY id ASC";

                $result_itens = mysqli_query($link, $query_itens);
                $numero_itens = mysqli_num_rows($result_itens);

                if ($numero_itens > 0)
                {
                    echo "<tr><td rowspan='$numero_itens'>" . htmlspecialchars(str_replace('_', ' ', $tipo_item['name'])) . "</td>";
                    $primeiro_item = true;

                    while ($item = mysqli_fetch_assoc($result_itens))
                    {
                        if (!$primeiro_item)
                        {
                            echo "<tr>";
                        }
                        echo "<td>" . ($item['id']) . "</td>";


                        echo "<td>" . htmlspecialchars($item['name']) . "</td>";

                        echo "<td>" . htmlspecialchars($item['state']) . "</td>";

                        if ($item['state'] === 'active')
                        {
                            $estado_link = 'desativar';
                            $texto_link  = '[desativar]';
                        } else
                        {
                            $estado_link = 'ativar';
                            $texto_link  = '[ativar]';
                        }

                        $origem = 'gestao-de-itens';

                        echo "<td class='cell-actions'>
                                <a href='edicao-de-dados?estado=editar&item_id={$item['id']}&pagina_origem={$origem}'>[editar]</a>
                                <a href='edicao-de-dados?estado={$estado_link}&item_id={$item['id']}&pagina_origem={$origem}'>$texto_link</a>
                                <a href='edicao-de-dados?estado=apagar&item_id={$item['id']}&pagina_origem={$origem}'>[apagar]</a>
                              </td>";

                        echo "</tr>";
                        $primeiro_item = false;
                    }
                }
                else
                {
                    echo "<tr>
                            <td>" . htmlspecialchars(str_replace('_', ' ', $tipo_item['name'])) . "</td>
                            <td colspan='4'><strong>Não existem itens para este tipo de item.</strong></td>
                          </tr>";
                }
            }

            echo "      </tbody>
                      </table>
                    </div>
                  </div>";

            echo "<div class='ui-card'>
                    <h3><strong>Gestão de itens - Introdução</strong></h3>
                    <p class='ui-help'><span class='ui-required'>*</span> Obrigatório</p>

                    <form class='ui-form' action='' method='POST'>

                      <div class='ui-field'>
                        <label class='ui-label'><strong>Nome:</strong> <span class='ui-required'>*</span></label>
                        <input class='ui-input' type='text' name='nome'>
                      </div>

                      <div class='ui-field'>
                        <div class='ui-label'><strong>Tipo:</strong> <span class='ui-required'>*</span></div>
                        <div class='ui-radio-row'>";

            $query_tipos = "
               SELECT id, name
               FROM item_type
               ORDER BY name ASC";

            $result_tipos = mysqli_query($link, $query_tipos);

            while ($tipo = mysqli_fetch_assoc($result_tipos))
            {
                echo "<label class='ui-radio'>
                         <input type='radio' name='tipo-item' value='" . htmlspecialchars($tipo['id']) . "'>
                         " . htmlspecialchars(str_replace('_', ' ', $tipo['name'])) . "
                      </label>";
            }

            echo "      </div>
                      </div>

                      <div class='ui-field'>
                        <div class='ui-label'><strong>Estado:</strong> <span class='ui-required'>*</span></div>
                        <div class='ui-radio-row'>";

            $estados = get_enum_values($link, "item", "state");
            foreach ($estados as $estados_item)
            {
                echo "<label class='ui-radio'>
                        <input type='radio' name='estado-item' value='" . htmlspecialchars($estados_item) . "'>
                        " . htmlspecialchars($estados_item) . "
                      </label>";
            }

            echo "      </div>
                      </div>

                      <input type='hidden' name='estado' value='inserir'>

                      <div class='ui-actions'>
                        <input class='ui-btn' type='submit' value='SUBMETER'>
                      </div>

                    </form>
                  </div>";
        }
        elseif ($_REQUEST["estado"] === "inserir")
        {
            echo "<div class='ui-card'>
                    <h3><strong>Gestão de itens - Inserção</strong></h3>";

            $dados = [
                "nome"       => isset($_POST["nome"]) ? trim($_POST["nome"]) : "",
                "tipo-item"  => isset($_POST["tipo-item"]) ? trim($_POST["tipo-item"]) : "",
                "estado-item"=> isset($_POST["estado-item"]) ? trim($_POST["estado-item"]) : ""
            ];

            $mensagem_erro = [];

            if (empty($dados["nome"]))
            {
                $mensagem_erro[] = "O campo 'Nome' é obrigatório.";
            }
            if (empty($dados["tipo-item"]))
            {
                $mensagem_erro[] = "O campo 'Tipo' é obrigatório.";
            }
            else
            {
                if (!ctype_digit($dados["tipo-item"]))
                {
                    $mensagem_erro[] = "O tipo de item selecionado é inválido.";
                }
                else
                {
                    $tipo_id = (int)$dados["tipo-item"];
                    $sql_tipo = "SELECT id FROM item_type WHERE id = $tipo_id";
                    $res_tipo = mysqli_query($link, $sql_tipo);

                    if (!$res_tipo || mysqli_num_rows($res_tipo) === 0)
                    {
                        $mensagem_erro[] = "O tipo de item selecionado não existe.";
                    }
                }
            }
            if (empty($dados["estado-item"]))
            {
                $mensagem_erro[] = "O campo 'Estado' é obrigatório.";
            }
            else
            {
                $estados_validos = get_enum_values($link, "item", "state");
                if (!in_array($dados["estado-item"], $estados_validos, true))
                {
                    $mensagem_erro[] = "O estado selecionado é inválido.";
                }
            }

            if (!empty($mensagem_erro))
            {
                echo "<div class='ui-alert ui-alert--error'>
                        <strong>Ocorreram os seguintes erros:</strong>
                        <ul>";
                foreach ($mensagem_erro as $erro)
                {
                    echo "<li>" . htmlspecialchars($erro) . "</li>";
                }
                echo "  </ul>
                      </div>";
                echo '<br>';
                voltar_atras();
                echo "</div>"; // ui-card
                echo "</div>"; // admin-ui
                exit;
            }

            $query_inserir = sprintf(
                "INSERT INTO item (name, item_type_id, state)
                        VALUES ('%s', '%s', '%s')",
                mysqli_real_escape_string($link, $dados["nome"]),
                mysqli_real_escape_string($link, $dados["tipo-item"]),
                mysqli_real_escape_string($link, $dados["estado-item"])
            );

            if (mysqli_query($link, $query_inserir))
            {
                echo "<div class='ui-alert ui-alert--info'>
                        <strong>Sucesso</strong>
                        <p>Inseriu os dados de registo com sucesso.</p>
                      </div>
                      <div class='ui-actions'>
                        <a class='ui-btn' href='./'>Continuar</a>
                      </div>";
            }
            else
            {
                echo "<div class='ui-alert ui-alert--error'>
                        <strong>Erro ao inserir dados:</strong>
                        <p>" . mysqli_error($link) . "</p>
                      </div>";
            }

            echo "</div>"; // ui-card
        }

        echo "</div>"; // admin-ui
    }
    else
    {
        echo "<div class='admin-ui'>
                <div class='ui-card'>
                  <div class='ui-alert ui-alert--error'>
                    <strong>Não tem autorização para aceder a esta página.</strong>
                  </div>
                </div>
              </div>";
    }
}
?>
