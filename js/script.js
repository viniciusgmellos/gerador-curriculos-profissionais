document.addEventListener('DOMContentLoaded', function () {
  var addExpBtn = document.getElementById('addExp');
  var expArea = document.getElementById('expArea');
  addExpBtn.addEventListener('click', function () {
    var ta = document.createElement('textarea');
    ta.name = 'experiencia[]';
    ta.className = 'form-control mb-2';
    ta.rows = 2;
    ta.placeholder = 'Empresa, período e função';
    expArea.appendChild(ta);
    ta.focus();
  });

  var addIdiomaBtn = document.getElementById('addIdioma');
  var idiomasArea = document.getElementById('idiomasArea');
  addIdiomaBtn.addEventListener('click', function () {
    var inp = document.createElement('input');
    inp.type = 'text';
    inp.name = 'idioma[]';
    inp.className = 'form-control mb-2';
    inp.placeholder = 'Idioma (ex: Inglês - Intermediário)';
    idiomasArea.appendChild(inp);
    inp.focus();
  });

  var dataNasc = document.getElementById('dataNascimento');
  var idadeInput = document.getElementById('idade');
  dataNasc.addEventListener('change', function () {
    var val = this.value;
    if (!val) { idadeInput.value = ''; return; }
    var d = new Date(val);
    var hoje = new Date();
    var idade = hoje.getFullYear() - d.getFullYear();
    var m = hoje.getMonth() - d.getMonth();
    if (m < 0 || (m === 0 && hoje.getDate() < d.getDate())) idade--;
    idadeInput.value = idade;
  });

  var toggleDark = document.getElementById('toggleDark');
  toggleDark.addEventListener('click', function () {
    document.body.classList.toggle('dark-mode');
    if (document.body.classList.contains('dark-mode')) {
      toggleDark.textContent = 'Modo Claro';
    } else {
      toggleDark.textContent = 'Modo Escuro';
    }
  });
});