<?php
function h($s){ return htmlspecialchars($s ?? ''); }
function nlbr_safe($s){ return nl2br(h($s)); }
$nome = h($_POST['nome'] ?? '');
$idade = h($_POST['idade'] ?? '');
$email = h($_POST['email'] ?? '');
$telefone = h($_POST['telefone'] ?? '');
$objetivo = nlbr_safe($_POST['objetivo'] ?? '');
$habilidades = h($_POST['habilidades'] ?? '');
$experiencias = $_POST['experiencia'] ?? array();
$idiomas = $_POST['idioma'] ?? array();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Currículo - <?= $nome ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="printable-body">
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Gerador de Currículos Profissionais</a>
    <div></div>
  </div>
</nav>

<main class="container my-4">
  <div class="card shadow-sm p-4 resume-card">
    <div class="d-flex align-items-center mb-3">
      <div class="avatar me-3"><?= strtoupper(substr($nome,0,1) ?: 'V') ?></div>
      <div>
        <h2 class="mb-0"><?= $nome ?></h2>
        <small class="text-muted">Idade: <?= $idade ?> anos • <?= h($email) ?> • <?= h($telefone) ?></small>
      </div>
    </div>

    <?php if ($objetivo): ?>
      <h5>Objetivo</h5>
      <p><?= $objetivo ?></p>
    <?php endif; ?>

    <?php if (!empty($experiencias)): ?>
      <h5>Experiência Profissional</h5>
      <?php foreach ($experiencias as $exp): if (trim($exp) == '') continue; ?>
        <p><?= nl2br(h($exp)) ?></p>
      <?php endforeach; endif; ?>

    <?php if (!empty($habilidades)): ?>
      <h5>Habilidades</h5>
      <p><?= h($habilidades) ?></p>
    <?php endif; ?>

    <?php if (!empty($idiomas)): ?>
      <h5>Idiomas</h5>
      <ul>
      <?php foreach ($idiomas as $idi): if (trim($idi) == '') continue; ?>
        <li><?= h($idi) ?></li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="mt-3 text-end">
      <button class="btn btn-success" onclick="window.print()">Baixar/Imprimir Currículo</button>
      <a class="btn btn-outline-secondary" href="index.php">Voltar</a>
    </div>
  </div>

  <footer class="mt-4 text-center text-muted small">
    Desenvolvido por Vinícius Mello &copy;
  </footer>
</main>
</body>
</html>
