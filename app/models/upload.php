<?php
function dossier_uploads(): string
{
    return __DIR__ . '/../../public/uploads/';
}

function url_photo(?string $fichier): string
{
    if (!$fichier) {
        return '/assets/images/men-01.jpg';
    }
    if (is_file(dossier_uploads() . basename($fichier))) {
        return '/uploads/' . basename($fichier);
    }
    return '/assets/images/' . basename($fichier);
}

function fichiers_envoyes(string $champ = 'photos'): array
{
    $liste = [];
    if (!isset($_FILES[$champ]) || !is_array($_FILES[$champ]['name'])) {
        return $liste;
    }
    $f = $_FILES[$champ];
    foreach ($f['name'] as $i => $nom) {
        if ($f['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }
        $ext = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            continue;
        }
        if (@getimagesize($f['tmp_name'][$i]) === false) {
            continue;
        }
        $liste[] = ['tmp_name' => $f['tmp_name'][$i], 'ext' => $ext];
    }
    return $liste;
}

function enregistrer_upload(array $fichier): string
{
    $nom = 'p_' . bin2hex(random_bytes(8)) . '.' . $fichier['ext'];
    move_uploaded_file($fichier['tmp_name'], dossier_uploads() . $nom);
    return $nom;
}

function supprimer_fichier_upload(string $fichier): void
{
    $chemin = dossier_uploads() . basename($fichier);
    if (is_file($chemin)) {
        unlink($chemin);
    }
}
