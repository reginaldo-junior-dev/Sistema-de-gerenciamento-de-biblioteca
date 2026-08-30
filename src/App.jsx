import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { useEffect } from 'react';
import './styles/style.css';
import Login from './pages/Login';
import LoginBibliotecario from './pages/LoginBibliotecario';
import CadastroUsuario from './pages/cadastroUsuario';
import RecuperarSenha from './pages/esquecisenha';
import AlterarSenha from './pages/alterarsenha';
import CadastroLivro from './pages/CadastroLivro';
import EditarLivro from './pages/EditarLivro';
import EditarUsuario from './pages/EditarUsuario';
import MeuPerfil from './pages/MeuPerfil';
import MeusEmprestimos from './pages/MeusEmprestimos';
import GerenciarEmprestimos from './pages/GerenciarEmprestimos';
import Biblioteca from './pages/Biblioteca';
import BibliotecaBibliotecario from './pages/BibliotecaBibliotecario';
import ListaUsuarios from './pages/ListaUsuarios';
import Relatorios from './pages/Relatorios';
import viteLogo from '/vite.svg';
import { iniciarScript } from './utils/script';
function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Biblioteca />} />
        <Route path="/biblioteca" element={<Biblioteca />} />
        <Route path="/bibliotecario" element={<BibliotecaBibliotecario />} />
        <Route path="/cadastrousuario" element={<CadastroUsuario />} />
        <Route path="/esquecisenha" element={<RecuperarSenha />} />
        <Route path="/alterarsenha" element={<AlterarSenha/>} />
        <Route path="/cadastro-livro" element={<CadastroLivro />} />
        <Route path="/cadastrolivro" element={<CadastroLivro />} />
        <Route path="/editar-livro/:id" element={<EditarLivro />} />
        <Route path="/login" element={<Login />} />
        <Route path="/login-bibliotecario" element={<LoginBibliotecario />} />

        <Route path="/usuarios" element={<ListaUsuarios />} />
        <Route path="/editarusuario/:id" element={<EditarUsuario />} />
        <Route path="/meu-perfil" element={<MeuPerfil />} />
        <Route path="/meus-emprestimos" element={<MeusEmprestimos />} />
        <Route path="/gerenciar-emprestimos" element={<GerenciarEmprestimos />} />
        <Route path="/relatorios" element={<Relatorios />} />

      </Routes>
    </BrowserRouter>
  );
}

export default App;

  