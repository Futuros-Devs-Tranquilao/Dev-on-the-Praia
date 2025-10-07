<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página Inicial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#notificacaoModal">
        Notificar Necessidade ou Problema
    </button>
    <hr>

    <div class="modal fade" id="notificacaoModal" tabindex="-1" aria-labelledby="notificacaoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="notificacaoModalLabel">Enviar Notificação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="assuntoSelect" class="form-label">Assunto da Solicitação</label>
                            <select class="form-select" id="assuntoSelect" required>
                                <option selected disabled value="">Selecione...</option>
                                <option value="1">Relatar Problema Técnico/Estrutural</option>
                                <option value="2">Solicitar Ferramentas/Itens</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="comentarioTextarea" class="form-label">Detalhes (Comentário)</label>
                            <textarea class="form-control" id="comentarioTextarea" rows="3" placeholder="Descreva sua necessidade ou o problema..."></textarea>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Enviar Solicitação</button>
                </div>

            </div>
        </div>
    </div>
</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
