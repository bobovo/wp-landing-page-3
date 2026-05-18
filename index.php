<?php
// index.php – Landing page moderna para um consultório de dentista
// O arquivo contém HTML + CSS inline (no <style>) e um formulário de contato.
// Ele pode ser usado direto dentro do WordPress ou como página estática.
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Consultório Odontológico – Sorriso Saudável</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
<style>
/* Reset e tipografia */
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Inter',sans-serif;background:#f7f7f7;color:#444;}
a{color:inherit;text-decoration:none;}
ul{list-style:none;}
img{max-width:100%;height:auto;}

/* Layout geral */
.container{max-width:1200px;margin:0 auto;padding:0 15px;}
section{padding:80px 0;}
h2{font-family:'Playfair Display',serif;font-weight:700;color:#333;margin-bottom:1rem;text-align:center;}
hr{width:60px;height:4px;background:#ff6b6b;margin:0 auto 2rem;border:none;}

/* Hero */
.hero{background:linear-gradient(135deg,#004080,#006680);color:#fff;position:relative;overflow:hidden;}
.hero::before{content:'';position:absolute;inset:0;background:url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150"><circle cx="75" cy="75" r="3" fill="rgba(255,255,255,0.1)"/></svg>') repeat;background-size:60px;animation:float 20s linear infinite;}
@keyframes float{0%{transform:translateY(0);}100%{transform:translateY(-30px);}}
.hero .content{position:relative;z-index:2;text-align:center;padding:120px 0;}
.hero h1{font-size:3.5rem;font-weight:700;margin-bottom:1rem;}
.hero p{font-size:1.3rem;max-width:700px;margin:0 auto 2rem;}
.hero .cta{background:#ff6b6b;padding:15px 35px;border-radius:50px;color:#fff;font-weight:600;font-size:1.1rem;display:inline-block;transition:transform .3s;background:linear-gradient(45deg,#ff6b6b,#ff5252);box-shadow:0 5px 15px rgba(0,0,0,0.15);}
.hero .cta:hover{transform:translateY(-3px);}

/* Serviços */
.services .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:30px;margin-top:3rem;}
.service{background:#fff;border-radius:12px;padding:30px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.07);transition:transform .3s;}
.service:hover{transform:translateY(-8px);}
.service i{font-size:3rem;color:#006680;margin-bottom:15px;}
.service h3{font-size:1.5rem;font-weight:600;margin-bottom:10px;}
.service p{color:#666;font-size:0.95rem;line-height:1.5;}

/* Formulário */
.contact{background:#fafafa;}
.form{max-width:700px;margin:0 auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.07);}
.form-group{margin-bottom:15px;}
.form-group label{display:block;font-weight:600;margin-bottom:5px;}
.form-group input,.form-group textarea{width:100%;padding:12px 15px;border:1px solid #ddd;border-radius:6px;font-size:1rem;background:#fafafa;}
.form-group textarea{resize:vertical;height:120px;}
.btn-submit{display:block;width:100%;padding:13px;background:#006680;color:#fff;border:none;border-radius:6px;font-size:1rem;font-weight:600;cursor:pointer;transition:background .3s}
.btn-submit:hover{background:#004980}

/* Footer */
footer{background:#004080;color:#fff;text-align:center;padding:20px 0;}
footer p{margin-bottom:8px;}
footer .social{margin-top:10px;}
footer .social a{color:#fff;font-size:1.6rem;margin:0 12px;transition:color .3s}
footer .social a:hover{color:#ff6b6b}
@media(max-width:768px){
    .hero h1{font-size:2.5rem;}
    .hero p{font-size:1rem;}
}
</style>
</head>
<body>

<!-- Navbar (Opcional) -->
<nav style="background:#fff;padding:20px 0;box-shadow:0 1px 3px rgba(0,0,0,.1);">
    <div class="container" style="display:flex;justify-content:space-between;align-items:center;">
        <a href="#" style="font-size:1.8rem;font-weight:700;color:#004080;font-family:'Playfair Display', serif;">📍 OdontoCare</a>
        <div>
            <a href="#services" style="margin:0 12px;color:#004080;">Serviços</a>
            <a href="#contact" style="margin:0 12px;color:#004080;">Contato</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="content">
        <h1>Seu Sorriso Merece o Melhor</h1>
        <p>Consultório Odontológico “OdontoCare” – serviços de cuidados dentários de excelência, com equipe especializada e tecnologia avançada.</p>
        <a href="#contact" class="cta">Agende uma consulta</a>
    </div>
</section>

<!-- Serviços -->
<section id="services" class="services">
    <div class="container">
        <h2>O que oferecemos</h2>
        <hr>
        <div class="grid">
            <div class="service">
                <i class="fas fa-tooth"></i>
                <h3>Dentística Restauradora</h3>
                <p>Próteses, coroas e restaurações de última geração para restaurar a saúde e estética dos seus dentes.</p>
            </div>
            <div class="service">
                <i class="fas fa-laser"></i>
                <h3>Odontologia Estética</h3>
                <p>Blanqueamento, facetas, lentes de contato e design de sorriso para realçar sua autoestima.</p>
            </div>
            <div class="service">
                <i class="fas fa-ring"></i>
                <h3>Implantes Cirúrgicos</h3>
                <p>Implantes de alta qualidade, guia 3D e planejamento digital para resultados seguros e duradouros.</p>
            </div>
            <div class="service">
                <i class="fas fa-child"></i>
                <h3>Odontopediatria</h3>
                <p>Cuidados preventivos e corretivos para crianças, com um ambiente amigável e tranquilizador.</p>
            </div>
            <div class="service">
                <i class="fas fa-dent"></i>
                <h3>Ortodontia Digital</h3>
                <p>Clareamento combinado com alinhadores invisíveis para correção estética e funcional.</p>
            </div>
            <div class="service">
                <i class="fas fa-heartbeat"></i>
                <h3>Saúde Bucal Integral</h3>
                <p>Exames regulares, profilaxia e tratamento de doenças periodontais, para seu sorriso completo.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contato -->
<section id="contact" class="contact">
    <div class="container">
        <h2 style="text-align:center;">Fale Conosco</h2>
        <hr style="margin-bottom:40px;">
        <form class="form" method="post" action="enviar.php" target="_blank">
            <div class="form-group">
                <label for="nome">Nome Completo</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="email">E‑mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone" name="telefone" pattern="[0-9]+" required>
            </div>
            <div class="form-group">
                <label for="servico">Serviço de Interesse</label>
                <select id="servico" name="servico" required>
                    <option value="">Selecione</option>
                    <option value="dentistica-restauradora">Dentística Restauradora</option>
                    <option value="estetica">Odontologia Estética</option>
                    <option value="implantes">Implantes Cirúrgicos</option>
                    <option value="pediatria">Odontopediatria</option>
                    <option value="ortodontia">Ortodontia Digital</option>
                    <option value="saude-bucal">Saúde Bucal Integral</option>
                </select>
            </div>
            <div class="form-group">
                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" placeholder="Qualquer dúvida ou comentário..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Enviar Mensagem</button>
        </form>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2024 OdontoCare – Consultório Odontológico.</p>
    <p>🌐 Rua do Sorriso, 123 – Centro | ☎️ (11) 1234-5678 | ✉️ contato@odontoare.com.br</p>
    <div class="social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
    </div>
</footer>

<script>
    // Simples feedback ao enviar o formulário (substitua "enviar.php" por seu endpoint)
    const form = document.querySelector('.form');
    form.addEventListener('submit', function (e) {
        // Bloqueia o endereço real – em teste, mostro um popup
        e.preventDefault();
        alert('Formulário enviado! Em breve entraremos em contato.');
    });
</script>
</body>
</html>
