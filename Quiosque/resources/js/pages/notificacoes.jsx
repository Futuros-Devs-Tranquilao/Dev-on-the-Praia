import React from 'react';
import { useForm } from '@inertiajs/react';

export default function Notificacoes() {
    // 1. Hook useForm do Inertia para gerenciar o estado do formulário
    const { data, setData, post, processing, errors } = useForm({
        assunto: '',
        comentario: '',
    });

    // 2. Função para lidar com a submissão do formulário
    function handleSubmit(e) {
        e.preventDefault(); // Previne o recarregamento da página
        post('/notificacoes'); // Envia os dados para a rota do Laravel
    }

    return (
        <div className="container mt-5">
            <button type="button" className="btn btn-primary" data-bs-toggle="modal" data-bs-target="#notificacaoModal">
                Notificar Necessidade ou Problema
            </button>
            <hr /> {/* 3. Tag com auto-fechamento */}

            <div className="modal fade" id="notificacaoModal" tabIndex="-1" aria-labelledby="notificacaoModalLabel" aria-hidden="true">
                <div className="modal-dialog">
                    <div className="modal-content">

                        <div className="modal-header">
                            <h5 className="modal-title" id="notificacaoModalLabel">Enviar Notificação</h5>
                            <button type="button" className="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>

                        {/* 4. Formulário agora chama a função handleSubmit */}
                        <form onSubmit={handleSubmit}>
                            <div className="modal-body">
                                <div className="mb-3">
                                    <label htmlFor="assuntoSelect" className="form-label">Assunto da Solicitação</label>
                                    <select 
                                        id="assuntoSelect"
                                        className="form-select" 
                                        value={data.assunto} // 5. Conecta o valor ao estado
                                        onChange={e => setData('assunto', e.target.value)} // 6. Atualiza o estado ao mudar
                                        required
                                    >
                                        <option value="" disabled>Selecione...</option>
                                        <option value="problema">Relatar Problema Técnico/Estrutural</option>
                                        <option value="solicitacao">Solicitar Ferramentas/Itens</option>
                                    </select>
                                </div>

                                <div className="mb-3">
                                    <label htmlFor="comentarioTextarea" className="form-label">Detalhes (Comentário)</label>
                                    <textarea 
                                        id="comentarioTextarea"
                                        className="form-control" 
                                        rows="3" 
                                        placeholder="Descreva sua necessidade ou o problema..."
                                        value={data.comentario} // 5. Conecta o valor ao estado
                                        onChange={e => setData('comentario', e.target.value)} // 6. Atualiza o estado ao mudar
                                    ></textarea>
                                </div>
                            </div>

                            <div className="modal-footer">
                                <button type="button" className="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" className="btn btn-primary" disabled={processing}> 
                                    {processing ? 'Enviando...' : 'Enviar Solicitação'}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    );
}