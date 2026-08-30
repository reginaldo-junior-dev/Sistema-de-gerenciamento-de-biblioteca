import { useState, useEffect } from 'react';
import { useSearchParams, useNavigate } from 'react-router-dom';
import { validarRequisitosSenha } from '../utils/validacaoCpfSenha';
import Acessibilidade from '../components/acessibilidade';

const styles = {
  page: {
    minHeight: '100vh',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #60a5fa 100%)',
    padding: '24px 16px',
    fontFamily: '"Inter", sans-serif',
  },
  container: {
    width: '100%',
    maxWidth: '460px',
  },
  brand: {
    textAlign: 'center',
    marginBottom: '28px',
  },
  logo: {
    width: '130px',
    height: 'auto',
    filter: 'brightness(0) invert(1)',
    marginBottom: '12px',
  },
  brandTitle: {
    fontSize: '1.4rem',
    fontWeight: 800,
    color: '#fff',
    margin: '0 0 4px',
  },
  brandSub: {
    fontSize: '0.9rem',
    color: 'rgba(255,255,255,0.75)',
    margin: 0,
  },
  card: {
    background: '#fff',
    borderRadius: '20px',
    padding: '36px 32px',
    boxShadow: '0 25px 50px rgba(0,0,0,0.15)',
  },
  iconCircle: {
    width: '52px',
    height: '52px',
    borderRadius: '50%',
    background: '#eff6ff',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    margin: '0 auto 16px',
  },
  title: {
    fontSize: '1.2rem',
    fontWeight: 700,
    color: '#1e293b',
    textAlign: 'center',
    margin: '0 0 6px',
  },
  subtitle: {
    fontSize: '0.9rem',
    color: '#64748b',
    textAlign: 'center',
    margin: '0 0 24px',
  },
  form: {
    display: 'flex',
    flexDirection: 'column',
    gap: '18px',
  },
  label: {
    fontSize: '0.85rem',
    fontWeight: 600,
    color: '#374151',
    marginBottom: '6px',
    display: 'block',
  },
  inputWrap: {
    position: 'relative',
  },
  input: {
    width: '100%',
    padding: '14px 44px 14px 16px',
    border: '2px solid #e2e8f0',
    borderRadius: '12px',
    fontSize: '0.95rem',
    background: '#f8fafc',
    color: '#1e293b',
    outline: 'none',
    transition: 'all 0.2s ease',
  },
  eyeBtn: {
    position: 'absolute',
    right: '4px',
    top: '50%',
    transform: 'translateY(-50%)',
    width: '36px',
    height: '36px',
    border: 'none',
    background: 'none',
    color: '#94a3b8',
    cursor: 'pointer',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    borderRadius: '8px',
  },
  requirementsBox: {
    border: '1px solid #e2e8f0',
    padding: '16px 18px',
    borderRadius: '10px',
    background: '#f8fafc',
  },
  reqTitle: {
    fontSize: '0.85rem',
    fontWeight: 600,
    color: '#374151',
    marginBottom: '10px',
    paddingBottom: '8px',
    borderBottom: '1px solid #e2e8f0',
  },
  reqList: {
    listStyle: 'none',
    padding: 0,
    margin: 0,
  },
  reqItem: {
    display: 'flex',
    alignItems: 'center',
    gap: '8px',
    marginBottom: '7px',
    fontSize: '0.82rem',
  },
  reqIcon: {
    fontSize: '0.5rem',
    width: '14px',
    textAlign: 'center',
    flexShrink: 0,
  },
  submitBtn: {
    padding: '14px',
    background: '#2563eb',
    color: '#fff',
    border: 'none',
    borderRadius: '12px',
    fontSize: '0.95rem',
    fontWeight: 700,
    cursor: 'pointer',
    transition: 'all 0.2s ease',
  },
  submitBtnDisabled: {
    opacity: 0.5,
    cursor: 'not-allowed',
  },
  cancelLink: {
    textAlign: 'center',
    fontSize: '0.88rem',
  },
  link: {
    color: '#3b82f6',
    fontWeight: 600,
    textDecoration: 'none',
  },
  message: {
    padding: '12px 16px',
    borderRadius: '10px',
    fontSize: '0.85rem',
    fontWeight: 500,
    textAlign: 'center',
    marginBottom: '16px',
  },
};

export default function AlterarSenha() {
  const [searchParams] = useSearchParams();
  const token = searchParams.get('token');
  const navigate = useNavigate();

  const [senha, setSenha] = useState('');
  const [confirmSenha, setConfirmSenha] = useState('');
  const [mostrarSenha, setMostrarSenha] = useState(false);
  const [mostrarConfirmar, setMostrarConfirmar] = useState(false);
  const [leituraAtiva, setLeituraAtiva] = useState(false);
  const [requisitos, setRequisitos] = useState({
    min: false, letras: false, numero: false, especial: false, valido: false,
  });
  const [mensagem, setMensagem] = useState('');
  const [tipoMensagem, setTipoMensagem] = useState('');
  const [carregando, setCarregando] = useState(false);

  useEffect(() => {
    setRequisitos(validarRequisitosSenha(senha));
  }, [senha]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!senha || !confirmSenha) {
      setMensagem('Preencha todos os campos'); setTipoMensagem('erro'); return;
    }
    if (senha !== confirmSenha) {
      setMensagem('As senhas nao coincidem'); setTipoMensagem('erro'); return;
    }
    if (!requisitos.valido) {
      setMensagem('A senha nao atende aos criterios'); setTipoMensagem('erro'); return;
    }
    setCarregando(true);
    setMensagem('');

    try {
      const formData = new FormData();
      formData.append('senha', senha);
      formData.append('confirm-senha', confirmSenha);
      formData.append('token', token);

      const response = await fetch('/php/auth/alterarsenha.php', { method: 'POST', body: formData });
      const data = await response.json();

      if (response.ok) {
        setMensagem(data.sucesso || 'Senha alterada com sucesso!');
        setTipoMensagem('sucesso');
        setTimeout(() => navigate('/login'), 2500);
      } else {
        setMensagem(data.erro || 'Erro ao atualizar senha');
        setTipoMensagem('erro');
      }
    } catch {
      setMensagem('Erro de conexao. Tente novamente.');
      setTipoMensagem('erro');
    } finally {
      setCarregando(false);
    }
  };

  const msgBg = tipoMensagem === 'sucesso' ? '#ecfdf5' : '#fef2f2';
  const msgColor = tipoMensagem === 'sucesso' ? '#065f46' : '#dc2626';
  const msgBorder = tipoMensagem === 'sucesso' ? '#a7f3d0' : '#fecaca';

  const reqIcon = (ok) => ({ ...styles.reqIcon, color: ok ? '#059669' : '#9ca3af' });
  const reqText = (ok) => ({ color: ok ? '#059669' : '#6b7280', fontWeight: ok ? 500 : 400 });

  return (
    <>
      <Acessibilidade leituraAtiva={leituraAtiva} setLeituraAtiva={setLeituraAtiva} />
      <div style={styles.page}>
        <div style={styles.container}>
          <div style={styles.brand}>
            <img src="/img/logoSenai.png" alt="SENAI" style={styles.logo} />
            <h1 style={styles.brandTitle}>Biblioteca SENAI</h1>
            <p style={styles.brandSub}>Redefinicao de Senha</p>
          </div>

          <div style={styles.card}>
            <div style={styles.iconCircle}>
              <i className="fas fa-key" style={{ color: '#3b82f6', fontSize: '1.2rem' }} />
            </div>
            <h2 style={styles.title}>Criar nova senha</h2>
            <p style={styles.subtitle}>Escolha uma senha segura para sua conta</p>

            {mensagem && (
              <div style={{ ...styles.message, background: msgBg, color: msgColor, border: `1px solid ${msgBorder}` }}>
                {mensagem}
              </div>
            )}

            <form onSubmit={handleSubmit} style={styles.form}>
              <div>
                <label htmlFor="senha" style={styles.label}>Nova Senha</label>
                <div style={styles.inputWrap}>
                  <input
                    type={mostrarSenha ? 'text' : 'password'}
                    id="senha"
                    placeholder="Digite sua nova senha"
                    maxLength={50}
                    required
                    value={senha}
                    onChange={(e) => setSenha(e.target.value)}
                    style={styles.input}
                  />
                  <button type="button" onClick={() => setMostrarSenha(!mostrarSenha)} style={styles.eyeBtn}>
                    <i className={`fas ${mostrarSenha ? 'fa-eye-slash' : 'fa-eye'}`} />
                  </button>
                </div>
              </div>

              <div>
                <label htmlFor="confirm-senha" style={styles.label}>Confirmar Senha</label>
                <div style={styles.inputWrap}>
                  <input
                    type={mostrarConfirmar ? 'text' : 'password'}
                    id="confirm-senha"
                    placeholder="Confirme sua senha"
                    maxLength={50}
                    required
                    value={confirmSenha}
                    onChange={(e) => setConfirmSenha(e.target.value)}
                    style={styles.input}
                  />
                  <button type="button" onClick={() => setMostrarConfirmar(!mostrarConfirmar)} style={styles.eyeBtn}>
                    <i className={`fas ${mostrarConfirmar ? 'fa-eye-slash' : 'fa-eye'}`} />
                  </button>
                </div>
              </div>

              <div style={styles.requirementsBox}>
                <div style={styles.reqTitle}>Requisitos da senha:</div>
                <ul style={styles.reqList}>
                  <li style={styles.reqItem}>
                    <i className="fa-solid fa-circle" style={reqIcon(requisitos.min)} />
                    <span style={reqText(requisitos.min)}>No minimo 8 caracteres</span>
                  </li>
                  <li style={styles.reqItem}>
                    <i className="fa-solid fa-circle" style={reqIcon(requisitos.letras)} />
                    <span style={reqText(requisitos.letras)}>Maiuscula e minuscula</span>
                  </li>
                  <li style={styles.reqItem}>
                    <i className="fa-solid fa-circle" style={reqIcon(requisitos.numero)} />
                    <span style={reqText(requisitos.numero)}>Pelo menos um numero</span>
                  </li>
                  <li style={styles.reqItem}>
                    <i className="fa-solid fa-circle" style={reqIcon(requisitos.especial)} />
                    <span style={reqText(requisitos.especial)}>Caractere especial</span>
                  </li>
                </ul>
              </div>

              <button
                type="submit"
                disabled={!requisitos.valido || carregando}
                style={{ ...styles.submitBtn, ...(!requisitos.valido || carregando ? styles.submitBtnDisabled : {}) }}
              >
                {carregando ? 'Salvando...' : 'Criar nova senha'}
              </button>

              <div style={styles.cancelLink}>
                <a href="/login" style={styles.link}>Cancelar</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </>
  );
}
