<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IUT ZINDER | Hub Numérique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="glass-nav">
        <div class="logo">IUT ZINDER</div>
        <div class="nav-links">
            <button class="nav-btn" onclick="switchView('student')">Étudiants</button>
            <button class="nav-btn btn-glow" onclick="switchView('admin')"><i class="fas fa-shield-halved"></i> Admin</button>
        </div>
    </nav>

    <main class="container">
        <section id="student-view" class="view active">
            <header class="view-header">
                <h1>RÉPERTOIRE ACADÉMIQUE</h1>
                <p>Accès direct aux modules de formation</p>
            </header>
            
            <div class="dept-grid">
                <div class="dept-card" onclick="fetchFiles('GI')">
                    <i class="fas fa-terminal"></i>
                    <h3>GI</h3>
                    <span>Génie Informatique</span>
                </div>
                <div class="dept-card" onclick="fetchFiles('GC')">
                    <i class="fas fa-compass-drafting"></i>
                    <h3>GC</h3>
                    <span>Génie Civil</span>
                </div>
            </div>

            <div id="file-explorer" class="explorer glass-panel">
                <h2 id="explorer-title">Sélectionnez une filière...</h2>
                <div id="file-list" class="file-list"></div>
            </div>
        </section>

        <section id="admin-view" class="view">
            <div id="auth-section" class="glass-panel auth-card">
                <h2>AUTHENTIFICATION</h2>
                <input type="password" id="auth-code" placeholder="CLÉ D'ACCÈS">
                <button class="action-btn" onclick="handleAuth()">INITIALISER</button>
            </div>

            <div id="upload-section" class="glass-panel" style="display:none;">
                <h2>CONSOLE DE DÉPLOIEMENT</h2>
                <select id="target-dept">
                    <option value="GI">Filière GI</option>
                    <option value="GC">Filière GC</option>
                </select>
                <div class="drop-zone" id="drop-zone">
                    <input type="file" id="file-input" hidden>
                    <p id="file-status">Glissez ou cliquez pour charger</p>
                </div>
                <button class="action-btn glow" onclick="handleUpload()">DÉPLOYER</button>
            </div>
        </section>
    </main>

    <script src="app.js"></script>
</body>
</html>