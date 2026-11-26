<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>John Renner | Client Project Manager • Processos & Projetos, CS & Sales</title>
  <meta name="description" content="Portfólio Profissional de John Renner Ximenes de Paulo: Client Project Manager, Mentor PMI Santa Catarina, especialista em Gestão de Processos e Projetos de Clientes, Customer Success, Marketing e Vendas.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">
  <?php wp_head(); ?>
</head>
<body>

  <div class="main-wrapper">
    <!-- Clean Minimalist Header -->
    <header class="navbar">
      <div class="container nav-container">
        <a href="#hero" class="nav-brand">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/john-renner-profile.jpg" alt="John Renner" class="brand-avatar">
          <div class="brand-info">
            <span class="brand-name">John Renner</span>
            <span class="brand-role">Project Manager • CS & Sales</span>
          </div>
        </a>

        <ul class="nav-links">
          <li><a href="#sobre">Perfil</a></li>
          <li><a href="#experiencias">Experiências</a></li>
          <li><a href="#projetos">Processos & Projetos</a></li>
          <li><a href="#formacao">Formação</a></li>
          <li><a href="#competencias">Habilidades</a></li>
          <li><a href="#contato">Contato</a></li>
        </ul>

        <div class="nav-actions">
          <a href="<?php echo get_template_directory_uri(); ?>/cv.html?print=true" target="_blank" class="btn-print-cv" title="Imprimir Currículo Executivo Direto (PDF)">
            <i class="fa-solid fa-file-pdf"></i> Imprimir Currículo (PDF)
          </a>
          <a href="https://wa.me/5588992408599?text=Ol%C3%A1%20John%20Renner%2C%20vi%20seu%20portf%C3%B3lio%20e%20gostaria%20de%20conversar%20sobre%20processos%20e%20projetos." target="_blank" rel="noopener noreferrer" class="nav-cta">
            <i class="fa-brands fa-whatsapp"></i> Fale Comigo
          </a>
          <button class="mobile-menu-btn" aria-label="Abrir menu">
            <i class="fa-solid fa-bars"></i>
          </button>
        </div>
      </div>
    </header>

    <!-- Hero Section with Continuous Animations -->
    <section class="hero-section" id="hero">
      <div class="hero-ambient-orb"></div>
      <div class="container">
        <div class="hero-grid">
          <!-- Visual Image Profile -->
          <div class="hero-visual">
            <div class="hero-image-wrapper">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/john-renner-profile.jpg" alt="John Renner Ximenes de Paulo" class="hero-image">
              <div class="hero-badge-float">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-advleads.png" alt="ADVLeads">
                <div class="badge-text">
                  <h4>Client Project Manager</h4>
                  <p>ADVLeads • Atual</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Hero Content -->
          <div class="hero-content">
            <div class="hero-pill">
              <span class="live-dot"></span> Atuação Atual • Gestão de Processos & Projetos • Mentor PMI
            </div>
            
            <h1 class="hero-title">
              John Renner
              <span>Ximenes de Paulo</span>
            </h1>

            <div class="hero-headline">
              Client Project Manager • Gerente de Processos & Projetos • CS, Marketing & Sales
            </div>

            <p class="hero-subtitle">
              Especialista em liderar a entrega e o sucesso de <strong>processos e projetos</strong> de clientes de ponta a ponta. Combina a metodologia internacional do <strong>PMI (PMBOK/Ágil)</strong> com modelagem de processos BPM (ciclos PDCA/SDCA), implantação de CRM, retenção contínua (Customer Success) e aceleração de receita (Sales Ops).
            </p>

            <!-- Contact chips without address -->
            <div class="hero-contact-chips">
              <a href="tel:88992408599" class="chip-item">
                <i class="fa-solid fa-phone"></i> (88) 99240-8599
              </a>
              <a href="mailto:johnrenneradm@gmail.com" class="chip-item">
                <i class="fa-solid fa-envelope"></i> johnrenneradm@gmail.com
              </a>
              <div class="chip-item">
                <i class="fa-solid fa-globe"></i> Atuação Remota & Híbrida (Brasil)
              </div>
            </div>

            <!-- Action buttons -->
            <div class="hero-actions">
              <a href="https://wa.me/5588992408599?text=Ol%C3%A1%20John%20Renner%2C%20gostaria%20de%20alinhar%20um%20projeto." target="_blank" rel="noopener noreferrer" class="btn-primary">
                <i class="fa-brands fa-whatsapp"></i> Iniciar Conversa
              </a>
              <a href="<?php echo get_template_directory_uri(); ?>/cv.html?print=true" target="_blank" class="btn-cv-download" title="Imprimir Currículo Executivo Direto em PDF">
                <i class="fa-solid fa-file-pdf"></i> Imprimir Currículo em PDF
              </a>
              <a href="#projetos" class="btn-outline">
                <i class="fa-solid fa-diagram-project"></i> Ver Processos & Projetos
              </a>
            </div>
          </div>
        </div>

        <!-- Highlight Metrics Strip -->
        <div class="stats-strip">
          <div class="stat-card">
            <span class="stat-number" data-target="100" data-suffix="%">0%</span>
            <span class="stat-label">Foco em Entrega & Retenção de Clientes</span>
          </div>
          <div class="stat-card">
            <span class="stat-number" data-target="15" data-prefix="+" data-suffix="M+">+0</span>
            <span class="stat-label">Pipelines & Operações de Vendas</span>
          </div>
          <div class="stat-card">
            <span class="stat-number" data-target="100" data-prefix="PMI " data-suffix="-SC">0</span>
            <span class="stat-label">Mentoria de Processos & Projetos</span>
          </div>
          <div class="stat-card">
            <span class="stat-number" data-target="2025" data-prefix="Top ">Top 0</span>
            <span class="stat-label">Premiação Melhores do Ano</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Continuous Infinite Ticker Section -->
    <div class="ticker-section">
      <div class="ticker-track">
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-advleads.png" alt="ADVLeads"> ADVLeads • Processos & Projetos de Clientes</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-pmi.png" alt="PMI"> PMI Santa Catarina • Mentoria de Processos & Projetos</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-urano.png" alt="Urano"> Urano.PRO • Growth & CRM</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-4juris.png" alt="4juris"> 4juris Marketing • Performance & CS</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-oxigenio.png" alt="Oxigênio"> Oxigênio • Operações & CS</div>
        <div class="ticker-item"><i class="fa-solid fa-diagram-project" style="color: var(--primary);"></i> PMBOK, BPM & Scrum</div>
        <div class="ticker-item"><i class="fa-brands fa-salesforce" style="color: #00a1e0;"></i> Salesforce & RD Station</div>
        <!-- Duplicated for infinite continuous loop -->
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-advleads.png" alt="ADVLeads"> ADVLeads • Processos & Projetos de Clientes</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-pmi.png" alt="PMI"> PMI Santa Catarina • Mentoria de Processos & Projetos</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-urano.png" alt="Urano"> Urano.PRO • Growth & CRM</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-4juris.png" alt="4juris"> 4juris Marketing • Performance & CS</div>
        <div class="ticker-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-oxigenio.png" alt="Oxigênio"> Oxigênio • Operações & CS</div>
        <div class="ticker-item"><i class="fa-solid fa-diagram-project" style="color: var(--primary);"></i> PMBOK, BPM & Scrum</div>
        <div class="ticker-item"><i class="fa-brands fa-salesforce" style="color: #00a1e0;"></i> Salesforce & RD Station</div>
      </div>
    </div>

    <!-- Objetivo / Perfil Profissional -->
    <section class="section section-alt" id="sobre">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Posicionamento Executivo</span>
          <h2 class="section-title">Gerenciamento de Processos, Projetos & Clientes</h2>
          <p class="section-desc">Atuação orientada a resultados na interface entre cliente, processos operacionais, projetos e receita comercial.</p>
        </div>

        <div class="about-grid">
          <div class="about-text-card">
            <p>
              Sou um profissional focado em <strong>Gerenciamento de Processos e Projetos de Clientes (Client Project Management & BPM)</strong>, <strong>Customer Success</strong>, <strong>Marketing de Performance</strong> e <strong>Operações Comerciais (Sales)</strong>, conectando o planejamento estratégico à execução operacional de alto nível.
            </p>
            <p>
              Tenho sólida vivência na condução do ciclo de vida completo do cliente: desde o <em>onboarding</em>, mapeamento e estruturação de processos, até a governança de cronogramas e entregáveis com <strong>upsell, cross-sell e combate ativo ao churn</strong>.
            </p>
            <p>
              Como <strong>Mentor de Processos e Projetos no PMI Santa Catarina Chapter</strong>, dissemino e aplico na prática os padrões globais do PMBOK, gestão por processos (BPM) e métodos ágeis (Scrum, Kanban, Lean). Asseguro alinhamento transparente entre diretoria, stakeholders, equipes multidisciplinares e clientes finais.
            </p>
            <p>
              Minha experiência une modelagem e otimização de processos de negócio (ciclos PDCA, PDSA, SDCA), rigor analítico de dados (CAC, LTV, ROI, NPS, CSAT), arquitetura de funis de vendas com CRM automatizado e liderança humana voltada para previsibilidade e crescimento escalável.
            </p>
          </div>

          <div class="about-pillars">
            <div class="pillar-card">
              <div class="pillar-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div class="pillar-content">
                <h4>Client Project Management & Governança</h4>
                <p>Planejamento, condução de marcos, gestão de escopo, prazos, comunicação executiva e mitigação de riscos baseada no PMI.</p>
              </div>
            </div>

            <div class="pillar-card">
              <div class="pillar-icon">
                <i class="fa-solid fa-handshake-angle"></i>
              </div>
              <div class="pillar-content">
                <h4>Customer Success & Retenção de Base</h4>
                <p>Acompanhamento de Health Score, NPS, CSAT, prevenção de churn e expansão orgânica de contratos (upsell e LTV).</p>
              </div>
            </div>

            <div class="pillar-card">
              <div class="pillar-icon">
                <i class="fa-solid fa-chart-line"></i>
              </div>
              <div class="pillar-content">
                <h4>Marketing de Aquisição & Sales Ops</h4>
                <p>Estruturação de funis comerciais, automações de CRM, treinamento de times de vendas e decisões guiadas por métricas de ROI.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Experiências Profissionais -->
    <section class="section" id="experiencias">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Trajetória Profissional</span>
          <h2 class="section-title">Experiências & Liderança</h2>
          <p class="section-desc">Histórico corporativo atuando na gestão de projetos de clientes, crescimento e operações.</p>
        </div>

        <div class="timeline">
          <!-- Experiência 1: ADVLeads (Atual) -->
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="timeline-header">
                <div class="timeline-role-row">
                  <div class="company-logo-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-advleads.png" alt="Logo ADVLeads">
                  </div>
                  <div class="timeline-role-group">
                    <h3>
                      Gerente de Projetos de Clientes
                      <span class="timeline-en-title">Client Project Manager</span>
                    </h3>
                    <div class="timeline-company-name">ADVLeads • Tempo Integral</div>
                  </div>
                </div>
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                  <span class="timeline-tag-current"><i class="fa-solid fa-circle-check"></i> Emprego Atual</span>
                  <span class="timeline-period"><i class="fa-regular fa-calendar"></i> Mai 2026 - O momento</span>
                </div>
              </div>
              <ul class="timeline-bullets">
                <li>Gestão e coordenação direta de projetos de clientes estratégicos, garantindo pontualidade nas entregas, qualidade técnica e satisfação no atendimento.</li>
                <li>Alinhamento entre as áreas de Customer Success, operações de marketing jurídico, captação de leads e tecnologia para assegurar o ROI contratado pelos clientes.</li>
                <li>Estruturação e monitoramento de marcos de implantação, playbooks de onboarding, SLAs operacionais e planos de ação para retenção e fidelização de contas.</li>
              </ul>
            </div>
          </div>

          <!-- Experiência 2: PMI Santa Catarina (Atual) -->
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="timeline-header">
                <div class="timeline-role-row">
                  <div class="company-logo-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-pmi.png" alt="Logo PMI Santa Catarina">
                  </div>
                  <div class="timeline-role-group">
                    <h3>
                      Mentor de Projetos
                      <span class="timeline-en-title">Project Management Mentor</span>
                    </h3>
                    <div class="timeline-company-name">PMI Santa Catarina Chapter • Híbrido</div>
                  </div>
                </div>
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                  <span class="timeline-tag-current"><i class="fa-solid fa-star"></i> Posição Atual</span>
                  <span class="timeline-period"><i class="fa-regular fa-calendar"></i> Nov 2026 - O momento</span>
                </div>
              </div>
              <ul class="timeline-bullets">
                <li>Mentoria executiva na aplicação das melhores práticas internacionais do Project Management Institute (PMI).</li>
                <li>Orientação a equipes e gerentes de projetos na estruturação de metodologias preditivas e ágeis (PMBOK, Scrum, Kanban), foco em governança e controle de escopo.</li>
                <li>Capacitação de profissionais em liderança, gestão de expectativas de stakeholders e alinhamento estratégico de entregas com os objetivos da organização.</li>
              </ul>
            </div>
          </div>

          <!-- Experiência 3: Urano.PRO -->
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="timeline-header">
                <div class="timeline-role-row">
                  <div class="company-logo-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-urano.png" alt="Logo Urano.PRO">
                  </div>
                  <div class="timeline-role-group">
                    <h3>
                      Account Product — Growth e CRM
                      <span class="timeline-en-title">Product Account & CRM Specialist</span>
                    </h3>
                    <div class="timeline-company-name">Urano.PRO • Tempo Integral · São Paulo, Brasil</div>
                  </div>
                </div>
                <span class="timeline-period"><i class="fa-regular fa-calendar"></i> Jan 2025 - Mai 2026 · 1 ano 5 meses</span>
              </div>
              <ul class="timeline-bullets">
                <li>Condução de onboarding e treinamentos com clientes, garantindo a correta implantação e adoção do CRM e das ferramentas da plataforma.</li>
                <li>Estruturação de pipelines, Kanbans, automações e fluxos operacionais, adaptando o sistema à rotina e operação de cada cliente.</li>
                <li>Gestão de riscos e estratégia de anti-churn, acompanhando engajamento, marcos de adoção e métricas como Health Score, NPS e CSAT.</li>
                <li>Acompanhamento comercial e de marketing dos clientes, realizando orientações estratégicas para melhoria de processos e resultados.</li>
                <li>Análise interna de métricas de crescimento e performance, incluindo CAC e ROI, apoiando decisões estratégicas da operação.</li>
              </ul>
            </div>
          </div>

          <!-- Experiência 4: 4juris Marketing - Gerente de Performance -->
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="timeline-header">
                <div class="timeline-role-row">
                  <div class="company-logo-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-4juris.png" alt="Logo 4juris Marketing">
                  </div>
                  <div class="timeline-role-group">
                    <h3>
                      Gerente de Performance — Marketing
                      <span class="timeline-en-title">Performance Marketing Manager</span>
                    </h3>
                    <div class="timeline-company-name">4juris Marketing</div>
                  </div>
                </div>
                <span class="timeline-period"><i class="fa-regular fa-calendar"></i> Out 2023 - Jan 2025 · 1 ano 4 meses</span>
              </div>
              <ul class="timeline-bullets">
                <li>Liderança de estratégias de marketing e vendas para escritórios jurídicos parceiros em escala.</li>
                <li>Implantação de funis de captação e conversão com automações e segmentações personalizadas.</li>
                <li>Treinamento de times comerciais, alinhamento de discurso e monitoramento constante de campanhas para redução do ciclo de vendas.</li>
              </ul>
            </div>
          </div>

          <!-- Experiência 5: 4juris Marketing - CS Pleno -->
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="timeline-header">
                <div class="timeline-role-row">
                  <div class="company-logo-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-4juris.png" alt="Logo 4juris Marketing">
                  </div>
                  <div class="timeline-role-group">
                    <h3>
                      Account Manager, CS Pleno
                      <span class="timeline-en-title">Customer Success Account Manager</span>
                    </h3>
                    <div class="timeline-company-name">4juris Marketing</div>
                  </div>
                </div>
                <span class="timeline-period"><i class="fa-regular fa-calendar"></i> Jun 2023 - Nov 2024</span>
              </div>
              <ul class="timeline-bullets">
                <li>Retenção e Gestão de Churn: Monitoramento da saúde do cliente (Health Score) e redução de atritos operacionais.</li>
                <li>Análise de Métricas de Sucesso: Acompanhamento e reporte de KPIs fundamentais como NPS, CSAT e taxas de retenção de base.</li>
                <li>Expansão de Contas (Upsell/Cross-sell): Identificação de novas oportunidades de negócio dentro da base, elevando o LTV.</li>
                <li>Otimização de Processos: Desenvolvimento e implementação de playbooks de atendimento e fluxos de automação no CRM.</li>
              </ul>
            </div>
          </div>

          <!-- Experiência 6: Oxigênio Comunicação -->
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="timeline-header">
                <div class="timeline-role-row">
                  <div class="company-logo-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-oxigenio.png" alt="Logo Oxigênio Comunicação">
                  </div>
                  <div class="timeline-role-group">
                    <h3>
                      Customer Success Senior
                      <span class="timeline-en-title">Senior Customer Success & Operations</span>
                    </h3>
                    <div class="timeline-company-name">Oxigênio Comunicação e Marketing Digital · São Paulo (Híbrido)</div>
                  </div>
                </div>
                <span class="timeline-period"><i class="fa-regular fa-calendar"></i> Ago 2022 - Ago 2023 · 1 ano 1 mês</span>
              </div>
              <ul class="timeline-bullets">
                <li>Gestão de atendimento, produção e operação dos projetos internos e de clientes.</li>
                <li>Implantação de processos de qualidade, controle de prazos e melhorias operacionais contínuas.</li>
                <li>Comunicação executiva e reporte de status com diretoria e clientes estratégicos.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Projetos & Cases com Imagens 100% Correspondentes e Novos Projetos -->
    <section class="section section-alt" id="projetos">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Portfólio de Entregas & Casos Reais</span>
          <h2 class="section-title">Processos & Projetos de Destaque</h2>
          <p class="section-desc">Cases comprovados de modelagem de processos, gerenciamento de projetos de clientes, consultorias de vendas, implantações de CRM, governança e premiações.</p>
        </div>

        <!-- Filter buttons -->
        <div class="projects-filter">
          <button class="filter-btn active" data-filter="all">Todos</button>
          <button class="filter-btn" data-filter="clientes">Processos & Projetos de Clientes</button>
          <button class="filter-btn" data-filter="pmi">Gestão, PMI & Governança</button>
          <button class="filter-btn" data-filter="premiacao">Premiações</button>
          <button class="filter-btn" data-filter="artigo">Publicações</button>
        </div>

        <div class="projects-grid">
          <!-- 1. ADVLeads (Novo Projeto) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">Processos & Projetos</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-advleads.png" alt="ADVLeads Processos e Projetos de Clientes">
            </div>
            <div class="project-body">
              <h3 class="project-title">ADVLeads — Gestão de Processos & Projetos</h3>
              <p class="project-desc">
                Coordenação de processos e projetos de implantação de marketing e captação de clientes para escritórios de advocacia em todo o Brasil. Estruturação de esteiras comerciais, esteiras operacionais, integração de CRM e alinhamento de ROI com os sócios dos escritórios.
              </p>
              <div class="project-tags">
                <span class="project-tag">Processos & Projetos</span>
                <span class="project-tag">Marketing Jurídico</span>
                <span class="project-tag">CRM & Vendas</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Detalhes do Projeto
              </a>
            </div>
          </div>

          <!-- 2. PMI Santa Catarina (Mentoria de Projetos) -->
          <div class="project-card" data-category="pmi">
            <div class="project-img-box">
              <span class="project-category-badge">Mentoria & Governança</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-pmi.png" alt="PMI Santa Catarina">
            </div>
            <div class="project-body">
              <h3 class="project-title">PMI Santa Catarina — Mentoria de Processos & Projetos</h3>
              <p class="project-desc">
                Mentoria oficial em processos e projetos corporativos, formação de líderes com base nos padrões globais do PMBOK, gestão por processos (BPM) e métodos ágeis (Scrum/Kanban), disseminando cultura de planejamento, mapeamento de processos, gestão de riscos e entrega de valor consistente.
              </p>
              <div class="project-tags">
                <span class="project-tag">PMBOK & BPM</span>
                <span class="project-tag">Processos & Projetos</span>
                <span class="project-tag">Mentoria</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Programa de Mentoria
              </a>
            </div>
          </div>

          <!-- 3. Premiação Melhores do Ano 2025 (Placa Oficial) -->
          <div class="project-card" data-category="premiacao">
            <div class="project-img-box">
              <span class="project-category-badge">Reconhecimento</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/premiacao-veritas-urano.jpg" alt="Premiação Melhores do Ano 2025 Grupo Veritas e Urano.pro">
            </div>
            <div class="project-body">
              <h3 class="project-title">Premiação - Melhores do Ano 2025</h3>
              <p class="project-desc">
                Homenagem conferida pelo GRUPO VERITAS & Urano.PRO: <em>"Pelo compromisso, dedicação e resultados excepcionais... Fugimos do óbvio para criar o singular, sem cópias e sem atalhos."</em>
              </p>
              <div class="project-tags">
                <span class="project-tag">Destaque do Ano</span>
                <span class="project-tag">Grupo Veritas</span>
                <span class="project-tag">Urano.PRO</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Placa de Premiação
              </a>
            </div>
          </div>

          <!-- 4. Treinamento Facit Soluções (Foto Sala de Treinamento) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">Treinamento & BI</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/projeto-facit.jpg" alt="Treinamento Comercial e BI - Facit Soluções">
            </div>
            <div class="project-body">
              <h3 class="project-title">Facit Soluções — Treinamento Comercial & BI</h3>
              <p class="project-desc">
                Condução de capacitação comercial presencial e estruturação de inteligência de negócios (BI). Treinamento da equipe de vendas em leitura de dados, acompanhamento de metas em tempo real e técnicas de negociação consultiva.
              </p>
              <div class="project-tags">
                <span class="project-tag">BI & Dashboards</span>
                <span class="project-tag">Treinamento Comercial</span>
                <span class="project-tag">Vendas B2B</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Foto do Treinamento
              </a>
            </div>
          </div>

          <!-- 5. Leite Advocacia (Alagoas) (Foto Dr. Leite) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">Operações & Escala</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/projeto-leite-advocacia.jpg" alt="Leite Advocacia Alagoas">
            </div>
            <div class="project-body">
              <h3 class="project-title">Leite Advocacia (Alagoas) — Gestão & Escala</h3>
              <p class="project-desc">
                Estruturação e gestão de lançamento com foco em escala, organização completa do processo de fechamento de contratos, além da gestão integrada das operações de atendimento, comercial e marketing.
              </p>
              <div class="project-tags">
                <span class="project-tag">Escala Operacional</span>
                <span class="project-tag">Gestão Integrada</span>
                <span class="project-tag">Fechamento de Contratos</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Case Completo
              </a>
            </div>
          </div>

          <!-- 6. Ezequias Lima Advocacia (Foto Dr. Ezequias) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">Vendas & Growth</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/projeto-ezequias-lima.jpg" alt="Ezequias Lima Advocacia">
            </div>
            <div class="project-body">
              <h3 class="project-title">Ezequias Lima Advocacia — Vendas & CRM</h3>
              <p class="project-desc">
                Gestão de redes sociais e estratégias de crescimento em escala, formação e treinamento de equipe de vendas de médio porte, definição e acompanhamento de KPIs, CRM e coordenação de tráfego pago.
              </p>
              <div class="project-tags">
                <span class="project-tag">Time Comercial</span>
                <span class="project-tag">Pipeline B2B</span>
                <span class="project-tag">Tráfego & CRM</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Case
              </a>
            </div>
          </div>

          <!-- 7. Dra. Ana Cláudia Saraiva Diamantino (Foto Dra. Ana Cláudia) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">Growth & Comercial</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/projeto-dra-ana-claudia.jpg" alt="Dra. Ana Cláudia Saraiva Diamantino">
            </div>
            <div class="project-body">
              <h3 class="project-title">Dra. Ana Cláudia (Vice-Presidente OAB/MG)</h3>
              <p class="project-desc">
                Treinamento e acompanhamento comercial orientado por KPIs, estratégias de Growth Marketing e influência digital, além de gestão integrada de equipe de design e tráfego pago.
              </p>
              <div class="project-tags">
                <span class="project-tag">Growth Marketing</span>
                <span class="project-tag">OAB/MG</span>
                <span class="project-tag">KPIs de Conversão</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Case
              </a>
            </div>
          </div>

          <!-- 8. Projeto 4Juris Club (Logo 4) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">Produto & MVP</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/projeto-4juris-club.jpg" alt="Projeto 4Juris Club">
            </div>
            <div class="project-body">
              <h3 class="project-title">4Juris Marketing — Projeto 4Juris Club</h3>
              <p class="project-desc">
                Idealização e desenvolvimento de projeto educacional jurídico validado em MVP, com estruturação completa de estratégias de marketing e vendas, implantação de processos comerciais e operação de atendimento.
              </p>
              <div class="project-tags">
                <span class="project-tag">MVP Educacional</span>
                <span class="project-tag">Funil de Vendas</span>
                <span class="project-tag">Retenção de Alunos</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Projeto
              </a>
            </div>
          </div>

          <!-- 9. Publicação no JusBrasil (Snippet Artigo) -->
          <div class="project-card" data-category="artigo">
            <div class="project-img-box">
              <span class="project-category-badge">Artigo Publicado</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/artigo-jusbrasil.jpg" alt="Artigo JusBrasil Análise SWOT">
            </div>
            <div class="project-body">
              <h3 class="project-title">Publicação no JusBrasil — Análise SWOT</h3>
              <p class="project-desc">
                Artigo publicado: <em>"Como a Análise SWOT Pode Transformar o Marketing Jurídico e Aumentar Seus Resultados!"</em>, abordando performance comercial, desafios do setor e adaptação de escritórios às novas demandas de mercado.
              </p>
              <div class="project-tags">
                <span class="project-tag">Artigo Técnico</span>
                <span class="project-tag">Análise SWOT</span>
                <span class="project-tag">JusBrasil</span>
              </div>
              <a href="https://www.jusbrasil.com.br/artigos/performance-comercial-e-marketing-no-setor-juridico-baseado-em-desafios-e-oportunidades-da-analise-swot/3092932970" target="_blank" rel="noopener noreferrer" class="project-link-action">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Ler Artigo na Íntegra
              </a>
            </div>
          </div>

          <!-- 10. Urano.PRO Operações de CRM (Novo Projeto) -->
          <div class="project-card" data-category="clientes">
            <div class="project-img-box">
              <span class="project-category-badge">CRM & Operações</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-urano.png" alt="Urano.PRO Implantação de CRM">
            </div>
            <div class="project-body">
              <h3 class="project-title">Urano.PRO — Implantação de CRM & Escala</h3>
              <p class="project-desc">
                Estruturação e migração de esteiras de vendas e atendimento de dezenas de clientes para CRM estruturado. Automações de réguas de relacionamento, criação de dashboards executivos e treinamento de equipes.
              </p>
              <div class="project-tags">
                <span class="project-tag">Implantação CRM</span>
                <span class="project-tag">Automação</span>
                <span class="project-tag">Dashboards</span>
              </div>
              <a href="#" class="project-link-action open-modal-trigger">
                <i class="fa-solid fa-expand"></i> Ver Case
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Formação Acadêmica & Especializações - Layout Executivo Rico -->
    <section class="section" id="formacao">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Base Teórica & Especializações</span>
          <h2 class="section-title">Formação Acadêmica & Educação Executiva</h2>
          <p class="section-desc">Sólida trajetória acadêmica integrando a visão jurídica-contratual, estratégia corporativa, comunicação de mercado e administração de negócios.</p>
        </div>

        <div class="education-section-wrapper">
          <!-- Formação 1: Direito -->
          <div class="edu-rich-card">
            <div class="edu-icon-badge edu-badge-f5" title="Faculdade F5">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-f5.png" alt="Logo Faculdade F5" class="edu-uni-logo">
            </div>
            <div class="edu-info-main">
              <div class="edu-badge-row">
                <span class="edu-type-tag">Graduação (Bacharelado)</span>
                <span class="edu-status-tag active"><i class="fa-solid fa-clock"></i> Em Andamento</span>
              </div>
              <h3 class="edu-title">Bacharelado em Direito</h3>
              <div class="edu-institution">
                <i class="fa-solid fa-university"></i> Faculdade F5
              </div>
              <p class="edu-desc-box">
                Desenvolvimento de competências em <strong>Direito Empresarial, Contratos Comerciais, Compliance Corporativo e Direito Digital</strong>. Foco na segurança jurídica de negociações, estruturação de parcerias B2B, governança e conformidade ética e regulatória (incluindo Provimento OAB e LGPD).
              </p>
              <div class="edu-competency-pills">
                <span class="edu-comp-pill">Direito Empresarial</span>
                <span class="edu-comp-pill">Contratos & Negociações</span>
                <span class="edu-comp-pill">Compliance & Governança</span>
                <span class="edu-comp-pill">Direito Digital & LGPD</span>
              </div>
            </div>
            <div class="edu-period-badge">
              <i class="fa-regular fa-calendar"></i> 2026 – 2031
            </div>
          </div>

          <!-- Formação 2: Pós Gestão Estratégica -->
          <div class="edu-rich-card">
            <div class="edu-icon-badge edu-badge-uninta" title="UNINTA">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-uninta.png" alt="Logo UNINTA" class="edu-uni-logo">
            </div>
            <div class="edu-info-main">
              <div class="edu-badge-row">
                <span class="edu-type-tag">Pós-Graduação Lato Sensu</span>
                <span class="edu-status-tag active"><i class="fa-solid fa-clock"></i> Em Andamento</span>
              </div>
              <h3 class="edu-title">Pós-Graduação em Gestão Estratégica Empresarial</h3>
              <div class="edu-institution">
                <i class="fa-solid fa-university"></i> UNINTA — Centro Universitário Inta
              </div>
              <p class="edu-desc-box">
                Especialização focada em <strong>Planejamento Estratégico Corporativo, Liderança de Equipes Multidisciplinares, Gestão Financeira para Decisão e Escala de Negócios</strong>. Formação avançada para alinhamento de OKRs e desdobramento de metas com governança e previsibilidade.
              </p>
              <div class="edu-competency-pills">
                <span class="edu-comp-pill">Planejamento Estratégico</span>
                <span class="edu-comp-pill">Governança Corporativa</span>
                <span class="edu-comp-pill">Gestão Financeira & ROI</span>
                <span class="edu-comp-pill">Liderança Executiva</span>
              </div>
            </div>
            <div class="edu-period-badge">
              <i class="fa-regular fa-calendar"></i> 2025 – 2026
            </div>
          </div>

          <!-- Formação 3: Pós Marketing & Comunicação -->
          <div class="edu-rich-card">
            <div class="edu-icon-badge edu-badge-uninta" title="UNINTA">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-uninta.png" alt="Logo UNINTA" class="edu-uni-logo">
            </div>
            <div class="edu-info-main">
              <div class="edu-badge-row">
                <span class="edu-type-tag">Pós-Graduação Lato Sensu</span>
                <span class="edu-status-tag active"><i class="fa-solid fa-clock"></i> Em Andamento</span>
              </div>
              <h3 class="edu-title">Pós-Graduação em Gestão de Marketing e Comunicação</h3>
              <div class="edu-institution">
                <i class="fa-solid fa-university"></i> UNINTA — Centro Universitário Inta
              </div>
              <p class="edu-desc-box">
                Aprofundamento em <strong>Growth Marketing, Branding, Estratégias Omnichannel e Psicologia do Consumidor B2B</strong>. Capacitação para construção de posicionamento de marca, estruturação de canais de aquisição escaláveis e comunicação assertiva entre operação, mercado e diretoria.
              </p>
              <div class="edu-competency-pills">
                <span class="edu-comp-pill">Growth Marketing</span>
                <span class="edu-comp-pill">Branding & Posicionamento</span>
                <span class="edu-comp-pill">Estratégias Omnichannel</span>
                <span class="edu-comp-pill">Comunicação Executiva</span>
              </div>
            </div>
            <div class="edu-period-badge">
              <i class="fa-regular fa-calendar"></i> 2025 – 2026
            </div>
          </div>

          <!-- Formação 4: Administração de Empresas -->
          <div class="edu-rich-card">
            <div class="edu-icon-badge edu-badge-anhanguera" title="Anhanguera">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/logo-anhanguera.png" alt="Logo Anhanguera" class="edu-uni-logo">
            </div>
            <div class="edu-info-main">
              <div class="edu-badge-row">
                <span class="edu-type-tag">Graduação (Bacharelado)</span>
                <span class="edu-status-tag completed"><i class="fa-solid fa-check-circle"></i> Concluído</span>
              </div>
              <h3 class="edu-title">Graduação em Administração de Empresas</h3>
              <div class="edu-institution">
                <i class="fa-solid fa-university"></i> Faculdade Anhanguera
              </div>
              <p class="edu-desc-box">
                Formação de base executiva sólida em <strong>Gestão de Operações, BPM (Gestão de Processos de Negócio), Finanças Empresariais, Gestão de Pessoas e Logística</strong>. Consolidação de metodologias contínuas de melhoria da qualidade como ciclos PDCA, PDSA e SDCA.
              </p>
              <div class="edu-competency-pills">
                <span class="edu-comp-pill">Gestão de Processos (BPM)</span>
                <span class="edu-comp-pill">Ciclos PDCA & SDCA</span>
                <span class="edu-comp-pill">Gestão de Operações</span>
                <span class="edu-comp-pill">Administração de Pessoas</span>
              </div>
            </div>
            <div class="edu-period-badge">
              <i class="fa-regular fa-calendar"></i> 2018 – 2021
            </div>
          </div>
        </div>

        <!-- Cursos & Especializações Executivas -->
        <div style="margin-top: 45px;">
          <h3 style="font-size: 1.3rem; font-weight: 800; color: var(--slate-900); margin-bottom: 18px;">
            <i class="fa-solid fa-certificate" style="color: var(--primary);"></i> Cursos & Certificações Executivas
          </h3>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px;">
            <div style="background: var(--white); padding: 16px 20px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary); box-shadow: var(--shadow-sm); border-top: 1px solid var(--slate-200); border-right: 1px solid var(--slate-200); border-bottom: 1px solid var(--slate-200);">
              <strong style="color: var(--slate-900); display: block; margin-bottom: 2px;">Customer Success Manager (CSM)</strong>
              <span style="font-size: 0.8rem; color: var(--slate-500);">Gestão de saúde do cliente, combate ao churn e expansão</span>
            </div>
            <div style="background: var(--white); padding: 16px 20px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary); box-shadow: var(--shadow-sm); border-top: 1px solid var(--slate-200); border-right: 1px solid var(--slate-200); border-bottom: 1px solid var(--slate-200);">
              <strong style="color: var(--slate-900); display: block; margin-bottom: 2px;">Gestão de Customer Experience (CX)</strong>
              <span style="font-size: 0.8rem; color: var(--slate-500);">Mapeamento de jornada do cliente, NPS e CSAT</span>
            </div>
            <div style="background: var(--white); padding: 16px 20px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary); box-shadow: var(--shadow-sm); border-top: 1px solid var(--slate-200); border-right: 1px solid var(--slate-200); border-bottom: 1px solid var(--slate-200);">
              <strong style="color: var(--slate-900); display: block; margin-bottom: 2px;">Gestão de Projetos (PMBOK / Agile)</strong>
              <span style="font-size: 0.8rem; color: var(--slate-500);">Governança, Scrum, Kanban e alinhamento de escopo</span>
            </div>
            <div style="background: var(--white); padding: 16px 20px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary); box-shadow: var(--shadow-sm); border-top: 1px solid var(--slate-200); border-right: 1px solid var(--slate-200); border-bottom: 1px solid var(--slate-200);">
              <strong style="color: var(--slate-900); display: block; margin-bottom: 2px;">Business Intelligence & Dashboards</strong>
              <span style="font-size: 0.8rem; color: var(--slate-500);">Looker Studio, análise preditiva e KPIs de negócios</span>
            </div>
            <div style="background: var(--white); padding: 16px 20px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary); box-shadow: var(--shadow-sm); border-top: 1px solid var(--slate-200); border-right: 1px solid var(--slate-200); border-bottom: 1px solid var(--slate-200);">
              <strong style="color: var(--slate-900); display: block; margin-bottom: 2px;">Vendas B2B & SPIN Selling</strong>
              <span style="font-size: 0.8rem; color: var(--slate-500);">Técnicas avançadas de negociação e condução de funis</span>
            </div>
            <div style="background: var(--white); padding: 16px 20px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary); box-shadow: var(--shadow-sm); border-top: 1px solid var(--slate-200); border-right: 1px solid var(--slate-200); border-bottom: 1px solid var(--slate-200);">
              <strong style="color: var(--slate-900); display: block; margin-bottom: 2px;">Gestão de Processos (BPM)</strong>
              <span style="font-size: 0.8rem; color: var(--slate-500);">Mapeamento, automação e eliminação de gargalos</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Habilidades & Competências Estratégicas -->
    <section class="section section-alt" id="competencias">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Competências Consolidadas</span>
          <h2 class="section-title">Habilidades & Metodologias</h2>
          <p class="section-desc">Conjunto integrado de competências em gestão de projetos, experiência do cliente, marketing e vendas.</p>
        </div>

        <div class="skills-container">
          <!-- Coluna 1: Gestão de Projetos & Clientes -->
          <div class="skill-category-card">
            <div class="skill-category-header">
              <div class="skill-category-icon">
                <i class="fa-solid fa-diagram-project"></i>
              </div>
              <h3>Gestão de Projetos & Clientes</h3>
            </div>
            <ul class="skill-list">
              <li class="skill-item"><span>Gestão de Projetos (PMBOK / PMI)</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Metodologias Ágeis: Scrum e Kanban</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Gestão de Processos de Negócio (BPM)</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Gestão de Expectativas & Stakeholders</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Controle de Prazos, Riscos e Escopo</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Playbooks de Onboarding de Clientes</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Ciclos Contínuos PDCA, PDSA e SDCA</span> <i class="fa-solid fa-check"></i></li>
            </ul>
          </div>

          <!-- Coluna 2: Customer Success & Retenção -->
          <div class="skill-category-card">
            <div class="skill-category-header">
              <div class="skill-category-icon">
                <i class="fa-solid fa-users-gear"></i>
              </div>
              <h3>Customer Success & Retenção</h3>
            </div>
            <ul class="skill-list">
              <li class="skill-item"><span>Customer Success Management (CSM)</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Monitoramento de Health Score</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Estratégia Anti-Churn & Engajamento</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Métricas de Sucesso: NPS e CSAT</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Expansão de Contas (Upsell / Cross-sell)</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Customer Experience (CX) de Alto Nível</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Comunicação Executiva com Diretoria</span> <i class="fa-solid fa-check"></i></li>
            </ul>
          </div>

          <!-- Coluna 3: Marketing & Vendas (Sales Ops) -->
          <div class="skill-category-card">
            <div class="skill-category-header">
              <div class="skill-category-icon">
                <i class="fa-solid fa-chart-pie"></i>
              </div>
              <h3>Marketing & Vendas (Sales Ops)</h3>
            </div>
            <ul class="skill-list">
              <li class="skill-item"><span>CRM e Automações de Relacionamento</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Gestão de Pipeline & Previsibilidade</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Metodologias de Vendas: SPIN Selling</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Técnicas Avançadas de Negociação B2B</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Growth Hacking & Funis de Conversão</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Análise de CAC, LTV e ROI</span> <i class="fa-solid fa-check"></i></li>
              <li class="skill-item"><span>Dashboards de Performance (Looker Studio)</span> <i class="fa-solid fa-check"></i></li>
            </ul>
          </div>
        </div>

        <!-- Tech Stack Pill Cloud -->
        <div class="tech-cloud-box">
          <h4 class="tech-cloud-title">Ferramentas & Tecnologias Dominadas</h4>
          <div class="tech-tags-wrapper">
            <div class="tech-tag-pill"><i class="fa-brands fa-salesforce"></i> Salesforce</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-bullseye"></i> RD Station</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-list-check"></i> ClickUp</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-chart-column"></i> Looker Studio</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-network-wired"></i> Hubspot / Pipedrive</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-diagram-project"></i> PMI PMBOK</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-gears"></i> CRM & Automações</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-file-excel"></i> Pacote Office Avançado</div>
            <div class="tech-tag-pill"><i class="fa-solid fa-comments"></i> Zenvia & Omnichannel</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contato -->
    <section class="section" id="contato">
      <div class="container">
        <div class="contact-card-main">
          <div class="contact-grid">
            <div class="contact-left">
              <h2>Vamos construir projetos de alto impacto juntos?</h2>
              <p>
                Estou disponível para gerência de projetos estratégicos, liderança de Customer Success, consultorias de operações de vendas e mentoria executiva.
              </p>

              <div class="contact-info-list">
                <a href="https://wa.me/5588992408599" target="_blank" rel="noopener noreferrer" class="contact-item">
                  <div class="contact-icon-circle">
                    <i class="fa-brands fa-whatsapp"></i>
                  </div>
                  <div class="contact-item-text">
                    <span>Telefone & WhatsApp</span>
                    <strong>(88) 99240-8599</strong>
                  </div>
                </a>

                <a href="mailto:johnrenneradm@gmail.com" class="contact-item">
                  <div class="contact-icon-circle">
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                  <div class="contact-item-text">
                    <span>E-mail Profissional</span>
                    <strong>johnrenneradm@gmail.com</strong>
                  </div>
                </a>

                <div class="contact-item">
                  <div class="contact-icon-circle">
                    <i class="fa-solid fa-laptop-code"></i>
                  </div>
                  <div class="contact-item-text">
                    <span>Disponibilidade</span>
                    <strong>Atuação Remota & Híbrida (Brasil)</strong>
                  </div>
                </div>
              </div>
            </div>

            <div class="contact-form-card">
              <form id="portfolioContactForm">
                <div class="form-group">
                  <label for="clientName">Seu Nome / Empresa</label>
                  <input type="text" id="clientName" placeholder="Ex: Roberto Silva" required>
                </div>

                <div class="form-group">
                  <label for="clientCompany">Empresa / Segmento (Opcional)</label>
                  <input type="text" id="clientCompany" placeholder="Ex: Escritório de Advocacia / Empresa">
                </div>

                <div class="form-group">
                  <label for="clientMessage">Como posso te ajudar?</label>
                  <textarea id="clientMessage" rows="4" placeholder="Descreva seu projeto, desafio com clientes, vendas ou mentoria..." required></textarea>
                </div>

                <button type="submit" class="form-submit-btn">
                  <i class="fa-brands fa-whatsapp"></i> Enviar Mensagem no WhatsApp
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Rodapé -->
    <footer class="footer">
      <div class="container footer-content">
        <div>
          <strong>John Renner Ximenes de Paulo</strong> &copy; 2026. Todos os direitos reservados.
        </div>
        <div>
          Client Project Manager • Customer Success • Marketing & Sales
        </div>
      </div>
    </footer>
  </div>

  <!-- Modal Lightbox for Project View -->
  <div class="modal-overlay" id="projectModal" role="dialog" aria-modal="true">
    <div class="modal-content">
      <button class="modal-close-btn" aria-label="Fechar">&times;</button>
      <div class="modal-img-container">
        <img id="modalImage" src="" alt="Projeto ampliado">
      </div>
      <div class="modal-caption">
        <h3 id="modalTitle">Título</h3>
        <p id="modalDesc">Descrição</p>
      </div>
    </div>
  </div>

  <script src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>
  <?php wp_footer(); ?>
</body>
</html>
