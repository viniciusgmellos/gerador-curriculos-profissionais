<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerador de Currículos Profissionais</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Gerador de Currículos Profissionais</a>
    <div>
      <button id="toggleDark" class="btn btn-outline-light btn-sm">Modo Escuro</button>
    </div>
  </div>
</nav>

<main class="container my-4">
  <div class="card shadow-sm p-4">
    <h4 class="mb-3">Dados Pessoais</h4>
    <form id="formCurriculo" action="curriculo.php" method="POST">
      <div class="row">
        <div class="col-md-6 mb-2">
          <label class="form-label">Nome completo</label>
          <input type="text" name="nome" class="form-control" required>
        </div>
        <div class="col-md-3 mb-2">
          <label class="form-label">Data de nascimento</label>
          <input type="date" id="dataNascimento" name="dataNascimento" class="form-control" required>
        </div>
        <div class="col-md-3 mb-2">
          <label class="form-label">Idade</label>
          <input type="text" id="idade" name="idade" class="form-control" readonly>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-2">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control">
        </div>
        <div class="col-md-6 mb-2">
          <label class="form-label">Telefone</label>
          <input type="text" name="telefone" class="form-control">
        </div>
      </div>

      <div class="mb-2">
        <label class="form-label">Objetivo profissional</label>
        <textarea name="objetivo" class="form-control" rows="2"></textarea>
      </div>

      <div class="row">
        <div class="col-md-6 mb-2">
          <label class="form-label">Habilidades (separe por vírgula)</label>
          <input type="text" name="habilidades" class="form-control">
        </div>
        <div class="col-md-6 mb-2">
          <label class="form-label">Idiomas</label>
          <div id="idiomasArea">
            <input type="text" name="idioma[]" class="form-control mb-2" placeholder="Idioma (ex: Inglês - Intermediário)">
          </div>
          <button type="button" id="addIdioma" class="btn btn-outline-secondary btn-sm">+ Idioma</button>
        </div>
      </div>

      <div class="mb-2">
        <label class="form-label">Experiências Profissionais</label>
        <div id="expArea">
          <textarea name="experiencia[]" class="form-control mb-2" rows="2" placeholder="Empresa, período e função"></textarea>
        </div>
        <button type="button" id="addExp" class="btn btn-outline-secondary btn-sm">+ Adicionar experiência</button>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary">Gerar Currículo</button>
        <button type="reset" class="btn btn-light">Limpar</button>
      </div>
    </form>
  </div>

  <footer class="mt-4 text-center text-muted small">
    Desenvolvido por Vinícius Mello &copy;
  </footer>
</main>

<script src="js/script.js"></script>
</body>
</html>
