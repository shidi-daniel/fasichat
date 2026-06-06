<?php
class Document extends Fichier
{
    public function getType(): string { return 'document'; }

    protected function traiter(string $cheminTemp, string $cheminFinal): void
    {
        copy($cheminTemp, $cheminFinal);
    }
}
