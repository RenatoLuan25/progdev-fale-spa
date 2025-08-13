<?php
// Se for envio do formulário, salvar no arquivo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = strip_tags($_POST['nome'] ?? '');
    $email = strip_tags($_POST['email'] ?? '');
    $mensagem = strip_tags($_POST['mensagem'] ?? '');
    $linha = "Nome: $nome | Email: $email | Mensagem: $mensagem" . PHP_EOL;
    file_put_contents(__DIR__ . '/contatos.txt', $linha, FILE_APPEND);
    echo "<script>alert('Mensagem enviada com sucesso!');window.location.hash='#/fale';</script>";
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PROG.DEV • Protótipo acadêmico</title>
  <style>
   
* { box-sizing: border-box; }

body {
  font-family: Arial, sans-serif;
  margin: 0;
  background: #f7f7f7;
  color: #333;
}


.navbar {
  background: #2367c7;         
  color: #fff;
  padding: 8px 0;
}
.navbar .wrap {
  max-width: 860px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  padding: 0 10px;
}
.brand { font-weight: bold; font-size: 18px; }
nav { margin-left: auto; }
nav a {
  color: #fff;
  text-decoration: none;
  font-size: 14px;
  padding: 6px 8px;
  margin-left: 6px;
  border-radius: 2px;
}
nav a:hover { text-decoration: underline; }
nav a.active { background: rgba(255,255,255,0.25); }
.btn { background: orange; border-radius: 3px; }

/* Conteúdo geral */
.container { max-width: 860px; margin: 0 auto; padding: 12px; }
.hero {
  background: #fff;
  border: 1px solid #dcdcdc;
  border-radius: 3px;
  padding: 12px;
}
.hero h1 { margin: 0 0 8px; }

/* Cartões/grades bem simples */
.grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 10px;
  margin-top: 12px;
}
@media (min-width: 720px) {
  .grid { grid-template-columns: repeat(3, 1fr); }
}
.card {
  background: #fff;
  border: 1px solid #dcdcdc;
  border-radius: 3px;
  padding: 10px;
}
.card h3 { margin: 6px 0; }
small.muted { color: #777; }

/* Formulário de Fale Conosco */
form { display: flex; flex-direction: column; gap: 8px; }
input, textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #bbb;
  border-radius: 3px;
  font-size: 14px;
  background: #fff;
}
button {
  background: #2367c7;
  color: #fff;
  border: none;
  padding: 9px 10px;
  border-radius: 3px;
  cursor: pointer;
}
button:hover { opacity: 0.9; }


footer {
  background: #2367c7;
  color: #fff;
  text-align: center;
  font-size: 13px;
  padding: 12px 8px;
  margin-top: 18px;
}
footer a { color: #fff; text-decoration: underline; }

  </style>
</head>
<body>
  <header class="navbar">
    <div class="wrap">
      <div class="brand">PROG.DEV</div>
      <nav>
        <a href="#/home" data-route="home" class="active">Home</a>
        <a href="#/quem" data-route="quem">Quem Somos</a>
        <a href="#/fale" data-route="fale">Fale Conosco</a>
      </nav>
    </div>
  </header>

  <main id="app" class="container"></main>

  <footer>
    <span>© <?php echo date('Y'); ?> PROG.DEV</span>
    <a href="#/fale">Fale Conosco</a>
  </footer>

  <script>
    const routes = {
      home: () => `
        <section class="hero">
          <h1>Bem-vindo à PROG.DEV</h1>
          <p>Protótipo acadêmico simples em uma única página.</p>
        </section>
      `,
      quem: () => `
        <section class="hero">
          <h1>Quem Somos</h1>
          <p>A <strong>PROG.DEV</strong> é uma empresa fictícia criada para fins de estudo.</p>
        </section>
      `,
      fale: () => `
        <section class="hero">
          <h1>Fale Conosco</h1>
          <form method="post">
            <input type="text" name="nome" placeholder="Seu nome" required>
            <input type="email" name="email" placeholder="Seu e-mail" required>
            <textarea name="mensagem" placeholder="Sua mensagem" rows="4" required></textarea>
            <button type="submit">Enviar</button>
          </form>
        </section>
      `
    };

    const app = document.getElementById("app");
    function setActive(route){
      document.querySelectorAll('nav a[data-route]').forEach(a=>{
        a.classList.toggle('active', a.dataset.route===route);
      });
    }
    function renderFromHash(){
      const route = (location.hash.replace("#/","") || "home");
      app.innerHTML = (routes[route] ? routes[route]() : routes.home());
      setActive(route);
    }
    window.addEventListener("hashchange", renderFromHash);
    document.addEventListener("DOMContentLoaded", renderFromHash);
  </script>
</body>
</html>
