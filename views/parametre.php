<?php 
    include 'entete.php'; 
    $config = getParametres($conn);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        updateParametre($conn, 'theme', $_POST['theme']);
        updateParametre($conn, 'format_impression', $_POST['format_impression']);
        updateParametre($conn, 'pays', $_POST['pays']);
        updateParametre($conn, 'email', $_POST['email']);
        updateParametre($conn, 'adresse', $_POST['adresse']);
        updateParametre($conn, 'telephone', $_POST['telephone']);
        echo "<script>window.location.href='parametre.php?success=Paramètres enregistrés';</script>";
    }
?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4"><i class="fa fa-sliders me-2"></i>Paramètres du Système</h2>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm"><?= $_GET['success'] ?></div>
    <?php endif; ?>

    <form method="POST" class="row">
        <div class="d-flex justify-content-between">
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold"><i class="fa fa-print me-2 text-success"></i>Impression des tâches</div>
                    <div class="card-body">
                        <label class="form-label small fw-bold">Format du document</label>
                        <select name="format_impression" class="form-select">
                            <option value="A4" <?= ($config['format_impression'] ?? '') == 'A4' ? 'selected' : '' ?>>Format A4 (Standard)</option>
                            <option value="Ticket" <?= ($config['format_impression'] ?? '') == 'Ticket' ? 'selected' : '' ?>>Format Ticket (80mm)</option>
                            <option value="Paysage" <?= ($config['format_impression'] ?? '') == 'Paysage' ? 'selected' : '' ?>>A4 Paysage</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4 mx-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold"><i class="fa fa-users me-2 text-success"></i>Informations du travailleur</div>
                    <div class="card-body">
                        <label class="form-label small fw-bold">Pays</label>
                        <select name="pays" id="pays_travailleur" class="form-select mb-3" required>
                            <option value="">Choisir...</option>
                            <option value="Madagascar" data-code="+261" data-digits="9" <?= ($config['pays'] == 'Madagascar') ? 'selected' : '' ?>>Madagascar</option>
                            <option value="France" data-code="+33" data-digits="9" <?= ($config['pays'] == 'France') ? 'selected' : '' ?>>France</option>
                            <option value="USA" data-code="+1" data-digits="10" <?= ($config['pays'] == 'USA') ? 'selected' : '' ?>>USA</option>
                        </select>

                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" value="<?= $config['email'] ?>" class="form-control mb-3" name="email" placeholder="Votre email">

                        <label class="form-label small fw-bold">Adresse</label>
                        <input type="text" value="<?= $config['adresse'] ?>" class="form-control mb-3" name="adresse" placeholder="Votre adresse">

                        <label class="form-label small fw-bold">Téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold" id="prefixe_travailleur">+...</span>
                            <input type="number" id="tel_travailleur_input" class="form-control" placeholder="Numéro">
                        </div>
                        <div id="msg_tel_travailleur" class="small mt-1 text-muted">Choisissez un pays</div>
                        
                        <input type="hidden" name="telephone" id="tel_travailleur_complet" value="<?= $config['telephone'] ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold"><i class="fa fa-paint-brush me-2 text-primary"></i>Apparence</div>
                <div class="card-body">
                    <label class="form-label small fw-bold">Thème de l'interface</label>
                    <select name="theme" class="form-select mb-3">
                        <option value="light" <?= ($config['theme'] ?? '') == 'light' ? 'selected' : '' ?>>Clair (Standard)</option>
                        <option value="dark" <?= ($config['theme'] ?? '') == 'dark' ? 'selected' : '' ?>>Sombre (Nuit)</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-12 text-end">
            <hr>
            <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">Enregistrer les réglages</button>
        </div>
    </form>
    
</div>
<script type="application/javascript">
    document.querySelector('select[name="theme"]').addEventListener('change', function() {
        if (this.value === 'dark') {
            document.body.classList.add('dark');
            document.body.classList.remove('light');
        } else {
            document.body.classList.add('light');
            document.body.classList.remove('dark');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
    const selPays = document.getElementById('pays_travailleur');
    const prefixSpan = document.getElementById('prefixe_travailleur');
    const telInput = document.getElementById('tel_travailleur_input');
    const telHidden = document.getElementById('tel_travailleur_complet');
    const msgDiv = document.getElementById('msg_tel_travailleur');

    function updatePhoneDisplay() {
        const opt = selPays.options[selPays.selectedIndex];
        if (opt && opt.value !== "") {
            const prefix = opt.getAttribute('data-code');
            const digits = opt.getAttribute('data-digits');
            
            prefixSpan.textContent = prefix;
            
            // On met à jour le champ caché pour l'envoi du formulaire
            telHidden.value = prefix + telInput.value;
            
            // Gestion du message d'aide (ex: tu dois saisir 9 pour ce pays)
            const currentLen = telInput.value.length;
            msgDiv.innerHTML = `Tu dois saisir <strong>${digits}</strong> chiffres après le code (Saisi: ${currentLen})`;
            
            // Changement de couleur si c'est bon
            if (currentLen == digits) {
                msgDiv.className = "small mt-1 text-success fw-bold";
            } else if (currentLen > digits) {
                msgDiv.className = "small mt-1 text-danger";
            } else {
                msgDiv.className = "small mt-1 text-info";
            }
        } else {
            prefixSpan.textContent = "+...";
            msgDiv.textContent = "Choisissez un pays";
            msgDiv.className = "small mt-1 text-muted";
        }
    }

    // Initialisation au chargement (pour l'affichage du numéro existant)
    if (selPays.value !== "") {
        const initialPrefix = selPays.options[selPays.selectedIndex].getAttribute('data-code');
        const fullNum = telHidden.value;
        // On retire le préfixe du numéro complet pour ne mettre que le reste dans l'input
        if (fullNum.startsWith(initialPrefix)) {
            telInput.value = fullNum.replace(initialPrefix, "");
        }
        updatePhoneDisplay();
    }

        // Événements
        selPays.addEventListener('change', function() {
            telInput.value = ""; // Réinitialise si on change de pays
            updatePhoneDisplay();
        });
        telInput.addEventListener('input', updatePhoneDisplay);
    });
</script>

<?php include 'pied.php'; ?>