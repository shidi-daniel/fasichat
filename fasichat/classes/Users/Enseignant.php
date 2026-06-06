<?php
class Enseignant extends Utilisateur
{
    public function getRoleLabel(): string { return 'Enseignant'; }

    /** Cours dont l'enseignant est affecté. */
    public function mesCours(): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT c.* FROM cours c
             JOIN affectations_cours a ON a.cours_id = c.id
             WHERE a.utilisateur_id = :u'
        );
        $stmt->execute([':u' => $this->id]);
        return $stmt->fetchAll();
    }

    /** Etudiants affiliés aux cours de cet enseignant. */
    public function mesEtudiants(): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT DISTINCT u.* FROM utilisateurs u
             JOIN cours c ON c.promotion_id = u.promotion_id
             JOIN affectations_cours a ON a.cours_id = c.id
             WHERE a.utilisateur_id = :u AND u.role = "etudiant"'
        );
        $stmt->execute([':u' => $this->id]);
        return array_map(fn($r) => Utilisateur::fromRow($r), $stmt->fetchAll());
    }
}
