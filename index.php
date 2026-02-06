<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>ShiftGama - Petites Annonces Algérie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="lsg.png" type="image/png">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { margin: 0; padding: 0; background: linear-gradient(135deg, #eef2ff 0%, #f7f8ff 100%); font-family: 'Inter', sans-serif; min-height: 100vh; padding-top: 90px; }
        
        /* HEADER */
        .header { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(108,124,255,0.1); box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 70px; }
        .header-logo { display: flex; align-items: center; gap: 12px; }
        .header-logo h1 { font-size: 24px; font-weight: 800; background: linear-gradient(135deg, #6c7cff, #9c8dff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin: 0; }
        .header-right { display: flex; align-items: center; gap: 12px; flex-wrap: nowrap; overflow-x: auto; }
        .search-box { position: relative; display: flex; align-items: center; }
        .search-box input { padding: 10px 14px 10px 40px; border: 2px solid #e2e8f0; border-radius: 12px; width: 180px; font-size: 14px; background: #f8fafc; transition: all 0.3s; }
        .search-box input:focus { outline: none; border-color: #6c7cff; width: 220px; background: white; }
        .search-box i { position: absolute; left: 14px; color: #a0aec0; }
        .filter-btn, .create-btn { padding: 10px 18px; border: none; border-radius: 12px; font-weight: 600; font-size: 14px; cursor: pointer; display: flex; align-items: center; gap: 8px; white-space: nowrap; transition: transform 0.2s; }
        .filter-btn:active, .create-btn:active { transform: scale(0.95); }
        .filter-btn { background: #edf2f7; color: #4a5568; }
        .filter-btn:hover { background: #e2e8f0; }
        .create-btn { background: linear-gradient(135deg, #48bb78, #38a169); color: white; box-shadow: 0 4px 12px rgba(72,187,120,0.3); }
        .create-btn:hover { box-shadow: 0 6px 16px rgba(72,187,120,0.4); }
        .gama-points { padding: 10px 16px; background: linear-gradient(135deg, #717eff, #998cff); border-radius: 12px; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; color: white; box-shadow: 0 4px 12px rgba(113,126,255,0.3); }
        
        /* GRILLE */
        .annonces { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 40px 24px; padding: 24px; max-width: 1600px; margin: 0 auto; }
        
        /* ANNONCE */
        .annonce { background: linear-gradient(180deg, #fff 0%, #f8faff 100%); border-radius: 20px 20px 0 0; box-shadow: 0 20px 40px rgba(90,100,220,0.15); position: relative; overflow: visible; display: flex; flex-direction: column; margin-bottom: 60px; transition: transform 0.3s; }
        .annonce:hover { transform: translateY(-5px); box-shadow: 0 25px 50px rgba(90,100,220,0.2); }
        .annonce-header { padding: 16px 16px 8px; display: flex; justify-content: flex-end; position: relative; z-index: 2; }
        .badge { background: linear-gradient(135deg, #6c7cff, #9c8dff); color: white; font-weight: 700; font-size: 12px; padding: 6px 12px; border-radius: 20px; box-shadow: 0 4px 12px rgba(108,124,255,0.3); }
        .annonce-timer { position: absolute; top: 16px; left: 16px; background: rgba(255,255,255,0.95); padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #6c7cff; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 6px; z-index: 3; }
        .annonce-image-container { width: calc(100% - 32px); height: 200px; overflow: hidden; border-radius: 16px; margin: 0 16px 12px; position: relative; background: linear-gradient(135deg, #e2e8f0, #f1f5f9); cursor: pointer; }
        .annonce-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .annonce-image:hover { transform: scale(1.05); }
        .annonce-content { padding: 0 16px 16px; flex: 1; display: flex; flex-direction: column; }
        .annonce-title { font-size: 17px; font-weight: 700; color: #1a202c; margin: 0 0 8px 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .annonce-price { font-size: 22px; font-weight: 800; color: #6c7cff; margin-bottom: 6px; display: flex; align-items: baseline; gap: 4px; }
        .annonce-price span { font-size: 14px; font-weight: 600; color: #718096; }
        .annonce-location { font-size: 13px; color: #64748b; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
        .annonce-description { font-size: 13px; color: #475569; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 12px; flex: 1; }
        .annonce-actions { display: flex; gap: 8px; margin-top: 8px; }
        .btn-details, .btn-contact { flex: 1; padding: 10px; border: none; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s; }
        .btn-details { background: linear-gradient(135deg, #6c7cff, #9c8dff); color: white; }
        .btn-details:hover { box-shadow: 0 4px 12px rgba(108,124,255,0.3); }
        .btn-contact { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        .btn-contact:hover { box-shadow: 0 4px 12px rgba(72,187,120,0.3); }
        .btn-contact.hidden-contact { background: linear-gradient(135deg, #6c7cff, #9c8dff); }
        
        /* TICKETS - CORRECTION BUG */
        .languettes { display: flex; position: absolute; top: 100%; left: 0; width: 100%; gap: 3px; z-index: 10; padding: 0 4px; transform: translateY(-2px); }
        .languette { flex: 1; height: 56px; background: linear-gradient(180deg, #fff 0%, #f1f5f9 100%); border-radius: 0 0 16px 16px; border-top: 2px dashed #cbd5e1; box-shadow: inset 0 -2px 4px rgba(0,0,0,0.04), 0 4px 6px rgba(0,0,0,0.05); cursor: pointer; position: relative; overflow: hidden; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding-top: 8px; transition: all 0.3s; }
        .languette::before { content: '\f3ff'; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 16px; color: #6c7cff; opacity: 0.6; transition: all 0.3s; }
        .languette::after { content: 'Déchirer'; font-size: 9px; color: #94a3b8; margin-top: 4px; font-weight: 600; opacity: 0; transition: all 0.3s; }
        .languette:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        .languette:hover::before { opacity: 1; transform: scale(1.1); }
        .languette:hover::after { opacity: 1; }
        .languette.consumed { background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%); opacity: 0.4; cursor: not-allowed; transform: none; }
        .languette.consumed::before { content: '\f00c'; color: #64748b; opacity: 0.5; }
        .languette.consumed::after { content: ''; }
        .languette.consumed:hover { transform: none; box-shadow: inset 0 -2px 4px rgba(0,0,0,0.04), 0 4px 6px rgba(0,0,0,0.05); }
        .languette.tearing { animation: tear 0.5s ease forwards; }
        @keyframes tear {
            0% { transform: translateY(0) rotate(0); opacity: 1; }
            50% { transform: translateY(10px) rotate(5deg); opacity: 0.5; }
            100% { transform: translateY(20px) rotate(10deg); opacity: 0; }
        }
        
        /* MODALS */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); align-items: center; justify-content: center; z-index: 2000; padding: 20px; backdrop-filter: blur(4px); }
        .modal.active { display: flex; }
        .modal-content { background: white; border-radius: 24px; padding: 28px; max-width: 90%; max-height: 90vh; overflow: auto; width: 100%; max-width: 500px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .modal-header h2 { font-size: 22px; color: #1a202c; margin: 0; }
        .close-modal { background: #f1f5f9; border: none; width: 36px; height: 36px; border-radius: 10px; font-size: 20px; cursor: pointer; color: #64748b; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
        .close-modal:hover { background: #e2e8f0; }
        
        /* FORMULAIRES */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 15px; background: #f8fafc; transition: all 0.3s; font-family: inherit; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #6c7cff; background: white; box-shadow: 0 0 0 3px rgba(108,124,255,0.1); }
        .btn-submit { width: 100%; padding: 16px; background: linear-gradient(135deg, #6c7cff, #9c8dff); color: white; border: none; border-radius: 14px; font-weight: 700; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 8px; transition: all 0.2s; }
        .btn-submit:hover { box-shadow: 0 6px 20px rgba(108,124,255,0.4); transform: translateY(-2px); }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
        
        /* LIGHTBOX */
        .lightbox-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); align-items: center; justify-content: center; z-index: 3000; }
        .lightbox-modal.active { display: flex; }
        .lightbox-img { max-width: 90%; max-height: 85vh; object-fit: contain; border-radius: 8px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .close-lightbox, .carousel-nav { position: absolute; background: rgba(255,255,255,0.1); border: none; color: white; font-size: 20px; cursor: pointer; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
        .close-lightbox { top: 20px; right: 30px; width: 50px; height: 50px; font-size: 32px; }
        .close-lightbox:hover { background: rgba(255,255,255,0.2); }
        .carousel-nav { top: 50%; transform: translateY(-50%); width: 50px; height: 50px; }
        .carousel-nav:hover { background: rgba(255,255,255,0.2); }
        .carousel-nav.prev { left: 30px; }
        .carousel-nav.next { right: 30px; }
        
        /* TOAST */
        .toast-container { position: fixed; bottom: 24px; right: 24px; z-index: 4000; display: flex; flex-direction: column; gap: 12px; }
        .toast { padding: 16px 24px; border-radius: 14px; color: white; font-weight: 600; font-size: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: flex; align-items: center; gap: 12px; max-width: 350px; animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { transform: translateX(400px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .toast.success { background: linear-gradient(135deg, #48bb78, #38a169); }
        .toast.error { background: linear-gradient(135deg, #f56565, #e53e3e); }
        .toast.warning { background: linear-gradient(135deg, #ed8936, #dd6b20); }
        
        /* LOADER */
        .loader-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.9); align-items: center; justify-content: center; z-index: 5000; flex-direction: column; gap: 16px; }
        .loader-overlay.active { display: flex; }
        .loader { width: 50px; height: 50px; border: 4px solid #e2e8f0; border-top-color: #6c7cff; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loader-text { color: #64748b; font-weight: 600; font-size: 14px; }
        .hidden { display: none !important; }
        
        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .annonces { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 32px 20px; padding: 20px; }
        }
        @media (max-width: 768px) {
            body { padding-top: 130px; }
            .header { flex-direction: column; height: auto; padding: 12px 16px; gap: 12px; }
            .header-logo h1 { font-size: 20px; }
            .header-right { width: 100%; justify-content: center; flex-wrap: wrap; gap: 8px; }
            .search-box input { width: 140px; }
            .search-box input:focus { width: 160px; }
            .annonces { grid-template-columns: 1fr; gap: 48px 16px; padding: 16px; }
            .annonce { max-width: 400px; margin: 0 auto 60px; }
        }
        @media (max-width: 480px) {
            .languette { height: 48px; }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="header-logo">
            <h1>🎫 ShiftGama</h1>
        </div>
        <div class="header-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="search-input" placeholder="Rechercher...">
            </div>
            <button class="filter-btn" id="filter-btn">
                <i class="fas fa-filter"></i>
                <span>Filtrer</span>
            </button>
            <div class="gama-points">
                <i class="fas fa-coins"></i>
                <span id="gama-display">0</span>
            </div>
            <button class="create-btn" id="create-btn">
                <i class="fas fa-plus"></i>
                <span>Publier</span>
            </button>
        </div>
    </div>
    
    <!-- GRILLE -->
    <div class="annonces" id="annonces"></div>
    
    <!-- MODAL CRÉATION -->
    <div id="modal-create" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle" style="margin-right: 8px; color: #6c7cff;"></i>Nouvelle Annonce</h2>
                <button class="close-modal" onclick="closeModal('modal-create')">&times;</button>
            </div>
            <form id="create-form">
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Titre</label>
                    <input type="text" name="titre" required maxlength="100">
                </div>
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Prix (DA)</label>
                        <input type="number" name="prix" min="0" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-ticket-alt"></i> Tickets</label>
                        <input type="number" name="lifePoint" min="1" max="5" value="1" required id="ticket-input">
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Wilaya</label>
                    <select name="localisation" required id="wilaya-select"></select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Téléphone</label>
                    <input type="tel" name="numeroTel" required pattern="[0-9]{9,10}">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-folder"></i> Catégorie</label>
                    <select name="categorie" required id="cat-select"></select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Description</label>
                    <textarea name="text" rows="4" required maxlength="500"></textarea>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-images"></i> Photos (Max 5)</label>
                    <input type="file" name="images[]" multiple accept="image/*">
                </div>
                <div style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe); padding: 16px; border-radius: 12px; margin-bottom: 20px; text-align: center;">
                    <div style="font-size: 14px; color: #4c51bf; font-weight: 600;">
                        Coût: <strong>5</strong> + <strong id="ticket-cost">1</strong> = <strong id="total-cost" style="font-size: 18px;">6</strong> points
                    </div>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Publier
                </button>
            </form>
        </div>
    </div>
    
    <!-- MODAL DÉTAILS -->
    <div id="modal-details" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h2 id="details-title">Détails</h2>
                <button class="close-modal" onclick="closeModal('modal-details')">&times;</button>
            </div>
            <div id="details-body"></div>
        </div>
    </div>
    
    <!-- MODAL FILTRE -->
    <div id="modal-filter" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-filter" style="margin-right: 8px;"></i>Filtres</h2>
                <button class="close-modal" onclick="closeModal('modal-filter')">&times;</button>
            </div>
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Catégorie</label>
                <select id="filter-category"></select>
            </div>
            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Wilaya</label>
                <select id="filter-wilaya"></select>
            </div>
            <div class="form-group">
                <label><i class="fas fa-money-bill-wave"></i> Prix max (DA)</label>
                <input type="number" id="filter-price" min="0">
            </div>
            <button class="btn-submit" onclick="applyFilters()">
                <i class="fas fa-check"></i> Appliquer
            </button>
        </div>
    </div>
    
    <!-- LIGHTBOX -->
    <div id="lightbox" class="lightbox-modal">
        <button class="close-lightbox" onclick="closeLightbox()">&times;</button>
        <button class="carousel-nav prev" onclick="prevImage()"><i class="fas fa-chevron-left"></i></button>
        <button class="carousel-nav next" onclick="nextImage()"><i class="fas fa-chevron-right"></i></button>
        <img id="lightbox-img" class="lightbox-img" src="" alt="">
    </div>
    
    <!-- TOAST -->
    <div class="toast-container" id="toast-container"></div>
    
    <!-- LOADER -->
    <div class="loader-overlay" id="loader">
        <div class="loader"></div>
        <div class="loader-text">Chargement...</div>
    </div>
    
    <script>
        const API = 'api.php';
        let appData = { user: null, annonces: [], categories: [], trafficLogId: 0 };
        let currentImages = [];
        let currentImageIndex = 0;
        let processingTickets = new Set();
        const wilayas = ["Adrar","Chlef","Laghouat","Oum El Bouaghi","Batna","Béjaïa","Biskra","Béchar","Blida","Bouira","Tamanrasset","Tébessa","Tlemcen","Tiaret","Tizi Ouzou","Alger","Djelfa","Jijel","Sétif","Saïda","Skikda","Sidi Bel Abbès","Annaba","Guelma","Constantine","Médéa","Mostaganem","M'Sila","Mascara","Ouargla","Oran","El Bayadh","Illizi","Bordj Bou Arréridj","Boumerdès","El Tarf","Tindouf","Tissemsilt","El Oued","Khenchela","Souk Ahras","Tipaza","Mila","Aïn Defla","Naâma","Aïn Témouchent","Ghardaïa","Relizane"];
        
        // UTILS
        function showLoader(text = 'Chargement...') {
            document.querySelector('.loader-text').textContent = text;
            document.getElementById('loader').classList.add('active');
        }
        function hideLoader() { document.getElementById('loader').classList.remove('active'); }
        function showToast(msg, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle' };
            toast.innerHTML = `<i class="fas ${icons[type]}"></i> ${msg}`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        function openModal(id) {
            document.getElementById(id).classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // INIT
        async function init() {
            showLoader();
            try {
                const res = await fetch(API + '?action=init');
                const data = await res.json();
                if (data.success) {
                    appData = data;
                    document.getElementById('gama-display').textContent = data.user.gamaPoint;
                    renderAnnonces();
                    populateSelects();
                    setTimeout(() => fetch(API + `?human_ping=1&log_id=${data.trafficLogId}`).catch(() => {}), 1000);
                } else {
                    showToast(data.error, 'error');
                }
            } catch (e) {
                showToast('Erreur de connexion', 'error');
            } finally {
                hideLoader();
            }
        }
        
        // RENDER
        function renderAnnonces() {
            const container = document.getElementById('annonces');
            container.innerHTML = '';
            appData.annonces.forEach(a => {
                const expire = new Date(a.dateCreation).getTime() + 24 * 3600 * 1000;
                const initialLife = a.lifePointInitial || a.lifePointLeft;
                const consumed = initialLife - a.lifePointLeft;
                const viewed = a.alreadyViewed > 0;
                const isOwner = a.isOwner;
                
                const card = document.createElement('article');
                card.className = 'annonce';
                card.dataset.id = a.id;
                card.dataset.slug = a.slug || '';
                card.dataset.category = a.categorie;
                card.dataset.location = a.localisation || '';
                card.dataset.price = a.prix;
                card.dataset.title = a.titre;
                card.dataset.expire = Math.floor(expire / 1000);
                
                let contactBtn = '';
                if (isOwner || viewed) {
                    contactBtn = `<div class="btn-contact"><i class="fas fa-phone"></i> 0${a.numeroTel}</div>`;
                } else {
                    contactBtn = `<button class="btn-contact hidden-contact" onclick="tearTicket(${a.id})"><i class="fas fa-ticket-alt"></i> Déchirer</button>`;
                }
                
                let tickets = '';
                if (!isOwner && !viewed && a.lifePointLeft > 0) {
                    tickets = '<div class="languettes">';
                    for (let i = 0; i < initialLife; i++) {
                        const cls = i < consumed ? 'languette consumed' : 'languette';
                        const click = i >= consumed ? `onclick="event.stopPropagation(); handleTicketClick(this, ${a.id}, ${i})"` : '';
                        tickets += `<div class="${cls}" data-index="${i}" ${click}></div>`;
                    }
                    tickets += '</div>';
                } else {
                    tickets = '<div class="languettes">';
                    for (let i = 0; i < initialLife; i++) {
                        tickets += '<div class="languette consumed"></div>';
                    }
                    tickets += '</div>';
                }
                
                const imgHtml = a.images && a.images.length > 0
                    ? `<div class="annonce-image-container" onclick="openLightbox('${a.images[0]}', ${a.id})"><img src="${a.images[0]}" class="annonce-image" alt="${a.titre}" loading="lazy"></div>`
                    : '<div class="annonce-image-container" style="display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e0e7ff,#c7d2fe)"><i class="fas fa-image" style="font-size:48px;color:#6c7cff;opacity:0.5"></i></div>';
                
                card.innerHTML = `
                    <div class="annonce-timer"><i class="far fa-clock"></i> <span data-timer="${a.id}">24h</span></div>
                    <div class="annonce-header"><span class="badge">${a.categorie}</span></div>
                    ${imgHtml}
                    <div class="annonce-content">
                        <h2 class="annonce-title">${a.titre}</h2>
                        <div class="annonce-price">${parseInt(a.prix).toLocaleString()} <span>DA</span></div>
                        ${a.localisation ? `<div class="annonce-location"><i class="fas fa-map-marker-alt"></i> ${a.localisation}</div>` : ''}
                        <div class="annonce-description">${a.text}</div>
                        <div class="annonce-actions">
                            <button class="btn-details" onclick="openDetails(${a.id})"><i class="fas fa-eye"></i> Détails</button>
                            ${contactBtn}
                        </div>
                    </div>
                    ${tickets}
                `;
                container.appendChild(card);
            });
            updateTimers();
        }
        
        // TIMERS
        function updateTimers() {
            const now = Math.floor(Date.now() / 1000);
            document.querySelectorAll('[data-timer]').forEach(el => {
                const card = el.closest('.annonce');
                const expire = parseInt(card.dataset.expire);
                const diff = expire - now;
                if (diff <= 0) {
                    el.textContent = 'Expirée';
                    card.style.opacity = '0.6';
                } else {
                    const h = Math.floor(diff / 3600);
                    const m = Math.floor((diff % 3600) / 60);
                    el.textContent = `${h}h ${m}m`;
                }
            });
        }
        setInterval(updateTimers, 60000);
        
        // CORRECTION BUG TICKETS - Animation sur le ticket exact cliqué
        async function handleTicketClick(ticketElement, cardId, ticketIndex) {
            if (ticketElement.classList.contains('consumed') || ticketElement.classList.contains('tearing')) return;
            if (processingTickets.has(cardId)) {
                showToast('Action en cours...', 'warning');
                return;
            }
            
            processingTickets.add(cardId);
            ticketElement.classList.add('tearing');
            showLoader('Déchirement du ticket...');
            
            try {
                const fd = new FormData();
                fd.append('action', 'view');
                fd.append('id', cardId);
                
                const res = await fetch(API, { method: 'POST', body: fd });
                const json = await res.json();
                
                if (json.success) {
                    // Animation réussie - finaliser sur CE ticket
                    setTimeout(() => {
                        ticketElement.classList.remove('tearing');
                        ticketElement.classList.add('consumed');
                        ticketElement.removeAttribute('onclick');
                    }, 500);
                    
                    document.getElementById('gama-display').textContent = json.gama;
                    const card = document.querySelector(`[data-id="${cardId}"]`);
                    
                    // Mettre à jour le bouton contact
                    const btn = card.querySelector('.btn-contact');
                    btn.outerHTML = `<div class="btn-contact"><i class="fas fa-phone"></i> 0${json.numeroTel}</div>`;
                    
                    hideLoader();
                    showToast('Contact débloqué!', 'success');
                    setTimeout(() => {
                        processingTickets.delete(cardId);
                        openDetails(cardId);
                    }, 600);
                } else {
                    // Erreur - annuler l'animation
                    setTimeout(() => {
                        ticketElement.classList.remove('tearing');
                    }, 500);
                    hideLoader();
                    showToast(json.error, 'error');
                    processingTickets.delete(cardId);
                }
            } catch (e) {
                setTimeout(() => {
                    ticketElement.classList.remove('tearing');
                }, 500);
                hideLoader();
                showToast('Erreur de connexion', 'error');
                processingTickets.delete(cardId);
            }
        }
        
        // Fonction simplifiée pour bouton "Déchirer"
        async function tearTicket(cardId) {
            const card = document.querySelector(`[data-id="${cardId}"]`);
            const firstAvailable = card.querySelector('.languette:not(.consumed)');
            if (firstAvailable) {
                const index = parseInt(firstAvailable.dataset.index);
                handleTicketClick(firstAvailable, cardId, index);
            }
        }
        
        // DÉTAILS
        function openDetails(id) {
            const annonce = appData.annonces.find(a => a.id == id);
            if (!annonce) return;
            
            document.getElementById('details-title').textContent = annonce.titre;
            const imgs = annonce.images || [];
            
            document.getElementById('details-body').innerHTML = `
                ${imgs.length > 0 ? `<div style="margin-bottom:20px;border-radius:16px;overflow:hidden"><img src="${imgs[0]}" style="width:100%;height:300px;object-fit:cover;cursor:pointer" onclick="openLightbox('${imgs[0]}', ${id})"></div>` : ''}
                <div style="font-size:32px;font-weight:800;color:#6c7cff;margin-bottom:12px">${parseInt(annonce.prix).toLocaleString()} DA</div>
                ${annonce.localisation ? `<div style="color:#64748b;margin-bottom:16px;font-size:15px"><i class="fas fa-map-marker-alt" style="color:#6c7cff"></i> ${annonce.localisation}</div>` : ''}
                <div style="background:#f8fafc;padding:20px;border-radius:12px;margin-bottom:20px;line-height:1.7;color:#475569">${annonce.text.replace(/\n/g, '<br>')}</div>
                ${imgs.length > 1 ? `<div style="margin-top:24px"><div style="font-weight:700;margin-bottom:12px"><i class="fas fa-images" style="color:#6c7cff"></i> Galerie</div><div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(80px,1fr));gap:10px">${imgs.map(i => `<div style="aspect-ratio:1;border-radius:10px;overflow:hidden;cursor:pointer;border:2px solid #e2e8f0" onclick="openLightbox('${i}', ${id})"><img src="${i}" style="width:100%;height:100%;object-fit:cover"></div>`).join('')}</div></div>` : ''}
            `;
            openModal('modal-details');
        }
        
        // LIGHTBOX
        function openLightbox(src, id) {
            const annonce = appData.annonces.find(a => a.id == id);
            currentImages = annonce ? (annonce.images || []) : [src];
            currentImageIndex = currentImages.indexOf(src);
            if (currentImageIndex === -1) currentImageIndex = 0;
            document.getElementById('lightbox-img').src = currentImages[currentImageIndex];
            document.getElementById('lightbox').classList.add('active');
        }
        function closeLightbox() { document.getElementById('lightbox').classList.remove('active'); }
        function nextImage() {
            currentImageIndex = (currentImageIndex + 1) % currentImages.length;
            document.getElementById('lightbox-img').src = currentImages[currentImageIndex];
        }
        function prevImage() {
            currentImageIndex = (currentImageIndex - 1 + currentImages.length) % currentImages.length;
            document.getElementById('lightbox-img').src = currentImages[currentImageIndex];
        }
        
        // CRÉATION
        document.getElementById('create-btn').onclick = () => openModal('modal-create');
        document.getElementById('ticket-input').oninput = (e) => {
            const val = parseInt(e.target.value) || 1;
            document.getElementById('ticket-cost').textContent = val;
            document.getElementById('total-cost').textContent = 5 + val;
        };
        document.getElementById('create-form').onsubmit = async (e) => {
            e.preventDefault();
            showLoader('Publication...');
            const btn = e.target.querySelector('.btn-submit');
            btn.disabled = true;
            const fd = new FormData(e.target);
            fd.append('action', 'create');
            try {
                const res = await fetch(API, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.success) {
                    document.getElementById('gama-display').textContent = json.gama;
                    closeModal('modal-create');
                    e.target.reset();
                    showToast('Annonce publiée!', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(json.error, 'error');
                }
            } catch (err) {
                showToast('Erreur', 'error');
            } finally {
                hideLoader();
                btn.disabled = false;
            }
        };
        
        // FILTRES
        document.getElementById('filter-btn').onclick = () => openModal('modal-filter');
        document.getElementById('search-input').oninput = applyFilters;
        function applyFilters() {
            const search = document.getElementById('search-input').value.toLowerCase();
            const cat = document.getElementById('filter-category').value.toLowerCase();
            const wilaya = document.getElementById('filter-wilaya').value.toLowerCase();
            const price = document.getElementById('filter-price').value;
            
            document.querySelectorAll('.annonce').forEach(card => {
                const title = card.dataset.title.toLowerCase();
                const cardCat = card.dataset.category.toLowerCase();
                const loc = card.dataset.location.toLowerCase();
                const p = parseFloat(card.dataset.price) || 0;
                
                const match = (!search || title.includes(search)) &&
                              (!cat || cardCat === cat) &&
                              (!wilaya || loc === wilaya) &&
                              (!price || p <= parseFloat(price));
                              
                card.style.display = match ? '' : 'none';
            });
            closeModal('modal-filter');
        }
        
        // POPULATE SELECTS
        function populateSelects() {
            const cats = ['Général', 'Immobilier', 'Automobiles', 'Téléphones', 'Informatique', 'Électroménager', 'Mode', 'Emploi', 'Services'];
            
            document.getElementById('cat-select').innerHTML = cats.map(c => `<option value="${c}">${c}</option>`).join('');
            document.getElementById('filter-category').innerHTML = '<option value="">Toutes</option>' + cats.map(c => `<option value="${c}">${c}</option>`).join('');
            
            document.getElementById('wilaya-select').innerHTML = '<option value="">Choisir...</option>' + wilayas.map(w => `<option value="${w}">${w}</option>`).join('');
            document.getElementById('filter-wilaya').innerHTML = '<option value="">Toutes</option>' + wilayas.map(w => `<option value="${w}">${w}</option>`).join('');
        }
        
        // ESCAPE
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeModal('modal-create');
                closeModal('modal-details');
                closeModal('modal-filter');
                closeLightbox();
            }
            if (document.getElementById('lightbox').classList.contains('active')) {
                if (e.key === 'ArrowRight') nextImage();
                if (e.key === 'ArrowLeft') prevImage();
            }
        });
        
        // CLICK OUTSIDE
        ['modal-create', 'modal-details', 'modal-filter', 'lightbox'].forEach(id => {
            document.getElementById(id).onclick = e => {
                if (e.target.id === id) {
                    if (id === 'lightbox') closeLightbox();
                    else closeModal(id);
                }
            };
        });
        
        // START
        init();
    </script>
</body>
</html>