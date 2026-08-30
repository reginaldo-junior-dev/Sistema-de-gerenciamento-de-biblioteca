import React, { useState, useEffect } from 'react';

const NotificacaoReserva = ({ notificacao, onClose }) => {
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    if (notificacao) {
      setVisible(true);
      const timer = setTimeout(() => handleClose(), 8000);
      return () => clearTimeout(timer);
    }
  }, [notificacao]);

  const handleClose = () => {
    setVisible(false);
    setTimeout(() => onClose(), 300);
  };

  const formatarData = (dataString) => {
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR', {
      day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });
  };

  const handleImprimir = () => {
    const conteudo = `BIBLIOTECA SENAI - COMPROVANTE DE PRE-RESERVA\n\nLivro: ${notificacao.livro.titulo}\nAutor: ${notificacao.livro.autor}\nCodigo: ${notificacao.reserva.codigo_reserva}\nPosicao: ${notificacao.reserva.posicao_fila}\nValida ate: ${formatarData(notificacao.reserva.data_expiracao)}`;
    const janela = window.open('', '_blank');
    janela.document.write(`<html><head><title>Comprovante</title></head><body><pre>${conteudo}</pre></body></html>`);
    janela.document.close();
    janela.print();
  };

  if (!notificacao) return null;

  return (
    <div style={{
      position: 'fixed', inset: 0, background: 'rgba(0,0,0,0.6)',
      backdropFilter: 'blur(4px)', display: visible ? 'flex' : 'none',
      alignItems: 'center', justifyContent: 'center', zIndex: 2000,
    }}>
      <div style={{
        background: '#fff', borderRadius: '16px', maxWidth: '420px', width: '90%',
        padding: '28px', textAlign: 'center', fontFamily: 'Inter, sans-serif',
        position: 'relative',
      }}>
        <button onClick={handleClose} style={{
          position: 'absolute', top: '12px', right: '12px', width: '32px', height: '32px',
          border: 'none', background: '#e2e8f0', borderRadius: '50%', cursor: 'pointer',
          fontSize: '16px', color: '#475569', fontWeight: 700,
        }}>x</button>

        <div style={{ fontSize: '40px', marginBottom: '12px' }}>⏰</div>
        <h3 style={{ fontSize: '1.15rem', fontWeight: 700, color: '#1e293b', margin: '0 0 16px' }}>
          Pre-reserva Realizada!
        </h3>

        <div style={{ background: '#f8fafc', borderRadius: '10px', padding: '16px', marginBottom: '16px' }}>
          <p style={{ fontWeight: 700, color: '#1e293b', margin: '0 0 4px', fontSize: '0.95rem' }}>
            {notificacao.livro.titulo}
          </p>
          <p style={{ color: '#64748b', margin: '0 0 12px', fontSize: '0.85rem' }}>
            por {notificacao.livro.autor}
          </p>
          <div style={{
            background: '#fff3cd', border: '2px solid #ffc107', borderRadius: '8px',
            padding: '10px', marginBottom: '10px',
          }}>
            <span style={{ fontSize: '0.75rem', color: '#856404' }}>Codigo da Reserva</span>
            <p style={{
              fontSize: '1.3rem', fontWeight: 800, color: '#856404',
              fontFamily: 'monospace', letterSpacing: '2px', margin: '4px 0',
            }}>
              {notificacao.reserva.codigo_reserva}
            </p>
          </div>
          <p style={{ fontSize: '0.85rem', color: '#64748b', margin: '4px 0' }}>
            Posicao na fila: <strong>{notificacao.reserva.posicao_fila}º</strong>
          </p>
          <p style={{ fontSize: '0.82rem', color: '#94a3b8', margin: '4px 0' }}>
            Valida ate {formatarData(notificacao.reserva.data_expiracao)}
          </p>
        </div>

        <button onClick={handleImprimir} style={{
          padding: '10px 20px', background: '#f1f5f9', color: '#475569',
          border: '1px solid #e2e8f0', borderRadius: '10px', fontSize: '0.85rem',
          fontWeight: 600, cursor: 'pointer', marginBottom: '10px',
        }}>
          Imprimir Comprovante
        </button>

        <p style={{ color: '#059669', fontSize: '0.85rem', fontWeight: 500, margin: 0 }}>
          Email de confirmacao enviado!
        </p>
      </div>
    </div>
  );
};

export default NotificacaoReserva;
