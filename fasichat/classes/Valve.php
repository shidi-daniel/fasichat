<?php
/**
 * Valve — annonces officielles. Seul l'Apparitaire peut écrire.
 * Le contrôle d'accès est explicite dans chaque méthode d'écriture.
 */
class Valve
{
    /** @throws RuntimeException si l'utilisateur n'est pas Apparitaire. */
    private static function assertApparitaire(Utilisateur $u): void
    {
        if (!($u instanceof Apparitaire)) {
            throw new RuntimeException("Accès refusé : seul l'Apparitaire peut gérer le Valve.");
        }
    }

    public static function publier(Utilisateur $u, string $titre, string $contenu, ?string $dateExpiration = null): int
    {
        self::assertApparitaire($u);
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO valve_annonces (titre, contenu, date_expiration, publie_par)
             VALUES (:t, :c, :e, :p)'
        );
        $stmt->execute([':t' => $titre, ':c' => $contenu, ':e' => $dateExpiration, ':p' => $u->getId()]);
        return (int)Database::getConnection()->lastInsertId();
    }

    public static function modifier(Utilisateur $u, int $id, string $titre, string $contenu, ?string $dateExpiration): void
    {
        self::assertApparitaire($u);
        $stmt = Database::getConnection()->prepare(
            'UPDATE valve_annonces SET titre = :t, contenu = :c, date_expiration = :e WHERE id = :id'
        );
        $stmt->execute([':t' => $titre, ':c' => $contenu, ':e' => $dateExpiration, ':id' => $id]);
    }

    public static function supprimer(Utilisateur $u, int $id): void
    {
        self::assertApparitaire($u);
        $stmt = Database::getConnection()->prepare('DELETE FROM valve_annonces WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    /** Lecture publique. */
    public static function lister(): array
    {
        return Database::getConnection()->query(
            'SELECT v.*, u.prenom, u.nom FROM valve_annonces v
             JOIN utilisateurs u ON u.id = v.publie_par
             WHERE v.date_expiration IS NULL OR v.date_expiration >= CURDATE()
             ORDER BY v.date_publication DESC'
        )->fetchAll();
    }
}
