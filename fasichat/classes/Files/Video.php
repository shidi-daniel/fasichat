<?php
/**
 * Video — la "compression" vidéo nécessite ffmpeg. En l'absence de ffmpeg,
 * on stocke tel quel. Une vraie compression peut être branchée ici.
 */
class Video extends Fichier
{
    public function getType(): string { return 'video'; }

    protected function traiter(string $cheminTemp, string $cheminFinal): void
    {
        // Hook : si ffmpeg disponible, appeler shell_exec ici.
        copy($cheminTemp, $cheminFinal);
    }
}
