// Validações no navegador (o PHP repete todas as verificações no servidor).
document.addEventListener('DOMContentLoaded', function () {
    var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Mostrar/ocultar senha
    document.querySelectorAll('.toggle-senha').forEach(function (botao) {
        botao.addEventListener('click', function () {
            var campo = document.getElementById(botao.dataset.alvo);
            var oculto = campo.type === 'password';
            campo.type = oculto ? 'text' : 'password';
            botao.textContent = oculto ? 'Ocultar' : 'Mostrar';
        });
    });

    function valor(form, nome) { return form.elements[nome].value.trim(); }

    var regras = {
        login: function (f) {
            var erros = [];
            if (!valor(f, 'email')) erros.push('Informe o e-mail.');
            else if (!EMAIL.test(valor(f, 'email'))) erros.push('Informe um e-mail válido.');
            if (!f.elements.senha.value) erros.push('Informe a senha.');
            return erros;
        },
        cadastro: function (f) {
            var erros = [];
            if (!valor(f, 'nome')) erros.push('Informe o nome.');
            if (!valor(f, 'email')) erros.push('Informe o e-mail.');
            else if (!EMAIL.test(valor(f, 'email'))) erros.push('Informe um e-mail válido.');
            if (!f.elements.senha.value) erros.push('Informe a senha.');
            else if (f.elements.senha.value.length < 6) erros.push('A senha deve ter pelo menos 6 caracteres.');
            if (!f.elements.confirma.value) erros.push('Confirme a senha.');
            else if (f.elements.senha.value !== f.elements.confirma.value) erros.push('As senhas não são iguais.');
            return erros;
        },
        evento: function (f) {
            var erros = [];
            var rotulos = { nome: 'o nome do evento', descricao: 'a descrição', data: 'a data',
                            horario: 'o horário', local: 'o local' };
            Object.keys(rotulos).forEach(function (campo) {
                if (!valor(f, campo)) erros.push('Informe ' + rotulos[campo] + '.');
            });
            return erros;
        }
    };

    document.querySelectorAll('form[data-validar]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            var erros = regras[form.dataset.validar](form);
            var caixa = form.querySelector('.erros-js');
            if (erros.length) {
                ev.preventDefault();
                caixa.innerHTML = '<ul>' + erros.map(function (e) { return '<li>' + e + '</li>'; }).join('') + '</ul>';
                caixa.hidden = false;
                caixa.scrollIntoView({ block: 'nearest' });
            } else {
                caixa.hidden = true;
            }
        });
    });

    // Confirmação antes de cancelar agendamento
    document.querySelectorAll('.form-cancelar').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!confirm('Deseja realmente cancelar este agendamento?')) ev.preventDefault();
        });
    });
});
