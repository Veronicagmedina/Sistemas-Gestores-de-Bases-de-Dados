

<?php

require_once("custom/php/common.php");

function output_item_context_table($item, $item_type = null)
{
    $tipo_nome = '';
    if ($item_type && isset($item_type['name']))
    {
        $tipo_nome = str_replace('_', ' ', $item_type['name']);
    }
    $tipo_nome = htmlspecialchars($tipo_nome, ENT_QUOTES, 'UTF-8');

    echo "<table>";
    echo "<thead><tr>
            <td><strong>Tipo de item</strong></td>
            <td><strong>ID</strong></td>
            <td><strong>Nome do item</strong></td>
            <td><strong>Estado</strong></td>
          </tr></thead>";
    echo "<tbody><tr>";
    echo "<td>{$tipo_nome}</td>";
    echo "<td>" . (int)$item['id'] . "</td>";
    echo "<td>" . htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars($item['state'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "</tr></tbody></table>";
}

function output_confirm_form($texto, $estado_submit, $item_id, $pagina_origem = 'gestao-de-itens')
{
    echo "<p>" . htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<form method='POST' action=''>";
    echo "<input type='hidden' name='estado' value='" . htmlspecialchars($estado_submit, ENT_QUOTES, 'UTF-8') . "'>";
    echo "<input type='hidden' name='item_id' value='" . (int)$item_id . "'>";
    echo "<input type='hidden' name='pagina_origem' value='" . htmlspecialchars($pagina_origem, ENT_QUOTES, 'UTF-8') . "'>";
    echo "<input type='submit' value='Confirmar'> ";
    echo "<a href='" . htmlspecialchars($pagina_origem, ENT_QUOTES, 'UTF-8') . "'>Cancelar</a>";
    echo "</form>";
}

function fetch_item_by_id($link, $id)
{
    $id = (int)$id;
    $res = mysqli_query($link, "SELECT * FROM item WHERE id = $id");
    if (!$res || mysqli_num_rows($res) !== 1)
    {
        return null;
    }
    return mysqli_fetch_assoc($res);
}

function fetch_item_type_by_id($link, $id)
{
    $id = (int)$id;
    $res = mysqli_query($link, "SELECT * FROM item_type WHERE id = $id");
    if (!$res || mysqli_num_rows($res) !== 1)
    {
        return null;
    }
    return mysqli_fetch_assoc($res);
}

function fetch_all_item_types($link)
{
    $res = mysqli_query($link, "SELECT id, name FROM item_type ORDER BY name");
    if (!$res)
    {
        return array();
    }

    $out = array();
    while ($row = mysqli_fetch_assoc($res))
    {
        $out[] = $row;
    }
    return $out;
}

function output_item_edit_form($item, $item_types, $states)
{
    echo "<form method='POST' action=''>";
    echo "<p style='color:red;font-weight:bold'>* Obrigatório</p>";

    echo "<label><strong>Nome:</strong> *</label><br>";
    echo "<input type='text' name='nome' value='" . htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') . "'><br><br>";

    echo "<strong>Tipo:</strong> *<br>";
    foreach ($item_types as $t) {
        if (!isset($t['id'], $t['name'])) continue;
        $checked = ((int)$t['id'] === (int)$item['item_type_id']) ? "checked" : "";
        echo "<label>
                <input type='radio' name='tipo-item' value='" . (int)$t['id'] . "' $checked>
                " . htmlspecialchars(str_replace('_', ' ', $t['name']), ENT_QUOTES, 'UTF-8') . "
              </label><br>";
    }

    echo "<br><strong>Estado:</strong> *<br>";
    foreach ($states as $s) {
        $checked = ($s === $item['state']) ? "checked" : "";
        echo "<label>
                <input type='radio' name='estado-item' value='" . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . "' $checked>
                " . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . "
              </label><br>";
    }

    echo "<input type='hidden' name='estado' value='editar_submit'>";
    echo "<input type='hidden' name='item_id' value='" . (int)$item['id'] . "'>";
    echo "<br><input type='submit' value='SUBMETER'> ";
    echo "<button type='button' onclick='history.back()'>Voltar atrás</button>";
    echo "</form>";
}