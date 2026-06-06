<?php
/**
 * Apparitaire — seul rôle autorisé à publier sur le Valve.
 * Le contrôle d'accès est appliqué dans Valve::publier/modifier/supprimer.
 */
class Apparitaire extends Utilisateur
{
    public function getRoleLabel(): string { return 'Apparitaire'; }
}
