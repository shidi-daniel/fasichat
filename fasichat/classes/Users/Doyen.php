<?php
/**
 * Doyen — privilèges administratifs maximaux. Peut convoquer.
 * Implémente Convocable plutôt que d'hériter d'une classe Administratif,
 * pour partager le droit de convocation avec ViceDoyen sans dupliquer le code.
 */
class Doyen extends Utilisateur implements Convocable
{
    public function getRoleLabel(): string { return 'Doyen'; }

    public function convoquer(string $objet, string $dateReunion, string $lieu, ?string $message): int
    {
        return Convocation::creer($this->id, $objet, $dateReunion, $lieu, $message);
    }
}
