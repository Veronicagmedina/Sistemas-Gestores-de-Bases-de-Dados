<?php

 require_once __DIR__ . '/../../vendor/autoload.php';

 use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $_SESSION['nome_da_var']=$_REQUEST['atributo'];
$clientsideval=0;

// linkado à pag dinamicamente
global $current_page;
$current_page = get_site_url().'/'.basename(get_permalink());

$link = mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_NAME);
if (!$link){
    error_log("MySQL connection fail: " . mysqli_connect_error());
}

// OBTER VALORES ACEITES EM CERTOS ATRIBUTOS DO TIPO enum
function get_enum_values($connection, $table, $column )
{
    $query = " SHOW COLUMNS FROM $table LIKE '$column' ";
    $result = mysqli_query($connection, $query );
    $row = mysqli_fetch_array($result , MYSQLI_NUM );
    $regex = "/'(.*?)'/";
    preg_match_all( $regex , $row[1], $enum_array );
    $enum_fields = $enum_array[1];
    return( $enum_fields );
}

// Voltar atras
function voltar_atras() {
    echo "<script type='text/javascript'>document.write(\"<a href='javascript:history.back()' class='backLink' title='Voltar atr&aacute;s'>Voltar atr&aacute;s</a>\");</script>
        <noscript>
        <a href='".$_SERVER['HTTP_REFERER']."' class='backLink' title='Voltar atr&aacute;s'>Voltar atr&aacute;s</a>
        </noscript>";
}

?>
