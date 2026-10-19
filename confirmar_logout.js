// Aviso "Tem certeza que quer sair?".
// Para usar em qualquer página, basta incluir este arquivo:
//     <script src="../js/confirmar_logout.js"></script>
// Ele acha sozinho todos os links que levam ao logout.php, carrega o próprio
// CSS (css/confirmar_logout.css) e cria o aviso. Se o JavaScript falhar,
// o link "Sair" continua funcionando normalmente (sai direto).
(function () {
    var scriptAtual = document.currentScript;

    // carrega o CSS que fica na pasta ../css, ao lado da pasta deste script
    if (scriptAtual && scriptAtual.src) {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = scriptAtual.src.replace(/js\/confirmar_logout\.js.*$/, 'css/confirmar_logout.css?v=1');
        document.head.appendChild(link);
    }

    document.addEventListener('DOMContentLoaded', function () {
        var linksSair = document.querySelectorAll('a[href$="logout.php"]');
        if (!linksSair.length) {
            return;
        }

        // ---- cria o aviso uma única vez ----
        var fundo = document.createElement('div');
        fundo.className = 'sair-fundo';
        fundo.hidden = true;
        fundo.innerHTML =
            '<div class="sair-caixa" role="alertdialog" aria-modal="true" ' +
                 'aria-labelledby="sairTitulo" aria-describedby="sairTexto">' +
                '<div class="sair-icone">' +
                    '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                        '<path d="M9 4.5H6A1.5 1.5 0 0 0 4.5 6v12A1.5 1.5 0 0 0 6 19.5h3"/>' +
                        '<path d="M16 8l4 4-4 4"/><path d="M20 12H9.5"/>' +
                    '</svg>' +
                '</div>' +
                '<h2 class="sair-titulo" id="sairTitulo">Quer mesmo sair?</h2>' +
                '<p class="sair-texto" id="sairTexto">Você será desconectado da sua conta. ' +
                    'É só entrar de novo quando quiser voltar.</p>' +
                '<div class="sair-botoes">' +
                    '<button type="button" class="sair-botao sair-cancelar">Cancelar</button>' +
                    '<button type="button" class="sair-botao sair-confirmar">Sim, sair</button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(fundo);

        var btnCancelar  = fundo.querySelector('.sair-cancelar');
        var btnConfirmar = fundo.querySelector('.sair-confirmar');
        var destino      = '';      // endereço do logout do link clicado
        var focoAnterior = null;    // quem tinha o foco antes de abrir

        function abrir(href) {
            destino = href;
            // se o menu do perfil estiver aberto, fecha ele antes de mostrar o aviso
            var menuAberto = document.getElementById('menuPerfilJanela');
            var menuBotao  = document.getElementById('menuPerfilBotao');
            if (menuAberto && menuBotao && !menuAberto.hidden) {
                menuBotao.click();
            }
            focoAnterior = document.activeElement;
            fundo.hidden = false;
            document.body.style.overflow = 'hidden';   // trava a rolagem da página
            btnCancelar.focus();                       // foco no lado "seguro"
        }

        function fechar() {
            fundo.hidden = true;
            document.body.style.overflow = '';
            if (focoAnterior && focoAnterior.focus) {
                focoAnterior.focus();
            }
        }

        // clicar em qualquer "Sair" abre o aviso em vez de sair direto
        Array.prototype.forEach.call(linksSair, function (a) {
            a.addEventListener('click', function (evento) {
                evento.preventDefault();
                abrir(a.href);
            });
        });

        btnCancelar.addEventListener('click', fechar);

        btnConfirmar.addEventListener('click', function () {
            window.location.href = destino;            // agora sim, faz o logout
        });

        // clicar no fundo escuro fecha
        fundo.addEventListener('click', function (evento) {
            if (evento.target === fundo) {
                fechar();
            }
        });

        // ESC fecha; TAB fica preso entre os dois botões
        document.addEventListener('keydown', function (evento) {
            if (fundo.hidden) {
                return;
            }
            if (evento.key === 'Escape') {
                fechar();
            } else if (evento.key === 'Tab') {
                var primeiro = btnCancelar, ultimo = btnConfirmar;
                if (evento.shiftKey && document.activeElement === primeiro) {
                    evento.preventDefault();
                    ultimo.focus();
                } else if (!evento.shiftKey && document.activeElement === ultimo) {
                    evento.preventDefault();
                    primeiro.focus();
                }
            }
        });
    });
})();
