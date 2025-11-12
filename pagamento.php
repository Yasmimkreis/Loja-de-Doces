<?php
  $mensagem = "";
  $pedido = $_POST['pedido'] ?? '';
  $total = 0.0;

  // Função para extrair e calcular o total
  function calcularTotal($pedido) {
    $linhas = explode('|', $pedido);
    $soma = 0.0;

    foreach ($linhas as $linha) {
      if (preg_match('/(\d+)\s+x\s+(.+?)\s+\(R\$ ([\d,]+)\)/', trim($linha), $match)) {
        $quantidade = (int)$match[1];
        $preco = (float)str_replace(',', '.', $match[3]);
        $soma += $quantidade * $preco;
      }
    }

    return $soma;
  }

  if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nome'])) {
    date_default_timezone_set('America/Sao_Paulo');

    $nome = htmlspecialchars($_POST["nome"]);
    $endereco = htmlspecialchars($_POST["endereco"]);
    $tipo_endereco = htmlspecialchars($_POST["tipo_endereco"]);
    $cnpj = htmlspecialchars($_POST["cnpj"]);
    $pedido = htmlspecialchars($_POST["pedido"]);
    $total = calcularTotal($pedido);

    $linha = "$nome | $endereco ($tipo_endereco) | CNPJ: $cnpj | Pedido: $pedido | Total: R$ " . number_format($total, 2, ',', '.') . "\n";
    $salvo = file_put_contents("pedidos.txt", $linha, FILE_APPEND);

    $mensagem = $salvo
      ? "Pedido confirmado! Obrigada, $nome 🍰<br>Total a pagar: <strong>R$ " . number_format($total, 2, ',', '.') . "</strong>"
      : "Erro ao registrar o pedido.";
  }
?>

<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8">
    <title>Pagamento</title>
    <style>
      body {
        background-color: #fff0f5;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        color: #5e1425;
        margin: 0;
        padding: 0;
      }
      .container {
        max-width: 700px;
        margin: 50px auto;
        background: #fff;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
      }
      h1 {
        text-align: center;
        color: #d6336c;
        font-size: 28px;
      }
      label {
        display: block;
        margin-top: 20px;
        font-weight: bold;
        font-size: 16px;
      }
      input, select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
      }
      .resumo {
        background: #fff8fb;
        padding: 20px;
        border: 2px dashed #d6336c;
        margin-top: 25px;
        border-radius: 12px;
        font-size: 16px;
      }
      .resumo strong {
        display: block;
        margin-bottom: 10px;
        font-size: 18px;
      }
      .total {
        margin-top: 15px;
        font-size: 18px;
        color: #d6336c;
        font-weight: bold;
      }
      button {
        margin-top: 30px;
        width: 100%;
        padding: 14px;
        background: #d6336c;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
      }
      button:hover {
        background-color: #b02555;
      }
      .mensagem {
        text-align: center;
        font-size: 20px;
        margin-top: 30px;
        background-color: #ffe4ec;
        padding: 20px;
        border-radius: 12px;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <h1>Confirmação de Pedido</h1>

      <?php if (empty($mensagem)) : ?>
        <div class="resumo">
          <strong>Resumo do Pedido:</strong>
          <?php echo nl2br(htmlspecialchars($pedido)); ?>
          <div class="total">Total estimado: R$ <?php echo number_format(calcularTotal($pedido), 2, ',', '.'); ?></div>
        </div>

        <form method="post">
          <input type="hidden" name="pedido" value="<?php echo htmlspecialchars($pedido); ?>">

          <label>Nome:</label>
          <input type="text" name="nome" required>

          <label>Endereço:</label>
          <input type="text" name="endereco" required>

          <label>Tipo de Endereço:</label>
          <select name="tipo_endereco" required>
            <option value="">Selecione...</option>
            <option value="Residencial">Residencial</option>
            <option value="Comercial">Comercial</option>
            <option value="Outro">Outro</option>
          </select>

          <label>CNPJ (opcional):</label>
          <input type="text" name="cnpj">

          <button type="submit">Confirmar Pedido</button>
        </form>
      <?php else : ?>
        <p class="mensagem"><?php echo $mensagem; ?></p>
      <?php endif; ?>
    </div>
  </body>
</html>