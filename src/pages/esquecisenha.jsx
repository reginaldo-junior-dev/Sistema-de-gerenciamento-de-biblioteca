import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { formatarCPF, validarCPF } from '../utils/validacaoCpfSenha';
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
    margin: '0 0 28px',
  },
  form: {
    display: 'flex',
    flexDirection: 'column',
    gap: '20px',
  },
  label: {
    fontSize: '0.85rem',
    fontWeight: 600,
    color: '#374151',
    marginBottom: '6px',
    display: 'block',
  },
  input: {
    width: '100%',
    padding: '14px 16px',
    border: '2px solid #e2e8f0',
    borderRadius: '12px',
    fontSize: '0.95rem',
    background: '#f8fafc',
    color: '#1e293b',
    outline: 'none',
    transition: 'all 0.2s ease',
  },
  cpfError: {
    color: '#ef4444',
    fontSize: '0.82rem',
    fontWeight: 500,
    marginTop: '4px',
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
  backLink: {
    textAlign: 'center',
    fontSize: '0.88rem',
    color: '#64748b',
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

export default function RedefinirSenha() {
  const navigate = useNavigate();
  const [cpf, setCpf] = useState('');
  const [cpfValido, setCpfValido] = useState(null);
  const [valido, setValido] = useState(false);
  const [mensagem, setMensagem] = useState('');
  const [tipoMensagem, setTipoMensagem] = useState('');
  const [carregando, setCarregando] = useState(false);
  const [leituraAtiva, setLeituraAtiva] = useState(false);

  useEffect(() => {
    setValido(cpfValido === true);
  }, [cpfValido]);

  const handleCPFChange = (e) => {
    const valor = e.target.value;
    const formatado = formatarCPF(valor);
    setCpf(formatado);
    if (mensagem) { setMensagem(''); setTipoMensagem(''); }
    const cpfLimpo = formatado.replace(/\D/g, '');
    setCpfValido(cpfLimpo.length === 11 ? validarCPF(cpfLimpo) : null);
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!valido) return;
    setCarregando(true);
    setMensagem('Enviando...');
    setTipoMensagem('info');

    try {
      const response = await fetch('/php/emails/enviar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cpf: cpf.replace(/\D/g, '') }),
      });
      const data = await response.json();

      if (response.ok) {
        setMensagem(data.sucesso || 'Link enviado para o e-mail cadastrado!');
        setTipoMensagem('sucesso');
        setTimeout(() => { setCpf(''); setCpfValido(null); setMensagem(''); setTipoMensagem(''); }, 2500);
      } else {
        setMensagem(data.erro || 'Erro ao enviar email');
        setTipoMensagem('erro');
      }
    } catch {
      setMensagem('Erro de conexao. Tente novamente.');
      setTipoMensagem('erro');
    } finally {
      setCarregando(false);
    }
  };

  const msgBg = tipoMensagem === 'sucesso' ? '#ecfdf5' : tipoMensagem === 'erro' ? '#fef2f2' : '#eff6ff';
  const msgColor = tipoMensagem === 'sucesso' ? '#065f46' : tipoMensagem === 'erro' ? '#dc2626' : '#1e40af';
  const msgBorder = tipoMensagem === 'sucesso' ? '#a7f3d0' : tipoMensagem === 'erro' ? '#fecaca' : '#bfdbfe';

  return (
    <>
      <Acessibilidade leituraAtiva={leituraAtiva} setLeituraAtiva={setLeituraAtiva} />
      <div style={styles.page}>
        <div style={styles.container}>
          <div style={styles.brand}>
            <img src="/img/logoSenai.png" alt="SENAI" style={styles.logo} />
            <h1 style={styles.brandTitle}>Biblioteca SENAI</h1>
            <p style={styles.brandSub}>Recuperacao de Senha</p>
          </div>

          <div style={styles.card}>
            <div style={styles.iconCircle}>
              <i className="fas fa-lock" style={{ color: '#3b82f6', fontSize: '1.2rem' }} />
            </div>
            <h2 style={styles.title}>Esqueceu a senha?</h2>
            <p style={styles.subtitle}>Digite seu CPF para receber o link de redefinicao por email</p>

            {mensagem && (
              <div style={{ ...styles.message, background: msgBg, color: msgColor, border: `1px solid ${msgBorder}` }}>
                {mensagem}
              </div>
            )}

            <form onSubmit={handleSubmit} style={styles.form}>
              <div>
                <label htmlFor="cpf" style={styles.label}>CPF</label>
                <input
                  type="text"
                  id="cpf"
                  placeholder="Digite seu CPF"
                  maxLength={14}
                  value={cpf}
                  onChange={handleCPFChange}
                  required
                  disabled={carregando}
                  style={styles.input}
                />
                {cpfValido === false && (
                  <div style={styles.cpfError}>CPF invalido.</div>
                )}
              </div>

              <button
                type="submit"
                disabled={!valido || carregando}
                style={{ ...styles.submitBtn, ...(!valido || carregando ? styles.submitBtnDisabled : {}) }}
              >
                {carregando ? 'Enviando...' : 'Receber link de redefinicao'}
              </button>

              <div style={styles.backLink}>
                <a href="/login" style={styles.link}>Voltar para o login</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </>
  );
}
