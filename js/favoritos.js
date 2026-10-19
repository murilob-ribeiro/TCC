// Liga o coração de cada card ao endpoint favoritar.php (AJAX).
// Funciona em qualquer página que tenha botões .favorito-btn[data-id].
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.favorito-btn[data-id]').forEach(function (btn) {
        btn.addEventListener('click', function (evento) {
            evento.preventDefault();

            var id = btn.getAttribute('data-id');

            fetch('favoritar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'produto_id=' + encodeURIComponent(id)
            })
                .then(function (resposta) { return resposta.json(); })
                .then(function (dados) {
                    if (dados.redirecionar) {
                        window.location.href = dados.redirecionar;
                        return;
                    }

                    if (dados.favoritado) {
                        btn.classList.add('ativo');
                        btn.innerHTML = '&#9829;';
                    } else {
                        btn.classList.remove('ativo');
                        btn.innerHTML = '&#9825;';

                        // na página de favoritos, remove o card da tela na hora
                        if (btn.getAttribute('data-pagina') === 'favoritos') {
                            var card = btn.closest('.produto-card');
                            if (card) {
                                card.remove();
                            }
                        }
                    }
                })
                .catch(function () {
                    alert('Não foi possível atualizar os favoritos agora. Tente novamente.');
                });
        });
    });
});
