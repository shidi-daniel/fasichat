<?php
class Etudiant extends Utilisateur
{
    public function getRoleLabel(): string { return 'Étudiant'; }

    /** Camarades de promotion. */
    public function camarades(): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM utilisateurs WHERE role = "etudiant" AND promotion_id = :p AND id <> :id'
        );
        $stmt->execute([':p' => $this->promotionId, ':id' => $this->id]);
        return array_map(fn($r) => Utilisateur::fromRow($r), $stmt->fetchAll());
    }
}
