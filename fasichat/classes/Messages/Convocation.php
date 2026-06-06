<?php
/**
 * Convocation — message administratif spécial émis par un Convocable.
 * Destinataires = tous les enseignants + assistants.
 */
class Convocation
{
    public static function creer(int $emetteurId, string $objet, string $dateReunion,
                                  string $lieu, ?string $message): int
    {
        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                'INSERT INTO convocations (emetteur_id, objet, date_reunion, lieu, message)
                 VALUES (:e, :o, :d, :l, :m)'
            );
            $stmt->execute([
                ':e' => $emetteurId, ':o' => $objet, ':d' => $dateReunion,
                ':l' => $lieu, ':m' => $message,
            ]);
            $convocationId = (int)$db->lastInsertId();

            // Diffusion à tous les enseignants + assistants
            $dests = $db->query("SELECT id FROM utilisateurs WHERE role IN ('enseignant','assistant')")
                        ->fetchAll(PDO::FETCH_COLUMN);

            $insDest = $db->prepare(
                'INSERT INTO convocation_destinataires (convocation_id, destinataire_id)
                 VALUES (:c, :d)'
            );
            foreach ($dests as $did) {
                $insDest->execute([':c' => $convocationId, ':d' => $did]);
            }

            $db->commit();
            return $convocationId;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** Convocations reçues par un utilisateur. */
    public static function recuesPar(int $userId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT c.*, u.prenom, u.nom, u.role AS emetteur_role
             FROM convocations c
             JOIN convocation_destinataires cd ON cd.convocation_id = c.id
             JOIN utilisateurs u ON u.id = c.emetteur_id
             WHERE cd.destinataire_id = :u
             ORDER BY c.created_at DESC'
        );
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }
}
