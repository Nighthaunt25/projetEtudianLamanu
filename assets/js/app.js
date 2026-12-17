// Données des besoins par spécialité (Étape 2)
const needsData = {
    crea: {
        label: 'Création & Design',
        iconClass: 'icon-crea',
        items: [
            { icon: '🖥', title: 'Site ou appli UX/UI' },
            { icon: '🎯', title: 'Logo & identité visuelle' },
            { icon: '🖼', title: 'Visuels réseaux sociaux' },
            { icon: '🧊', title: 'Conception 3D' },
            { icon: '🎬', title: 'Motion & vidéo' },
            { icon: '❖', title: 'Projet complexe, plusieurs besoins' }
        ]
    },
    dev: {
        label: 'Développement Web',
        iconClass: 'icon-dev',
        items: [
            { icon: '🌐', title: 'Site vitrine' },
            { icon: '📱', title: 'Application web ou mobile' },
            { icon: '🛒', title: 'Site e-commerce' },
            { icon: '🔧', title: 'Refonte ou maintenance' },
            { icon: '</>', title: "Intégration d'une maquette" },
            { icon: '❖', title: 'Projet complexe, plusieurs besoins' }
        ]
    },
    market: {
        label: 'Marketing Digital',
        iconClass: 'icon-market',
        items: [
            { icon: '📢', title: 'Campagne réseaux sociaux' },
            { icon: '📈', title: 'Stratégie de visibilité' },
            { icon: '🚀', title: 'Accompagnement lancement' },
            { icon: '✍️', title: 'Création de contenus' },
            { icon: '🔍', title: 'SEO & référencement' },
            { icon: '❖', title: 'Projet complexe, plusieurs besoins' }
        ]
    }
};

const stepNames = ['Spécialité', 'Besoin', 'Contrat', 'Niveau'];
let currentStep = 1;
const userChoices = {
    specialite: null,
    besoin: null,
    contrat: null,
    niveau: null
};

// Navigation entre les écrans principaux
function navigateTo(viewId) {
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.getElementById(viewId).classList.add('active');
}

// Afficher / masquer le mot de passe
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}

// Soumission Connexion
function handleLogin(e) {
    e.preventDefault();
    startMatching();
}

// Soumission Inscription Entreprise
function handleRegister(e) {
    e.preventDefault();
    const pwd = document.getElementById('reg-pwd').value;
    const confirm = document.getElementById('reg-pwd-confirm').value;

    if (pwd !== confirm) {
        alert('Les mots de passe ne correspondent pas.');
        return;
    }
    startMatching();
}

// Lancement du tunnel en 4 étapes
function startMatching() {
    currentStep = 1;
    updateStepUI();
    navigateTo('view-matching');
}

// Gestion visuelle de la sélection des cartes radio (Étapes 1, 3, 4)
document.querySelectorAll('.select-card').forEach(card => {
    card.addEventListener('click', () => {
        const input = card.querySelector('input[type="radio"]');
        const groupName = input.name;

        document.querySelectorAll(`input[name="${groupName}"]`).forEach(radio => {
            radio.closest('.select-card').classList.remove('selected');
        });

        input.checked = true;
        card.classList.add('selected');
        userChoices[groupName] = input.value;
    });
});

// Passage à l'étape suivante
function nextStep(step) {
    if (step === 1) {
        if (!userChoices.specialite) {
            alert('Veuillez sélectionner une spécialité.');
            return;
        }
        renderStep2(userChoices.specialite);
    } else if (step === 2) {
        if (!userChoices.besoin) {
            alert('Veuillez sélectionner votre besoin.');
            return;
        }
    } else if (step === 3) {
        if (!userChoices.contrat) {
            alert('Veuillez sélectionner un type de contrat.');
            return;
        }
    }

    currentStep++;
    updateStepUI();
}

// Retour à l'étape précédente
function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        updateStepUI();
    } else {
        navigateTo('view-landing');
    }
}

// Mise à jour de la barre de progression et du panneau actif
function updateStepUI() {
    document.getElementById('step-counter').textContent = `Étape ${currentStep} sur 4`;
    document.getElementById('step-category').textContent = stepNames[currentStep - 1];

    for (let i = 1; i <= 4; i++) {
        const bar = document.getElementById(`bar-${i}`);
        bar.classList.toggle('active', i <= currentStep);
    }

    document.querySelectorAll('.step-panel').forEach(panel => panel.classList.remove('active'));
    document.getElementById(`step-${currentStep}`).classList.add('active');
}

// Génération dynamique de la grille de l'étape 2 selon la spécialité choisie
function renderStep2(specKey) {
    const data = needsData[specKey];
    const pill = document.getElementById('selected-spec-pill');
    pill.textContent = data.label;
    pill.className = `spec-pill ${specKey}`;

    userChoices.besoin = null;
    const grid = document.getElementById('needs-grid');
    grid.innerHTML = data.items.map(item => `
        <label class="grid-card theme-${specKey}">
            <input type="radio" name="besoin" value="${item.title}">
            <div class="card-icon ${data.iconClass}">${item.icon}</div>
            <span class="radio-circle"></span>
            <strong>${item.title}</strong>
        </label>
    `).join('');

    // Écouteurs sur les nouvelles cartes générées
    grid.querySelectorAll('.grid-card').forEach(card => {
        card.addEventListener('click', () => {
            grid.querySelectorAll('.grid-card').forEach(c => c.classList.remove('selected'));
            const input = card.querySelector('input');
            input.checked = true;
            card.classList.add('selected');
            userChoices.besoin = input.value;
        });
    });
}

// Validation finale et affichage de l'écran de chargement
function submitMatching() {
    if (!userChoices.niveau) {
        alert("Veuillez sélectionner un niveau d'études.");
        return;
    }

    navigateTo('view-loading');
    console.log('Critères sélectionnés :', userChoices);

    // Simulation de recherche (2,5 secondes)
    setTimeout(() => {
        alert(`Recherche terminée !\nCritères : ${userChoices.specialite} | ${userChoices.besoin} | ${userChoices.contrat} | ${userChoices.niveau}`);
    }, 2500);
}