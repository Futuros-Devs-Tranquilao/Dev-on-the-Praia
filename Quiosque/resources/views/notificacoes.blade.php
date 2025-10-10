@extends('layouts.app')

@section('content')
    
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
                    {{-- O formulário será ajustado no Passo 4 --}}
                    <form>
                        <div class="mb-3">
                            <label for="assuntoSelect" class="form-label">Assunto da Solicitação</label>
                            <select class="form-select" id="assuntoSelect" required>
                                <option selected disabled value="">Selecione...</option>
                                <option value="problema">Relatar Problema Técnico/Estrutural</option>
                                <option value="solicitacao">Solicitar Ferramentas/Itens</option>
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

@endsection