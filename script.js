const canvas = document.getElementById('captchaCanvas');
const ctx = canvas ? canvas.getContext('2d') : null;
const refreshBtn = document.getElementById('refreshBtn');
const validateBtn = document.getElementById('validateBtn');
const userInput = document.getElementById('userInput');
const message = document.getElementById('message');
const contactForm = document.getElementById('contactForm');

let currentCaptcha = '';
let isCaptchaValid = false;

/**
 * Génère une chaîne aléatoire en évitant les caractères ambigus (0, O, 1, l, I, etc.)
 */
function generateRandomText(length = 6) {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789@#%&';
    let result = '';
    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * chars.length);
        result += chars[randomIndex];
    }
    return result;
}

/**
 * Dessine le Captcha sur le canvas avec bruit et rotation par caractère
 */
function drawCaptcha() {
    if (!canvas || !ctx) return;

    currentCaptcha = generateRandomText();
    isCaptchaValid = false;

    // Fond
    ctx.fillStyle = '#f0f0f0';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Lignes de bruit aléatoires
    for (let i = 0; i < 4; i++) {
        ctx.strokeStyle = `rgb(${Math.floor(Math.random() * 150)}, ${Math.floor(Math.random() * 150)}, ${Math.floor(Math.random() * 150)})`;
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
        ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
        ctx.stroke();
    }

    // Rendu caractère par caractère avec rotation et décalage
    const startX = 20;
    const spacing = 26;
    ctx.textBaseline = 'middle';

    for (let i = 0; i < currentCaptcha.length; i++) {
        const char = currentCaptcha[i];
        const x = startX + i * spacing;
        const y = canvas.height / 2 + (Math.random() * 10 - 5);
        const angle = (Math.random() * 40 - 20) * (Math.PI / 180);

        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(angle);
        ctx.font = `bold ${26 + Math.floor(Math.random() * 6)}px sans-serif`;
        ctx.fillStyle = `rgb(${Math.floor(Math.random() * 100)}, ${Math.floor(Math.random() * 100)}, ${Math.floor(Math.random() * 100)})`;
        ctx.fillText(char, 0, 0);
        ctx.restore();
    }
}

/**
 * Vérifie si le texte saisi correspond au captcha généré
 */
function validateCaptcha() {
    if (!userInput || !message) return false;

    const saisieUtilisateur = userInput.value.trim();

    if (saisieUtilisateur === '') {
        message.textContent = 'Veuillez saisir le texte du captcha.';
        message.style.color = '#dc3545';
        isCaptchaValid = false;
        return false;
    }

    if (saisieUtilisateur === currentCaptcha) {
        message.textContent = 'Captcha valide !';
        message.style.color = '#198754';
        isCaptchaValid = true;
        return true;
    } else {
        message.textContent = 'Captcha incorrect, veuillez réessayer.';
        message.style.color = '#dc3545';
        isCaptchaValid = false;
        userInput.value = '';
        drawCaptcha();
        return false;
    }
}

if (canvas && ctx) {
    drawCaptcha();

    refreshBtn?.addEventListener('click', () => {
        if (userInput) userInput.value = '';
        if (message) message.textContent = '';
        drawCaptcha();
    });

    validateBtn?.addEventListener('click', () => {
        validateCaptcha();
    });

    contactForm?.addEventListener('submit', (event) => {
        if (!isCaptchaValid && !validateCaptcha()) {
            event.preventDefault();
            if (message && message.textContent === '') {
                message.textContent = 'Veuillez valider le captcha avant d\'envoyer le formulaire.';
                message.style.color = '#dc3545';
            }
        }
    });
}