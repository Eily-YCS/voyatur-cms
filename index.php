<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/settings.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$siteName = setting('site_name', 'Voyatur Turismo');
$heroTitle = setting('hero_title', 'Explore o mundo com a Voyatur!');
$heroSubtitle = setting('hero_subtitle', 'Roteiros personalizados, atendimento exclusivo e experiências cuidadosamente planejadas para você.');
$heroButtonText = setting('hero_button_text', 'Solicitar orçamento');
$heroButtonLink = setting('hero_button_link', 'https://wa.me/553492654284');
$instagramUrl = setting('instagram_url', 'https://www.instagram.com/voyaturturismooficial/');
$whatsappNumber = preg_replace('/\D+/', '', setting('whatsapp_number', '553492654284')) ?: '553492654284';
$whatsappUrl = 'https://wa.me/' . $whatsappNumber;
$contactEmail = setting('contact_email', 'atendimentovoyatur@gmail.com');
$contactPhone = setting('contact_phone', '(34) 9265-4284');
$address = setting('address', 'Av. Santos Dumont, 2924 — Uberaba, Minas Gerais');
$viajeComElasUrl = setting('viaje_com_elas_url', 'https://viajecomelas.com.br/');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($siteName) ?> | Agência de Viagens</title>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root{
      --preto:#050505;
      --off:#f7f2ef;
      --rose:#d9b1aa;
      --rose2:#e8cfcb;
      --texto:#2b2524;
      --cinza:#746b68;
      --branco:#ffffff;
      --borda:rgba(217,177,170,.35);
    }

*{margin:0;padding:0;box-sizing:border-box} html{scroll-behavior:smooth}
body{
    font-family:'Montserrat', sans-serif;
    color:var(--texto);
    background:var(--off);
    overflow-x:hidden;
    }
    a{text-decoration:none;color:inherit}
    img{max-width:100%;display:block}

    /* HEADER */
.header{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  z-index:1000;

  padding:14px 6%;

  display:flex;
  align-items:center;
  justify-content:space-between;

  background:transparent;

  transition:
    background .4s ease,
    padding .4s ease,
    box-shadow .4s ease,
    backdrop-filter .4s ease;
}

/* NAVBAR AO ROLAR */

.header.scrolled{
  background:rgba(5,5,5,.82);

  backdrop-filter:blur(18px);

  -webkit-backdrop-filter:blur(18px);

  padding:2px 2%;

  box-shadow:0 8px 30px rgba(0,0,0,.18);

  border-bottom:1px solid rgba(255,255,255,.06);
}

    .brand{
      display:flex;
      align-items:center;
      gap:12px;
      color:white;
      letter-spacing:3px;
      font-size:14px;
      text-transform:uppercase;
    }
    .brand img{width:120px;height:auto}

    .nav{
      display:flex;
      align-items:center;
      gap:28px;
      font-size:11px;
      letter-spacing:2px;
      color:white;
      text-transform:uppercase;
    }
    .nav a{opacity:.9;transition:.3s}
    .nav a:hover{color:var(--rose2)}

    .btn-header{
      padding:12px 22px;
      border:1px solid var(--rose);
      border-radius:999px;
      color:white;
      font-size:12px;
      letter-spacing:1.5px;
      transition:.3s;
    }
    .btn-header:hover{background:var(--rose);color:var(--preto)}

    .menu-mobile{display:none;color:white;font-size:28px;cursor:pointer}

    /* HERO */
  .hero{
  min-height:100vh;
  position:relative;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:120px 6% 70px;
  color:white;
  overflow:hidden;
}
.hero-content{
  max-width:1400px;

  display:flex;
  flex-direction:column;

  align-items:flex-start;

  text-align:left;
}
.hero-slider{
  position:absolute;
  inset:0;
  z-index:-2;
}

.hero-slide{
  position:absolute;
  inset:0;
  background-size:cover;
  background-position:center;
  opacity:0;
  transition:opacity 1.3s ease;
}

.hero-slide.active{
  opacity:1;
}

.hero::after{
  content:"";
  position:absolute;
  inset:0;
  background:rgba(0,0,0,.45);
  z-index:-1;
}
    .tag{
      display:inline-block;
      margin-bottom:22px;
      padding:10px 18px;
      border:1px solid rgba(255,255,255,.35);
      border-radius:999px;
      font-size:12px;
      letter-spacing:2.5px;
      text-transform:uppercase;
      background:rgba(255,255,255,.08);
    }
    .hero h1{
      font-family:'Cormorant Garamond', serif;
      font-weight:400;
      font-size:clamp(54px,8vw,116px);
      line-height:.95;
      margin-bottom:24px;
    }
    .hero p{
      max-width:760px;

  margin:28px 0 36px;

  text-align:left;
      font-size:17px;
      line-height:1.8;
      color:rgba(255,255,255,.88);
    }
    .hero-buttons{
      display:flex;
      justify-content:center;
      gap:16px;
      flex-wrap:wrap;
    }
    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      padding:15px 30px;
      border-radius:999px;
      font-size:13px;
      letter-spacing:1.5px;
      text-transform:uppercase;
      transition:.3s ease;
      cursor:pointer;
    }
    .btn-primary{background:var(--rose);color:var(--preto)}
    .btn-primary:hover{background:var(--rose2);transform:translateY(-2px)}
    .btn-secondary{border:1px solid rgba(255,255,255,.45);color:white}
    .btn-secondary:hover{background:white;color:var(--preto);transform:translateY(-2px)}

    /* SECTIONS */
    section{padding:100px 6%}
    .section-head{
      max-width:780px;
      margin:0 auto 54px;
      text-align:center;
    }
    .eyebrow{
      color:var(--rose);
      font-size:12px;
      letter-spacing:3px;
      text-transform:uppercase;
      margin-bottom:14px;
      font-weight:600;
    }
    .section-head h2{
      font-family:'Cormorant Garamond', serif;
      font-size:clamp(38px,5vw,68px);
      font-weight:400;
      line-height:1;
      margin-bottom:18px;
    }
    .section-head p{
      color:var(--cinza);
      font-size:16px;
      line-height:1.8;
    }

    /* SOBRE */
    .about{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:60px;
      align-items:center;
    }
    .about-img{
      min-height:560px;
      border-radius:34px;
      overflow:hidden;
      background:url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1200&q=80') center/cover;
      box-shadow:0 30px 80px rgba(0,0,0,.12);
    }
    .about-text h2{
      font-family:'Cormorant Garamond', serif;
      font-size:56px;
      font-weight:400;
      line-height:1;
      margin-bottom:22px;
    }
    .about-text p{
      color:var(--cinza);
      line-height:1.9;
      margin-bottom:18px;
    }
    .about-list{
      margin-top:28px;
      display:grid;
      gap:14px;
    }
    .about-list div{
      padding:18px 20px;
      border:1px solid var(--borda);
      border-radius:18px;
      background:rgba(255,255,255,.45);
    }

    /* CARROSSEL */
    .destinos{background:#fffaf8}
    .carousel-wrap{position:relative;overflow:hidden}
    .carousel{
      display:flex;
      gap:24px;
      transition:transform .5s ease;
    }
    .card{
      min-width:32%;
      height:480px;
      border-radius:32px;
      overflow:hidden;
      position:relative;
      box-shadow:0 20px 60px rgba(0,0,0,.12);
      background:#ddd;
    }
    .card img{width:100%;height:100%;object-fit:cover;transition:.5s}
    .card:hover img{transform:scale(1.06)}
    .card::after{
      content:"";
      position:absolute;
      inset:0;
      background:linear-gradient(to top,rgba(0,0,0,.68),rgba(0,0,0,.05));
    }
    .card-info{
      position:absolute;
      left:26px;
      right:26px;
      bottom:26px;
      color:white;
      z-index:2;
    }
    .card-info span{
      font-size:11px;
      letter-spacing:2px;
      text-transform:uppercase;
      color:var(--rose2);
    }
    .card-info h3{
      font-family:'Cormorant Garamond', serif;
      font-size:42px;
      font-weight:400;
      margin:8px 0;
    }
    .card-info p{font-size:14px;line-height:1.6;color:rgba(255,255,255,.82)}

    .carousel-controls{
      display:flex;
      justify-content:center;
      gap:14px;
      margin-top:34px;
    }
    .arrow{
      width:48px;height:48px;
      border-radius:50%;
      border:1px solid var(--rose);
      background:transparent;
      color:var(--texto);
      font-size:24px;
      cursor:pointer;
      transition:.3s;
    }
    .arrow:hover{background:var(--rose);color:white}

    /* SERVIÇOS */
    .services-grid{
      display:grid;
      grid-template-columns:repeat(4,1fr);
      gap:20px;
    }
    .service{
      padding:34px 26px;
      border:1px solid var(--borda);
      border-radius:28px;
      background:rgba(255,255,255,.52);
      transition:.3s;
    }
    .service:hover{transform:translateY(-6px);box-shadow:0 22px 60px rgba(0,0,0,.08)}
    .service .icon{font-size:34px;margin-bottom:22px}
    .service h3{font-size:18px;margin-bottom:12px;font-weight:500}
    .service p{font-size:14px;line-height:1.8;color:var(--cinza)}

    /* COMO FUNCIONA */
    .steps{background:var(--preto);color:white}
    .steps .section-head p{color:rgba(255,255,255,.7)}
    .steps-grid{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:24px;
    }
    .step{
      padding:36px;
      border:1px solid rgba(255,255,255,.12);
      border-radius:30px;
      background:rgba(255,255,255,.04);
    }
    .step span{
      font-family:'Cormorant Garamond', serif;
      font-size:54px;
      color:var(--rose);
    }
    .step h3{margin:18px 0 12px;font-weight:500}
    .step p{color:rgba(255,255,255,.68);line-height:1.8;font-size:14px}

    /* CTA */
    .cta{
      margin:0 6% 100px;
      padding:80px 40px;
      border-radius:42px;
      text-align:center;
      color:white;
      background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)), url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=80') center/cover;
    }
    .cta h2{
      font-family:'Cormorant Garamond', serif;
      font-size:clamp(42px,6vw,76px);
      font-weight:400;
      margin-bottom:18px;
    }
    .cta p{max-width:620px;margin:0 auto 32px;color:rgba(255,255,255,.8);line-height:1.8}

    /* FOOTER */
footer{
  background:#000;

  padding:110px 6% 40px;

  color:white;
}

.footer-top{
  display:grid;

  grid-template-columns:
  1.4fr
  1fr
  1.1fr
  .8fr;

  gap:70px;

  margin-bottom:70px;
}

.footer-brand img{
  width:170px;

  margin-bottom:34px;
}

.footer-brand p{
  color:rgba(255,255,255,.68);

  line-height:2;

  font-size:15px;

  max-width:420px;

  margin-bottom:34px;
}

.footer-social{
  display:flex;

  gap:14px;
}

.footer-social a{
  width:48px;
  height:48px;

  border-radius:50%;

  border:1px solid rgba(217,177,170,.35);

  display:flex;
  align-items:center;
  justify-content:center;

  color:#d9b1aa;

  transition:.3s;
}

.footer-social a:hover{
  background:#d9b1aa;

  color:black;

  transform:translateY(-4px);
}

.footer-social svg{
  width:20px;
  height:20px;
}

.footer-column h4{
  font-size:20px;

  margin-bottom:28px;

  color:#e8cfcb;

  font-weight:500;

  letter-spacing:1px;
}

.footer-item{
  display:flex;

  align-items:center;

  gap:14px;

  margin-bottom:22px;

  color:rgba(255,255,255,.72);

  line-height:1.8;
}

.footer-item svg{
  width:18px;
  height:18px;

  color:#d9b1aa;

  margin-top:4px;

  flex-shrink:0;
}

.footer-links{
  display:flex;

  flex-direction:column;

  gap:18px;
}

.footer-links a{
  color:rgba(255,255,255,.72);

  transition:.3s;
}

.footer-links a:hover{
  color:#d9b1aa;

  transform:translateX(4px);
}

.footer-map{
  margin-top:20px;

  border-radius:24px;

  overflow:hidden;

  border:1px solid rgba(255,255,255,.08);
}

.footer-map iframe{
  width:100%;

  height:180px;

  border:0;

  filter:grayscale(100%) contrast(1.1);
}

.footer-bottom{
  border-top:1px solid rgba(255,255,255,.08);

  padding-top:30px;

  text-align:center;
}

.footer-bottom p{
  color:rgba(255,255,255,.42);

  font-size:14px;
}

@media(max-width:1100px){

  .footer-top{
    grid-template-columns:1fr 1fr;
  }

}

@media(max-width:700px){

  .footer-top{
    grid-template-columns:1fr;
  }

}

    /* WHATSAPP FLOAT */
    .whatsapp-float{
      position:fixed;
      right:24px;
      bottom:24px;
      width:62px;
      height:62px;
      border-radius:50%;
      background:var(--rose);
      color:var(--preto);
      display:flex;
      align-items:center;
      justify-content:center;
      z-index:1000;
      box-shadow:0 18px 40px rgba(0,0,0,.22);
      transition:.3s;
    }
    .whatsapp-float:hover{transform:translateY(-4px);background:var(--rose2)}
    .whatsapp-float svg{width:30px;height:30px;fill:currentColor}

    @keyframes fadeUp{
      from{opacity:0;transform:translateY(28px)}
      to{opacity:1;transform:translateY(0)}
    }

    @media(max-width:980px){
      .nav{display:none}
      .menu-mobile{display:block}
      .about{grid-template-columns:1fr}
      .card{min-width:70%}
      .services-grid{grid-template-columns:repeat(2,1fr)}
      .steps-grid{grid-template-columns:1fr}
      .footer-grid{grid-template-columns:1fr}
    }

    @media(max-width:620px){
      .header{padding:14px 5%}
      .brand img{width:78px}
      .hero{padding-top:110px}
      .hero-buttons{flex-direction:column}
      .btn{width:100%}
      section{padding:76px 5%}
      .about-img{min-height:390px}
      .card{min-width:86%;height:430px}
      .services-grid{grid-template-columns:1fr}
      .cta{margin:0 5% 76px;padding:64px 24px}
    }

    .service .icon{
  width:74px;
  height:74px;

  border-radius:50%;

  background:rgba(217,177,170,.12);

  display:flex;
  align-items:center;
  justify-content:center;

  color:#d9b1aa;

  margin-bottom:28px;
}

.service .icon svg{
  width:38px;
  height:38px;

  stroke:#d9b1aa;

  stroke-width:1.8;
}
.service span{
  display:block;
  width:42px;
  height:2px;

  background:#d9828b;

  margin:18px 0 22px;
}

.instagram{
  background:#fffaf8;

  padding:110px 6%;
}

.instagram-container{
  max-width:1550px;

  margin:0 auto;

  padding:28px;

  border-radius:42px;

  background:white;

  box-shadow:0 20px 60px rgba(0,0,0,.06);
}

.lightwidget-widget{
  width:100%;

  border:0;

  overflow:hidden;

  border-radius:26px;

  min-height:720px;

  display:block;
}

.footer-social i{
  font-size:20px;
  color:#d9b1aa;
}

.footer-social a:hover i{
  color:#000;
}

.footer-item i{
  margin-top:0;
}
.footer-item i{
  color:#d9b1aa;
}

.whatsapp-widget{
  position:fixed;
  right:24px;
  bottom:24px;
  z-index:2000;
}

.whatsapp-float{
  width:62px;
  height:62px;
  border-radius:50%;
  border:none;
  background:#d9b1aa;
  color:#000;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:30px;
  cursor:pointer;
  box-shadow:0 18px 40px rgba(0,0,0,.25);
  transition:.3s;
}

.whatsapp-float:hover{
  background:#e8cfcb;
  transform:translateY(-4px);
}

.whatsapp-box{
  position:absolute;
  right:0;
  bottom:82px;
  width:340px;
  background:#fffaf8;
  border-radius:26px;
  overflow:hidden;
  box-shadow:0 24px 70px rgba(0,0,0,.25);
  border:1px solid rgba(217,177,170,.35);
  opacity:0;
  pointer-events:none;
  transform:translateY(20px);
  transition:.35s ease;
}

.whatsapp-box.active{
  opacity:1;
  pointer-events:auto;
  transform:translateY(0);
}

.whatsapp-header{
  background:#000;
  color:white;
  padding:20px;
  display:flex;
  justify-content:space-between;
  gap:14px;
}

.whatsapp-header strong{
  display:block;
  font-size:16px;
  margin-bottom:4px;
}

.whatsapp-header span{
  font-size:12px;
  color:rgba(255,255,255,.65);
}

.whatsapp-header button{
  background:none;
  border:none;
  color:white;
  font-size:26px;
  cursor:pointer;
}

.whatsapp-body{
  padding:20px;
}

.message{
  background:white;
  padding:14px 16px;
  border-radius:18px 18px 18px 4px;
  color:#2b2524;
  font-size:14px;
  line-height:1.6;
  margin-bottom:16px;
  box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.whatsapp-body textarea{
  width:100%;
  height:96px;
  resize:none;
  border:1px solid rgba(217,177,170,.45);
  border-radius:18px;
  padding:14px;
  font-family:inherit;
  outline:none;
  background:white;
  margin-bottom:14px;
}

.whatsapp-body textarea:focus{
  border-color:#d9b1aa;
}

.whatsapp-body button{
  width:100%;
  border:none;
  border-radius:999px;
  padding:14px;
  background:#d9b1aa;
  color:#000;
  font-weight:600;
  letter-spacing:1px;
  cursor:pointer;
  transition:.3s;
}

.whatsapp-body button:hover{
  background:#e8cfcb;
}

.footer-title{
  text-align:center;

  margin-bottom:90px;
}

.footer-title .eyebrow{
  color:#d9b1aa;

  letter-spacing:4px;

  text-transform:uppercase;

  font-size:12px;

  margin-bottom:18px;
}

.footer-title h2{
  font-family:'Cormorant Garamond', serif;

  font-size:72px;

  font-weight:400;

  line-height:1;

  color:white;

  margin-bottom:26px;
}

.footer-title span{
  display:block;

  width:120px;

  height:1px;

  background:rgba(217,177,170,.45);

  margin:0 auto;
}

@media(max-width:700px){

  .footer-title h2{
    font-size:46px;
  }

}

.blog{
  background:#fffaf8;

  padding:120px 6%;
}

.blog-grid{
  display:grid;

  grid-template-columns:repeat(3,1fr);

  gap:32px;
}

.blog-card{
  background:white;

  border-radius:32px;

  overflow:hidden;

  box-shadow:0 20px 60px rgba(0,0,0,.06);

  transition:.4s;
}

.blog-card:hover{
  transform:translateY(-8px);
}

.blog-image{
  height:280px;

  overflow:hidden;
}

.blog-image img{
  width:100%;
  height:100%;

  object-fit:cover;

  transition:.5s;
}

.blog-card:hover img{
  transform:scale(1.06);
}

.blog-content{
  padding:34px;
}

.blog-content span{
  color:#d9b1aa;

  text-transform:uppercase;

  letter-spacing:2px;

  font-size:11px;

  font-weight:600;
}

.blog-content h3{
  font-size:30px;

  line-height:1.2;

  margin:18px 0;

  font-family:'Cormorant Garamond', serif;

  font-weight:500;
}

.blog-content p{
  color:#6f6663;

  line-height:1.9;

  margin-bottom:26px;
}

.blog-content a{
  color:#d9b1aa;

  text-decoration:none;

  font-weight:600;

  letter-spacing:1px;

  transition:.3s;
}

.blog-content a:hover{
  opacity:.7;
}

@media(max-width:1100px){

  .blog-grid{
    grid-template-columns:1fr;
  }

}

.blog-button{
  display:flex;

  justify-content:center;

  margin-top:60px;
}

.blog-button .btn{
  padding:16px 34px;

  border-radius:999px;

  letter-spacing:2px;

  font-size:12px;
}

hr{
  border: none;
  height: 1px; /* Espessura da linha */
  background-color: var(--rose); /* Cor da linha */
}

 .btn2{display:inline-flex;justify-content:center;padding:15px 28px;border-radius:999px;background:var(--rose);color:#000;text-transform:uppercase;font-size:12px;letter-spacing:1.5px;font-weight:600}
  </style>
</head>
<body>

  <header class="header">
    <a href="#inicio" class="brand">
      <img src="logo.png" alt="<?= e($siteName) ?>">
    </a>

    <nav class="nav">
      <a href="#sobre">Sobre</a>
      <a href="#destinos">Destinos</a>
      <a href="#servicos">Serviços</a>
      <a href="<?= e($viajeComElasUrl) ?>" target="_blank" rel="noopener">Grupos de Viagens</a>
      <a href="#instagram">Social</a>
      <a href="blog.html">Blog</a>
      <a href="#contato">Contato</a>
    </nav>

    <a class="btn-header" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Fale conosco</a>
    <div class="menu-mobile">☰</div>
  </header>

 <section class="hero" id="inicio">

  <div class="hero-slider">
    <div class="hero-slide active" style="background-image:url('img/imagem\ 1.jpg');"></div>
    <div class="hero-slide" style="background-image:url('img/imagem\ 2.jpg');"></div>
    <div class="hero-slide" style="background-image:url('img/imagem\ 3.jpg');"></div>
  </div>

  <div class="hero-content">
      <!-- <span class="tag">Voyatur Turismo</span> -->
       <br>
      <h1><?= e($heroTitle) ?></h1>
      <p><?= e($heroSubtitle) ?></p>
      <div class="hero-buttons">
        <a class="btn btn-primary" href="<?= e($heroButtonLink ?: $whatsappUrl) ?>" target="_blank" rel="noopener"><?= e($heroButtonText) ?></a>
        <a class="btn btn-secondary" href="#destinos">Conhecer destinos</a>
      </div>
    </div>
  </section>

  <section class="about" id="sobre">
    <div class="about-img"></div>
    <div class="about-text">
      <p class="eyebrow">Sobre a Voyatur</p>
      <h2>Cuidamos da sua viagem do início ao fim.</h2>
      <p>A Voyatur Turismo é uma agência feita para quem busca segurança, praticidade e uma experiência mais leve na hora de viajar.</p>
      <p>Nosso trabalho é entender o seu perfil, indicar as melhores opções e organizar cada detalhe para que você aproveite o destino sem preocupações.</p>

      <div class="about-list">
        <div>Atendimento humano, próximo e personalizado.</div>
        <div>Pacotes completos para viagens nacionais e internacionais.</div>
        <div>Suporte antes, durante e depois da viagem.</div>
      </div>
    </div>
  </section>

  <section class="destinos" id="destinos">
    <div class="section-head">
      <p class="eyebrow">Inspire-se</p>
      <h2>Destinos que combinam com o seu momento.</h2>
      <p>Praia, neve, natureza, cultura, descanso ou aventura. A Voyatur te ajuda a escolher o roteiro ideal.</p>
    </div>

   <div class="carousel-wrap">
  <div class="carousel" id="carousel">

    <article class="card">
      <img src="img/paris.jpg" alt="Paris">

      <div class="card-info">
        <span>Internacional</span>
        <h3>Paris</h3>
        <p>Clássica, romântica e cheia de experiências inesquecíveis.</p>
      </div>
    </article>

    <article class="card">
      <img src="img/bariloche.jpg" alt="Bariloche">

      <div class="card-info">
        <span>Neve e paisagens</span>
        <h3>Bariloche</h3>
        <p>Perfeito para viver dias charmosos entre montanhas e lagos.</p>
      </div>
    </article>

    <article class="card">
      <img src="img/nordeste.jpg" alt="Nordeste">

      <div class="card-info">
        <span>Brasil</span>
        <h3>Nordeste</h3>
        <p>Sol, mar, descanso e cenários que parecem cartão-postal.</p>
      </div>
    </article>

    <article class="card">
      <img src="img/bonito.jpg" alt="Bonito">

      <div class="card-info">
        <span>Ecoturismo</span>
        <h3>Bonito</h3>
        <p>Natureza preservada, águas cristalinas e experiências únicas.</p>
      </div>
    </article>

    <article class="card">
      <img src="img/londres.jpg" alt="Europa">

      <div class="card-info">
        <span>Roteiros especiais</span>
        <h3>Europa</h3>
        <p>Cidades históricas, gastronomia e viagens sob medida.</p>
      </div>
    </article>

    <article class="card">
  <img src="img/gramado.png" alt="Gramado">

  <div class="card-info">
    <span>Serra Gaúcha</span>
    <h3>Gramado</h3>
    <p>Clima aconchegante, gastronomia e experiências perfeitas para famílias e casais.</p>
  </div>
</article>

<article class="card">
  <img src="img/maldivas.jpg" alt="Maldivas">

  <div class="card-info">
    <span>Viagem Luxuosa</span>
    <h3>Maldivas</h3>
    <p>Águas cristalinas, resorts exclusivos e cenários que parecem irreais.</p>
  </div>
</article>


  </div>
</div>

    <div class="carousel-controls">
      <button class="arrow" onclick="moveCarousel(-1)">‹</button>
      <button class="arrow" onclick="moveCarousel(1)">›</button>
    </div>
  </section>

  <section id="servicos">
    <div class="section-head">
      <p class="eyebrow">O que fazemos</p>
      <h2>Tudo que sua viagem precisa em um só lugar.</h2>
      <p>Da escolha do destino ao embarque, reunimos as principais soluções para deixar sua experiência mais simples e segura.</p>
    </div>
<div class="services-grid">

  <div class="service">
    <div class="icon">
      <i data-lucide="plane"></i>
    </div>

    <h3>Passagens aéreas</h3>

    <span></span>

    <p>
      Busca das melhores opções de voos,
      horários e conexões para o seu roteiro.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="hotel"></i>
    </div>

    <h3>Hospedagens</h3>

    <span></span>

    <p>
      Hotéis, resorts e pousadas selecionados
      de acordo com o perfil da viagem.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="luggage"></i>
    </div>

    <h3>Pacotes completos</h3>

    <span></span>

    <p>
      Viagens com aéreo, hospedagem,
      transfer, passeios e assistência.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="shield-check"></i>
    </div>

    <h3>Seguro viagem</h3>

    <span></span>

    <p>
      Mais tranquilidade para viajar com
      proteção e suporte quando precisar.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="car-taxi-front"></i>
    </div>

    <h3>Transfers</h3>

    <span></span>

    <p>
      Deslocamentos organizados para facilitar
      sua chegada e saída do destino.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="globe"></i>
    </div>

    <h3>Viagens internacionais</h3>

    <span></span>

    <p>
      Roteiros para Europa, América do Sul,
      Caribe, Estados Unidos e muito mais.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="ticket"></i>
    </div>

    <h3>Passeios e ingressos</h3>

    <span></span>

    <p>
      Experiências selecionadas para você
      aproveitar melhor cada destino.
    </p>
  </div>

  <div class="service">
    <div class="icon">
      <i data-lucide="messages-square"></i>
    </div>

    <h3>Consultoria personalizada</h3>

    <span></span>

    <p>
      Orientação para escolher a viagem que
      combina com você, sua família ou grupo.
    </p>
  </div>

</div>
  </section>

  <section class="steps">
    <div class="section-head">
      <p class="eyebrow">Como funciona</p>
      <h2>Seu roteiro em poucos passos.</h2>
      <p>Um processo simples, elegante e pensado para deixar tudo mais leve.</p>
    </div>

    <div class="steps-grid">
      <div class="step"><span>01</span><h3>Você conta seu desejo</h3><p>Destino, datas, quantidade de pessoas, estilo de viagem e orçamento aproximado.</p></div>
      <div class="step"><span>02</span><h3>Nós montamos as opções</h3><p>Selecionamos alternativas com boa logística, hospedagens adequadas e valores claros.</p></div>
      <div class="step"><span>03</span><h3>Você viaja com suporte</h3><p>Após a contratação, seguimos acompanhando tudo para que sua experiência seja tranquila.</p></div>
    </div>
  </section>
  
<hr>
<section class="instagram" id="instagram">

  <div class="section-head">
    <p class="eyebrow">Instagram</p>

    <h2>Veja a Voyatur em movimento.</h2>

    <p>
      Destinos, experiências, dicas e inspirações
      direto do nosso Instagram.
    </p>
  </div>

  <div class="instagram-container">

    <script src="https://cdn.lightwidget.com/widgets/lightwidget.js"></script>

    <iframe
      src="//lightwidget.com/widgets/343f7e0203f9518e84004fc584b8a8ed.html"
      scrolling="no"
      allowtransparency="true"
      class="lightwidget-widget">
    </iframe>

  </div>

</section>
<br> <br> <br> 
<div class="cta" id="contato">
    <h2>Pronto para tirar sua próxima viagem do papel?</h2>
    <p>Fale com a Voyatur Turismo e receba um atendimento personalizado para encontrar a melhor experiência para você.</p>
    <div class="hero-buttons">
      <a class="btn btn-primary" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Chamar no WhatsApp</a>
      <a class="btn btn-secondary" href="mailto:<?= e($contactEmail) ?>">Enviar e-mail</a>
    </div>
  </div>
 <footer>

<div class="footer-title">

  <p class="eyebrow"><?= e($siteName) ?></p>

  <h2>
    Vamos planejar sua próxima viagem?
  </h2>
    <span></span>
    <br>
    <a class="btn2" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener">Fale com a gente</a>
</div>
  <div class="footer-top">

    <!-- LOGO -->

    <div class="footer-brand">

      <img src="logo.png" alt="<?= e($siteName) ?>">

      <p>
        Viagens nacionais e internacionais com atendimento próximo,
        experiências personalizadas e suporte em cada etapa.
      </p>

      <div class="footer-social">

        <a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener">
        <i class="fa-brands fa-instagram"></i>
        </a>

        <a href="#">
          <i data-lucide="message-circle"></i>
        </a>

        <a href="#">
          <i data-lucide="mail"></i>
        </a>

      </div>

    </div>

    <!-- CONTATO -->

    <div class="footer-column">

      <h4>Contato</h4>

      <div class="footer-item">
        <i data-lucide="phone"></i>
        <span><?= e($contactPhone) ?></span>
      </div>

      <div class="footer-item">
        <i data-lucide="mail"></i>
        <span><?= e($contactEmail) ?></span>
      </div>

      <div class="footer-item">
        <i class="fa-brands fa-instagram"></i>
        <span>@voyaturturismooficial</span>
      </div>

    </div>

    <!-- LOCALIZAÇÃO -->

    <div class="footer-column">

      <h4>Localização</h4>

      <div class="footer-item">
  <i data-lucide="map-pin"></i>

  <span><?= nl2br(e($address)) ?></span>
</div>


      
     <div class="footer-map">

  <iframe
    src="https://www.google.com/maps?q=Agrega%20Coworking%20Uberaba&output=embed"
    loading="lazy"
    allowfullscreen>
  </iframe>

</div>

    </div>

    <!-- MENU -->

    <div class="footer-column">

      <h4>Menu</h4>

      <div class="footer-links">

        <a href="#sobre">Sobre</a>
        <a href="#destinos">Destinos</a>
        <a href="#servicos">Serviços</a>
        <a href="#instagram">Instagram</a>
        <a href="#contato">Contato</a>

      </div>

    </div>

  </div>

  <div class="footer-bottom">

    <p>
      © <?= date('Y') ?> <?= e($siteName) ?>. Todos os direitos reservados.
    </p>

  </div>

</footer>

  <div class="whatsapp-widget">

  <button class="whatsapp-float" id="openWhatsApp" aria-label="Abrir WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </button>

  <div class="whatsapp-box" id="whatsappBox">

    <div class="whatsapp-header">
      <div>
        <strong>Voyatur Turismo</strong>
        <span>Responderemos em alguns minutos!</span>
      </div>

      <button id="closeWhatsApp">×</button>
    </div>

    <div class="whatsapp-body">
      <div class="message">
        Olá! 👋<br>
        Como podemos ajudar na sua próxima viagem?
      </div>

      <textarea id="whatsappMessage" placeholder="Digite sua mensagem..."></textarea>

      <button id="sendWhatsApp">
        Enviar pelo WhatsApp
      </button>
    </div>

  </div>

</div>

  <script>
  lucide.createIcons();
    const header = document.querySelector('.header');

  window.addEventListener('scroll', () => {
    if(window.scrollY > 40){
      header.classList.add('scrolled');
    } else{
      header.classList.remove('scrolled');
    }
  });


    const carousel = document.getElementById('carousel');
    let index = 0;

    function moveCarousel(direction){
      const cards = document.querySelectorAll('.card');
      const maxIndex = cards.length - 1;
      index += direction;
      if(index < 0) index = maxIndex;
      if(index > maxIndex) index = 0;

      const cardWidth = cards[0].offsetWidth + 24;
      carousel.style.transform = `translateX(${-index * cardWidth}px)`;
    }

    setInterval(() => moveCarousel(1), 4500);

    const menu = document.querySelector('.menu-mobile');
    const nav = document.querySelector('.nav');
    menu.addEventListener('click', () => {
      nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
      nav.style.position = 'absolute';
      nav.style.top = '76px';
      nav.style.left = '0';
      nav.style.width = '100%';
      nav.style.padding = '24px';
      nav.style.flexDirection = 'column';
      nav.style.background = 'rgba(5,5,5,.95)';
    });

    lucide.createIcons();

     const slides = document.querySelectorAll('.hero-slide');
  let currentSlide = 0;

  setInterval(() => {
    slides[currentSlide].classList.remove('active');

    currentSlide = (currentSlide + 1) % slides.length;

    slides[currentSlide].classList.add('active');
  }, 4500);

  //Whats

   const openWhatsApp = document.getElementById('openWhatsApp');
  const closeWhatsApp = document.getElementById('closeWhatsApp');
  const whatsappBox = document.getElementById('whatsappBox');
  const sendWhatsApp = document.getElementById('sendWhatsApp');
  const whatsappMessage = document.getElementById('whatsappMessage');

  openWhatsApp.addEventListener('click', () => {
    whatsappBox.classList.toggle('active');
  });

  closeWhatsApp.addEventListener('click', () => {
    whatsappBox.classList.remove('active');
  });

  sendWhatsApp.addEventListener('click', () => {
    const phone = <?= json_encode($whatsappNumber, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const message = whatsappMessage.value.trim() || 'Olá! Gostaria de solicitar um orçamento de viagem.';
    const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

    window.open(url, '_blank');
  });


  </script>
</body>
</html>
