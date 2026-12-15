<?php
$values = $values ?? ['nom' => '', 'matricule' => '', 'categorie' => '', 'marque' => ''];
$errors = $errors ?? [];
$marques = $marques ?? [];
$categories = $categories ?? [];
$vehiculeId = $vehiculeId ?? null;
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Madagascar license plate letter combinations
// Format: 4 digits + province letter + 1-2 letters
// Province codes: A=Toamasina, D=Antsiranana, F=Fianarantsoa, M=Mahajanga, T=Antananarivo, U=Toliara
$immatriculationLettres = [
    // Antananarivo (T) - 3 letters: T + 2 letters
    'TAB' => 'TAB (Antananarivo)',
    'TAC' => 'TAC (Antananarivo)',
    'TAD' => 'TAD (Antananarivo)',
    'TAE' => 'TAE (Antananarivo)',
    'TAF' => 'TAF (Antananarivo)',
    'TAG' => 'TAG (Antananarivo)',
    'TAH' => 'TAH (Antananarivo)',
    'TAI' => 'TAI (Antananarivo)',
    'TAJ' => 'TAJ (Antananarivo)',
    'TAK' => 'TAK (Antananarivo)',
    'TAL' => 'TAL (Antananarivo)',
    'TAM' => 'TAM (Antananarivo)',
    'TAN' => 'TAN (Antananarivo)',
    'TAO' => 'TAO (Antananarivo)',
    'TAP' => 'TAP (Antananarivo)',
    'TAQ' => 'TAQ (Antananarivo)',
    'TAR' => 'TAR (Antananarivo)',
    'TAS' => 'TAS (Antananarivo)',
    'TAT' => 'TAT (Antananarivo)',
    'TAU' => 'TAU (Antananarivo)',
    'TAV' => 'TAV (Antananarivo)',
    'TAW' => 'TAW (Antananarivo)',
    'TAX' => 'TAX (Antananarivo)',
    'TAY' => 'TAY (Antananarivo)',
    'TAZ' => 'TAZ (Antananarivo)',
    'TBA' => 'TBA (Antananarivo)',
    'TBB' => 'TBB (Antananarivo)',
    'TBC' => 'TBC (Antananarivo)',
    'TBD' => 'TBD (Antananarivo)',
    'TBE' => 'TBE (Antananarivo)',
    'TBF' => 'TBF (Antananarivo)',
    'TBG' => 'TBG (Antananarivo)',
    'TBH' => 'TBH (Antananarivo)',
    'TBI' => 'TBI (Antananarivo)',
    'TBJ' => 'TBJ (Antananarivo)',
    'TBK' => 'TBK (Antananarivo)',
    'TBL' => 'TBL (Antananarivo)',
    'TBM' => 'TBM (Antananarivo)',
    'TBN' => 'TBN (Antananarivo)',
    'TBO' => 'TBO (Antananarivo)',
    'TBP' => 'TBP (Antananarivo)',
    'TBQ' => 'TBQ (Antananarivo)',
    'TBR' => 'TBR (Antananarivo)',
    'TBS' => 'TBS (Antananarivo)',
    'TBT' => 'TBT (Antananarivo)',
    'TBU' => 'TBU (Antananarivo)',
    'TBV' => 'TBV (Antananarivo)',
    'TBW' => 'TBW (Antananarivo)',
    'TBX' => 'TBX (Antananarivo)',
    'TBY' => 'TBY (Antananarivo)',
    'TBZ' => 'TBZ (Antananarivo)',
    // Toamasina (A) - 2 letters: A + 1 letter
    'AA' => 'AA (Toamasina)',
    'AB' => 'AB (Toamasina)',
    'AC' => 'AC (Toamasina)',
    'AD' => 'AD (Toamasina)',
    'AE' => 'AE (Toamasina)',
    'AF' => 'AF (Toamasina)',
    'AG' => 'AG (Toamasina)',
    'AH' => 'AH (Toamasina)',
    'AI' => 'AI (Toamasina)',
    'AJ' => 'AJ (Toamasina)',
    'AK' => 'AK (Toamasina)',
    'AL' => 'AL (Toamasina)',
    'AM' => 'AM (Toamasina)',
    'AN' => 'AN (Toamasina)',
    'AO' => 'AO (Toamasina)',
    'AP' => 'AP (Toamasina)',
    'AQ' => 'AQ (Toamasina)',
    'AR' => 'AR (Toamasina)',
    'AS' => 'AS (Toamasina)',
    'AT' => 'AT (Toamasina)',
    'AU' => 'AU (Toamasina)',
    'AV' => 'AV (Toamasina)',
    'AW' => 'AW (Toamasina)',
    'AX' => 'AX (Toamasina)',
    'AY' => 'AY (Toamasina)',
    'AZ' => 'AZ (Toamasina)',
    // Antsiranana (D) - 2 letters: D + 1 letter
    'DA' => 'DA (Antsiranana)',
    'DB' => 'DB (Antsiranana)',
    'DC' => 'DC (Antsiranana)',
    'DD' => 'DD (Antsiranana)',
    'DE' => 'DE (Antsiranana)',
    'DF' => 'DF (Antsiranana)',
    'DG' => 'DG (Antsiranana)',
    'DH' => 'DH (Antsiranana)',
    'DI' => 'DI (Antsiranana)',
    'DJ' => 'DJ (Antsiranana)',
    'DK' => 'DK (Antsiranana)',
    'DL' => 'DL (Antsiranana)',
    'DM' => 'DM (Antsiranana)',
    'DN' => 'DN (Antsiranana)',
    'DO' => 'DO (Antsiranana)',
    'DP' => 'DP (Antsiranana)',
    'DQ' => 'DQ (Antsiranana)',
    'DR' => 'DR (Antsiranana)',
    'DS' => 'DS (Antsiranana)',
    'DT' => 'DT (Antsiranana)',
    'DU' => 'DU (Antsiranana)',
    'DV' => 'DV (Antsiranana)',
    'DW' => 'DW (Antsiranana)',
    'DX' => 'DX (Antsiranana)',
    'DY' => 'DY (Antsiranana)',
    'DZ' => 'DZ (Antsiranana)',
    // Fianarantsoa (F) - 2 letters: F + 1 letter
    'FA' => 'FA (Fianarantsoa)',
    'FB' => 'FB (Fianarantsoa)',
    'FC' => 'FC (Fianarantsoa)',
    'FD' => 'FD (Fianarantsoa)',
    'FE' => 'FE (Fianarantsoa)',
    'FF' => 'FF (Fianarantsoa)',
    'FG' => 'FG (Fianarantsoa)',
    'FH' => 'FH (Fianarantsoa)',
    'FI' => 'FI (Fianarantsoa)',
    'FJ' => 'FJ (Fianarantsoa)',
    'FK' => 'FK (Fianarantsoa)',
    'FL' => 'FL (Fianarantsoa)',
    'FM' => 'FM (Fianarantsoa)',
    'FN' => 'FN (Fianarantsoa)',
    'FO' => 'FO (Fianarantsoa)',
    'FP' => 'FP (Fianarantsoa)',
    'FQ' => 'FQ (Fianarantsoa)',
    'FR' => 'FR (Fianarantsoa)',
    'FS' => 'FS (Fianarantsoa)',
    'FT' => 'FT (Fianarantsoa)',
    'FU' => 'FU (Fianarantsoa)',
    'FV' => 'FV (Fianarantsoa)',
    'FW' => 'FW (Fianarantsoa)',
    'FX' => 'FX (Fianarantsoa)',
    'FY' => 'FY (Fianarantsoa)',
    'FZ' => 'FZ (Fianarantsoa)',
    // Mahajanga (M) - 2 letters: M + 1 letter
    'MA' => 'MA (Mahajanga)',
    'MB' => 'MB (Mahajanga)',
    'MC' => 'MC (Mahajanga)',
    'MD' => 'MD (Mahajanga)',
    'ME' => 'ME (Mahajanga)',
    'MF' => 'MF (Mahajanga)',
    'MG' => 'MG (Mahajanga)',
    'MH' => 'MH (Mahajanga)',
    'MI' => 'MI (Mahajanga)',
    'MJ' => 'MJ (Mahajanga)',
    'MK' => 'MK (Mahajanga)',
    'ML' => 'ML (Mahajanga)',
    'MM' => 'MM (Mahajanga)',
    'MN' => 'MN (Mahajanga)',
    'MO' => 'MO (Mahajanga)',
    'MP' => 'MP (Mahajanga)',
    'MQ' => 'MQ (Mahajanga)',
    'MR' => 'MR (Mahajanga)',
    'MS' => 'MS (Mahajanga)',
    'MT' => 'MT (Mahajanga)',
    'MU' => 'MU (Mahajanga)',
    'MV' => 'MV (Mahajanga)',
    'MW' => 'MW (Mahajanga)',
    'MX' => 'MX (Mahajanga)',
    'MY' => 'MY (Mahajanga)',
    'MZ' => 'MZ (Mahajanga)',
    // Toliara (U) - 2 letters: U + 1 letter
    'UA' => 'UA (Toliara)',
    'UB' => 'UB (Toliara)',
    'UC' => 'UC (Toliara)',
    'UD' => 'UD (Toliara)',
    'UE' => 'UE (Toliara)',
    'UF' => 'UF (Toliara)',
    'UG' => 'UG (Toliara)',
    'UH' => 'UH (Toliara)',
    'UI' => 'UI (Toliara)',
    'UJ' => 'UJ (Toliara)',
    'UK' => 'UK (Toliara)',
    'UL' => 'UL (Toliara)',
    'UM' => 'UM (Toliara)',
    'UN' => 'UN (Toliara)',
    'UO' => 'UO (Toliara)',
    'UP' => 'UP (Toliara)',
    'UQ' => 'UQ (Toliara)',
    'UR' => 'UR (Toliara)',
    'US' => 'US (Toliara)',
    'UT' => 'UT (Toliara)',
    'UU' => 'UU (Toliara)',
    'UV' => 'UV (Toliara)',
    'UW' => 'UW (Toliara)',
    'UX' => 'UX (Toliara)',
    'UY' => 'UY (Toliara)',
    'UZ' => 'UZ (Toliara)',
];

// Parse existing matricule value to pre-fill the two fields
$matriculeValue = $values['matricule'] ?? '';
$matriculeNumber = '';
$matriculeLettres = '';
if (preg_match('/^(\d{1,4})\s*([A-Z]{2,3})$/i', $matriculeValue, $matches)) {
    $matriculeNumber = (int)$matches[1];
    $matriculeLettres = strtoupper($matches[2]);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php $pageTitle = $vehiculeId === null ? t('ajouter_vehicule') : t('modifier_vehicule'); include __DIR__ . '/../includes/head.php'; ?>
    <style>
        .immatriculation-group {
            display: flex;
            gap: 8px;
            align-items: flex-end;
        }
        .immatriculation-group .form-control,
        .immatriculation-group .form-select {
            flex: 1;
        }
        .immatriculation-group .number-input {
            max-width: 100px;
        }
        .immatriculation-group .lettres-select {
            flex: 2;
            min-width: 200px;
        }
        .immatriculation-preview {
            font-family: monospace;
            font-size: 1.1rem;
            font-weight: bold;
            letter-spacing: 2px;
            padding: 8px 12px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            min-height: 38px;
            display: flex;
            align-items: center;
        }
        .searchable-select-wrapper {
            position: relative;
            flex: 2;
            min-width: 200px;
        }
        .searchable-select-wrapper select {
            width: 100%;
        }
        .searchable-select-wrapper input.search-input {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            padding: 0.375rem 2.25rem 0.375rem 0.75rem;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            background: white;
            z-index: 10;
        }
        .searchable-select-wrapper select {
            appearance: none;
            padding-right: 2.25rem;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container">
        <section class="form-panel">
            <header class="form-heading">
                <p class="form-eyebrow"><?= t('mon_garage') ?></p>
                <h1><?= $vehiculeId === null ? t('ajouter_vehicule') : t('modifier_vehicule') ?></h1>
                <p class="text-muted mb-0"><?= t('completez_informations_vehicule') ?></p>
            </header>

            <?php if (!empty($errors['_global'])): ?>
                <div class="alert alert-danger"><?= $escape($errors['_global']) ?></div>
            <?php endif; ?>

            <form action="<?= $escape($appBaseUrl . ($vehiculeId === null ? 'vehicules' : 'vehicules/' . (int) $vehiculeId . '/modifier')) ?>" method="post" id="vehiculeForm">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nom" class="form-label"><?= t('nom_vehicule') ?></label>
                        <input type="text" class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>" id="nom" name="nom" value="<?= $escape($values['nom'] ?? '') ?>" placeholder="<?= t('placeholder_nom_vehicule') ?>" required>
                        <?php if (!empty($errors['nom'])): ?><div class="invalid-feedback"><?= $escape($errors['nom']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label"><?= t('immatriculation_madagascar') ?></label>
                        <div class="immatriculation-group">
                            <input type="number" class="form-control number-input <?= !empty($errors['matricule']) ? 'is-invalid' : '' ?>"
                                   id="matriculeNumber" name="matriculeNumber"
                                   value="<?= $escape($matriculeNumber) ?>"
                                   min="1" max="9999" step="1"
                                   placeholder="<?= t('placeholder_immatriculation') ?>"
                                   required
                                   inputmode="numeric">
                            <div class="searchable-select-wrapper">
                                <select class="form-select lettres-select <?= !empty($errors['matricule']) ? 'is-invalid' : '' ?>"
                                        id="matriculeLettres" name="matriculeLettres"
                                        required>
                                    <option value=""><?= t('choisir_serie_province') ?></option>
                                    <?php foreach ($immatriculationLettres as $code => $label): ?>
                                        <option value="<?= $escape($code) ?>" <?= $matriculeLettres === $code ? 'selected' : '' ?>><?= $escape($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="immatriculation-preview mt-2" id="immatriculationPreview">
                            <span id="previewNumber">0000</span> <span id="previewLettres">--</span>
                        </div>
                        <?php if (!empty($errors['matricule'])): ?><div class="invalid-feedback"><?= $escape($errors['matricule']) ?></div><?php endif; ?>
                        <input type="hidden" id="matricule" name="matricule" value="<?= $escape($matriculeValue) ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="marque" class="form-label"><?= t('marque') ?></label>
                        <select class="form-select <?= !empty($errors['marque']) ? 'is-invalid' : '' ?>" id="marque" name="marque" required>
                            <option value=""><?= t('choisir_une_marque') ?></option>
                            <?php foreach ($marques as $marque): ?>
                                <option value="<?= (int) $marque['id'] ?>" <?= (string) ($values['marque'] ?? '') === (string) $marque['id'] ? 'selected' : '' ?>><?= $escape($marque['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['marque'])): ?><div class="invalid-feedback"><?= $escape($errors['marque']) ?></div><?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="categorie" class="form-label"><?= t('categorie') ?></label>
                        <select class="form-select <?= !empty($errors['categorie']) ? 'is-invalid' : '' ?>" id="categorie" name="categorie" required>
                            <option value=""><?= t('choisir_une_categorie') ?></option>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= (int) $categorie['id'] ?>" <?= (string) ($values['categorie'] ?? '') === (string) $categorie['id'] ? 'selected' : '' ?>><?= $escape($categorie['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['categorie'])): ?><div class="invalid-feedback"><?= $escape($errors['categorie']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary"><?= $vehiculeId === null ? t('enregistrer_vehicule') : t('enregistrer_modifications') ?></button>
                    <a href="<?= $escape($appBaseUrl . ($vehiculeId === null ? 'vehicules' : 'vehicules/' . (int) $vehiculeId)) ?>" class="btn btn-outline-secondary"><?= t('annuler') ?></a>
                </div>
            </form>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const numberInput = document.getElementById('matriculeNumber');
            const lettresSelect = document.getElementById('matriculeLettres');
            const hiddenMatricule = document.getElementById('matricule');
            const previewNumber = document.getElementById('previewNumber');
            const previewLettres = document.getElementById('previewLettres');

            function updateHiddenAndPreview() {
                const num = numberInput.value ? String(numberInput.value).padStart(4, '0') : '0000';
                const lettres = lettresSelect.value || '--';
                hiddenMatricule.value = num + ' ' + lettres;
                previewNumber.textContent = num;
                previewLettres.textContent = lettres;
            }

            numberInput.addEventListener('input', updateHiddenAndPreview);
            lettresSelect.addEventListener('change', updateHiddenAndPreview);

            // Initial update
            updateHiddenAndPreview();

            // Form validation: ensure both fields are filled
            document.getElementById('vehiculeForm').addEventListener('submit', function(e) {
                if (!numberInput.value || !lettresSelect.value) {
                    e.preventDefault();
                    if (!numberInput.value) {
                        numberInput.classList.add('is-invalid');
                    }
                    if (!lettresSelect.value) {
                        lettresSelect.classList.add('is-invalid');
                    }
                }
            });

            // Remove invalid class on input
            numberInput.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
            lettresSelect.addEventListener('change', function() {
                this.classList.remove('is-invalid');
            });
        });
    </script>
</body>

</html>
