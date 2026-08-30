import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Acessibilidade from '../components/acessibilidade';
import styles from '../styles/LoginBibliotecario.module.css';

export default function LoginBibliotecario() {
  const navigate = useNavigate();
  const [showPassword, setShowPassword] = useState(false);
  const [login, setLogin] = useState('');
  const [senha, setSenha] = useState('');
  const [erro, setErro] = useState('');
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErro('');
    setLoading(true);

    const formData = new URLSearchParams();
    formData.append('login', login);
    formData.append('senha', senha);

    try {
      const response = await fetch('/php/auth/login.php', {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString(),
      });

      const responseData = await response.json();

      if (response.ok && responseData.success) {
        if (responseData.tipo_usuario === 'bibliotecario') {
          sessionStorage.setItem('userName', responseData.nome);
          sessionStorage.setItem('isLoggedIn', 'true');
          sessionStorage.setItem('tipoUsuario', responseData.tipo_usuario);
          sessionStorage.setItem('userId', responseData.id);
          navigate('/bibliotecario');
        } else {
          setErro('Acesso restrito apenas para bibliotecarios.');
        }
      } else {
        setErro(responseData.message || 'Erro no login');
      }
    } catch (error) {
      setErro('Erro na conexao com o servidor.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <>
      <Acessibilidade />
      <div className={styles.page}>
        <div className={styles.container}>
          <div className={styles.brand}>
            <img src="/img/logoSenai.png" alt="SENAI" className={styles.logo} />
            <div className={styles.brandText}>
              <h1>Acesso Bibliotecario</h1>
              <p>Sistema de Gerenciamento da Biblioteca</p>
            </div>
          </div>

          <div className={styles.card}>
            <div className={styles.cardHeader}>
              <div className={styles.iconCircle}>
                <i className="fas fa-shield-alt" />
              </div>
              <h2>Area Restrita</h2>
              <p>Painel administrativo da biblioteca</p>
            </div>

            <form onSubmit={handleSubmit} className={styles.form}>
              <div className={styles.field}>
                <label htmlFor="login" className={styles.label}>
                  <i className="fas fa-envelope" />
                  Email ou CPF
                </label>
                <input
                  type="text"
                  id="login"
                  name="login"
                  placeholder="Digite seu email ou CPF"
                  required
                  value={login}
                  onChange={(e) => setLogin(e.target.value)}
                  autoComplete="username"
                  className={styles.input}
                />
              </div>

              <div className={styles.field}>
                <label htmlFor="senha" className={styles.label}>
                  <i className="fas fa-lock" />
                  Senha
                </label>
                <div className={styles.passwordWrapper}>
                  <input
                    id="senha"
                    name="senha"
                    type={showPassword ? 'text' : 'password'}
                    placeholder="Digite sua senha"
                    required
                    value={senha}
                    onChange={(e) => setSenha(e.target.value)}
                    autoComplete="current-password"
                    className={styles.input}
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword(!showPassword)}
                    className={styles.togglePassword}
                    aria-label={showPassword ? 'Ocultar senha' : 'Mostrar senha'}
                  >
                    <i className={`fas ${showPassword ? 'fa-eye-slash' : 'fa-eye'}`} />
                  </button>
                </div>
              </div>

              <div className={styles.forgotPassword}>
                <Link to="/esquecisenha">Esqueci minha senha</Link>
              </div>

              {erro && (
                <div className={styles.error} role="alert">
                  <i className="fas fa-exclamation-circle" /> {erro}
                </div>
              )}

              <button type="submit" className={styles.submitButton} disabled={loading}>
                {loading ? (
                  <>
                    <span className={styles.spinner} /> Entrando...
                  </>
                ) : (
                  'Acessar Painel'
                )}
              </button>
            </form>
          </div>
        </div>
      </div>
    </>
  );
}
