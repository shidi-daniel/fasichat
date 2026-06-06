<?php
/**
 * Message public : étudiant <-> enseignant, visible par toute la promotion.
 */
class MessagePublic extends Message
{
    public function estVisiblePar(Utilisateur $u): bool
    {
        // Visible par tous les membres de la promotion concernée.
        return true;
    }

    public static function envoyer(int $exp, int $dest, ?int $coursId, string $contenu): int
    {
        return self::insert([
            ':exp' => $exp, ':dest' => $dest, ':cours' => $coursId,
            ':type' => 'public', ':contenu' => $contenu, ':type_contenu' => 'texte',
        ]);
    }
}
