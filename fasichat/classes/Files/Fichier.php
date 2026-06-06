<?php
/**
 * Classe abstraite Fichier. Encapsule la logique d'upload et de stockage.
 * Les classes filles définissent le traitement spécifique (compression, etc.).
 */
abstract class Fichier
{
    public const TAILLE_MAX = 20 * 1024 * 1024; // 20 Mo
    protected const UPLOAD_DIR = __DIR__ . '/../../public/uploads/';

    /** Type métier ('image','video','document','audio'). */
    abstract public function getType(): string;

    /** Traitement spécifique (compression GD pour image, etc.). */
    abstract protected function traiter(string $cheminTemp, string $cheminFinal): void;

    /** Détection + instanciation selon le mime. */
    public static function fromUpload(array $fileInfo): Fichier
    {
        $mime = mime_content_type($fileInfo['tmp_name']);
        if (str_starts_with($mime, 'image/'))      return new Image();
        if (str_starts_with($mime, 'video/'))      return new Video();
        if (str_starts_with($mime, 'audio/'))      return new class extends Fichier {
            public function getType(): string { return 'audio'; }
            protected function traiter(string $s, string $d): void { copy($s, $d); }
        };
        return new Document();
    }

    /**
     * Sauvegarde le fichier uploadé et retourne l'id en base.
     * @throws RuntimeException si invalide.
     */
    public function sauvegarder(array $fileInfo, int $userId): int
    {
        if (!isset($fileInfo['tmp_name']) || $fileInfo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException("Erreur upload");
        }
        if ($fileInfo['size'] > self::TAILLE_MAX) {
            throw new RuntimeException("Fichier trop volumineux (max 20 Mo)");
        }

        if (!is_dir(self::UPLOAD_DIR)) mkdir(self::UPLOAD_DIR, 0775, true);

        $mime    = mime_content_type($fileInfo['tmp_name']);
        $ext     = pathinfo($fileInfo['name'], PATHINFO_EXTENSION);
        $nomSafe = bin2hex(random_bytes(8)) . '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext);
        $chemin  = self::UPLOAD_DIR . $nomSafe;

        $this->traiter($fileInfo['tmp_name'], $chemin);

        $stmt = Database::getConnection()->prepare(
            'INSERT INTO fichiers (nom_original, chemin, mime, taille, type, uploaded_by)
             VALUES (:n, :c, :m, :t, :tp, :u)'
        );
        $stmt->execute([
            ':n'  => $fileInfo['name'],
            ':c'  => 'uploads/' . $nomSafe,
            ':m'  => $mime,
            ':t'  => filesize($chemin),
            ':tp' => $this->getType(),
            ':u'  => $userId,
        ]);
        return (int)Database::getConnection()->lastInsertId();
    }
}
