<?php
class MessagePrive extends Message
{
    public function estVisiblePar(Utilisateur $u): bool
    {
        return $u->getId() === $this->expediteurId
            || $u->getId() === $this->destinataireId;
    }

    public static function envoyer(int $exp, int $dest, string $contenu): int
    {
        return self::insert([
            ':exp' => $exp, ':dest' => $dest, ':cours' => null,
            ':type' => 'prive', ':contenu' => $contenu, ':type_contenu' => 'texte',
        ]);
    }

    /** Conversation entre deux utilisateurs. */
    public static function conversation(int $a, int $b): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT m.*, u.prenom, u.nom FROM messages m
             JOIN utilisateurs u ON u.id = m.expediteur_id
             WHERE m.type = "prive"
               AND ((expediteur_id = :a AND destinataire_id = :b)
                 OR (expediteur_id = :b AND destinataire_id = :a))
             ORDER BY m.created_at ASC'
        );
        $stmt->execute([':a' => $a, ':b' => $b]);
        return $stmt->fetchAll();
    }
}
