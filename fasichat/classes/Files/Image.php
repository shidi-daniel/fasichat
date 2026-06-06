<?php
/**
 * Image — compression automatique via l'extension GD (qualité 70).
 * Doc : https://www.php.net/manual/fr/book.image.php
 */
class Image extends Fichier
{
    public function getType(): string { return 'image'; }

    protected function traiter(string $cheminTemp, string $cheminFinal): void
    {
        if (!extension_loaded('gd')) {
            // Fallback : copie simple
            copy($cheminTemp, $cheminFinal);
            return;
        }

        $info = getimagesize($cheminTemp);
        if (!$info) { copy($cheminTemp, $cheminFinal); return; }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($cheminTemp),
            IMAGETYPE_PNG  => imagecreatefrompng($cheminTemp),
            IMAGETYPE_GIF  => imagecreatefromgif($cheminTemp),
            IMAGETYPE_WEBP => imagecreatefromwebp($cheminTemp),
            default        => null,
        };
        if (!$src) { copy($cheminTemp, $cheminFinal); return; }

        // Redimensionnement si largeur > 1600px
        $w = imagesx($src); $h = imagesy($src);
        if ($w > 1600) {
            $newW = 1600; $newH = (int)($h * $newW / $w);
            $dst = imagecreatetruecolor($newW, $newH);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        imagejpeg($src, $cheminFinal, 70);
        imagedestroy($src);
    }
}
