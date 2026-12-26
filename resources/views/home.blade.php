<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Atelier de tôlerie et peinture automobile. Réparation de carrosserie, peinture complète et finitions soignées.">
    <meta name="theme-color" content="#f4f5f6">
    <title>Atelier Carrosserie — Tôlerie & peinture automobile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <div class="topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <span><i class="bi bi-geo-alt me-2"></i>Votre ville · Sur rendez-vous</span>
            <a href="mailto:contact@votre-garage.fr"><i class="bi bi-envelope me-2"></i>Nous contacter</a>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light site-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#accueil" aria-label="Atelier Carrosserie, accueil">
                <span class="brand-mark"><i class="bi bi-car-front-fill"></i></span>
                <span class="brand-name">ATELIER<span>CARROSSERIE</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
                    <li class="nav-item"><a class="nav-link" href="#prestations">Prestations</a></li>
                    <li class="nav-item"><a class="nav-link" href="#atelier">L’atelier</a></li>
                    <li class="nav-item"><a class="nav-link" href="#realisations">Réalisations</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-accent nav-cta" href="#contact">Parlons de votre projet <i class="bi bi-arrow-up-right ms-2"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero" id="accueil">
            <div class="hero-shade"></div>
            <div class="container hero-content">
                <div class="hero-copy">
                    <span class="eyebrow"><span class="eyebrow-line"></span> Tôlerie & peinture automobile</span>
                    <h1>Tôlerie & peinture<br>pour votre <span>véhicule.</span></h1>
                    <p class="hero-lead">Réparation de carrosserie, peinture et finitions soignées pour redonner à votre véhicule son meilleur aspect.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="btn btn-accent btn-lg" href="#contact">Demander un devis <i class="bi bi-arrow-right ms-2"></i></a>
                        <a class="btn btn-outline-light btn-lg" href="#prestations">Découvrir l’atelier</a>
                    </div>
                    <div class="hero-note"><i class="bi bi-check-circle-fill"></i> Travail soigné · Conseils transparents · Finitions durables</div>
                </div>
                <div class="hero-index"><span>01</span><i></i> EXPERTISE CARROSSERIE</div>
            </div>
            <a class="scroll-cue" href="#prestations"><span>Défiler</span><i class="bi bi-arrow-down"></i></a>
        </section>

        <section class="trust-strip" aria-label="Nos engagements">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-6 col-lg-3 trust-item"><i class="bi bi-award"></i><div><strong>Le geste juste</strong><span>Un travail précis</span></div></div>
                    <div class="col-6 col-lg-3 trust-item"><i class="bi bi-chat-square-text"></i><div><strong>À votre écoute</strong><span>Un devis expliqué</span></div></div>
                    <div class="col-6 col-lg-3 trust-item"><i class="bi bi-droplet"></i><div><strong>Finition maîtrisée</strong><span>Couleur & brillance</span></div></div>
                    <div class="col-6 col-lg-3 trust-item"><i class="bi bi-stars"></i><div><strong>Chaque détail compte</strong><span>Du début à la remise</span></div></div>
                </div>
            </div>
        </section>

        <section class="section services-section" id="prestations">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> Ce que nous faisons</span>
                        <h2>Une carrosserie<br>comme <span>au premier jour.</span></h2>
                    </div>
                    <p>Du petit impact à la remise en peinture, nous prenons soin de votre véhicule avec méthode et attention.</p>
                </div>
                <div class="row g-4 service-grid">
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-tools"></i></div>
                            <span class="service-number">01 / TÔLERIE</span>
                            <h3>Réparation carrosserie</h3>
                            <p>Redressage, débosselage et remplacement d’éléments pour retrouver des lignes nettes et des ajustements précis.</p>
                            <a href="#contact" class="text-link">Parler de votre réparation <i class="bi bi-arrow-up-right"></i></a>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card service-card-featured">
                            <div class="service-icon"><i class="bi bi-palette2"></i></div>
                            <span class="service-number">02 / PEINTURE</span>
                            <h3>Peinture automobile</h3>
                            <p>Préparation minutieuse, teinte harmonisée et application soignée pour un résultat uniforme et durable.</p>
                            <a href="#contact" class="text-link">Découvrir nos finitions <i class="bi bi-arrow-up-right"></i></a>
                        </article>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-brightness-high"></i></div>
                            <span class="service-number">03 / FINITIONS</span>
                            <h3>Rénovation & retouches</h3>
                            <p>Atténuation des rayures, retouches localisées et rénovation des surfaces pour raviver l’allure de votre auto.</p>
                            <a href="#contact" class="text-link">Présenter votre véhicule <i class="bi bi-arrow-up-right"></i></a>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="atelier-section" id="atelier">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="atelier-photo-wrap">
                            <figure class="atelier-photo">
                                <img src="{{ asset('storage/peinture-ou-wraping.jpg') }}" alt="Un professionnel peint une carrosserie au pistolet dans un atelier" loading="lazy">
                                <figcaption><i class="bi bi-palette2"></i> Peinture automobile</figcaption>
                            </figure>
                            <figure class="atelier-photo">
                                <img src="{{ asset('storage/carrossier-2.jpg') }}" alt="Un technicien redresse une bosse sur la carrosserie d’une voiture" loading="lazy">
                                <figcaption><i class="bi bi-tools"></i> Réparation de carrosserie</figcaption>
                            </figure>
                        </div>
                    </div>
                    <div class="col-lg-6 atelier-copy">
                        <span class="eyebrow"><span class="eyebrow-line"></span> L’atelier, autrement</span>
                        <h2>Du premier regard<br>à la <span>dernière finition.</span></h2>
                        <p class="atelier-intro">Une réparation réussie commence par une vraie écoute. Nous prenons le temps de comprendre votre besoin, d’examiner les dégâts et de vous expliquer les solutions.</p>
                        <div class="atelier-point"><span class="point-icon"><i class="bi bi-search"></i></span><div><strong>Diagnostic attentif</strong><p>Chaque véhicule est examiné avec soin avant toute intervention.</p></div></div>
                        <div class="atelier-point"><span class="point-icon"><i class="bi bi-card-checklist"></i></span><div><strong>Devis clair</strong><p>Vous savez ce qui sera fait, pourquoi et dans quel ordre.</p></div></div>
                        <div class="atelier-point"><span class="point-icon"><i class="bi bi-hand-thumbs-up"></i></span><div><strong>Finitions vérifiées</strong><p>Nous contrôlons le résultat avant de vous rendre les clés.</p></div></div>
                        <a href="#contact" class="btn btn-accent mt-3">Rencontrer l’atelier <i class="bi bi-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section projects-section" id="realisations">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> Avant de prendre la route</span>
                        <h2>Le soin du détail,<br><span>ça se voit.</span></h2>
                    </div>
                    <p>Une sélection d’images d’inspiration pour illustrer notre univers. Chaque intervention est unique et adaptée à votre véhicule.</p>
                </div>
                <div class="row g-3 project-gallery">
                    <div class="col-md-7">
                        <figure class="project-tile project-large">
                            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Silhouette sportive d’une voiture aux lignes élégantes" loading="lazy">
                            <figcaption><span>01</span><div><strong>Lignes retrouvées</strong><small>Redressage & ajustement</small></div></figcaption>
                        </figure>
                    </div>
                    <div class="col-md-5">
                        <figure class="project-tile project-small">
                            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Détail de carrosserie automobile brillante" loading="lazy">
                            <figcaption><span>02</span><div><strong>Éclat retrouvé</strong><small>Peinture & finition</small></div></figcaption>
                        </figure>
                    </div>
                </div>
                <p class="image-credit"><i class="bi bi-info-circle me-1"></i> Photos d’illustration Unsplash — remplacez-les par vos propres réalisations.</p>
            </div>
        </section>

        <section class="process-section">
            <div class="container">
                <div class="process-header">
                    <span class="eyebrow"><span class="eyebrow-line"></span> Simple, du début à la fin</span>
                    <h2>Votre projet en <span>3 étapes.</span></h2>
                </div>
                <div class="row g-4 process-steps">
                    <div class="col-md-4"><div class="process-step"><span class="step-number">01</span><i class="bi bi-chat-dots"></i><h3>On échange</h3><p>Expliquez-nous votre besoin et montrez-nous votre véhicule.</p></div></div>
                    <div class="col-md-4"><div class="process-step"><span class="step-number">02</span><i class="bi bi-clipboard2-check"></i><h3>On vous conseille</h3><p>Nous évaluons les travaux et vous présentons un devis clair.</p></div></div>
                    <div class="col-md-4"><div class="process-step"><span class="step-number">03</span><i class="bi bi-car-front"></i><h3>Vous reprenez la route</h3><p>Après contrôle des finitions, votre véhicule est prêt à repartir.</p></div></div>
                </div>
            </div>
        </section>

        <section class="contact-section" id="contact">
            <div class="container">
                <div class="contact-panel">
                    <div class="contact-copy">
                        <span class="eyebrow"><span class="eyebrow-line"></span> Votre prochaine étape</span>
                        <h2>Parlons de<br><span>votre carrosserie.</span></h2>
                        <p>Une question, un impact ou un projet peinture ? Contactez-nous pour échanger et convenir d’un rendez-vous à l’atelier.</p>
                        <a class="btn btn-accent btn-lg" href="mailto:contact@votre-garage.fr?subject=Demande%20de%20rendez-vous">Écrire à l’atelier <i class="bi bi-arrow-up-right ms-2"></i></a>
                    </div>
                    <div class="contact-details">
                        <div class="contact-detail"><span class="detail-icon"><i class="bi bi-geo-alt"></i></span><div><small>NOUS TROUVER</small><strong>Votre adresse ici</strong><span>Votre ville et code postal</span></div></div>
                        <div class="contact-detail"><span class="detail-icon"><i class="bi bi-telephone"></i></span><div><small>NOUS APPELER</small><strong>Votre numéro de téléphone</strong><span>Du lundi au vendredi, sur rendez-vous</span></div></div>
                        <div class="contact-detail"><span class="detail-icon"><i class="bi bi-envelope"></i></span><div><small>NOUS ÉCRIRE</small><strong>contact@votre-garage.fr</strong><span>Nous vous répondrons dès que possible</span></div></div>
                        <div class="contact-hours"><i class="bi bi-clock me-2"></i> Horaires à renseigner selon votre atelier</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#accueil">
                <span class="brand-mark"><i class="bi bi-car-front-fill"></i></span>
                <span class="brand-name">ATELIER<span>CARROSSERIE</span></span>
            </a>
            <span class="footer-copy">© {{ date('Y') }} Atelier Carrosserie · Tôlerie & peinture automobile</span>
            <a href="#accueil" class="back-top">Retour en haut <i class="bi bi-arrow-up"></i></a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
