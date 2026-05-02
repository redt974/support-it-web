<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Incident IT — Intranet Support</title>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap"
    rel="stylesheet" />
  <style>
    :root {
      --navy: #0f1e3c;
      --blue: #1a3a6e;
      --accent: #e8a020;
      --it: #1558d6;
      --it-bg: #eef4ff;
      --light: #f4f6fb;
      --white: #ffffff;
      --text: #2c3e50;
      --muted: #6b7a95;
      --border: #dce3f0;
      --error: #c0392b;

      --u-low: #27ae60;
      --u-medium: #e67e22;
      --u-high: #e74c3c;
      --u-critic: #8e0000;
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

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
      box-shadow: 0 2px 16px rgba(0, 0, 0, .25);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      color: #fff;
    }

    .logo-icon {
      width: 38px;
      height: 38px;
      background: var(--accent);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .logo-text {
      font-family: 'DM Serif Display', serif;
      font-size: 1.35rem;
    }

    .logo-text span {
      color: var(--accent);
    }

    nav {
      display: flex;
      gap: 8px;
    }

    nav a {
      color: rgba(255, 255, 255, .75);
      text-decoration: none;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: .9rem;
      font-weight: 500;
      transition: background .2s, color .2s;
    }

    nav a:hover {
      background: rgba(255, 255, 255, .1);
      color: #fff;
    }

    nav a.active {
      background: rgba(255, 255, 255, .15);
      color: #fff;
    }

    /* ── BREADCRUMB ── */
    .breadcrumb {
      max-width: 820px;
      margin: 0 auto;
      padding: 22px 48px 0;
      font-size: .82rem;
      color: var(--muted);
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .breadcrumb a {
      color: var(--muted);
      text-decoration: none;
    }

    .breadcrumb a:hover {
      color: var(--navy);
    }

    .breadcrumb span {
      color: var(--navy);
      font-weight: 600;
    }

    /* ── PAGE WRAPPER ── */
    .page {
      max-width: 820px;
      margin: 0 auto;
      padding: 32px 48px 80px;
    }

    /* ── PAGE HEADER ── */
    .page-header {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      margin-bottom: 36px;
    }

    .page-icon {
      width: 60px;
      height: 60px;
      background: var(--it-bg);
      border: 2px solid #a8c4f8;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      flex-shrink: 0;
    }

    .page-header h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 1.8rem;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .page-header p {
      color: var(--muted);
      font-size: .92rem;
      line-height: 1.6;
    }

    /* ── ALERT INFO ── */
    .alert-info {
      background: var(--it-bg);
      border: 1.5px solid #a8c4f8;
      border-radius: 10px;
      padding: 14px 18px;
      margin-bottom: 28px;
      font-size: .86rem;
      color: var(--it);
      display: flex;
      align-items: flex-start;
      gap: 10px;
      line-height: 1.6;
    }

    /* ── FORM CARD ── */
    .form-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 24px rgba(15, 30, 60, .07);
    }

    .form-section {
      padding: 28px 36px;
      border-bottom: 1px solid var(--border);
    }

    .form-section:last-child {
      border-bottom: none;
    }

    .section-label {
      font-size: .72rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--it);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .section-label::after {
      content: '';
      flex: 1;
      height: 1px;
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

    .form-group.full {
      grid-column: 1 / -1;
    }

    label {
      font-size: .85rem;
      font-weight: 600;
      color: var(--navy);
    }

    label .required {
      color: var(--error);
      margin-left: 3px;
    }

    input,
    select,
    textarea {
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

    input:focus,
    select:focus,
    textarea:focus {
      outline: none;
      border-color: var(--it);
      box-shadow: 0 0 0 3px rgba(21, 88, 214, .12);
      background: var(--white);
    }

    select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236b7a95' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 36px;
    }

    textarea {
      resize: vertical;
      min-height: 130px;
      line-height: 1.6;
    }

    .hint {
      font-size: .78rem;
      color: var(--muted);
      margin-top: 2px;
    }

    /* ── URGENCY SELECTOR ── */
    .urgency-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
    }

    .urg-option {
      display: none;
    }

    .urg-label {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      padding: 16px 8px;
      border: 1.5px solid var(--border);
      border-radius: 10px;
      cursor: pointer;
      transition: all .2s;
      background: var(--light);
      text-align: center;
    }

    .urg-label .emoji {
      font-size: 22px;
    }

    .urg-label .name {
      font-size: .82rem;
      font-weight: 700;
    }

    .urg-label .sla {
      font-size: .72rem;
      color: var(--muted);
    }

    .urg-option[value="Faible"]:checked+.urg-label {
      border-color: var(--u-low);
      background: #eafaf1;
      color: var(--u-low);
      box-shadow: 0 0 0 3px rgba(39, 174, 96, .1);
    }

    .urg-option[value="Moyen"]:checked+.urg-label {
      border-color: var(--u-medium);
      background: #fef5ec;
      color: var(--u-medium);
      box-shadow: 0 0 0 3px rgba(230, 126, 34, .1);
    }

    .urg-option[value="Élevé"]:checked+.urg-label {
      border-color: var(--u-high);
      background: #fdedec;
      color: var(--u-high);
      box-shadow: 0 0 0 3px rgba(231, 76, 60, .1);
    }

    .urg-option[value="Critique"]:checked+.urg-label {
      border-color: var(--u-critic);
      background: #fde8e8;
      color: var(--u-critic);
      box-shadow: 0 0 0 3px rgba(142, 0, 0, .1);
    }

    /* ── TICKET ID ── */
    .ticket-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--it-bg);
      border: 1px solid #a8c4f8;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: .88rem;
      font-weight: 600;
      color: var(--it);
      margin-bottom: 20px;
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
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .btn-group {
      display: flex;
      gap: 12px;
    }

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

    .btn-ghost:hover {
      background: var(--light);
      color: var(--navy);
    }

    .btn-primary {
      background: var(--it);
      color: #fff;
    }

    .btn-primary:hover {
      background: #0e46b0;
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(21, 88, 214, .3);
    }

    /* ── SUCCESS ── */
    .success-msg {
      display: none;
      background: #eaf4ff;
      border: 1.5px solid #a8c4f8;
      border-radius: 10px;
      padding: 18px 22px;
      margin: 20px 0 0;
      color: var(--it);
      font-size: .92rem;
      flex-direction: column;
      gap: 8px;
    }

    .success-msg strong {
      font-size: 1rem;
    }

    .ticket-num {
      font-family: monospace;
      background: rgba(21, 88, 214, .1);
      padding: 3px 8px;
      border-radius: 4px;
    }

    @media (max-width: 640px) {
      header {
        padding: 0 20px;
      }

      .page {
        padding: 24px 20px 60px;
      }

      .form-row {
        grid-template-columns: 1fr;
      }

      .urgency-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .form-footer {
        flex-direction: column;
        gap: 16px;
      }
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
      <a href="../rh/demande-conges.php">Ressources Humaines</a>
      <a href="../it/incident.php" class="active">Support IT</a>
    </nav>
  </header>

  <div class="breadcrumb">
    <a href="../index.php">Accueil</a> ›
    <a href="#">Support IT</a> ›
    <span>Déclaration d'incident</span>
  </div>

  <div class="page">

    <div class="page-header">
      <div class="page-icon">🖥️</div>
      <div>
        <h1>Déclaration d'incident IT</h1>
        <p>Signalez un problème informatique. Notre équipe interviendra selon le niveau d'urgence défini. Pour les
          urgences critiques, appelez directement le poste interne <strong>4999</strong>.</p>
      </div>
    </div>

    <div class="alert-info">
      ℹ️ <span>En cas de suspicion de <strong>cyberattaque ou de ransomware</strong>, débranchez immédiatement votre
        ordinateur du réseau et appelez le <strong>poste 4999</strong> sans délai.</span>
    </div>

    <form class="form-card" action="submit-incident.php" method="POST">

      <!-- Section 1 : Identité -->
      <div class="form-section">
        <div class="section-label">👤 Informations du déclarant</div>
        <div class="ticket-badge">🎫 Référence ticket : <span id="ticket-id">—</span></div>
        <input type="hidden" name="ticket_id" id="ticket_id_input">
        <div class="form-row">
          <div class="form-group">
            <label for="nom">Nom <span class="required">*</span></label>
            <input type="text" id="nom" name="nom" placeholder="MARTIN" required />
          </div>
          <div class="form-group">
            <label for="service">Service <span class="required">*</span></label>
            <select id="service" name="service" required>
              <option value="">— Sélectionnez —</option>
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

      <!-- Section 2 : Type d'incident -->
      <div class="form-section">
        <div class="section-label">🔍 Type d'incident</div>
        <div class="form-group">
          <label for="type-incident">Catégorie d'incident <span class="required">*</span></label>
          <select id="type-incident" name="type-incident" required>
            <option value="">— Sélectionnez le type d'incident —</option>
            <optgroup label="🖥️ Matériel">
              <option>Panne d'ordinateur / poste de travail</option>
              <option>Problème d'imprimante / scanner</option>
              <option>Écran défectueux</option>
              <option>Clavier / souris défaillant(e)</option>
              <option>Autre matériel</option>
            </optgroup>
            <optgroup label="🌐 Réseau & Connectivité">
              <option>Pas d'accès Internet</option>
              <option>Connexion Wi-Fi instable</option>
              <option>VPN inaccessible</option>
              <option>Lenteur réseau</option>
            </optgroup>
            <optgroup label="💻 Logiciels & Applications">
              <option>Application métier bloquée</option>
              <option>Erreur logicielle / crash</option>
              <option>Mise à jour défaillante</option>
              <option>Accès refusé / droits manquants</option>
            </optgroup>
            <optgroup label="📧 Messagerie & Collaboration">
              <option>Messagerie inaccessible</option>
              <option>Problème de visioconférence</option>
              <option>Partage de fichiers impossible</option>
            </optgroup>
            <optgroup label="🔒 Sécurité">
              <option>Suspicion de virus / malware</option>
              <option>Suspicion de phishing / hameçonnage</option>
              <option>Perte ou vol de matériel</option>
              <option>Accès non autorisé détecté</option>
            </optgroup>
            <optgroup label="🔑 Accès & Comptes">
              <option>Mot de passe oublié / bloqué</option>
              <option>Compte verrouillé</option>
              <option>Accès à une ressource refusé</option>
            </optgroup>
            <option value="Autre">Autre (préciser dans la description)</option>
          </select>
        </div>
      </div>

      <!-- Section 3 : Urgence -->
      <div class="form-section">
        <div class="section-label">⚡ Niveau d'urgence</div>
        <div class="urgency-grid">
          <div>
            <input type="radio" class="urg-option" name="urgence" id="u-faible" value="Faible" required />
            <label class="urg-label" for="u-faible">
              <span class="emoji">🟢</span>
              <span class="name">Faible</span>
              <span class="sla">Réponse : 5 j</span>
            </label>
          </div>
          <div>
            <input type="radio" class="urg-option" name="urgence" id="u-moyen" value="Moyen" />
            <label class="urg-label" for="u-moyen">
              <span class="emoji">🟡</span>
              <span class="name">Moyen</span>
              <span class="sla">Réponse : 48h</span>
            </label>
          </div>
          <div>
            <input type="radio" class="urg-option" name="urgence" id="u-eleve" value="Élevé" />
            <label class="urg-label" for="u-eleve">
              <span class="emoji">🟠</span>
              <span class="name">Élevé</span>
              <span class="sla">Réponse : 4h</span>
            </label>
          </div>
          <div>
            <input type="radio" class="urg-option" name="urgence" id="u-critique" value="Critique" />
            <label class="urg-label" for="u-critique">
              <span class="emoji">🔴</span>
              <span class="name">Critique</span>
              <span class="sla">Réponse : immédiate</span>
            </label>
          </div>
        </div>
        <div id="urgence-hint"
          style="margin-top:14px; font-size:.83rem; color:var(--muted); display:none; padding:10px 14px; border-radius:8px;">
        </div>
      </div>

      <!-- Section 4 : Description -->
      <div class="form-section">
        <div class="section-label">📝 Description de l'incident</div>
        <div class="form-group">
          <label for="description">Description détaillée <span class="required">*</span></label>
          <textarea id="description" name="description" placeholder="Décrivez le problème rencontré avec le maximum de détails :
• Quand le problème a-t-il commencé ?
• Quelles actions effectuiez-vous au moment de l'incident ?
• Messages d'erreur éventuels (copiez le texte exact si possible)
• Avez-vous déjà tenté de résoudre le problème ? Comment ?"></textarea>
          <span class="hint">Plus votre description est précise, plus la résolution sera rapide.</span>
        </div>
      </div>

      <!-- Footer -->
      <div class="form-footer">
        <div class="info-note">📞 Urgence critique ? Poste <strong>4999</strong></div>
        <div class="btn-group">
          <button type="button" class="btn btn-ghost" onclick="resetForm()">Réinitialiser</button>
          <button type="submit" class="btn btn-primary">Déclarer l'incident →</button>
        </div>
      </div>

    </form>

  <?php if (isset($_GET['success'])): ?>
    <div class="success-msg" style="display:flex;">
      ✅ Incident créé avec succès !  
      Ticket : <strong><?= htmlspecialchars($_GET['id']) ?></strong>
    </div>
  <?php endif; ?>

    <div class="success-msg" id="success-msg">
      <strong>✅ Incident déclaré avec succès !</strong>
      <span>Votre ticket a été ouvert sous la référence <span class="ticket-num" id="success-ticket"></span>. L'équipe
        IT vous contactera selon le délai SLA correspondant à votre niveau d'urgence.</span>
    </div>

  </div>

  <script>
    // Générer un numéro de ticket dès le chargement
    function genTicket() {
      const d = new Date();
      const pad = n => String(n).padStart(2, '0');
      return `IT-${d.getFullYear()}${pad(d.getMonth() + 1)}${pad(d.getDate())}-${Math.floor(Math.random() * 9000 + 1000)}`;
    }

    const ticketId = genTicket();
    document.getElementById('ticket-id').textContent = ticketId;

    document.getElementById('ticket_id_input').value = ticketId;

    // Hints urgence
    const hints = {
      Faible: { bg: '#eafaf1', color: '#1e8449', text: 'ℹ️ Gêne mineure sans impact sur la productivité. Réponse sous 5 jours ouvrés.' },
      Moyen: { bg: '#fef5ec', color: '#c0570d', text: '⚠️ Impact limité sur votre travail. Un technicien vous contactera sous 48h ouvrées.' },
      'Élevé': { bg: '#fdedec', color: '#c0392b', text: '🚨 Impact fort sur votre activité. Intervention prévue sous 4 heures en heures ouvrées.' },
      Critique: { bg: '#fde8e8', color: '#8e0000', text: '🔴 Incident majeur (système hors service, cyberattaque…). Appelez aussi le poste 4999 immédiatement.' },
    };

    document.querySelectorAll('input[name="urgence"]').forEach(r => {
      r.addEventListener('change', () => {
        const h = hints[r.value];
        const el = document.getElementById('urgence-hint');
        el.style.display = 'block';
        el.style.background = h.bg;
        el.style.color = h.color;
        el.textContent = h.text;
      });
    });

    // Soumission
    function submitForm() {
      const id = ticketId;
      const nom = document.getElementById('nom').value.trim();
      const service = document.getElementById('service').value;
      const type = document.getElementById('type-incident').value;
      const urgence = document.querySelector('input[name="urgence"]:checked');
      const desc = document.getElementById('description').value.trim();

      if (!nom || !service || !type || !urgence || !desc) {
        alert('⚠️ Veuillez remplir tous les champs obligatoires (*).');
        return;
      }

      const msg = document.getElementById('success-msg');
      document.getElementById('success-ticket').textContent = ticketId;
      msg.style.display = 'flex';
      msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetForm() {
      document.getElementById('nom').value = '';
      document.getElementById('service').value = '';
      document.getElementById('type-incident').value = '';
      document.querySelectorAll('input[name="urgence"]').forEach(r => r.checked = false);
      document.getElementById('description').value = '';
      document.getElementById('urgence-hint').style.display = 'none';
      document.getElementById('success-msg').style.display = 'none';
    }
  </script>

</body>

</html>