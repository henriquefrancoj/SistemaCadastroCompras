<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["txtNome"];
    $valorCompra = $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];
    $desconto = 0;

    if ($formaPagamento == "cartaoCredito") {
        $desconto = 0;
        $mensagem = "Olá $nome, sua compra de R$ ". number_format ($valorCompra, 2, ',', '.') ." foi realizada com cartão de crédito. Não há desconto.";
    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.08; // 8% de desconto
        $valorFinal = $valorCompra - $desconto;
        $mensagem = "Olá $nome, sua compra de R$ ". number_format ($valorCompra, 2, ',', '.') ." foi realizada com boleto. Seu desconto é de R$ ". number_format ($desconto, 2, ',', '.') .", com o valor final sendo de R$ ". number_format ($valorFinal, 2, ',', '.') ." .";
    } elseif ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.1; // 10% de desconto
        $valorFinal = $valorCompra - $desconto;
        $mensagem = "Olá $nome, sua compra de R$ ". number_format ($valorCompra, 2, ',', '.') ." foi realizada com depósito. Seu desconto é de R$ ". number_format ($desconto, 2, ',', '.') .", com o valor final sendo de R$ ". number_format ($valorFinal, 2, ',', '.') ." .";
    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    // echo "<div class='w3-panel w3-green'>$mensagem</div>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Madeira e Cia Ltda</title>
  <link rel="stylesheet" href="./style.css">
</head>
<body>
  <header class="cabecalho">
    <div class="container">
      <h1>Madeira e Cia Ltda - Resumo da compra</h1>
      <p>Confira os dados da compra abaixo.</p>
    </div>
  </header>

  <main class="conteudo">
    <section class="form-container">
      <div class="form-titulo">
        <h2>Compra registrada</h2>
        <p><strong>Cliente:</strong> <?php echo $nome; ?></p>
      </div>
      <div class="msg">
        <p><?php echo $mensagem; ?></p>
      </div>
      <div class="acoes">
        <a href="index.html" class="btn-enviar">Fazer outra compra</a>
      </div>
    </section>
  </main>

  <footer class="rodape">
    <p>&copy; 2026 Madeira e Cia Ltda. Todos os direitos reservados.</p>
  </footer>
</body>
</html>