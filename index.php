<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Axion Sistemas | Cursos</title>
  <style>
    :root {
      --bg: #07111f;
      --card: rgba(255,255,255,0.06);
      --line: rgba(255,255,255,0.10);
      --text: #f6f8fb;
      --muted: rgba(246,248,251,0.72);
      --orange: #ff8a1f;
      --orange-2: #ff6f00;
      --cyan: #4fd1ff;
      --shadow: 0 24px 60px rgba(0,0,0,.35);
      --radius: 24px;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      font-family: Inter, Arial, Helvetica, sans-serif;
      background:
        radial-gradient(circle at 20% 10%, rgba(255,138,31,.16), transparent 22%),
        radial-gradient(circle at 85% 80%, rgba(79,209,255,.10), transparent 25%),
        linear-gradient(180deg, #07111f 0%, #08131f 100%);
      color: var(--text);
      overflow-x: hidden;
    }

    a { color: inherit; text-decoration: none; }
    .container { width: min(1180px, calc(100% - 32px)); margin: 0 auto; }

    .grid-bg::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      opacity: 0.22;
      background-image: radial-gradient(rgba(255,255,255,0.10) 1px, transparent 1px);
      background-size: 24px 24px;
    }

    .nav {
      position: sticky;
      top: 0;
      z-index: 20;
      backdrop-filter: blur(18px);
      background: rgba(7,17,31,.72);
      border-bottom: 1px solid var(--line);
    }

    .nav-inner {
      min-height: 76px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    .brand { display:flex; align-items:center; gap:14px; }
    .brand-mark {
      width: 52px; height: 52px; border-radius: 18px;
      background: linear-gradient(135deg, var(--cyan), var(--orange), var(--orange-2));
      box-shadow: 0 12px 30px rgba(255,122,0,.18);
    }
    .brand-text strong { display:block; font-size:1.02rem; }
    .brand-text span { display:block; font-size:.82rem; color: var(--muted); margin-top:2px; }

    .menu { display:flex; gap:22px; color: var(--muted); font-size:.95rem; }
    .menu a:hover { color:#fff; }

    .btn {
      border:0; cursor:pointer; border-radius:16px; padding:14px 18px; font-weight:700;
      transition:.25s ease; display:inline-flex; align-items:center; justify-content:center; gap:10px;
      box-shadow: var(--shadow);
    }
    .btn-primary { background: linear-gradient(135deg, var(--orange), var(--orange-2)); color:#fff; }
    .btn-primary:hover { transform: translateY(-1px); filter: brightness(1.04); }
    .btn-outline { background: rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.12); color:#fff; box-shadow:none; }
    .btn-outline:hover { background: rgba(255,255,255,.09); }

    .hero { padding: 56px 0 24px; }
    .hero-grid { display:grid; grid-template-columns: 1.15fr .85fr; gap:32px; align-items:center; }
    .pill {
      display:inline-flex; align-items:center; gap:10px; padding:10px 16px; border-radius:999px;
      background: rgba(255,138,31,.10); border:1px solid rgba(255,138,31,.20); color:#ffd2aa; font-size:.95rem; font-weight:600;
    }
    h1 { margin:18px 0 0; font-size: clamp(2.8rem, 7vw, 5.8rem); line-height:.95; letter-spacing:-.04em; }
    .gradient { background: linear-gradient(90deg, #ffb15a, #ff7a18, #4fd1ff); -webkit-background-clip:text; background-clip:text; color:transparent; }
    .lead { margin:22px 0 0; color: var(--muted); font-size: clamp(1.02rem, 1.6vw, 1.18rem); line-height:1.85; max-width:58ch; }
    .hero-actions { display:flex; flex-wrap:wrap; gap:14px; margin-top:28px; }
    .chips { display:flex; flex-wrap:wrap; gap:12px; margin-top:24px; }
    .chip { border:1px solid var(--line); background: rgba(255,255,255,.04); padding:10px 14px; border-radius:999px; color: rgba(255,255,255,.82); font-size:.92rem; }

    .visual-card {
      position:relative; background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04)); border:1px solid rgba(255,255,255,.10);
      border-radius:34px; padding:26px; box-shadow: var(--shadow); overflow:hidden; min-height:520px;
    }
    .visual-card::before {
      content:""; position:absolute; inset:-40px; background:
        radial-gradient(circle at 50% 10%, rgba(255,138,31,.22), transparent 25%),
        radial-gradient(circle at 80% 40%, rgba(79,209,255,.16), transparent 22%); filter: blur(20px);
    }
    .visual-top { position:relative; z-index:1; display:flex; justify-content:space-between; gap:16px; align-items:start; margin-bottom:18px; }
    .mini { background: rgba(7,17,31,.60); border:1px solid rgba(255,255,255,.10); border-radius:20px; padding:16px; backdrop-filter: blur(12px); }
    .mini h3 { margin:0; font-size:1rem; }
    .mini p { margin:8px 0 0; font-size:.88rem; line-height:1.55; color: var(--muted); }

    .signal { position:absolute; inset:auto 18px 18px 18px; height:150px; border-radius:24px; border:1px solid rgba(255,255,255,.08); background: linear-gradient(180deg, rgba(7,17,31,.7), rgba(7,17,31,.95)); overflow:hidden; }
    .signal::before { content:""; position:absolute; inset:0; background: linear-gradient(90deg, transparent, rgba(255,255,255,.16), transparent); transform: translateX(-100%); animation: scan 4s linear infinite; }
    @keyframes scan { 0% { transform:translateX(-100%);} 100% { transform:translateX(100%);} }
    .bars { position:absolute; left:22px; right:22px; bottom:18px; display:flex; align-items:end; gap:8px; height:100px; }
    .bar { flex:1; border-radius:18px 18px 6px 6px; background: linear-gradient(180deg, #4fd1ff, #ff8a1f); animation: pulse 1.8s ease-in-out infinite; }
    .bar:nth-child(1){height:42%;} .bar:nth-child(2){height:67%; animation-delay:.1s;} .bar:nth-child(3){height:54%; animation-delay:.2s;}
    .bar:nth-child(4){height:86%; animation-delay:.3s;} .bar:nth-child(5){height:72%; animation-delay:.4s;} .bar:nth-child(6){height:95%; animation-delay:.5s;}
    @keyframes pulse { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-4px);} }

    .stats { display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin-top:24px; }
    .stat, .card, .cta { background: var(--card); border:1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); backdrop-filter: blur(16px); }
    .stat { padding:24px; }
    .stat strong { display:block; font-size:2rem; line-height:1; margin-bottom:8px; }
    .stat span, .card p, .cta p, .section-sub { color: var(--muted); line-height:1.7; }

    section { padding:34px 0; }
    .section-head { display:flex; justify-content:space-between; gap:16px; align-items:end; margin-bottom:18px; }
    .section-kicker { margin:0 0 8px; text-transform:uppercase; letter-spacing:.28em; font-size:.78rem; color:#8fe4ff; }
    .section-title { margin:0; font-size: clamp(1.8rem, 3vw, 2.75rem); line-height:1.08; }
    .section-sub { max-width:62ch; }

    .cards { display:grid; grid-template-columns: repeat(3, 1fr); gap:18px; }
    .card { padding:22px; transition: transform .25s ease, background .25s ease; }
    .card:hover { transform: translateY(-4px); background: rgba(255,255,255,.08); }
    .icon {
      width:52px; height:52px; border-radius:18px; display:grid; place-items:center;
      background: linear-gradient(135deg, rgba(255,138,31,.22), rgba(79,209,255,.12)); border:1px solid rgba(255,255,255,.10); font-size:1.4rem;
    }
    .card h3 { margin:16px 0 10px; font-size:1.1rem; }

    .trust { display:grid; grid-template-columns: 1fr 1fr; gap:18px; }
    .quote { padding:22px; }
    .quote strong { display:block; margin-bottom:8px; font-size:1.05rem; }
    .quote p { margin:0; }

    .method { display:grid; grid-template-columns: 1.05fr .95fr; gap:18px; }
    .steps { display:grid; gap:14px; }
    .step { display:flex; gap:16px; padding:18px; border-radius:20px; border:1px solid var(--line); background: rgba(0,0,0,.16); }
    .step-num { width:52px; height:52px; flex:0 0 auto; border-radius:18px; display:grid; place-items:center; background: rgba(255,255,255,.08); font-weight:800; color:#c7f2ff; }
    .step h4 { margin:0 0 6px; }
    .step p { margin:0; }
    .bars-wrap { display:grid; gap:16px; }
    .progress { display:grid; gap:8px; }
    .progress-top { display:flex; justify-content:space-between; gap:12px; font-size:.94rem; color: rgba(255,255,255,.78); }
    .track { height:12px; border-radius:999px; background: rgba(255,255,255,.08); overflow:hidden; }
    .fill { height:100%; border-radius:999px; background: linear-gradient(90deg, var(--orange), var(--cyan)); width:0; transition: width 1s ease; }

    .cta { padding:28px; background: linear-gradient(135deg, rgba(255,138,31,.12), rgba(79,209,255,.08), rgba(255,255,255,.04)); }
    .cta-grid { display:grid; grid-template-columns: 1.2fr .8fr; gap:18px; align-items:center; }
    .footer { padding:22px 0 40px; color: rgba(255,255,255,.5); text-align:center; font-size:.92rem; }
    .mobile-menu-btn { display:none; background: rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12); color:#fff; padding:12px 14px; border-radius:14px; cursor:pointer; }
    .mobile-panel { display:none; padding:14px 0 18px; border-top:1px solid var(--line); }
    .mobile-panel a { display:block; padding:12px 0; color: var(--muted); }
    .mobile-panel a:hover { color:#fff; }

    @media (max-width: 980px) {
      .hero-grid, .method, .cta-grid, .cards, .stats, .trust { grid-template-columns:1fr; }
      .section-head { flex-direction:column; align-items:start; }
      .visual-card { min-height:460px; }
      .menu, .desktop-cta { display:none; }
      .mobile-menu-btn { display:inline-flex; }
      .mobile-panel.open { display:block; }
    }
    @media (max-width: 640px) {
      .container { width: min(100% - 20px, 1180px); }
      .hero { padding-top:32px; }
      h1 { line-height:1.02; }
      .hero-actions, .chips { gap:10px; }
      .btn { width:100%; }
      .visual-card { min-height:420px; padding:18px; }
      .stat, .card, .cta, .quote { padding:18px; }
      .step { flex-direction:column; }
      .step-num { width:46px; height:46px; }
      .brand-text span { display:none; }
    }
  </style>
</head>
<body class="grid-bg">
  <header class="nav">
    <div class="container">
      <div class="nav-inner">
        <a href="#top" class="brand" aria-label="Axion Sistemas">
          <div class="brand-mark"></div>
          <div class="brand-text">
            <strong>Axion Sistemas</strong>
            <span>Cursos com direção e confiança</span>
          </div>
        </a>

        <nav class="menu" id="menuDesktop">
          <a href="#cursos">Cursos</a>
          <a href="#confianca">Confiança</a>
          <a href="#contato">Contato</a>
        </nav>

        <button class="mobile-menu-btn" id="toggleMenu">Menu</button>
        <a class="btn btn-primary desktop-cta" href="#contato">Conheça os cursos</a>
      </div>

      <div class="mobile-panel" id="mobilePanel">
        <a href="#cursos">Cursos</a>
        <a href="#confianca">Confiança</a>
        <a href="#contato">Contato</a>
      </div>
    </div>
  </header>

  <main id="top" class="container">
    <section class="hero">
      <div class="hero-grid">
        <div>
          <div class="pill">Aprenda com segurança. Evolua com propósito.</div>
          <h1>
            Cursos práticos para<br />
            <span class="gradient">quem quer resultado.</span>
          </h1>
          <p class="lead">
            Na Axion Sistemas, o foco é simples: conteúdo claro, aplicação real e um caminho de aprendizado que transmite confiança do começo ao fim.
          </p>

          <div class="hero-actions">
            <a class="btn btn-primary" href="#contato">Conheça nossos cursos</a>
            <a class="btn btn-outline" href="#confianca">Por que confiar</a>
          </div>

          <div class="chips">
            <span class="chip">Conteúdo objetivo</span>
            <span class="chip">Aplicação prática</span>
            <span class="chip">Suporte ao aluno</span>
            <span class="chip">Aprendizado sólido</span>
          </div>
        </div>

        <div class="visual-card" aria-hidden="true">
          <div class="visual-top">
            <div class="mini" style="max-width:58%;">
              <h3>Formação direta</h3>
              <p>Um ensino sem enrolação, com foco em transformar conhecimento em ação.</p>
            </div>
            <div class="mini">
              <h3 style="color: var(--cyan);">Confiança</h3>
              <p>Estrutura séria para quem quer aprender com segurança.</p>
            </div>
          </div>

          <div style="position:relative; z-index:1; display:grid; gap:14px; margin-top:18px;">
            <div class="step" style="background: rgba(7,17,31,0.48);">
              <div class="step-num">01</div>
              <div>
                <h4>Clareza</h4>
                <p>Você entende o conteúdo sem confusão.</p>
              </div>
            </div>
            <div class="step" style="background: rgba(7,17,31,0.48);">
              <div class="step-num">02</div>
              <div>
                <h4>Prática</h4>
                <p>Você aplica o que aprende no mundo real.</p>
              </div>
            </div>
          </div>

          <div class="signal">
            <div class="bars">
              <div class="bar"></div>
              <div class="bar"></div>
              <div class="bar"></div>
              <div class="bar"></div>
              <div class="bar"></div>
              <div class="bar"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="stats">
        <div class="stat">
          <strong>Direto</strong>
          <span>Conteúdo enxuto, sem excesso e sem ruído.</span>
        </div>
        <div class="stat">
          <strong>Prático</strong>
          <span>Aprendizado voltado para uso real, não só teoria.</span>
        </div>
        <div class="stat">
          <strong>Seguro</strong>
          <span>Uma proposta séria para transmitir confiança ao aluno.</span>
        </div>
      </div>
    </section>

    <section id="cursos">
      <div class="section-head">
        <div>
          <p class="section-kicker">Cursos</p>
          <h2 class="section-title">O que você aprende aqui</h2>
        </div>
        <p class="section-sub">
          Cursos pensados para quem quer avançar com base firme, usando conteúdo claro e objetivo.
        </p>
      </div>

      <div class="cards">
        <article class="card">
          <div class="icon">📘</div>
          <h3>Conteúdo claro</h3>
          <p>Explicações objetivas, organizadas e fáceis de acompanhar.</p>
        </article>
        <article class="card">
          <div class="icon">🛠️</div>
          <h3>Aplicação prática</h3>
          <p>Você aprende fazendo, com foco em resolver problemas reais.</p>
        </article>
        <article class="card">
          <div class="icon">🎯</div>
          <h3>Resultado real</h3>
          <p>Cada módulo foi pensado para entregar evolução de verdade.</p>
        </article>
      </div>
    </section>

    <section id="confianca">
      <div class="section-head">
        <div>
          <p class="section-kicker">Confiança</p>
          <h2 class="section-title">Passa credibilidade sem exagero</h2>
        </div>
        <p class="section-sub">
          A proposta é profissional, limpa e direta. Sem promessas vazias. Só clareza e seriedade.
        </p>
      </div>

      <div class="trust">
        <div class="quote">
          <strong>Ensino sério</strong>
          <p>Uma marca que mostra organização, cuidado e foco no que realmente importa para o aluno.</p>
        </div>
        <div class="quote">
          <strong>Base sólida</strong>
          <p>Estrutura pensada para gerar segurança desde o primeiro contato até a entrega do curso.</p>
        </div>
      </div>
    </section>

    <section>
      <div class="section-head">
        <div>
          <p class="section-kicker">Método</p>
          <h2 class="section-title">Simples. Direto. Funciona.</h2>
        </div>
        <p class="section-sub">O caminho é curto, mas firme: aprender, aplicar e crescer.</p>
      </div>

      <div class="method">
        <div class="card">
          <div class="steps">
            <div class="step">
              <div class="step-num">01</div>
              <div>
                <h4>Entenda</h4>
                <p>O conteúdo é apresentado de forma limpa e sem confusão.</p>
              </div>
            </div>
            <div class="step">
              <div class="step-num">02</div>
              <div>
                <h4>Pratique</h4>
                <p>Você aplica o aprendizado em situações reais.</p>
              </div>
            </div>
            <div class="step">
              <div class="step-num">03</div>
              <div>
                <h4>Evolua</h4>
                <p>Com base forte, o crescimento vem com mais confiança.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <h3 style="margin-top:0;">Motivos para confiar</h3>
          <p>O que reforça a seriedade da proposta.</p>
          <div class="bars-wrap">
            <div class="progress">
              <div class="progress-top"><span>Clareza do conteúdo</span><span>95%</span></div>
              <div class="track"><div class="fill" data-width="95%"></div></div>
            </div>
            <div class="progress">
              <div class="progress-top"><span>Aplicação prática</span><span>92%</span></div>
              <div class="track"><div class="fill" data-width="92%"></div></div>
            </div>
            <div class="progress">
              <div class="progress-top"><span>Confiança do aluno</span><span>94%</span></div>
              <div class="track"><div class="fill" data-width="94%"></div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="contato">
      <div class="cta">
        <div class="cta-grid">
          <div>
            <p class="section-kicker">Contato</p>
            <h2 class="section-title">Conheça nossos cursos agora</h2>
            <p class="section-sub">
              Uma página feita para vender com confiança: direta, profissional e pronta para gerar interesse.
            </p>
          </div>
          <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:flex-end;">
            <a class="btn btn-primary" href="https://wa.me/5534999303463" target="_blank" rel="noreferrer">WhatsApp</a>
            <a class="btn btn-outline" href="mailto:contato@axionsistemas.com">E-mail</a>
          </div>
        </div>
      </div>
    </section>

    <div class="footer">Axion Sistemas © 2026 — Cursos com confiança e propósito.</div>
  </main>

  <script>
    const toggleMenu = document.getElementById('toggleMenu');
    const mobilePanel = document.getElementById('mobilePanel');

    toggleMenu.addEventListener('click', () => {
      mobilePanel.classList.toggle('open');
      toggleMenu.textContent = mobilePanel.classList.contains('open') ? 'Fechar' : 'Menu';
    });

    document.querySelectorAll('.mobile-panel a').forEach((link) => {
      link.addEventListener('click', () => {
        mobilePanel.classList.remove('open');
        toggleMenu.textContent = 'Menu';
      });
    });

    const fills = document.querySelectorAll('.fill');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          fills.forEach((fill) => fill.style.width = fill.dataset.width);
          observer.disconnect();
        }
      });
    }, { threshold: 0.25 });

    const target = document.getElementById('confianca');
    observer.observe(target);
  </script>
</body>
</html>
