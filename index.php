<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DevSoft-Corporation | Solutions numériques sur mesure</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #163a70;
      --secondary: #0d1f3c;
      --accent: #2b6cb0;
      --light: #f6f9fc;
      --text: #1f2937;
    }

    * {
      font-family: 'Poppins', sans-serif;
    }

    body {
      color: var(--text);
      background: #ffffff;
      scroll-behavior: smooth;
    }

    .navbar {
      background: rgba(255,255,255,0.96);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 18px rgba(0,0,0,0.06);
    }

    .navbar-brand {
      font-weight: 800;
      color: var(--primary) !important;
      letter-spacing: 0.4px;
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }

    .brand-logo {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .brand-logo img {
      height: 52px;
      width: auto;
      display: block;
    }

    .brand-text {
      display: flex;
      flex-direction: column;
      line-height: 1.05;
    }

    .brand-text small {
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: var(--accent);
      margin-top: 4px;
    }

    .nav-link {
      color: var(--secondary) !important;
      font-weight: 500;
      margin-left: 12px;
    }

    .btn-brand {
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s ease;
    }

    .btn-brand:hover {
      background: var(--secondary);
      color: #fff;
    }

    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      background:
        linear-gradient(135deg, rgba(22,58,112,0.96), rgba(13,31,60,0.92)),
        url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1400&q=80') center/cover;
      color: white;
      padding-top: 90px;
    }

    .hero-badge {
      display: inline-block;
      background: rgba(255,255,255,0.14);
      border: 1px solid rgba(255,255,255,0.2);
      padding: 8px 14px;
      border-radius: 999px;
      font-size: 14px;
      margin-bottom: 20px;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 800;
      line-height: 1.2;
    }

    .hero p {
      font-size: 1.05rem;
      opacity: 0.95;
      margin: 22px 0 30px;
    }

    .hero-card {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 22px;
      padding: 28px;
      backdrop-filter: blur(10px);
      box-shadow: 0 18px 35px rgba(0,0,0,0.18);
    }

    .hero-card h5 {
      font-weight: 700;
      margin-bottom: 16px;
    }

    .section {
      padding: 90px 0;
    }

    .section-title {
      font-size: 2rem;
      font-weight: 800;
      color: var(--secondary);
      margin-bottom: 14px;
    }

    .section-subtitle {
      color: #6b7280;
      max-width: 760px;
      margin: 0 auto 18px;
    }

    .small-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--primary);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 10px;
    }

    .about-box {
      background: var(--light);
      border-radius: 22px;
      padding: 30px;
      height: 100%;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.05);
    }

    .card-soft {
      overflow: hidden;
      border: none;
      border-radius: 20px;
      padding: 28px;
      height: 100%;
      background: white;
      box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-soft:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 40px rgba(15, 23, 42, 0.12);
    }

    .icon-box {
      width: 72px;
      height: 72px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(22,58,112,0.1);
      color: var(--primary);
      font-size: 32px;
      margin-bottom: 20px;
    }

    .service-image {
      height: 210px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 22px;
      font-size: 5rem;
      color: white;
      box-shadow: inset 0 0 0 1px rgba(255,255,255,0.08);
    }

    .service-image.software {
      background: linear-gradient(135deg, #163a70, #2b6cb0);
    }

    .service-image.database {
      background: linear-gradient(135deg, #0d1f3c, #355c9a);
    }

    .service-image.design {
      background: linear-gradient(135deg, #2b6cb0, #5a8fd8);
    }

    .service-image.network {
      background: linear-gradient(135deg, #183153, #2f80ed);
    }

    .service-list li,
    .check-list li {
      margin-bottom: 10px;
    }

    .service-list li::marker,
    .check-list li::marker {
      color: var(--accent);
    }

    .stats {
      background: linear-gradient(135deg, #f8fbff, #eef4fb);
    }

    .stat-box {
      background: white;
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
      text-align: center;
      height: 100%;
    }

    .stat-box h3 {
      font-size: 2.1rem;
      font-weight: 800;
      color: var(--primary);
    }

    .advantage-card {
      border: none;
      border-radius: 22px;
      padding: 26px;
      height: 100%;
      background: linear-gradient(180deg, #ffffff, #f7fbff);
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .advantage-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.11);
    }

    .advantage-icon {
      width: 64px;
      height: 64px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(22,58,112,0.1);
      color: var(--primary);
      font-size: 1.7rem;
      margin-bottom: 18px;
    }

    .project-card {
      border-radius: 20px;
      overflow: hidden;
      background: white;
      box-shadow: 0 12px 30px rgba(15,23,42,0.08);
      height: 100%;
    }

    .project-card .top {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      padding: 28px;
    }

    .project-card .body {
      padding: 24px;
    }

    .contact-wrap {
      background: linear-gradient(135deg, #ffffff, #f6f9fc);
      border-radius: 24px;
      padding: 34px;
      box-shadow: 0 16px 38px rgba(15, 23, 42, 0.08);
    }

    footer {
      background: var(--secondary);
      color: rgba(255,255,255,0.88);
      padding: 28px 0;
    }

    .whatsapp-float {
      position: fixed;
      right: 20px;
      bottom: 20px;
      width: 58px;
      height: 58px;
      border-radius: 50%;
      background: #25D366;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      text-decoration: none;
      box-shadow: 0 10px 24px rgba(0,0,0,0.22);
      z-index: 999;
    }

    .whatsapp-float:hover {
      color: white;
      transform: scale(1.05);
      transition: 0.3s ease;
    }

    @media (max-width: 991px) {
      .hero {
        text-align: center;
      }

      .hero h1 {
        font-size: 2.3rem;
      }

      .brand-logo img {
        height: 44px;
      }
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#home">
        <span class="brand-text">
          DevSoft-Corporation
          <small>Solutions numériques</small>
        </span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#home">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#projects">Projet phare</a></li>
          <li class="nav-item"><a class="nav-link" href="#team">Équipe</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
            <a class="btn btn-brand" href="#contact">Demander un devis</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero" id="home">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="hero-badge">Innovation • Performance • Accompagnement</div>
          <h1>Des solutions numériques adaptées à vos ambitions</h1>
          <p>
            DevSoft-Corporation accompagne les entreprises, organisations et particuliers
            dans leur transformation digitale avec des solutions performantes, fiables
            et pensées selon les réalités locales et internationales.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-lg-start justify-content-center">
            <a href="#services" class="btn btn-light btn-lg px-4">Découvrir nos services</a>
            <a href="#contact" class="btn btn-outline-light btn-lg px-4">Nous contacter</a>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="hero-card">
            <h5>Pourquoi nous faire confiance ?</h5>
            <ul class="mb-0 check-list">
              <li>Développements sur mesure selon vos besoins</li>
              <li>Solutions fiables, modernes et évolutives</li>
              <li>Respect des délais et accompagnement technique</li>
              <li>Compréhension des besoins locaux</li>
              <li>Approche orientée résultats</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="about">
    <div class="container">
      <div class="text-center mb-5">
        <div class="small-title">À propos</div>
        <h2 class="section-title">Votre partenaire digital de confiance</h2>
        <p class="section-subtitle">
          Une entreprise spécialisée dans les solutions informatiques et numériques,
          dédiée à l’accompagnement de ses clients vers une transformation digitale efficace.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="about-box">
            <h4 class="mb-3">Qui sommes-nous ?</h4>
            <p class="mb-0">
              DevSoft-Corporation est une entreprise spécialisée dans les solutions informatiques et numériques.
              Nous concevons des outils performants, fiables et adaptés aux besoins des organisations,
              entreprises et particuliers.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="about-box">
            <h4 class="mb-3">Notre mission</h4>
            <p class="mb-0">
              Fournir des solutions technologiques sur mesure qui optimisent la gestion,
              améliorent la productivité et soutiennent la croissance durable de nos clients.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="about-box">
            <h4 class="mb-3">Notre vision</h4>
            <p class="mb-0">
              Devenir une référence en ingénierie logicielle et services numériques en RDC,
              en proposant des solutions innovantes, durables et orientées résultats.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section stats">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="stat-box">
            <h3>100%</h3>
            <p class="mb-0">Solutions personnalisées</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-box">
            <h3>24/7</h3>
            <p class="mb-0">Engagement et accompagnement</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-box">
            <h3>+4</h3>
            <p class="mb-0">Domaines d’expertise clés</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section bg-light" id="atouts">
    <div class="container">
      <div class="text-center mb-5">
        <div class="small-title">Nos atouts</div>
        <h2 class="section-title">Ce qui fait la différence de DevSoft-Corporation</h2>
        <p class="section-subtitle">
          Nous allions expertise technique, proximité et accompagnement pour offrir des solutions concrètes,
          utiles et durables.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-lightning-charge"></i></div>
            <h5>Réactivité</h5>
            <p class="mb-0">
              Une équipe disponible pour comprendre rapidement vos besoins et proposer des réponses adaptées.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-gear-wide-connected"></i></div>
            <h5>Solutions sur mesure</h5>
            <p class="mb-0">
              Chaque projet est pensé selon votre réalité métier, vos objectifs et vos contraintes opérationnelles.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-shield-check"></i></div>
            <h5>Fiabilité</h5>
            <p class="mb-0">
              Nous concevons des solutions stables, sécurisées et évolutives pour accompagner votre croissance.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-people"></i></div>
            <h5>Accompagnement</h5>
            <p class="mb-0">
              Nous restons à vos côtés avant, pendant et après la mise en place de vos solutions numériques.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="services">
    <div class="container">
      <div class="text-center mb-5">
        <div class="small-title">Nos services</div>
        <h2 class="section-title">Des expertises pensées pour votre croissance</h2>
        <p class="section-subtitle">
          Nous mettons à votre disposition des compétences techniques et créatives
          pour construire des solutions utiles, robustes et professionnelles.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-lg-6 col-xl-3">
          <div class="card-soft">
            <div class="service-image software"><i class="bi bi-code-slash"></i></div>
            <div class="icon-box"><i class="bi bi-laptop"></i></div>
            <h4>Génie logiciel & développement</h4>
            <ul class="service-list mt-3">
              <li>Conception de sites web professionnels</li>
              <li>Développement d’applications web</li>
              <li>Création d’applications desktop</li>
              <li>Développement d’applications mobiles</li>
              <li>Solutions métiers personnalisées</li>
            </ul>
          </div>
        </div>

        <div class="col-lg-6 col-xl-3">
          <div class="card-soft">
            <div class="service-image database"><i class="bi bi-database-gear"></i></div>
            <div class="icon-box"><i class="bi bi-server"></i></div>
            <h4>Bases de données</h4>
            <ul class="service-list mt-3">
              <li>Analyse et conception de bases de données</li>
              <li>Déploiement et sécurisation</li>
              <li>Maintenance et optimisation des performances</li>
              <li>Systèmes centralisés et distribués</li>
            </ul>
          </div>
        </div>

        <div class="col-lg-6 col-xl-3">
          <div class="card-soft">
            <div class="service-image design"><i class="bi bi-palette2"></i></div>
            <div class="icon-box"><i class="bi bi-brush"></i></div>
            <h4>Infographie & design</h4>
            <ul class="service-list mt-3">
              <li>Création de logos</li>
              <li>Conception d’affiches professionnelles</li>
              <li>Identité visuelle</li>
              <li>Supports de communication</li>
            </ul>
          </div>
        </div>

        <div class="col-lg-6 col-xl-3">
          <div class="card-soft">
            <div class="service-image network"><i class="bi bi-diagram-3"></i></div>
            <div class="icon-box"><i class="bi bi-router"></i></div>
            <h4>Réseaux informatiques</h4>
            <ul class="service-list mt-3">
              <li>Installation et configuration réseau</li>
              <li>Administration des équipements réseau</li>
              <li>Sécurisation des infrastructures</li>
              <li>Maintenance et assistance technique</li>
              <li>Interconnexion et partage de ressources</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section bg-light">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <div class="small-title">Pourquoi nous choisir ?</div>
          <h2 class="section-title text-start">Une approche concrète, locale et orientée résultats</h2>
          <p>
            Nous concevons des solutions adaptées à vos réalités, avec un fort accent sur la qualité,
            l’accompagnement et la compréhension de vos besoins métier.
          </p>
          <ul class="check-list">
            <li>Approche orientée solution</li>
            <li>Développements sur mesure</li>
            <li>Respect des délais et des exigences</li>
            <li>Support technique et accompagnement</li>
            <li>Compréhension des besoins locaux</li>
          </ul>
        </div>

        <div class="col-lg-6">
          <div class="card-soft">
            <h4 class="mb-3">Ce que nous apportons</h4>
            <p>
              Au-delà du développement, DevSoft-Corporation vous aide à structurer vos idées,
              numériser vos processus et bâtir des outils utiles à long terme.
            </p>
            <p class="mb-0">
              Notre objectif est de transformer vos besoins en solutions simples, efficaces et professionnelles.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="projects">
    <div class="container">
      <div class="text-center mb-5">
        <div class="small-title">Projet phare</div>
        <h2 class="section-title">VoteApp Barreau : une solution conçue pour le Barreau du Kongo Central</h2>
        <p class="section-subtitle">
          DevSoft-Corporation met en avant VoteApp Barreau, une application web pensée pour moderniser,
          sécuriser et professionnaliser l’organisation des votes au sein du Barreau du Kongo Central.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="project-card">
            <div class="top">
              <h4 class="mb-2">VoteApp Barreau</h4>
              <p class="mb-0">Solution de vote numérique pour le Barreau du Kongo Central</p>
            </div>
            <div class="body">
              <p>
                VoteApp Barreau est une plateforme web développée pour faciliter l’organisation des élections,
                améliorer la transparence du processus électoral et offrir une gestion claire des différents tours de vote.
              </p>
              <p class="mb-0">
                Cette solution met en valeur la fiabilité, la sécurité, la traçabilité
                et la modernisation des pratiques électorales au sein du Barreau du Kongo Central.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="project-card">
            <div class="top">
              <h4 class="mb-2">Notre vision pour les barreaux</h4>
              <p class="mb-0">Digitaliser les activités des barreaux en RDC et en Afrique</p>
            </div>
            <div class="body">
              <p>
                À travers VoteApp Barreau, DevSoft-Corporation porte une vision ambitieuse :
                accompagner la digitalisation progressive de toutes les activités des barreaux
                en République Démocratique du Congo.
              </p>
              <p class="mb-0">
                Notre ambition est d’aller encore plus loin, en proposant à terme des solutions numériques
                adaptées aux barreaux d’Afrique, afin de contribuer à une gouvernance plus moderne,
                efficace, transparente et accessible.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section bg-light" id="team">
    <div class="container">
      <div class="text-center mb-5">
        <div class="small-title">Notre équipe</div>
        <h2 class="section-title">Une équipe jeune, dynamique et tournée vers l’innovation</h2>
        <p class="section-subtitle">
          DevSoft-Corporation s’appuie sur une équipe de jeunes passionnés, créatifs et engagés,
          prête à relever les défis numériques d’aujourd’hui et de demain.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-stars"></i></div>
            <h5>Jeunesse & créativité</h5>
            <p class="mb-0">
              Notre force réside dans notre énergie, notre créativité et notre volonté d’apporter
              des idées nouvelles à chaque projet, notamment à travers VoteApp Barreau.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-laptop"></i></div>
            <h5>Compétences variées</h5>
            <p class="mb-0">
              Notre équipe réunit des profils en développement, bases de données,
              réseaux informatiques et design pour offrir des solutions complètes.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="advantage-card">
            <div class="advantage-icon"><i class="bi bi-rocket-takeoff"></i></div>
            <h5>Vision d’avenir</h5>
            <p class="mb-0">
              Nous croyons en une technologie accessible, utile et durable, capable
              d’accompagner efficacement la croissance de nos clients ainsi que la
              transformation numérique des barreaux en RDC puis en Afrique.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="contact">
    <div class="container">
      <div class="contact-wrap">
        <div class="row g-4 align-items-start">
          <div class="col-lg-12">
            <div class="small-title">Contact</div>
            <h2 class="section-title text-start">Parlons de votre projet</h2>
            <p>
              Vous avez besoin d’un site web, d’une application, d’une base de données,
              d’un service réseau ou d’un visuel professionnel ?
              Contactez DevSoft-Corporation pour échanger sur votre besoin.
            </p>

            <div class="mt-4 mb-4">
              <p class="mb-2"><strong>Email :</strong> devsoft.corp2021@gmail.com</p>
              <p class="mb-2"><strong>Téléphone 1 :</strong> +243 850 201 613</p>
              <p class="mb-2"><strong>Téléphone 2 :</strong> +243 813 940 377</p>
              <p class="mb-2"><strong>Adresse :</strong> Matadi, Kongo Central, RDC</p>
              <p class="mb-2"><strong>Horaires :</strong> Du lundi au vendredi de 08h à 16h</p>
              <p class="mb-0"><strong>Samedi :</strong> de 09h à 14h</p>
            </div>

            <div class="row g-3 mt-2">
              <div class="col-md-6">
                <div class="card-soft">
                  <div class="icon-box"><i class="bi bi-envelope-paper"></i></div>
                  <h4>Nous écrire par email</h4>
                  <p>
                    Écrivez-nous directement par email pour nous présenter votre besoin,
                    votre demande ou votre cahier des charges.
                  </p>
                  <a href="mailto:devsoft.corp2021@gmail.com" class="btn btn-brand">Envoyer un mail</a>
                </div>
              </div>

              <div class="col-md-6">
                <div class="card-soft">
                  <div class="icon-box"><i class="bi bi-whatsapp"></i></div>
                  <h4>Nous écrire sur WhatsApp</h4>
                  <p>
                    Écrivez-nous rapidement sur WhatsApp pour discuter directement
                    de votre projet avec notre équipe.
                  </p>
                  <a href="https://wa.me/243850201613" target="_blank" class="btn btn-brand">Ouvrir WhatsApp</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <p class="mb-0">© 2026 DevSoft-Corporation. Tous droits réservés.</p>
      <p class="mb-0">Conçu pour valoriser votre transformation digitale.</p>
    </div>
  </footer>

  <a href="https://wa.me/243850201613" class="whatsapp-float" target="_blank" aria-label="WhatsApp DevSoft">
    <i class="bi bi-whatsapp"></i>
  </a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>