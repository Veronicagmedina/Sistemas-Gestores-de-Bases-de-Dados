<?php // veronica
require_once("custom/php/common.php");
echo '<link rel="stylesheet" href="' . get_site_url() . '/custom/css/veronica.css">';

if (is_user_logged_in())
{
    if (current_user_can("values_import"))
    {
        echo "<div class='admin-ui'>";

        if (!isset($_REQUEST["estado"]))
        {
            echo "<div class='ui-card'>";
            echo "<h3>Importação de Valores - Escolha uma criança</h3>";
            echo "<div class='ui-table-wrap'>
                    <table class='ui-table'>
                        <thead>
                            <tr>
                                <th><strong>Nome</strong></th>
                                <th><strong>Data de nascimento</strong></th>
                                <th><strong>Enc. de educação</strong></th>
                                <th><strong>Telefone do Enc.</strong></th>
                                <th><strong>e-mail</strong></th>
                            </tr>
                        </thead>
                        <tbody>";

            $query_criancas = "SELECT id, name, birth_date, tutor_name, tutor_phone, tutor_email
                               FROM child
                               ORDER BY name ASC";
            $result_criancas = mysqli_query($link, $query_criancas);

            while ($row_criancas = mysqli_fetch_assoc($result_criancas))
            {
                echo "
                            <tr>
                                <td><a href='importacao-de-valores?estado=escolheritem&crianca=".$row_criancas["id"]."'>".$row_criancas["name"]."</a></td>
                                <td>".$row_criancas["birth_date"]."</td>
                                <td>".$row_criancas["tutor_name"]."</td>
                                <td>".$row_criancas["tutor_phone"]."</td>
                                <td>".$row_criancas["tutor_email"]."</td>
                            </tr>";
            }

            echo "      </tbody>
                    </table>
                  </div>";

            voltar_atras();
            echo "</div>";
            echo "</div>";
            exit;
        }
        else if ($_REQUEST["estado"] == "escolheritem")
        {
            echo "<div class='ui-card'>";
            echo "<h3>Importação de Valores</h3>";

            $criancas = intval($_REQUEST["crianca"]);

            $query_tipo_itens = "SELECT id, name FROM item_type ORDER BY name ASC";
            $result_tipo_itens = mysqli_query($link, $query_tipo_itens);

            while ($tipo_itens = mysqli_fetch_assoc($result_tipo_itens))
            {
                echo "<ul>
                        <li><strong>".htmlspecialchars(str_replace('_',' ', $tipo_itens["name"]))."</strong>";

                $query_itens = "SELECT id, name
                                FROM item
                                WHERE item_type_id = ".$tipo_itens["id"]."
                                AND state = 'active'
                                ORDER BY name ASC";
                $result_itens = mysqli_query($link, $query_itens);

                if (!$result_itens || mysqli_num_rows($result_itens) == 0)
                {
                    echo "</li></ul>";
                    continue;
                }

                echo "<ul>";
                while ($linha_itens = mysqli_fetch_assoc($result_itens))
                {
                    echo "<li><a href='importacao-de-valores?estado=introducao&crianca=".$criancas."&item=".$linha_itens["id"]."'>[".htmlspecialchars(str_replace('_',' ', $linha_itens["name"]))."]</a></li>";
                }
                echo "</ul></li></ul>";
            }

            voltar_atras();
            echo "</div>";
            echo "</div>";
            exit;
        }
        else if ($_REQUEST["estado"] == "introducao")
        {
            echo "<div class='ui-card'>";
            echo "<h3>Importação de valores - introdução</h3>";

            $itens = intval($_REQUEST["item"]);
            $criancas = intval($_REQUEST["crianca"]);

            $query_validar_crianca = "SELECT id FROM child WHERE id = $criancas LIMIT 1";
            $result_validar_crianca = mysqli_query($link, $query_validar_crianca);

            if (!$result_validar_crianca || mysqli_num_rows($result_validar_crianca) == 0)
            {
                echo "<p><strong>Criança inválida ou inexistente.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $query_validar_item = "SELECT id FROM item WHERE id = $itens AND state='active' LIMIT 1";
            $result_validar_item = mysqli_query($link, $query_validar_item);

            if (!$result_validar_item || mysqli_num_rows($result_validar_item) == 0)
            {
                echo "<p><strong>Item inválido ou inativo.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $query_subitens = "SELECT id, form_field_name, value_type
                               FROM subitem
                               WHERE item_id = $itens
                               ORDER BY id ASC";
            $result_subitens = mysqli_query($link, $query_subitens);

            if (!$result_subitens)
            {
                die("Erro na consulta: " . mysqli_error($link));
            }

            if (mysqli_num_rows($result_subitens) == 0)
            {
                echo "<p><strong>O item não tem subitens associados.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $subitens = [];
            while ($linha_subitens = mysqli_fetch_assoc($result_subitens))
            {
                $subitens[] = $linha_subitens;
            }

            $valid_subitem_ids = array_map(function($s){ return (int)$s['id']; }, $subitens);
            $_SESSION['valid_subitems_import'] = $valid_subitem_ids;

            $formFieldName_map = [];
            foreach ($subitens as $s)
            {
                $formFieldName_map[(int)$s['id']] = $s['form_field_name'];
            }

            $enum_ids = [];
            foreach ($subitens as $s)
            {
                if ($s['value_type'] === 'enum')
                {
                    $enum_ids[] = (int)$s['id'];
                }
            }

            $allowedValue_map = [];
            if (count($enum_ids) > 0)
            {
                $lista_ids = implode(',', $enum_ids);
                $query_valores_permitidos_enum =
                    "SELECT subitem_id, value
                     FROM subitem_allowed_value
                     WHERE subitem_id IN ($lista_ids)
                     ORDER BY subitem_id ASC, value ASC";
                $result_valores_permitidos_enum = mysqli_query($link, $query_valores_permitidos_enum);

                if ($result_valores_permitidos_enum)
                {
                    while ($row = mysqli_fetch_assoc($result_valores_permitidos_enum))
                    {
                        $id_subitem = (int)$row['subitem_id'];
                        if (!isset($allowedValue_map[$id_subitem])) $allowedValue_map[$id_subitem] = [];
                        $allowedValue_map[$id_subitem][] = $row['value'];
                    }
                }
            }

            $colunas = [];
            foreach ($subitens as $s)
            {
                $id_subitem = (int)$s['id'];

                if ($s['value_type'] === 'enum')
                {
                    $valores = $allowedValue_map[$id_subitem] ?? [];

                    if (count($valores) === 0)
                    {
                        $colunas[] = ['subitem_id'=>$id_subitem, 'allowed'=>null, 'value_type'=>'enum'];
                    }
                    else
                    {
                        foreach ($valores as $v)
                        {
                            $colunas[] = ['subitem_id'=>$id_subitem, 'allowed'=>$v, 'value_type'=>'enum'];
                        }
                    }
                }
                else
                {
                    $colunas[] = ['subitem_id'=>$id_subitem, 'allowed'=>null, 'value_type'=>$s['value_type']];
                }
            }

            $_SESSION['estrutura_colunas_importacao'] = $colunas;

            echo "<div class='ui-table-wrap'>
                    <table class='ui-table'>
                      <tbody>";

            echo "<tr>";
            foreach ($colunas as $coluna)
            {
                $formFieldName = $formFieldName_map[(int)$coluna['subitem_id']] ?? '';
                echo "<td>".htmlspecialchars($formFieldName)."</td>";
            }
            echo "</tr>";

            echo "<tr>";
            foreach ($colunas as $coluna)
            {
                echo "<td>".(int)$coluna['subitem_id']."</td>";
            }
            echo "</tr>";

            echo "<tr>";
            foreach ($colunas as $coluna)
            {
                if ($coluna['value_type'] === 'enum' && $coluna['allowed'] !== null)
                {
                    echo "<td>".htmlspecialchars($coluna['allowed'])."</td>";
                }
                else
                {
                    echo "<td></td>";
                }
            }
            echo "</tr>";

            echo "      </tbody>
                    </table>
                  </div>";

            echo "<p><strong>Deverá copiar estas linhas para um ficheiro excel e introduzir os valores a importar, sendo que, no caso dos subitens enum, deverá constar um 0 quando esse valor permitido não se aplique à instância em causa e um 1 quando esse valor se aplica.</strong></p>";

            echo '
            <form class="ui-form" method="post" enctype="multipart/form-data" action="'.esc_url(get_permalink()).'">
                <input type="hidden" name="estado" value="validar">
                <input type="hidden" name="crianca" value="'.$criancas.'">
                <input type="hidden" name="item" value="'.$itens.'">

                <div class="ui-field">
                    <label class="ui-label"><strong>Ficheiro Excel (.xlsx)</strong></label>
                    <input class="ui-input" type="file" name="ficheiro_excel" accept=".xlsx" required>
                </div>

                <div class="ui-actions">
                    <input class="ui-btn" type="submit" value="Carregar ficheiro">
                </div>
            </form>';

            voltar_atras();
            echo "</div>";
            echo "</div>";
            exit;
        }
        else if ($_REQUEST["estado"] == "validar")
        {
            $criancas = intval($_REQUEST["crianca"]);

            $query_validar_crianca2 = "SELECT id FROM child WHERE id = $criancas LIMIT 1";
            $result_validar_crianca2 = mysqli_query($link, $query_validar_crianca2);

            if (!$result_validar_crianca2 || mysqli_num_rows($result_validar_crianca2) == 0)
            {
                echo "<div class='ui-card'><p><strong>Criança inválida ou inexistente.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $itens = intval($_REQUEST["item"]);

            $query_validar_item2 = "SELECT id FROM item WHERE id = $itens AND state='active' LIMIT 1";
            $result_validar_item2 = mysqli_query($link, $query_validar_item2);

            if (!$result_validar_item2 || mysqli_num_rows($result_validar_item2) == 0)
            {
                echo "<div class='ui-card'><p><strong>Item inválido ou inativo.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            unset($_SESSION["dados_excel_import"], $_SESSION["crianca_import"], $_SESSION["item_import"]);

            if (!isset($_FILES["ficheiro_excel"]) || $_FILES["ficheiro_excel"]["error"] != UPLOAD_ERR_OK)
            {
                echo "<div class='ui-card'><p><strong>Erro no upload do ficheiro excel.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $tmp = $_FILES["ficheiro_excel"]["tmp_name"];

            try
            {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($tmp);
                $sheet = $spreadsheet->getActiveSheet();

                $highestRow = $sheet->getHighestRow();
                $highestCol = $sheet->getHighestDataColumn();
                $range = "A1:{$highestCol}{$highestRow}";

                $dados = $sheet->rangeToArray($range, "", true, true, false);
            }
            catch (Exception $e)
            {
                echo "<div class='ui-card'><p><strong>Erro a ler o ficheiro excel.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            if (!is_array($dados) || count($dados) < 4)
            {
                echo "<div class='ui-card'><p><strong>Ficheiro excel inválido:</strong> tem de conter pelo menos 4 linhas (3 linhas de template + linhas de dados).</p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $tem_linha_dados = false;
            for ($r = 3; $r < count($dados); $r++)
            {
                for ($c = 0; $c < count($dados[$r]); $c++)
                {
                    if (trim((string)$dados[$r][$c]) !== "")
                    {
                        $tem_linha_dados = true;
                        break 2;
                    }
                }
            }

            if (!$tem_linha_dados)
            {
                echo "<div class='ui-card'><p><strong>Ficheiro excel inválido:</strong> não tem linhas de dados para inserir.</p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $_SESSION["dados_excel_import"] = $dados;
            $_SESSION["crianca_import"] = $criancas;
            $_SESSION["item_import"] = intval($_REQUEST["item"]);

            echo "<div class='ui-card'>";
            echo "<p><strong>Está prestes a inserir os dados seguintes na base de dados, confirma?</strong></p>";

            $linhas_dados = array_slice($dados, 3);
            $maxColunas = count($dados[0]);

            echo "<div class='ui-table-wrap'><table class='ui-table'><tbody>";
            foreach ($linhas_dados as $linha)
            {
                echo "<tr>";
                for ($i = 0; $i < $maxColunas; $i++)
                {
                    $celula = isset($linha[$i]) ? trim((string)$linha[$i]) : "";
                    echo "<td>".($celula === "" ? "&nbsp;" : htmlspecialchars($celula))."</td>";
                }
                echo "</tr>";
            }
            echo "</tbody></table></div>";

            echo '
                <form class="ui-form" method="post" action="'.esc_url(get_permalink()).'">
                    <input type="hidden" name="estado" value="inserir">
                    <div class="ui-actions">
                        <input class="ui-btn" type="submit" value="Confirmar">
                    </div>
                </form>';

            voltar_atras();
            echo "</div>";
            echo "</div>";
            exit;
        }
        else if ($_REQUEST["estado"] == "inserir")
        {
            if (!isset($_SESSION["dados_excel_import"], $_SESSION["crianca_import"], $_SESSION["item_import"], $_SESSION["valid_subitems_import"], $_SESSION["estrutura_colunas_importacao"]))
            {
                echo "<div class='ui-card'><p><strong>Não existem dados/metadados para inserir (sessão vazia ou incompleta). Volte ao passo de introdução.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $dados     = $_SESSION["dados_excel_import"];
            $criancas  = intval($_SESSION["crianca_import"]);
            $itens     = intval($_SESSION["item_import"]);

            if (!is_array($dados) || count($dados) < 4)
            {
                echo "<div class='ui-card'><p><strong>Ficheiro excel inválido (faltam linhas).</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $linha_ids     = $dados[1];
            $linha_allowed = $dados[2];
            $linhas_dados  = array_slice($dados, 3);

            $valid_subitems = $_SESSION["valid_subitems_import"];
            $valid_lookup   = array_fill_keys(array_map('intval', $valid_subitems), true);

            $query_validar_crianca3 = "SELECT id FROM child WHERE id = $criancas LIMIT 1";
            $result_validar_crianca3 = mysqli_query($link, $query_validar_crianca3);

            if (!$result_validar_crianca3 || mysqli_num_rows($result_validar_crianca3) == 0)
            {
                echo "<div class='ui-card'><p><strong>Criança inválida ou inexistente.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            $query_validar_item3 = "SELECT id FROM item WHERE id = $itens AND state='active' LIMIT 1";
            $result_validar_item3 = mysqli_query($link, $query_validar_item3);

            if (!$result_validar_item3 || mysqli_num_rows($result_validar_item3) == 0)
            {
                echo "<div class='ui-card'><p><strong>Item inválido ou inativo.</strong></p>";
                voltar_atras();
                echo "</div></div>";
                exit;
            }

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $inseridos = 0;

            try
            {
                mysqli_begin_transaction($link);

                foreach ($linhas_dados as $linhaIndex => $linha)
                {
                    for ($c = 0; $c < count($linha_ids); $c++)
                    {
                        $subitem_id_excel = isset($linha_ids[$c]) ? trim((string)$linha_ids[$c]) : "";
                        if ($subitem_id_excel === "") continue;

                        $subitem_id = intval($subitem_id_excel);

                        if (!isset($valid_lookup[$subitem_id]))
                        {
                            throw new Exception("O Excel contém um subitem_id que não pertence ao item selecionado (subitem_id=$subitem_id).");
                        }

                        $valor   = isset($linha[$c]) ? trim((string)$linha[$c]) : "";
                        $allowed = isset($linha_allowed[$c]) ? trim((string)$linha_allowed[$c]) : "";

                        if ($allowed !== "")
                        {
                            if ($valor === "") $valor = "0";

                            if ($valor !== "0" && $valor !== "1")
                            {
                                throw new Exception(
                                    "Valor inválido em enum. Só é permitido 0 ou 1 "
                                    ."(subitem_id=$subitem_id, coluna=".($c+1).", valor='".htmlspecialchars($valor)."')"
                                );
                            }

                            if ($valor !== "1") continue;
                            $valor_final = $allowed;
                        }
                        else
                        {
                            if ($valor === "") continue;
                            $valor_final = $valor;
                        }

                        $valor_esc = mysqli_real_escape_string($link, $valor_final);

                        $query_insert = "INSERT INTO `value` (`child_id`, `subitem_id`, `value`, `date`, `time`)
                                 VALUES ($criancas, $subitem_id, '$valor_esc', CURDATE(), CURTIME())";

                        mysqli_query($link, $query_insert);

                        $inseridos++;
                    }
                }

                if ($inseridos == 0)
                {
                    throw new Exception("Não foi inserido nenhum valor. Verifica se o Excel tem linhas de dados e se, nos enums, marcaste 1 onde aplicável.");
                }

                mysqli_commit($link);

                unset(
                    $_SESSION["dados_excel_import"],
                    $_SESSION["crianca_import"],
                    $_SESSION["item_import"],
                    $_SESSION["valid_subitems_import"],
                    $_SESSION["estrutura_colunas_importacao"]
                );

                echo "<div class='ui-card'>";
                echo "<p class='status active'><strong>Dados inseridos com sucesso.</strong></p>";
                echo "<p><strong>Total de valores inseridos:</strong> ".$inseridos."</p>";
                echo "<div class='ui-actions'><a class='ui-btn' href='".esc_url(home_url('/importacao-de-valores/'))."'>Continuar</a></div>";
                echo "</div>";
                echo "</div>";
                exit;
            }
            catch (Exception $e)
            {
                mysqli_rollback($link);

                echo "<div class='ui-card'>";
                echo "<p><strong>Falha na importação:</strong> ".htmlspecialchars($e->getMessage())."</p>";
                echo "<div class='ui-actions'><a class='ui-btn' href='".esc_url(get_permalink())."'>Voltar</a></div>";
                echo "</div>";
                echo "</div>";
                exit;
            }
        }
        else
        {
            echo "<div class='ui-card'><p><strong>Estado inválido.</strong></p>";
            voltar_atras();
            echo "</div></div>";
            exit;
        }

        echo "</div>";
    }
    else
    {
        echo "<p>Não tem autorização para aceder a esta página</p>";
    }
}
else
{
    echo "<p>Não tem autorização para aceder a esta página</p>";
}
?>
