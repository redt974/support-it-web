<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Demande de congés — Intranet RH</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --navy:   #0f1e3c;
      --blue:   #1a3a6e;
      --accent: #e8a020;
      --rh:     #d4780a;
      --rh-bg:  #fff8ee;
      --light:  #f4f6fb;
      --white:  #ffffff;
      --text:   #2c3e50;
      --muted:  #6b7a95;
      --border: #dce3f0;
      --error:  #c0392b;
      --success:#27ae60;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--light);
      color: var(--text);
      min-height: 100vh;
    }

    /* ── HEADER ── */
    header {
      background: var(--navy);
      color: #fff;
      padding: 0 48px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 70px;
      box-shadow: 0 2px 16px rgba(0,0,0,.25);
      position: sticky; top: 0; z-index: 100;
    }

    .logo { display: flex; align-items: center; gap: 14px; text-decoration: none; color: #fff; }
    .logo-icon { width: 38px; height: 38px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .logo-text { font-family: 'DM Serif Display', serif; font-size: 1.35rem; }
    .logo-text span { color: var(--accent); }

    nav { display: flex; gap: 8px; }
    nav a { color: rgba(255,255,255,.75); text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: .9rem; font-weight: 500; transition: background .2s, color .2s; }
    nav a:hover { background: rgba(255,255,255,.1); color: #fff; }
    nav a.active { background: rgba(255,255,255,.15); color: #fff; }

    /* ── BREADCRUMB ── */
    .breadcrumb {
      max-width: 820px;
      margin: 0 auto;
      padding: 22px 48px 0;
      font-size: .82rem;
      color: var(--muted);
      display: flex; gap: 8px; align-items: center;
    }
    .breadcrumb a { color: var(--muted); text-decoration: none; }
    .breadcrumb a:hover { color: var(--navy); }
    .breadcrumb span { color: var(--navy); font-weight: 600; }

    /* ── PAGE WRAPPER ── */
    .page {
      max-width: 820px;
      margin: 0 auto;
      padding: 32px 48px 80px;
    }

    /* ── PAGE HEADER ── */
    .page-header {
      display: flex; align-items: flex-start; gap: 20px;
      margin-bottom: 36px;
    }

    .page-icon {
      width: 60px; height: 60px;
      background: var(--rh-bg);
      border: 2px solid #f5c06b;
      border-radius: 16px;
      display: flex; align-items: center; justify-content: center;
      font-size: 28px;
      flex-shrink: 0;
    }

    .page-header h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 1.8rem;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .page-header p { color: var(--muted); font-size: .92rem; line-height: 1.6; }

    /* ── FORM CARD ── */
    .form-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 24px rgba(15,30,60,.07);
    }

    .form-section {
      padding: 28px 36px;
      border-bottom: 1px solid var(--border);
    }

    .form-section:last-child { border-bottom: none; }

    .section-label {
      font-size: .72rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--rh);
      margin-bottom: 20px;
      display: flex; align-items: center; gap: 8px;
    }

    .section-label::after {
      content: '';
      flex: 1; height: 1px;
      background: var(--border);
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group.full { grid-column: 1 / -1; }

    label {
      font-size: .85rem;
      font-weight: 600;
      color: var(--navy);
    }

    label .required {
      color: var(--error);
      margin-left: 3px;
    }

    input, select, textarea {
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      color: var(--text);
      background: var(--light);
      border: 1.5px solid var(--border);
      border-radius: 8px;
      padding: 10px 14px;
      transition: border-color .2s, box-shadow .2s;
      width: 100%;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(232,160,32,.15);
      background: var(--white);
    }

    select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236b7a95' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }

    textarea { resize: vertical; min-height: 110px; line-height: 1.6; }

    .hint { font-size: .78rem; color: var(--muted); margin-top: 2px; }

    /* ── TYPE SELECTOR ── */
    .type-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }

    .type-option { display: none; }

    .type-label {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      padding: 14px 10px;
      border: 1.5px solid var(--border);
      border-radius: 10px;
      cursor: pointer;
      transition: all .2s;
      background: var(--light);
      text-align: center;
    }

    .type-label .emoji { font-size: 22px; }
    .type-label .name { font-size: .8rem; font-weight: 600; color: var(--navy); }
    .type-label .desc { font-size: .72rem; color: var(--muted); }

    .type-option:checked + .type-label {
      border-color: var(--accent);
      background: var(--rh-bg);
      box-shadow: 0 0 0 3px rgba(232,160,32,.15);
    }

    /* ── FORM FOOTER ── */
    .form-footer {
      padding: 24px 36px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #fafbfe;
    }

    .info-note {
      font-size: .82rem;
      color: var(--muted);
      display: flex; align-items: center; gap: 6px;
    }

    .btn-group { display: flex; gap: 12px; }

    .btn {
      font-family: 'DM Sans', sans-serif;
      font-size: .9rem;
      font-weight: 600;
      padding: 11px 24px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: all .2s;
    }

    .btn-ghost {
      background: transparent;
      color: var(--muted);
      border: 1.5px solid var(--border);
    }

    .btn-ghost:hover { background: var(--light); color: var(--navy); }

    .btn-primary {
      background: var(--navy);
      color: #fff;
    }

    .btn-primary:hover { background: var(--blue); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(15,30,60,.25); }

    /* ── SUCCESS MESSAGE ── */
    .success-msg {
      display: none;
      background: #eafaf1;
      border: 1.5px solid #a9dfbf;
      border-radius: 10px;
      padding: 16px 20px;
      margin: 20px 0 0;
      color: #1e8449;
      font-size: .9rem;
      font-weight: 500;
      align-items: center;
      gap: 10px;
    }

    @media (max-width: 640px) {
      header { padding: 0 20px; }
      .page { padding: 24px 20px 60px; }
      .form-row { grid-template-columns: 1fr; }
      .type-grid { grid-template-columns: repeat(2, 1fr); }
      .form-footer { flex-direction: column; gap: 16px; }
    }
  </style>
</head>
<body>

<header>
  <a class="logo" href="../index.php">
    <div class="logo-icon">🏢</div>
    <div class="logo-text">Intra<span>Net</span></div>
  </a>
  <nav>
    <a href="../index.php">Accueil</a>
    <a href="../rh/demande-conges.php" class="active">Ressources Humaines</a>
    <a href="../it/incident.php">Support IT</a>
  </nav>
</header>

<div class="breadcrumb">
  <a href="../index.php">Accueil</a> ›
  <a href="#">Ressources Humaines</a> ›
  <span>Demande de congés</span>
</div>

<div class="page">

  <div class="page-header">
    <div class="page-icon">🌴</div>
    <div>
      <h1>Demande de congés</h1>
      <p>Remplissez ce formulaire pour soumettre votre demande. Elle sera transmise à votre responsable pour validation sous 48h ouvrées.</p>
    </div>
  </div>

  <form class="form-card" action="./submit-conges.php" method="POST">

    <!-- Section 1 : Identité -->
    <div class="form-section">
      <div class="section-label">👤 Informations personnelles</div>
      <div class="form-row">
        <div class="form-group">
          <label for="nom">Nom <span class="required">*</span></label>
          <input type="text" id="nom" name="nom" placeholder="DUPONT" required />
        </div>
        <div class="form-group">
          <label for="prenom">Prénom <span class="required">*</span></label>
          <input type="text" id="prenom" name="prenom" placeholder="Marie" required />
        </div>
        <div class="form-group full">
          <label for="service">Service <span class="required">*</span></label>
          <select id="service" name="service" required>
            <option value="">— Sélectionnez votre service —</option>
            <option>Direction Générale</option>
            <option>Ressources Humaines</option>
            <option>Informatique / DSI</option>
            <option>Comptabilité / Finance</option>
            <option>Commercial / Ventes</option>
            <option>Marketing / Communication</option>
            <option>Production / Opérations</option>
            <option>Logistique</option>
            <option>Juridique / Conformité</option>
            <option>Autre</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Section 2 : Dates -->
    <div class="form-section">
      <div class="section-label">📅 Période de congé</div>
      <div class="form-row">
        <div class="form-group">
          <label for="date-debut">Date de début <span class="required">*</span></label>
          <input type="date" id="date-debut" name="date-debut" required />
          <span class="hint">Premier jour d'absence</span>
        </div>
        <div class="form-group">
          <label for="date-fin">Date de fin <span class="required">*</span></label>
          <input type="date" id="date-fin" name="date-fin" required />
          <span class="hint">Dernier jour d'absence</span>
        </div>
      </div>
      <div id="duree-info" style="margin-top:14px; font-size:.85rem; color:var(--rh); font-weight:600; display:none;">
        📊 Durée estimée : <span id="duree-val"></span> jour(s) ouvré(s)
      </div>
    </div>

    <!-- Section 3 : Type -->
    <div class="form-section">
      <div class="section-label">📂 Type de congé</div>
      <div class="type-grid">
        <div>
          <input type="radio" class="type-option" name="type-conge" id="tc-annuel" value="Congé annuel" required />
          <label class="type-label" for="tc-annuel">
            <span class="emoji">☀️</span>
            <span class="name">Congé annuel</span>
            <span class="desc">CP / vacances</span>
          </label>
        </div>
        <div>
          <input type="radio" class="type-option" name="type-conge" id="tc-rtt" value="RTT" />
          <label class="type-label" for="tc-rtt">
            <span class="emoji">⏱️</span>
            <span class="name">RTT</span>
            <span class="desc">Réduction du temps de travail</span>
          </label>
        </div>
        <div>
          <input type="radio" class="type-option" name="type-conge" id="tc-maladie" value="Congé maladie" />
          <label class="type-label" for="tc-maladie">
            <span class="emoji">🏥</span>
            <span class="name">Maladie</span>
            <span class="desc">Arrêt médical</span>
          </label>
        </div>
        <div>
          <input type="radio" class="type-option" name="type-conge" id="tc-parental" value="Congé parental" />
          <label class="type-label" for="tc-parental">
            <span class="emoji">👶</span>
            <span class="name">Parental</span>
            <span class="desc">Maternité / paternité</span>
          </label>
        </div>
        <div>
          <input type="radio" class="type-option" name="type-conge" id="tc-sans-solde" value="Sans solde" />
          <label class="type-label" for="tc-sans-solde">
            <span class="emoji">📋</span>
            <span class="name">Sans solde</span>
            <span class="desc">Non rémunéré</span>
          </label>
        </div>
        <div>
          <input type="radio" class="type-option" name="type-conge" id="tc-autre" value="Autre" />
          <label class="type-label" for="tc-autre">
            <span class="emoji">💼</span>
            <span class="name">Autre</span>
            <span class="desc">Événement familial…</span>
          </label>
        </div>
      </div>
    </div>

    <!-- Section 4 : Motif -->
    <div class="form-section">
      <div class="section-label">📝 Motif de la demande</div>
      <div class="form-group">
        <label for="motif">Motif / Précisions <span class="required">*</span></label>
        <textarea id="motif" name="motif" placeholder="Précisez le motif de votre demande (vacances en famille, raisons médicales, événement personnel…)" required></textarea>
        <span class="hint">Ces informations resteront confidentielles et ne seront consultées que par les RH.</span>
      </div>
    </div>

    <!-- Footer -->
    <div class="form-footer">
      <div class="info-note">ℹ️ Délai de validation : 48h ouvrées</div>
      <div class="btn-group">
        <button type="button" class="btn btn-ghost" onclick="resetForm()">Réinitialiser</button>
        <button type="submit" class="btn btn-primary">Soumettre la demande →</button>
      </div>
    </div>

</form>

  <?php if (isset($_GET['success'])): ?>
    <div class="success-msg" style="display:flex;">
      ✅ Demandé envoyée avec succès !  
    </div>
  <?php endif; ?>

  <div class="success-msg" id="success-msg">
    ✅ <strong>Demande envoyée avec succès !</strong> Votre responsable recevra une notification et vous répondra sous 48h ouvrées.
  </div>

</div>

<script>
  // Calculer la durée en jours ouvrés
  const debut = document.getElementById('date-debut');
  const fin   = document.getElementById('date-fin');

  function calcDuree() {
    if (!debut.value || !fin.value) return;
    const d1 = new Date(debut.value);
    const d2 = new Date(fin.value);
    if (d2 < d1) { fin.value = debut.value; return; }
    let count = 0;
    const cur = new Date(d1);
    while (cur <= d2) {
      const day = cur.getDay();
      if (day !== 0 && day !== 6) count++;
      cur.setDate(cur.getDate() + 1);
    }
    document.getElementById('duree-val').textContent = count;
    document.getElementById('duree-info').style.display = 'block';
  }

  debut.addEventListener('change', calcDuree);
  fin.addEventListener('change', calcDuree);

  // Soumission
  function submitForm() {
    const nom     = document.getElementById('nom').value.trim();
    const prenom  = document.getElementById('prenom').value.trim();
    const service = document.getElementById('service').value;
    const dDebut  = debut.value;
    const dFin    = fin.value;
    const type    = document.querySelector('input[name="type-conge"]:checked');
    const motif   = document.getElementById('motif').value.trim();

    if (!nom || !prenom || !service || !dDebut || !dFin || !type || !motif) {
      alert('⚠️ Veuillez remplir tous les champs obligatoires (*).');
      return;
    }

    const msg = document.getElementById('success-msg');
    msg.style.display = 'flex';
    msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function resetForm() {
    document.getElementById('nom').value = '';
    document.getElementById('prenom').value = '';
    document.getElementById('service').value = '';
    debut.value = '';
    fin.value = '';
    document.querySelectorAll('input[name="type-conge"]').forEach(r => r.checked = false);
    document.getElementById('motif').value = '';
    document.getElementById('duree-info').style.display = 'none';
    document.getElementById('success-msg').style.display = 'none';
  }
</script>

</body>
</html>