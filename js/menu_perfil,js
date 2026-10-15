// Menu do perfil (janelinha que abre ao clicar no coração do topo).
// Só existe na página quando o usuário está logado (ver includes/header.php).
document.addEventListener('DOMContentLoaded', function () {
    var menu   = document.getElementById('menuPerfil');
    var botao  = document.getElementById('menuPerfilBotao');
    var janela = document.getElementById('menuPerfilJanela');

    if (!menu || !botao || !janela) {
        return; // visitante não logado: não tem menu
    }

    function abrir() {
        janela.hidden = false;
        janela.style.display = 'block';
        botao.setAttribute('aria-expanded', 'true');
    }

    function fechar() {
        janela.hidden = true;
        janela.style.display = 'none';
        botao.setAttribute('aria-expanded', 'false');
    }

    // clicar no coração abre/fecha
    botao.addEventListener('click', function (evento) {
        evento.stopPropagation();
        if (janela.hidden) {
            abrir();
        } else {
            fechar();
        }
    });

    // clicar fora fecha
    document.addEventListener('click', function (evento) {
        if (!menu.contains(evento.target)) {
            fechar();
        }
    });

    // tecla ESC fecha e devolve o foco ao botão
    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape' && !janela.hidden) {
            fechar();
            botao.focus();
        }
    });
});
