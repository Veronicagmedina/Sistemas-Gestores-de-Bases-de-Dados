<?php //veronica
require_once("custom/php/common.php");
echo '<link rel="stylesheet" href="' . get_site_url() . '/custom/css/veronica.css">';


if (is_user_logged_in())
{
    if (current_user_can("manage_records"))
    {
        echo "<div class='admin-ui'>";


        if (!isset($_REQUEST["estado"]))
        {
            $query_child = "
               SELECT id, name, birth_date, tutor_name, tutor_phone, tutor_email
               FROM child ORDER BY name ASC";


            $result_child = mysqli_query($link, $query_child);


            echo "<div class='ui-card'>";


            if (mysqli_num_rows($result_child) > 0)
            {
                echo "<div class='ui-table-wrap'>";
                echo "
                   <table class='ui-table'>
                       <thead>
                           <tr>
                               <th><strong>Nome</strong></th>
                               <th><strong>Data de Nascimento</strong></th>
                               <th><strong>Enc. de Educação</strong></th>
                               <th><strong>Telefone do Enc.</strong></th>
                               <th><strong>E-mail</strong></th>
                               <th><strong>Ação</strong></th>
                               <th><strong>Registos</strong></th>
                           </tr>
                       </thead>
                       <tbody>
                ";


                while ($crianca = mysqli_fetch_assoc($result_child))
                {
                    $query_subitens_child="SELECT DISTICT subitem.name AS nome_subitem
                    FROM subitem, value
                    WHERE value.subitem_id=subitem.id
                    AND value.child_id={$crianca['id']}";

                    $result_subitens_child=mysqli_query($link,$query_subitens_child);
                    $subitens_child=[];
                    while($sub=mysqli_fetch_assoc($result_subitens_child)){
                        $subitens_child[]=$sub['nome_subitem'];
                    }
                    echo"<tr>";
                    echo"<td>";
                    echo htmlspecialchars($crianca['name']);

                    if (!empty($subitens_child)){
                        echo "[(" . htmlspecialchars(implode(",", $subitens_child)) . ")]";
                    }

                    echo "</td>";


                    echo "
                      
                       <td>{$crianca['birth_date']}</td>
                       <td>{$crianca['tutor_name']}</td>
                       <td>{$crianca['tutor_phone']}</td>
                       <td>{$crianca['tutor_email']}</td>
                       <td class='cell-actions'>
                           <a href='gestao-de-registos?estado=editar&child_id={$crianca['id']}'>[editar]</a>
                           <a href='gestao-de-registos?estado=apagar&child_id={$crianca['id']}'>[apagar]</a>
                       </td>
                       <td>";


                    $query_registo = "SELECT value.id,
                                             value.value,
                                             value.date,
                                             value.producer,
                                             subitem.name AS subitem_name,
                                             item.name    AS item_name
                                      FROM value
                                      JOIN subitem ON value.subitem_id = subitem.id
                                      JOIN item    ON subitem.item_id = item.id
                                      WHERE value.child_id = {$crianca['id']}
                                      ORDER BY item.name ASC,
                                               value.date ASC,
                                               value.producer ASC,
                                               subitem.name ASC,
                                               value.id ASC";


                    $result_registo = mysqli_query($link, $query_registo);


                    if (mysqli_num_rows($result_registo) > 0)
                    {
                        $current_item         = null;
                        $current_date         = null;
                        $current_producer     = null;
                        $valores_linha        = [];
                        $group_first_value_id = null;


                        while ($registo = mysqli_fetch_assoc($result_registo))
                        {
                            $item_name = strtoupper($registo['item_name']);
                            $date      = substr($registo['date'], 0, 10);
                            $producer  = $registo['producer'];


                            if ($item_name !== $current_item)
                            {
                                if ($current_item !== null && !empty($valores_linha))
                                {
                                    $produtor_mostrado = ($current_producer !== '') ? $current_producer : '';
                                    $editar_link = "gestao-de-registos?estado=editar_registo&child_id={$crianca['id']}&grupo_id={$group_first_value_id}";
                                    $apagar_link = "gestao-de-registos?estado=apagar_registo&child_id={$crianca['id']}&grupo_id={$group_first_value_id}";


                                    echo "<span class='cell-actions'>
                                            <a href='$editar_link'>[editar]</a>
                                            <a href='$apagar_link'>[apagar]</a>
                                          </span> - "
                                        . "<span style='font-weight: bold;'>{$current_date}</span> ({$produtor_mostrado}) - "
                                        . implode("; ", $valores_linha) . "<br>";


                                    $valores_linha        = [];
                                    $group_first_value_id = null;
                                }


                                if ($current_item !== null)
                                {
                                    echo "<br>";
                                }


                                echo "<b>{$item_name}:</b><br>";


                                $current_item     = $item_name;
                                $current_date     = null;
                                $current_producer = null;
                            }


                            if ($date !== $current_date || $producer !== $current_producer)
                            {
                                if (!empty($valores_linha))
                                {
                                    $produtor_mostrado = ($current_producer !== '') ? $current_producer : '';
                                    $editar_link = "gestao-de-registos?estado=editar_registo&child_id={$crianca['id']}&grupo_id={$group_first_value_id}";
                                    $apagar_link = "gestao-de-registos?estado=apagar_registo&child_id={$crianca['id']}&grupo_id={$group_first_value_id}";


                                    echo "<span class='cell-actions'>
                                            <a href='$editar_link'>[editar]</a>
                                            <a href='$apagar_link'>[apagar]</a>
                                          </span> - "
                                        . "<span style='font-weight: bold;'>{$current_date}</span> ({$produtor_mostrado}) - "
                                        . implode("; ", $valores_linha) . "<br>";
                                }


                                $current_date         = $date;
                                $current_producer     = $producer;
                                $valores_linha        = [];
                                $group_first_value_id = $registo['id'];
                            }


                            $subitem = "<span style='font-weight: bold;'>{$registo['subitem_name']}</span>";
                            $valor   = $registo['value'];
                            $valores_linha[] = "{$subitem} ({$valor})";
                        }


                        if ($current_item !== null && !empty($valores_linha))
                        {
                            $produtor_mostrado = ($current_producer !== '') ? $current_producer : '';
                            $editar_link = "gestao-de-registos?estado=editar_registo&child_id={$crianca['id']}&grupo_id={$group_first_value_id}";
                            $apagar_link = "gestao-de-registos?estado=apagar_registo&child_id={$crianca['id']}&grupo_id={$group_first_value_id}";


                            echo "<span class='cell-actions'>
                                    <a href='$editar_link'>[editar]</a>
                                    <a href='$apagar_link'>[apagar]</a>
                                  </span> - "
                                . "<span style='font-weight: bold;'>{$current_date}</span> ({$produtor_mostrado}) - "
                                . implode("; ", $valores_linha) . "<br>";
                        }
                    }
                    else
                    {
                        echo "Sem registos.";
                    }


                    echo "</td></tr>";
                }


                echo "</tbody></table></div>";
            }
            else
            {
                echo "<p>Não há crianças.</p>";
            }


            echo "</div>";


            echo "<div class='ui-card'>
        <h3>Dados de registo - introdução</h3>
        <p class='ui-required-note'><span class='ui-required-asterisk'>*</span> Obrigatório</p>
        <form class='ui-form' action='' method='POST'>


          <div class='ui-field'>
            <label class='ui-label'><strong>Nome completo:<span class='ui-required-asterisk'>*</span></strong></label>
            <input class='ui-input' type='text' name='nomeCompleto'>
          </div>


          <div class='ui-field'>
            <label class='ui-label'><strong>Data de nascimento (AAAA-MM-DD):<span class='ui-required-asterisk'>*</span></strong></label>
            <input class='ui-input' type='date' name='dataNascimento'>
          </div>


          <div class='ui-field'>
            <label class='ui-label'><strong>Nome completo do encarregado de educação:<span class='ui-required-asterisk'>*</span></strong></label>
            <input class='ui-input' type='text' name='nomeCompletoEncarregado'>
          </div>


          <div class='ui-field'>
            <label class='ui-label'><strong>Telefone do encarregado de educação (9 dígitos):<span class='ui-required-asterisk'>*</span></strong></label>
            <input class='ui-input' type='text' name='telefoneEncarregado'>
          </div>


          <div class='ui-field'>
            <label class='ui-label'><strong>Endereço de e-mail do tutor (opcional):</strong></label>
            <input class='ui-input' type='email' name='email'>
          </div>


            <input type='hidden' name='estado' value='validar'>


                      <div class='ui-actions'>
                        <input class='ui-btn' type='submit' value='Submeter'>
                      </div>


                    </form>
                  </div>";
        }
        elseif ($_REQUEST["estado"] === "validar")
        {
            $mensagem_erro = [];
            $dados = [
                "nomeCompleto" => $_POST["nomeCompleto"],
                "dataNascimento" => $_POST["dataNascimento"],
                "nomeCompletoEncarregado" => $_POST["nomeCompletoEncarregado"],
                "telefoneEncarregado" => $_POST["telefoneEncarregado"],
                "email" => $_POST["email"] ?? null
            ];


            if (empty($dados["nomeCompleto"]) || !preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ\s]+$/", $dados["nomeCompleto"]))
            {
                $mensagem_erro[] = "Nome completo é um campo obrigatório.";
            }
            if (empty($dados["dataNascimento"]) || !preg_match("/^\d{4}-\d{2}-\d{2}$/", $dados["dataNascimento"]))
            {
                $mensagem_erro[] = "Data de nascimento é um campo obrigatório.";
            }
            if (empty($dados["nomeCompletoEncarregado"]))
            {
                $mensagem_erro[] = "Nome do encarregado de educação é um campo obrigatório.";
            }
            if (empty($dados["telefoneEncarregado"]) || !preg_match("/^9\d{8}$/", $dados["telefoneEncarregado"]))
            {
                $mensagem_erro[] = "Telefone é um campo obrigatório de 9 dígitos.";
            }


            $email = trim($dados["email"]);


            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))
            {
                $mensagem_erro[] = "O endereço de e-mail do tutor não é válido.";
            }


            echo "<div class='ui-card'><h3>Dados de registo - validação</h3>";


            if ($mensagem_erro)
            {
                echo "<p>Ocorreram os seguintes erros:</p><ul>";
                foreach ($mensagem_erro as $erro)
                {
                    echo "<li>$erro</li>";
                }
                echo "</ul>";
                echo "<br>";
                voltar_atras();
                echo "</div>";
                exit;
            }
            else
            {
                echo "<p>Está prestes a inserir os dados abaixo na base de dados. Confirma que os dados estão corretos?</p><ul>";
                foreach ($dados as $campo => $valor)
                {
                    echo "<li><strong>" . ucfirst($campo) . ":</strong> " . htmlspecialchars($valor) . "</li>";
                }
                echo "</ul>
                   <form class='ui-form' method='POST'>";


                foreach ($dados as $campo => $valor)
                {
                    echo "<input type='hidden' name='$campo' value='" . htmlspecialchars($valor) . "'>";
                }


                echo "
                       <input type='hidden' name='estado' value='inserir'>
                       <div class='ui-actions'>
                         <input class='ui-btn' type='submit' value='Confirmar'>
                       </div>
                   </form>";


                echo "<br>";
                voltar_atras();
                echo "</div>";
                exit;
            }
        }
        elseif ($_REQUEST["estado"] === "inserir")
        {
            $query = sprintf(
                "INSERT INTO `child` (name, birth_date, tutor_name, tutor_phone, tutor_email)
               VALUES ('%s', '%s', '%s', '%s', '%s')",
                mysqli_real_escape_string($link, $_POST['nomeCompleto']),
                mysqli_real_escape_string($link, $_POST['dataNascimento']),
                mysqli_real_escape_string($link, $_POST['nomeCompletoEncarregado']),
                mysqli_real_escape_string($link, $_POST['telefoneEncarregado']),
                mysqli_real_escape_string($link, $_POST['email'])
            );


            echo "<div class='ui-card'>";


            if (mysqli_query($link, $query))
            {
                echo "<h3>Dados de registo - inserção</h3>
                      <p>Inseriu os dados de registo com sucesso.</p>
                      <div class='ui-actions'>
                        <a class='ui-btn' href='./'>Continuar</a>
                      </div>";
            }
            else
            {
                echo "<p>Erro ao inserir dados: " . mysqli_error($link) . "</p>";
                echo "<br>";
                voltar_atras();
                echo "</div>";
                exit;
            }


            echo "</div>";
        }


        echo "</div>";
    }
    else
    {
        echo "<p>Não tem autorização para aceder a esta página.</p>";
    }
}
?>
