<?php
	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $host = "sql306.infinityfree";
    $usuario = "if0_40310854";
    $senha = "mona2206";
    $banco = "if0_40310854_lojadebolosmarie";

    try {
        $conn = new mysqli($host, $usuario, $senha, $banco);
        $conn->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $e) {
        die('Erro ao conectar ao banco de dados' . $e->getMessage());
    }
?>