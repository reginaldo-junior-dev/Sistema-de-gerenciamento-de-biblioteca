import React, { useState, useEffect } from 'react';

const NotificacaoEmprestimo = ({ notificacao, onClose }) => {
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    if (notificacao) {
      setVisible(true);
      const timer = setTimeout(() => {
        handleClose();
      }, 8000);
      return () => clearTimeout(timer);
    }
  }, [notificacao]);

  const handleClose = () => {
    setVisible(false);
    setTimeout(() => {
      onClose();
    }, 300);
  };

  const formatarData = (dataString) => {
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric'
    });
  };

  if (!notificacao) return null;

  return (
    <div style={{
      position: 'fixed',
      inset: 0,
      background: 'rgba(0,0,0,0.6)',
      backdropFilter: 'blur(4px)',
      display: visible ? 'flex' : 'none',
      alignItems: 'center',
      justifyContent: 'center',
      zIndex: 2000,
    }}>
      <div style={{
        background: '#fff',
        borderRadius: '16px',
        maxWidth: '420px',
        width: '90%',
        padding: '28px',
        textAlign: 'center',
        animation: visible ? 'slideUp 0.3s ease' : 'none',
        fontFamily: 'Inter, sans-serif',
      }}>
        <button onClick={handleClose} style={{
          position: 'absolute',
          top: '12px',
          right: '12px',
          width: '32px',
          height: '32px',
          border: 'none',
          background: '#f1f5f9',
          borderRadius: '50%',
          cursor: 'pointer',
          fontSize: '16px',
          color: '#64748b',
        }}>x</button>

        <div style={{ fontSize: '40px', marginBottom: '12px' }}>✅</div>
        <h3 style={{ fontSize: '1.2rem', fontWeight: 700, color: '#1e293b', margin: '0 0 16px' }}>
          Emprestimo Realizado!
        </h3>

        <div style={{ background: '#f8fafc', borderRadius: '10px', padding: '16px', marginBottom: '16px' }}>
          <p style={{ fontWeight: 700, color: '#1e293b', margin: '0 0 4px', fontSize: '0.95rem' }}>
            {notificacao.livro.titulo}
          </p>
          <p style={{ color: '#64748b', margin: '0 0 12px', fontSize: '0.85rem' }}>
            por {notificacao.livro.autor}
          </p>
          <div style={{ display: 'flex', justifyContent: 'center', gap: '24px' }}>
            <div>
              <span style={{ fontSize: '0.75rem', color: '#94a3b8' }}>Devolucao</span>
              <p style={{ fontWeight: 600, color: '#1e293b', margin: '2px 0', fontSize: '0.9rem' }}>
                {formatarData(notificacao.datas.devolucao_prevista)}
              </p>
            </div>
            <div>
              <span style={{ fontSize: '0.75rem', color: '#94a3b8' }}>Periodo</span>
              <p style={{ fontWeight: 600, color: '#1e293b', margin: '2px 0', fontSize: '0.9rem' }}>
                {notificacao.datas.dias_emprestimo} dias
              </p>
            </div>
          </div>
        </div>

        <p style={{ color: '#059669', fontSize: '0.85rem', fontWeight: 500, margin: 0 }}>
          Email de confirmacao enviado!
        </p>
      </div>
    </div>
  );
};

export default NotificacaoEmprestimo;
