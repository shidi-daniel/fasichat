<?php
class ViceDoyen extends Utilisateur implements Convocable
{
    public function getRoleLabel(): string { return 'Vice-Doyen'; }

    public function convoquer(string $objet, string $dateReunion, string $lieu, ?string $message): int
    {
        return Convocation::creer($this->id, $objet, $dateReunion, $lieu, $message);
    }
}
