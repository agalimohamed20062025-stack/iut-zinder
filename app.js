const switchView = (view) => {
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.getElementById(`${view}-view`).classList.add('active');
};

async function handleAuth() {
    const code = document.getElementById('auth-code').value;
    const res = await fetch('api.php?action=login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({code})
    });
    const data = await res.json();
    if(data.success) {
        document.getElementById('auth-section').style.display = 'none';
        document.getElementById('upload-section').style.display = 'block';
    } else { alert("ACCÈS RÉVOQUÉ : Clé incorrecte."); }
}

async function fetchFiles(dept) {
    const res = await fetch(`api.php?action=list&dept=${dept}`);
    const data = await res.json();
    document.getElementById('explorer-title').innerText = `RÉPERTOIRE : ${dept}`;
    const list = document.getElementById('file-list');
    list.innerHTML = '';
    
    data.files.forEach(file => {
        list.innerHTML += `
            <div>
                <span><i class="far fa-file-pdf"></i> ${file}</span>
                <a href="${data.path}${file}" target="_blank" style="color:var(--neon)">OUVRIR</a>
            </div>`;
    });
}

async function handleUpload() {
    const fileInput = document.getElementById('file-input');
    const dept = document.getElementById('target-dept').value;
    if(!fileInput.files[0]) return alert("Veuillez charger un fichier.");

    const fd = new FormData();
    fd.append('file', fileInput.files[0]);
    fd.append('dept', dept);

    const res = await fetch('api.php?action=upload', { method: 'POST', body: fd });
    const data = await res.json();
    
    if(data.success) {
        alert("DÉPLOIEMENT RÉUSSI");
        fileInput.value = '';
    }
}

// Drag & Drop Trigger
document.getElementById('drop-zone').onclick = () => document.getElementById('file-input').click();