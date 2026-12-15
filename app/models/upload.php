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

function enregistrer_upload_simple(string $champ = 'photo'): ?string
{
    if (!isset($_FILES[$champ]) || $_FILES[$champ]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($_FILES[$champ]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        return null;
    }
    if (@getimagesize($_FILES[$champ]['tmp_name']) === false) {
        return null;
    }
    $nom = 'p_' . bin2hex(random_bytes(8)) . '.' . $ext;
    move_uploaded_file($_FILES[$champ]['tmp_name'], dossier_uploads() . $nom);
    return $nom;
}
