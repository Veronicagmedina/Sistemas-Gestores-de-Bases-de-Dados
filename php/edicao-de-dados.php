<?php
require_once("custom/php/common.php");
require_once("custom/php/edicao-de-dados_aux.php");

echo '<link rel="stylesheet" href="'.get_site_url().'/custom/css/rosa.css">
    <script src="'.get_site_url().'/custom/js/rosa.js" defer></script>';

if (!is_user_logged_in()) {
    echo "Não tem autorização para aceder a esta página";
    exit;
}

// IMPORTANTE:
//apenas a $variável pagina é global, porque a Verónica usou ITEM_ID (para o case gestao-de-itens) 
//  e a Rosa usou ID (para o case gestao-de-subitens e insercao-de-valores)
//  e porque o nosso ESTADO não é compatível

$pagina = $_REQUEST['pagina'] ?? 'gestao-de-itens';
if (!in_array($pagina, ['gestao-de-subitens', 'insercao-de-valores', 'gestao-de-itens'], true)) {
    echo "Parâmetro página inválido.";
    voltar_atras();
    exit;
}

// $tipo = $_REQUEST['tipo'];
// if (!in_array($tipo, ['subitem', 'item', 'valor'], true)) {
//     echo "Parâmetro tipo inválido.";
//     voltar_atras();
//     exit;
// }

switch ($pagina) {
    case 'gestao-de-subitens':
        // http://localhost/sgbd/gestao-de-subitens/?estado=editar&id=89
        $pagina_origem = 'gestao-de-subitens';
        
        $estado = $_REQUEST['estado'];
        if (!in_array($estado, ['editar', 'atualizar', 'ativar', 'desativar', 'apagar'], true)) {
            echo "Parâmetro estado inválido.";
            voltar_atras();
            exit;
        }

        $id = $_REQUEST['id'] ?? null;
        if ($pagina === 'gestao-de-subitens' && in_array($estado, ['editar', 'atualizar', 'ativar', 'desativar', 'apagar'], true)) {
            if ($id === null || !ctype_digit((string)$id)) {
                echo "ID inválido.";
                voltar_atras();
                exit;
            }
        }

        //$tipo = 'subitem';
        switch ($estado) {
            case 'editar':

                $sql = "SELECT * 
                        FROM subitem 
                        WHERE id = '$id'";
                $result = mysqli_query($link, $sql);

                if (!$result) {
                    echo "Erro na consulta: " . mysqli_error($link);
                    voltar_atras();
                    break;
                }
                if (mysqli_num_rows($result) !== 1) {
                    echo "Subitem não encontrado.";
                    voltar_atras();
                    break;
                }
                $subitem = mysqli_fetch_assoc($result);

                echo '<form method="post" action="' . $current_page . '">';
                // $id = $_POST['id'];
                // $name = $_POST['nome_subitem'];
                // $item_id = $_POST['item_id'];
                // $value_type = $_POST['tipo_valor'];
                // $form_field_name = $_POST['nome_campo_formulario'];
                // $form_field_type = $_POST['tipo_campo'];
                // $unit_type_id = ($_POST['unit_id'] === '') ? "NULL" : $_POST['unit_id'];
                // $form_field_order = $_POST['ordem'];
                // $form_field_size = $_POST['tamanho_campo'];
                // $mandatory = $_POST['obrigatorio'];
                echo '<table>';
                echo '<tr>
                    <th>item</th>
                    <th>id</th>
                    <th>subitem</th>
                    <th>tipo de valor</th>
                    <th>nome do campo no formulário</th>
                    <th>tipo do campo no formulário</th>
                    <th>tipo de unidade</th>
                    <th>ordem de campo no formulário</th>
                    <th>tamanho do campo no formulário</th>
                    <th>obrigatório</th>
                    <th>estado</th>
                </tr>';
                echo '<tr>';
                // nome
                echo "<td><input type='text' name='nome_subitem' value='" . $subitem['name'] . "'></td>";

                //id
                echo "<td>{$subitem['id']}</td>";

                //item associado
                echo '<td><select name="item_id">';
                    $sql_item = "SELECT id, name 
                                    FROM item 
                                    ORDER BY name";
                    $item = mysqli_query($link, $sql_item);

                    while ($i = mysqli_fetch_assoc($item)) {
                        $sel = ($i['id'] == $subitem['item_id']) ? 'selected' : '';
                        echo "<option value=' {$i['id']} ' $sel> {$i['name']} </option>";
                    }
                    echo '</select><br><br>';
                echo '</td>';

                //value_type
                echo "<td>";
                    foreach (get_enum_values($link, "subitem", "value_type") as $v) {
                        $c = ($v == $subitem['value_type']) ? 'checked' : '';
                        echo "<label><input type='radio' name='tipo_valor' value='$v' $c> $v</label><br>";
                    }
                echo "</td>";

                //form_field_name
                echo "<td>";
                    echo "<input type='text' name='form_field_name' value='{$subitem['form_field_name']}'><br><br>";
                echo "</td>";

                //form_field_type
                echo '<td>';
                    foreach (get_enum_values($link, "subitem", "form_field_type") as $f) {
                        $c = ($f == $subitem['form_field_type']) ? 'checked' : '';
                        echo "<label><input type='radio' name='tipo_campo' value='$f' $c> $f</label><br>";
                    }
                echo '</td>';

                //unit_type_id
                echo '<td>';
                    echo '<select name="unit_id">';
                    $sql_unit = "SELECT id, name 
                                    FROM subitem_unit_type";
                    $unidade = mysqli_query($link, $sql_unit);

                    while ($un = mysqli_fetch_assoc($unidade)) {
                        $sel = ($un['id'] == $subitem['unit_type_id']) ? 'selected' : '';
                        echo "<option value='{$un['id']}' $sel>{$un['name']}</option>";
                    }
                    echo '</select>';
                echo '</td>';

                //ordem (form_field_order)
                echo "<td><input type='number' name='ordem' value='{$subitem['form_field_order']}'></td>";

                //tamanho_campo (form_field_size)
                echo "<td><input type='text' name='tamanho_campo' value='{$subitem['form_field_size']}'></td>";


                //obrigatorio (mandatory)
                echo "<td>";
                echo "<input type='radio' name='obrigatorio' value='1' " . ($subitem['mandatory'] ? 'checked' : '') . "> Sim<br>";
                echo "<input type='radio' name='obrigatorio' value='0' " . (!$subitem['mandatory'] ? 'checked' : '') . "> Não<br>";
                echo "</td>";

                //state - active/iqnactive
                echo "<td>";
                echo "{$subitem['state']}";
                // echo "<input type='radio' name='estado' value='active' " . ($subitem['state'] == 'active' ? 'checked' : '') . "> active<br>";
                // echo "<input type='radio' name='estado' value='inactive' " . ($subitem['state'] == 'inactive' ? 'checked' : '') . "> inactive<br>";
                echo "</td>";

                echo '</tr>';
                echo '</table>';

                // hidden
                echo '<form method="post">';
                echo "<input type='hidden' name='estado' value='atualizar'>";
                echo "<input type='hidden' name='id' value='$id'>";
                //echo "<input type='hidden' name='pagina' value='$pagina'>";
                echo "<input type='hidden' name='pagina' value='gestao-de-subitens'>";
                //echo "<input type='hidden' name='tipo' value='subitem'>";
                echo '<input type="submit" value="Submeter"> ';
                echo '</form>';
                voltar_atras();
                break;

            case 'atualizar':

                //não aceita NULL mas aceita string vazia
                //$unit_type_id = $_POST['unit_id']; 
                // aceitar NULL ou int qualquer
                $unit_type_id = ($_POST['unit_id'] === '') ? "NULL" : $_POST['unit_id'];

                $sql = "UPDATE subitem SET
                        name = '{$_POST['nome_subitem']}',
                        value_type = '{$_POST['tipo_valor']}',
                        item_id = '{$_POST['item_id']}',
                        form_field_type = '{$_POST['tipo_campo']}',
                        unit_type_id = $unit_type_id,
                        form_field_order = '{$_POST['ordem']}',
                        form_field_size = '{$_POST['tamanho_campo']}',
                        mandatory = '{$_POST['obrigatorio']}'
                    WHERE id = '$id'";

                if (mysqli_query($link, $sql)) {
                    echo "Subitem atualizado com sucesso.";
                    echo '<br><a href="' . $pagina_origem . '" class="action-link">Continuar</a>';
                } else {
                    echo "Erro ao atualizar: " . mysqli_error($link);
                    voltar_atras();
                }

                break;

            case 'ativar':
            case 'desativar':
                $sql = "SELECT state 
                        FROM subitem 
                        WHERE id = '$id'";
                
                $res = mysqli_query($link, $sql);
                $row = mysqli_fetch_assoc($res);
                $estado_atual = $row['state'];
                // para quw quando eu desative um inactive, receba mensagem a negar

                $novo_estado = ($estado === 'ativar') ? 'active' : 'inactive';

                if (!isset($_POST['confirmar'])) {

                    $sql = "SELECT name, id 
                            FROM subitem 
                            WHERE id = '$id'";
                    $result = mysqli_query($link, $sql);

                    if (!$result) {
                        echo "Erro na consulta: " . mysqli_error($link);
                        voltar_atras();
                        break;
                    }

                    if (mysqli_num_rows($result) !== 1) {
                        echo "Subitem não encontrado.";
                        voltar_atras();
                        break;
                    }

                    $subitem = mysqli_fetch_assoc($result);
                    
                    echo '<p class="warning-small text-red-strong">';
                    echo 'Confirma que pretende <span class="ativar">' . $estado . '</span> o subitem ';
                    echo '<span class="ativar">' . $subitem['name'] . '</span>?';
                    echo '</p>';
                    echo '<form method="post" action="' . $current_page . '">';
                    echo '<input type="hidden" name="estado" value="' . $estado . '">';
                    //echo '<input type="hidden" name="tipo" value="subitem">';
                    echo '<input type="hidden" name="id" value="' . $id . '">';
                    echo '<input type="hidden" name="pagina" value="' . $pagina_origem . '">';
                    echo '<input type="hidden" name="confirmar" value="1">';
                    echo '<input type="submit" value="' . strtoupper($estado) . '" class="action-link">';
                    echo '</form>';
                    voltar_atras();
                } else {
                    if ($estado === 'desativar' && $estado_atual === 'inactive') {
                        echo '<div class="error-message">';
                        echo 'Não é possível desativar um subitem que já se encontra <strong>inactive</strong>.<br>';
                        echo 'Pretende ativá-lo novamente?';
                        echo '</div>';
                        // botão reativa subitem
                        echo '<form method="post" action="' . $current_page . '">';
                        echo '<input type="hidden" name="estado" value="ativar">';
                        echo '<input type="hidden" name="id" value="' . $id . '">';
                        echo '<input type="hidden" name="pagina" value="' . $pagina_origem . '">';
                        echo '<input type="hidden" name="confirmar" value="1">';
                        echo '<input type="submit" value="ATIVAR" class="action-link">';
                        echo '</form>';
                        voltar_atras();
                        break;
                    }

                    if ($estado === 'ativar' && $estado_atual === 'active') {
                        echo "Não é possível ativar um subitem que já se encontra active.";
                        voltar_atras();
                        break;
                    }

                    $sql_upd = "UPDATE subitem 
                                SET state = '$novo_estado' 
                                WHERE id = '$id'";

                    if (mysqli_query($link, $sql_upd)) {
                        echo '<div class="success-message">Estado alterado com sucesso.</div>';
                        echo '<br><a href="' . $pagina_origem . '" class="action-link">Continuar</a>';
                    } else {
                        echo "Erro ao alterar estado: " . mysqli_error($link);
                        voltar_atras();
                    }
                }

                break;

            case 'apagar':

                if (!isset($_POST['confirmar'])) {
                    $sql = "SELECT name 
                            FROM subitem 
                            WHERE id = '$id'";

                    $result = mysqli_query($link, $sql);
                    $row = mysqli_fetch_assoc($result);

                    if (!$result) {
                        echo "Erro na consulta: " . mysqli_error($link);
                        voltar_atras();
                        break;
                    }

                    if (mysqli_num_rows($result) !== 1) {
                        echo "Subitem não encontrado.";
                        voltar_atras();
                        break;
                    }

                    ////
                    echo "<p>Tem a certeza que deseja apagar o subitem <strong>{$row['name']}</strong> 
                        (<strong'> $id </strong>)?</p>";
                    echo "<p class='error-message'><strong>Esta ação é irreversível!</strong></p>";
                    // echo '<form method="post" action="edicao-de-dados">';
                    echo '<form method="post" action="' . $current_page . '">';
                    echo '<input type="hidden" name="estado" value="apagar">';
                    // tbu
                    //echo '<input type="hidden" name="tipo" value="subitem">';
                    echo '<input type="hidden" name="id" value="' . $id . '">';
                    echo '<input type="hidden" name="pagina" value="' . $pagina_origem . '">';
                    echo '<input type="hidden" name="confirmar" value="1">';
                    echo '<input type="submit" value="APAGAR" class="danger-button"> ';
                    echo '<a href="' . $pagina_origem . '">Cancelar</a>';
                    //voltar_atras();
                    echo '</form>';
                } else {
                    //tudo feito dentro sa transação
                    mysqli_begin_transaction($link);
                    try {
                        //value -APAGAR VALORES 
                        $sql_values = "DELETE FROM value 
                                        WHERE subitem_id = '$id'";

                        if (!mysqli_query($link, $sql_values)) {
                            throw new Exception(mysqli_error($link));
                        }

                        //subitem_allowed_value - apagar valores permitidos associados subitem
                        $sql_permitidos = "DELETE FROM subitem_allowed_value 
                                            WHERE subitem_id = '$id'";
                        
                        if (!mysqli_query($link, $sql_permitidos)) {
                            throw new Exception(mysqli_error($link));
                        }

                        //subitem - apaga subitem
                        $sql_subitem = "DELETE FROM subitem 
                                        WHERE id = '$id'";
                        
                        if (!mysqli_query($link, $sql_subitem)) {
                            throw new Exception(mysqli_error($link));
                        }
                        // se chegar aqui. tsop
                        mysqli_commit($link);

                        echo "Subitem apagado com sucesso.";
                        echo '<br><a href="' . $pagina_origem . '" class="action-link">Continuar</a>';
                    } catch (Exception $e) {
                        mysqli_rollback($link);
                        echo "Erro ao apagar subiten: " . $e->getMessage();
                        voltar_atras();
                    }
                }
                break;
        }
        require_once("gestao-de-subitens.php");
        break;
    case 'insercao-de-valores':
        $pagina_origem = 'insercao-de-valores';
        $estado_visualizacao = $_REQUEST['estado'] ?? null;

        if ($estado_visualizacao !== null && $estado_visualizacao !== 'visualizar') {
            echo "Estado inválido para inserção de valores.";
            voltar_atras();
            exit;
        }

        //isto limpa $estado
        unset($_REQUEST['estado']);

        echo "<h2>Inserção de valores - visualização</h2>";
        echo "<p>Consulta dos valores introduzidos nos registos. </p><br>";

        require_once("gestao-de-registos.php");

        voltar_atras();
        break;

    case 'gestao-de-itens':
        
        if (!current_user_can("manage_items")) {
            echo "Não tem autorização.";
            exit;
        }

        $pagina_origem = 'gestao-de-itens';
        $estado = $_POST['estado'] ?? ($_GET['estado'] ?? null);
        $item_id = $_POST['item_id'] ?? ($_GET['item_id'] ?? null);

        if ($estado === null || $item_id === null || !ctype_digit((string)$item_id))
        {
            echo "Parâmetros inválidos";
            exit;
        }
        $item_id = (int)$item_id;

        $item = fetch_item_by_id($link, $item_id);
        if ($item === null)
        {
            echo "Item não encontrado";
            exit;
        }

        $tipo_item = fetch_item_type_by_id($link, (int)$item['item_type_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'GET')
        {

            if ($estado === 'ativar')
            {
                echo "<h3><strong>Edição de dados - ativar</strong></h3>";
                output_item_context_table($item, $tipo_item);
                output_confirm_form("Deseja ativar o item?", "ativar_submit", $item_id, $pagina_origem);
                exit;
            }

            if ($estado === 'desativar')
            {
                echo "<h3><strong>Edição de dados - desativar</strong></h3>";
                output_item_context_table($item, $tipo_item);
                output_confirm_form("Deseja desativar o item?", "desativar_submit", $item_id, $pagina_origem);
                exit;
            }

            if ($estado === 'apagar')
            {
                echo "<h3><strong>Edição de dados - apagar</strong></h3>";
                output_item_context_table($item, $tipo_item);
                output_confirm_form("Pretende mesmo apagar este item?", "apagar_submit", $item_id, $pagina_origem);
                exit;
            }
            if ($estado === 'editar')
            {
                echo "<p><strong>Edição</strong> ainda não implementada (só ativar/desativar/apagar).</p>";
                echo "<a href='" . htmlspecialchars($pagina_origem) . "'>Voltar</a>";
                exit;
            }

            echo "Estado inválido";
            exit;
        }

        $item_atual = fetch_item_by_id($link, $item_id);
        if ($item_atual === null)
        {
            echo "Item não encontrado";
            exit;
        }

        if ($estado === 'ativar_submit')
        {
            if ($item_atual['state'] !== 'inactive')
            {
                echo "Não é possível ativar um item que não esteja inactive.<br>";
                echo "<a href='" . htmlspecialchars($pagina_origem) . "'>Voltar</a>";
                exit;
            }

            if (mysqli_query($link, "UPDATE item SET state='active' WHERE id=$item_id"))
            {
                echo "Item ativado com sucesso.<br>";
                echo "<a href='" . htmlspecialchars($pagina_origem) . "'>Continuar</a>";
            } else {
                echo "Erro ao ativar: " . htmlspecialchars(mysqli_error($link));
                echo "<br><a href='" . htmlspecialchars($pagina_origem) . "'>Voltar</a>";
            }
            exit;
        }

        if ($estado === 'desativar_submit')
        {
            if ($item_atual['state'] !== 'active')
            {
                echo "Não é possível desativar um item que não esteja active.<br>";
                echo "<a href='" . htmlspecialchars($pagina_origem) . "'>Voltar</a>";
                exit;
            }

            if (mysqli_query($link, "UPDATE item SET state='inactive' WHERE id=$item_id"))
            {
                echo "Item desativado com sucesso.<br>";
                echo "<a href='" . htmlspecialchars($pagina_origem) . "'>Continuar</a>";
            } else
            {
                echo "Erro ao desativar: " . htmlspecialchars(mysqli_error($link));
                echo "<br><a href='" . htmlspecialchars($pagina_origem) . "'>Voltar</a>";
            }
            exit;
        }

        if ($estado === 'apagar_submit')
        {
            mysqli_begin_transaction($link);

            try
            {
                $resSub = mysqli_query($link, "SELECT id FROM subitem WHERE item_id = $item_id");
                if (!$resSub) throw new Exception(mysqli_error($link));

                while ($s = mysqli_fetch_assoc($resSub))
                {
                    $sub_id = (int)$s['id'];

                    if (!mysqli_query($link, "DELETE FROM value WHERE subitem_id = $sub_id"))
                    {
                        throw new Exception(mysqli_error($link));
                    }


                    if (!mysqli_query($link, "DELETE FROM subitem WHERE id = $sub_id"))
                    {
                        throw new Exception(mysqli_error($link));
                    }
                }

                if (!mysqli_query($link, "DELETE FROM item WHERE id = $item_id"))
                {
                    throw new Exception(mysqli_error($link));
                }

                mysqli_commit($link);
                echo "Item apagado com sucesso.<br>";
                echo "<a href='" . htmlspecialchars($pagina_origem) . "'>Continuar</a>";

            }
            catch (Exception $e)
            {
                mysqli_rollback($link);
                echo "Erro ao apagar: " . htmlspecialchars($e->getMessage());
                echo "<br><a href='" . htmlspecialchars($pagina_origem) . "'>Voltar</a>";
            }
            exit;
        }

        echo "Operação inválida";
        exit;
        break;
    
    default:
        echo "Página inválida.";
        voltar_atras();
        break;
}