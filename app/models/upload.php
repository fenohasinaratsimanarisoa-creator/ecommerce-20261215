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
