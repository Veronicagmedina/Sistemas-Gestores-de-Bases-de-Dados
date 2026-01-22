<?php
require_once("custom/php/common.php");

echo '<link rel="stylesheet" href="'.get_site_url().'/custom/css/rosa.css">
    <script src="'.get_site_url().'/custom/js/rosa.js" defer></script>';

if (!is_user_logged_in() || !current_user_can('insert_values')) {     //se os dois não está true - não avança
    echo "Não tem autorização para aceder a esta página";
    exit;
} else {
    echo "<h1></h1>";

    switch ($_REQUEST['estado'] ?? null) {
        case 0:
            //0 para a edicao não cair no default
            echo '<h3>Inserção de valores - criança - procurar</h3>';
            echo "Introduza um dos nomes da criança a encontrar e/ou a data de nascimento dela: <br>";
            echo '<form method="get" action="">';
            echo '<br>';
            echo '<label for="nome">Nome:</label>';
            echo '<input type="text" name="nome">';
            echo '<br>';
            echo '<label for="nome">Data de nascimento:    (no formato AAAA-MM-DD)</label>';
            echo '<input type="date" id="data" name="data" format="yyyy-mm-dd">';
            echo '<br>';
            echo '<input type="hidden" name="estado" value="escolher_crianca"/>';
            echo '<input type="submit" value="Submeter">';
            echo '</form>';
            break;

        case 'escolher_crianca':
            echo '<h3>Inserção de valores - criança - escolher</h3>';

            $nome = $_REQUEST['nome'];
            $data = $_REQUEST['data'];
            $nome_data = [];

            // 4 casos: tem nada, 
            // WHERE name AND birth_date
            //........
            if (empty($nome) && empty($data)) {
                echo "Procura inválida. Todas as crianças listadas: <br>";

                $sql_lista_tudo = "SELECT id, name, birth_date
                                FROM child
                                ORDER BY name";

                $result_lista_tudo = mysqli_query($link, $sql_lista_tudo);
                if (!$result_lista_tudo) {
                    die("Erro SQL: " . mysqli_error($link));
                }

                while ($row = mysqli_fetch_assoc($result_lista_tudo)) {
                    echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                    echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                }
                voltar_atras();
                break;
            }

            // tem tudo, 
            // WHERE name = 'Paulo' AND birth_date = '2020-12-09'
            //Paulo (2020-12-09)
            if (!empty($nome) && !empty($data)) {

                $sql_nome_data = "SELECT id, name, birth_date
                            FROM child
                            WHERE name = '$nome'
                            AND birth_date = '$data'
                            ORDER BY name";

                $result_nome_data = mysqli_query($link, $sql_nome_data);
                if (!$result_nome_data) {
                    die("Erro SQL: " . mysqli_error($link));
                }

                if (mysqli_num_rows($result_nome_data) > 0) {
                    while ($row = mysqli_fetch_assoc($result_nome_data)) {
                        echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                        echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                    }
                } 
                else {
                    echo "Essa combinação de nome e data não existe. Lista de todas as crianças:<br><br>";
                    
                    $sql_lista_tudo = "SELECT id, name, birth_date
                                    FROM child
                                    ORDER BY name";
                    $result_lista_tudo = mysqli_query($link, $sql_lista_tudo);
                    
                    while ($row = mysqli_fetch_assoc($result_lista_tudo)) {
                        echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                        echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                    }
                }
                voltar_atras();
                break;
            }

            //tem nome, 
            // WHERE birth_date = '2020-12-09'
            //Paulo (2020-12-09)
            //Paulo (2020-11-05)
            if (!empty($nome)) {
                $sql_nome = "SELECT id, name, birth_date
                            FROM child
                            WHERE name LIKE '%$nome%'
                            ORDER BY name";
                $result_nome = mysqli_query($link, $sql_nome);

                if (!$result_nome) {
                    die("Erro SQL: " . mysqli_error($link));
                }

                if (mysqli_num_rows($result_nome) > 0) {
                    while ($row = mysqli_fetch_assoc($result_nome)) {
                        echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                        echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                    }
                } 
                else {
                    echo "Esse nome não existe. Lista de todas as crianças:<br><br>";
                    
                    $sql_lista_tudo = "SELECT id, name, birth_date
                                    FROM child
                                    ORDER BY name";
                    $result_lista_tudo = mysqli_query($link, $sql_lista_tudo);
                    
                    while ($row = mysqli_fetch_assoc($result_lista_tudo)) {
                        echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                        echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                    }
                }
                voltar_atras();
                break;
            }

            //tem data, 
            // WHERE birth_date = '2020-12-09'
            //Paulo (2020-12-09)
            //tomas (2020-12-09)
            if (!empty($data)) {
                $sql_data = "SELECT id, name, birth_date
                            FROM child
                            WHERE birth_date = '$data'
                            ORDER BY name";

                $result_data = mysqli_query($link, $sql_data);
                if (!$result_data) {
                    die("Erro SQL: " . mysqli_error($link));
                }

                if (mysqli_num_rows($result_data) > 0) {
                    while ($row = mysqli_fetch_assoc($result_data)) {
                        echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                        echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                    }
                } 
                else {
                    echo "Essa data não está associada a nenhuma criança. Lista de todas as crianças:<br><br>";
                    
                    $sql_lista_tudo = "SELECT id, name, birth_date
                                    FROM child
                                    ORDER BY name";
                    $result_lista_tudo = mysqli_query($link, $sql_lista_tudo);
                    
                    while ($row = mysqli_fetch_assoc($result_lista_tudo)) {
                        echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $row['id'] . '">';
                        echo $row['name'] . ' (' . $row['birth_date'] . ')</a><br>';
                    }
                }
                voltar_atras();
                break;
            }

            voltar_atras();
            break;
        case 'escolher_item':
            //var_dump($_SESSION);
            // array(5) { 
            //     ["child_id"]=> string(2) "23" 
            //     ["item_id"]=> string(1) "2" 
            //     ["item_type_id"]=> string(1) "2" 
            //     ["item_name"]=> string(6) "cabelo" 
            //     ["dados_user"]=> array(1) { 
            //         ["cab-69-grossura"]=> NULL 
            //         } 
            // }
            echo '<h3>Inserção de valores - escolher item</h3>';

            $_SESSION['child_id'] = $_REQUEST['crianca'];

            // $query = "SELECT item_type.name ,item_type.id 
            //               FROM item_type, subitem
            //               WHERE subitem.state = 'active'";
            $query = "SELECT DISTINCT item_type.name, item_type.id
                        FROM item_type
                        INNER JOIN item
                        ON item.item_type_id = item_type.id
                        INNER JOIN subitem
                        ON subitem.item_id = item.id
                        WHERE subitem.state = 'active'
                        ORDER BY item_type.id ASC";
            $result_query = mysqli_query($link, $query);

            if (!$result_query) {
                die("Erro SQL: " . mysqli_error($link));
            }

            if (mysqli_num_rows($result_query) > 0) {

                while ($row = mysqli_fetch_assoc($result_query)) {

                    // iten com pelo menos 1 subitem - senão não devolve nada
                    $query_item = "SELECT DISTINCT item.name, item.id
                                    FROM item, subitem
                                    WHERE subitem.item_id = item.id
                                    AND item_type_id = " . $row['id'];

                    $result_item = mysqli_query($link, $query_item);

                    if (!$result_item) {
                        die("Erro SQL: " . mysqli_error($link));
                    }

                    // itenns deste item_type
                    if (mysqli_num_rows($result_item) > 0) {
                        //dado_de_crianca
                        echo '<strong> ' . $row['name'] . ' </strong>';
                        // medidas´
                        // cabelo
                        while ($row_i = mysqli_fetch_assoc($result_item)) {
                            echo '<dd>[<a class="normal" href="' . $current_page . '?estado=introducao&item='
                                . $row_i['id'] . '">'
                                . $row_i['name']
                                . '</a>]</dd><br>';
                        }

                        echo "</dl>";
                    }
                }
            }
            echo "<br>";
            voltar_atras();
            break;

        case 'introducao':
            //var_dump($_SESSION);
            // array(5) { 
            //     ["child_id"]=> string(2) "23" 
            //     ["item_id"]=> string(1) "2" 
            //     ["item_type_id"]=> string(1) "2" 
            //     ["item_name"]=> string(6) "cabelo" 
            //     ["dados_user"]=> array(1) { 
            //         ["cab-69-grossura"]=> NULL 
            //         } 
            // }

            $item_id = $_REQUEST['item'];
            $_SESSION["item_id"] = $item_id;
            $_SESSION["item_type_id"] = $_REQUEST['item'];

            $sql_intro = "SELECT item.name, item.item_type_id AS item_type_id 
                                FROM item 
                                INNER JOIN item_type 
                                ON item.item_type_id = item_type.id 
                                INNER JOIN subitem
                                ON subitem.item_id = unit_type_id
                                WHERE item.id = " . $item_id;
            //  nome
            //id

            // INNER JOIN item com item_type: 
            // dado_de_crianca (item_type)
            //[medidas] (item)
            //[cabelo] (item)
            // diagnostico
            // INNER JOIN value.subitem_id com subitem_unit_type.name: 
            // cor - null
            // comprimento - cm
            // textura - null
            // INNER JOIN subitem.item_id com unit_type_id: 
            // cor - null
            // comprimento - cm
            // textura - null

            $result_intro = mysqli_query($link, $sql_intro);

            if (!$result_intro) {
                die("Erro SQL: " . mysqli_error($link));
            }
            if (mysqli_num_rows($result_intro) > 0) {
                $row_intro = mysqli_fetch_assoc($result_intro);
                
                // medidas
                $_SESSION["item_name"] = $row_intro['name'];

                //med-2-peso
                // $item_type_id = $row_intro['item_type_id'];
                $_SESSION["item_type_id"] = $row_intro['item_type_id'];

                echo '<h3>Inserção de valores - introdução de valores para o item: ' . $row_intro['name'] . '</h3>';

                $query_subitens = "SELECT *
                                    FROM subitem
                                    WHERE subitem.item_id = " . $item_id . "
                                    AND subitem.state = 'active'
                                    ORDER BY form_field_order";
                $result_subitens = mysqli_query($link, $query_subitens);

                if (!$result_subitens) {
                    die("Erro SQL: " . mysqli_error($link));
                }

                //forms fica todo aqui dentro
                if (mysqli_num_rows($result_subitens) > 0) {

                    $item_id = $_SESSION['item_id'];
                    $item_type_id = $_SESSION['item_type_id'];
                    echo '<form method="POST" name="item_type_' . $item_type_id . '_item_' . $item_id . '" action="' . $current_page . '?estado=validar&item=' . $item_id . '">';

                    echo '<h3><strong><span class="obrigatorio-text">* Obrigatório</span></strong></h3>';

                    while ($row_subitens = mysqli_fetch_assoc($result_subitens)) { //verificacao item co valor 
                        // -------------- DEBUGG:.  --------------
                        // [id] => 5
                        // [name] => tipo de fio
                        // [item_id] => 2
                        // [value_type] => enum
                        // [form_field_name] => cab-5-tipo_de_fio
                        // [form_field_type] => checkbox
                        // [unit_type_id] => 
                        // [form_field_order] => 2
                        // [mandatory] => 1
                        // [state] => active                        
                        // -------------- .:DEBUGG --------------

                        echo '<label><strong>' . $row_subitens['name'];
                        if ($row_subitens['mandatory'] == 1) {
                            echo ' <span class="obrigatorio-text">*</span>';
                        }
                        echo ':</strong></label><br>';

                        $field_name = $row_subitens['form_field_name']; //if-content 
                        $field_type = $row_subitens['form_field_type']; //M - textarea / radio / checkbox / selectbox
                        $form_field_type = $row_subitens['value_type']; // - text / bool / int / double / enum

                        $unit_id = $row_subitens['unit_type_id'];
                        // se unit NULL - n tem unidade
                        // c valor - vai buscar à tabela

                        $unit_name = null;

                        if (!empty($unit_id)){
                            $sql_unit = "SELECT name 
                                        FROM subitem_unit_type 
                                        WHERE id = $unit_id";
                            $res_unit = mysqli_query($link, $sql_unit);

                            if ($res_unit && mysqli_num_rows($res_unit) === 1){
                                $row_unit = mysqli_fetch_assoc($res_unit);
                                $unit_name = $row_unit['name'];
                            }
                        }

                        // TEXT
                        if ($form_field_type == 'text') {
                            if ($field_type == 'textarea') {
                                echo '<textarea name="' . $field_name . '" rows="4" cols="40"></textarea>';
                            } else {
                                echo '<input type="text" name="' . $field_name . '">';
                                if ($unit_name) {
                                    echo " <span class='unit-label'>{$unit_name}</span>";
                                }
                            }
                        }

                        // BOOL
                        else if ($form_field_type == 'bool') {
                            echo '<input type="radio" name="' . $field_name . '" value="1"> Sim ';
                            echo '<input type="radio" name="' . $field_name . '" value="0"> Não ';
                        }

                        // INT
                        else if ($form_field_type == 'int') {
                            echo '<input type="text" name="' . $field_name . '">';
                            if ($unit_name) {
                                echo " <span class='unit-label'>{$unit_name}</span>";
                            }
                        }

                        // DOUBLE
                        else if ($form_field_type == 'double') {
                            echo '<input type="text" name="' . $field_name . '">';
                            if ($unit_name) {
                                echo " <span class='unit-label'>{$unit_name}</span>";
                            }
                        }

                        // ENUM
                        // adicionei valores ao subitem_id 76 - 
                        //86 - usui, karuna, ..
                        //88 - foorte, fraco, moderado
                        ///116 - utiliza, n utiliza, as vezes
                        //118 - sentado, deitado, de pé, misto
                        //95 - pe junto, alternado,,
                        //96 - nunca, as vezes,,,
                        else if ($form_field_type == 'enum') {
                            //para o tipo enum apresentar um input do tipo radio, checkbox ou selectbox 
                            // (conforme o tipo de campo especificado na BD no atributo form_field_type) em que as opções são obtidas 
                            // através de uma query à tabela subitem_allowed_value

                            $query_enum = "SELECT *
                                                    FROM subitem_allowed_value
                                                    WHERE subitem_id = " . $row_subitens['id'] . "
                                                    AND state = 'active'";
                            $result_enum = mysqli_query($link, $query_enum);

                            if (!$result_enum) {
                                die("Erro SQL: " . mysqli_error($link));
                            }

                            if (mysqli_num_rows($result_enum) > 0) {
                                // RADIO
                                if ($field_type == 'radio') {
                                    while ($row_enum = mysqli_fetch_assoc($result_enum)) {
                                        echo '<input type="radio" name="' . $field_name . '" value="' . $row_enum['id'] . '"> ' . $row_enum['value'] . '<br>';
                                    }
                                }
                                // CHECKBOX
                                elseif ($field_type == 'checkbox') {
                                    while ($row_enum = mysqli_fetch_assoc($result_enum)) {
                                        echo '<input type="checkbox" name="' . $field_name . '[]" value="' . $row_enum['id'] . '"> ' . $row_enum['value'] . '<br>';
                                    }
                                }
                                // SELECTBOX
                                elseif ($field_type == 'selectbox') {
                                    echo '<select name="' . $field_name . '" class="placeholder-text">';
                                    echo '<option value=""> -- Selecione -- </option>';
                                    while ($row_enum = mysqli_fetch_assoc($result_enum)) {
                                        echo '<option value="' . $row_enum['id'] . '">' . $row_enum['value'] . '</option>';
                                    }
                                    echo '</select>';
                                } else {
                                    echo 'Erro: *enum* display type não reconhecido (' . $field_type . ')<br>';
                                }
                            }
                        }
                        // OUTRO CASO QUALQUER
                        else {
                            echo 'Erro: *form_field_type* não reconhecido (' . $form_field_type . ')';
                            echo '<br>';
                            echo "<pre>";
                            print_r($row_subitens);
                            echo "</pre>";
                            echo '<br>';
                        }
                        echo '<br><br>';
                    }

                    // hidden
                    echo '<input type="hidden" name="estado" value="validar">';

                    //Submit
                    echo '<input type="submit" value="SUBMeTeR">';
                    echo '</form>';
                } else {
                    echo '<strong> Item não encontrado </strong>';
                    echo '<br>';
                }
            }
            voltar_atras();
            break;

        case 'validar':
            // (ex.: ["cab-5-tipo_de_fio"] => "valor")
            // Se vazio, verificar HTML do form (talvez <form> não fechado ou erro de sintaxe).

            // ATRIBUIR VARIAVEIS SESSÃO
            //$item_name = $_SESSION["item_name"];
            //$_SESSION["item_name"] = $_REQUEST['item'];

            $item_id = $_SESSION["item_id"];
            //$_SESSION["item_id"] = $_REQUEST['item'];

            $item_type_id = $_SESSION["item_type_id"];
            //$_SESSION["item_type_id"] = $_REQUEST['item'];

            // VARIAVEUS PARA O *Obrigatorio
            $erros = [];
            $_SESSION['dados_user'] = [];
            $dados_user = []; // dados qué suposto o user ver (variaveis temporarias stuff)

            // RECEBER NOME + TIPO (DADOS DO case 'introducao':)
            $sql_validar = "SELECT item.name, item.item_type_id AS item_type_id
                                    FROM item 
                                    INNER JOIN item_type 
                                    ON item.item_type_id = item_type.id 
                                    WHERE item.id = " . $item_id;
            //  nome
            //id
            $result_validar = mysqli_query($link, $sql_validar);

            if (!$result_validar) {
                die("Erro SQL: " . mysqli_error($link));
            }
            if (mysqli_num_rows($result_validar) > 0) {
                $row_validar = mysqli_fetch_assoc($result_validar);
                //ATAULIZAÇAO VARIAVEIS SESSÃO COM DADOS DA QUERY
                $item_name = $row_validar['name']; //-> para cabelo
                //$item_type_id = $row_validar['item_type_id'];

                //$item_name = $_SESSION["item_name"];
                //$item_type_id = $_SESSION["item_type_id"];

                echo '<h3>Inserção de valores - validar para o item: ' . $item_name . '</h3>';
                // BUSCAR SUBITESN (DADOS DO case 'introducao':)
                $query_subitens_2 = "SELECT *
                                            FROM subitem
                                            WHERE subitem.item_id = " . $item_id . "
                                            AND subitem.state = 'active'
                                            ORDER BY form_field_order";
                $result_subitens_2 = mysqli_query($link, $query_subitens_2);

                if (!$result_subitens_2) {
                    die("Erro SQL: " . mysqli_error($link));
                }
                //LOOP DA VALIDAÇÃO DOS SUBITENS
                while ($subitem = mysqli_fetch_assoc($result_subitens_2)) {
                    //-----------------Variaveus not so temporarias-----------------
                    $value_type = $subitem['value_type']; // text / bool / int / double / enum
                    $mandatory = $subitem['mandatory']; // 1 or 0
                    $subitem_id = $subitem['id'];
                    $subitem_name = $subitem['name'];
                    $label_nome = $subitem['name'];
                    $tipo_valor = $subitem['value_type'];
                    //tbu
                    $field_name = $subitem['form_field_name'];
                    //--------------------------------------------------------------

                    // Valores recebidos
                    $value_recebido = $_POST[$field_name] ?? null;
                    // ?? NULL -> porque pode ser nao preenchido ou um array( checkbox)
                    $erro_encontrado = false; // Flag de erro para o campo atual

                    // Lógica para verificar valor esta vazio
                    $value_vazio = (is_null($value_recebido) || $value_recebido === '' || (is_array($value_recebido) && empty($value_recebido)));
                    // validar cada subitem
                    if ($item_id != null) {
                        //echo "O campo '" . $subitem_name . "' foi preenchido corretamente.";
                        //echo '-> ' . $subitem_name;
                        // validações para text, bools, etc

                        // vai verificar *obrigatório
                        if (is_array($value_recebido)) {
                            // array 
                            if (empty($value_recebido)) {
                                echo "(Array Vazio).";
                            }
                        } else {
                            // campo string ou nulo (ex: input de texto, radio, select)
                            if ($value_recebido === null || $value_recebido === '') {
                                error_log("DEBUG: Field '{$field_name}' is null or empty string");
                            }
                        }

                        // responde a valor vazio - se for obrigatorio
                        if ($mandatory == 1 && $value_vazio) {
                            $erros[] = "O campo '" . $label_nome . "' é obrigatório.";
                            $erro_encontrado = true;
                            continue;
                        }
                        // responde a valor vazio - se NÃO for obrigatorio
                        if (!$mandatory && $value_vazio) {
                            $_SESSION['dados_user'][$field_name] = null;
                            $dados_user[$label_nome] = 'NULL';
                            continue;
                        }

                        // VARIAVEIS TEMPORARIAS
                        $valor_final_sessao = $value_recebido; // o que vai para a DB
                        $valor_final_user = $value_recebido; // o que o user lê

                        // validações um a um
                        switch ($value_type) {
                            case 'int':
                                if (!filter_var($value_recebido, FILTER_VALIDATE_INT) && $value_recebido !== '0') {
                                    $erros[] = "O campo '" . $label_nome . "' tem de ser um número inteiro.";
                                    $erro_encontrado = true;
                                } else {
                                    $valor_final_sessao = (int) $value_recebido;
                                }
                                break;

                            case 'double':
                                $valor_limpo = str_replace(',', '.', $value_recebido);
                                if (!is_numeric($valor_limpo)) {
                                    $erros[] = "O campo '" . $label_nome . "' tem de ser um número decimal.";
                                    $erro_encontrado = true;
                                } else {
                                    $valor_final_sessao = (float) $valor_limpo;
                                    $valor_final_user = $valor_limpo;
                                }
                                break;

                            case 'bool':
                                if ($value_recebido !== '0' && $value_recebido !== '1') {
                                    $erros[] = "Valor inválido para o campo '" . $label_nome . "'.";
                                    $erro_encontrado = true;
                                } else {
                                    $valor_final_user = ($value_recebido == '1') ? 'Sim' : 'Não';
                                }
                                break;

                            case 'text':
                                //tem de string antes de passar para mysqli_real_escape_string
                                $valor_seguro = (string) $value_recebido;
                                $valor_final_sessao = mysqli_real_escape_string($link, $valor_seguro);
                                $valor_final_user = htmlspecialchars($valor_seguro);
                                // senão Deprecated....
                                break;

                            case 'enum':
                                $ids_para_validar = is_array($value_recebido) ? $value_recebido : [$value_recebido];
                                $nomes_validos = [];

                                foreach ($ids_para_validar as $id_val) {
                                    $id_safe = (int) $id_val;

                                    $sql_check = "SELECT value FROM subitem_allowed_value 
                                                    WHERE id = $id_safe 
                                                    AND subitem_id = $subitem_id 
                                                    AND state = 'active'";
                                    $res_check = mysqli_query($link, $sql_check);

                                    if (!$res_check || mysqli_num_rows($res_check) == 0) {
                                        $erros[] = "Opção inválida selecionada no campo '" . $label_nome . "'.";
                                        $erro_encontrado = true;
                                        break;
                                    }
                                    $row_val = mysqli_fetch_assoc($res_check);
                                    $nomes_validos[] = $row_val['value'];
                                }
                                if (!$erro_encontrado) {
                                    $valor_final_user = implode(", ", $nomes_validos);
                                    // isto vai guardar dois tipos ->> caso hajam mais que um valores no checkbox
                                    $valor_final_sessao = $value_recebido;
                                }
                                break;

                            default:
                                $erros[] = "Tipo de valor desconhecido para o campo '" . $label_nome . "'.";
                                $erro_encontrado = true;
                                break;
                        } // FIM SWITCH

                        // guardar dados sessão
                        if (!$erro_encontrado) {
                            $_SESSION['dados_user'][$field_name] = $valor_final_sessao;
                            $dados_user[$label_nome] = $valor_final_user;
                        }
                    }
                } // FIM WHILE

                if (!empty($erros)) {
                    // --- EM CASO DE ERRO ---
                    //unset($_SESSION['dados_a_inserir']);
                    echo '<h3> Foram encontrados os seguintes erros: </h3>';
                    foreach ($erros as $erro) {
                        echo '<strong> -> </strong>' . $erro . "<br>";
                    }
                    //echo 'Erro ao validar: ' . $item_name . " (" . $item_id . ") não definido.";
                    echo "<br><br>";
                    voltar_atras();
                    break;
                } else {
                    // --- EM CASO DE SUCESSO ---
                    echo "<h4>Dados a Inserir:</h4>";
                    echo "<ul>";
                    foreach ($dados_user as $campo => $value) {
                        echo "<li><strong>" . $campo . "</strong>: " . $value . "</li>";
                    }
                    echo "</ul>";

                    //echo '<hr>';
                    //echo '<form action="' . $current_page . '" method="POST">';
                    //echo '<form method="POST" name="confirmar_insercao_item_type_' . $item_type_id . '_item_' . $item_id . '" action="' . $current_page . '?estado=inserir&item=' . $item_id . '">';
                    echo '<form action="' . $current_page . '?estado=inserir&item=' . $item_id . '" method="POST">';
                    echo '<input type="hidden" name="estado" value="inserir">';
                    echo "<h3><strong>Estamos prestes a inserir os dados abaixo na base de dados. </strong></h3>";
                    echo "<h3><strong>Confirma que os dados estão corretos e pretende submeter os mesmos?</strong></h3>";
                    echo '<input type="submit" value="SUbMETER">';
                    echo '</form>';
                    voltar_atras();
                }
            } else { // item não existe
                echo '<p class="error-message>Erro: O Item com ID ' . $item_id . ' não foi encontrado na base de dados.</p>';
                voltar_atras();
            }
            break;

        case 'inserir':

            $item_name = $_SESSION["item_name"];
            $child_id = $_SESSION["child_id"];
            $dados_user = $_SESSION['dados_user'];

            echo '<h3>Inserção de valores - ' . $item_name . ' - inserção</h3>';

            //$producer =$_SESSION['producer'];
            $current_user = wp_get_current_user();
            $producer = $current_user->user_login;

            // valibação wannabe - para que a db só insiri apenas o nome do meu producer 
            if (empty($producer)) {
                echo '<p class="error-message">Erro: é necessária autenticação.</p>';
                voltar_atras();
                break;
            }

            // extremo, baixa, ondulado
            //$value = $_REQUEST['value'];
            //$value = $_SESSION["value"];

            $date = date('Y-m-d');
            // isto é preciso?
            //$_SESSION["date"] = $date;

            $time = date('H:i:s');
            // isto é preciso?
            //$_SESSION['time'] = $time;

            $sucesso = true;
            //vai guarda id do primeiro inserido
            $primeiro_value_id = null;

            foreach ($dados_user as $field_name => $value) {
                // Pular campos com valor NULL (campos não obrigatórios vazios)
                if ($value === null || $value === 'NULL') {
                    continue;
                }
                
                // subitem.id a partir $field_name
                $sql_subitem = "SELECT id 
                                    FROM subitem 
                                    WHERE form_field_name = '$field_name'";

                $result_subitem = mysqli_query($link, $sql_subitem);
                if (!$result_subitem) {
                    die("Erro SQL: " . mysqli_error($link));
                }
                if (mysqli_num_rows($result_subitem) > 0) {
                    $row_subitem = mysqli_fetch_assoc($result_subitem);
                    $subitem_id = $row_subitem['id'];

                    // CHECKBOX (array de valores) tipo ondulado, preto, curto
                    if (is_array($value)) {
                        foreach ($value as $v) {
                            $v_safe = mysqli_real_escape_string($link, $v);

                            $sql_insert = "INSERT INTO `value` 
                                            (child_id, subitem_id, value, date, time, producer)
                                            VALUES 
                                            ($child_id, $subitem_id, '$v_safe', '$date', '$time', '$producer')";

                            if (!mysqli_query($link, $sql_insert)) {
                                echo '<p class="error-message">Erro SQL: ' . mysqli_error($link) . '</p>';
                                $sucesso = false;
                                break 2;
                            }

                            if ($primeiro_value_id === null) {
                                $primeiro_value_id = mysqli_insert_id($link);
                            }
                        }
                    } 
                    else {
                        $value_safe = ($value === null) ? 'NULL' : "'" . mysqli_real_escape_string($link, $value) . "'";

                        $sql_insert = "INSERT INTO `value` 
                                        (child_id, subitem_id, value, date, time, producer)
                                        VALUES 
                                        ($child_id, $subitem_id, $value_safe, '$date', '$time', '$producer')";

                        if (!mysqli_query($link, $sql_insert)) {
                            echo '<p class="error-message">Erro SQL: ' . mysqli_error($link) . '</p>';
                            $sucesso = false;
                            break;
                        }

                        if ($primeiro_value_id === null) {
                            $primeiro_value_id = mysqli_insert_id($link);
                        }
                    }
                } else {
                    echo '<p class="error-message">Subitem não encontrado para o campo: ' . $field_name . '</p>';
                    $sucesso = false;
                    break;
                }
            }
            if ($sucesso === true){
                echo "Inseriu o(s) valor(es) com sucesso.";
                echo "<br><br>";
                echo "Clique em<strong> Voltar </strong>para voltar ao início da inserção de valores ou em<strong> Escolher item </strong>se quiser continuar a inserir valores associados a esta criança";
                echo "<br><br>";
                echo '<a href="' . $current_page . '" class="action-link"> Voltar </a>';
                echo '<a href="' . $current_page . '?estado=escolher_item&crianca=' . $child_id . '" class="action-link"> Escolher outro item </a>';

                if ($primeiro_value_id !== null) {
                    echo ' | <a href="gestao-de-registos?child_id=' . $child_id . '#registo_' . $primeiro_value_id . '" class="action-link"> Visualizar Subitem Inserido</a>';
                } else {
                    echo "<!-- DEBUG group_first_value_id = {$group_first_value_id} -->";
                }
            } else {
                echo 'Erro ao inserir os valores na base de dados. Tente novamente.';
                echo '<br>';
                voltar_atras();
            }

            break;

        default:
            echo '<h3>Inserção de valores - DESCONHECIDO</h3>';
            break;
    }
}

?>
