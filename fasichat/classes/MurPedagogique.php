<?php
/**
 * Mur pédagogique : annonces / questions postées par enseignants & assistants,
 * visibles par tous les membres affiliés au cours concerné.
 */
class MurPedagogique
{
    public static function publier(Utilisateur $u, int $coursId, string $contenu): int
    {
        if (!($u instanceof Enseignant)) { // Assistant hérite d'Enseignant
            throw new RuntimeException("Seuls les enseignants et assistants peuvent publier.");
        }
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO messages (expediteur_id, cours_id, type, contenu, type_contenu)
             VALUES (:e, :c, "mur", :ct, "texte")'
        );
        $stmt->execute([':e' => $u->getId(), ':c' => $coursId, ':ct' => $contenu]);
        return (int)Database::getConnection()->lastInsertId();
    }

    public static function pourCours(int $coursId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT m.*, u.prenom, u.nom, u.role FROM messages m
             JOIN utilisateurs u ON u.id = m.expediteur_id
             WHERE m.type = "mur" AND m.cours_id = :c
             ORDER BY m.created_at DESC'
        );
        $stmt->execute([':c' => $coursId]);
        return $stmt->fetchAll();
    }
}
