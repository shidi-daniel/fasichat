<?php
/**
 * Classe abstraite Message — comportement commun à tous les messages.
 * Le polymorphisme permet d'afficher chaque type selon ses règles.
 */
abstract class Message
{
    protected int $id;
    protected int $expediteurId;
    protected ?int $destinataireId;
    protected ?int $coursId;
    protected string $contenu;
    protected string $createdAt;

    public function __construct(array $data)
    {
        $this->id             = (int)$data['id'];
        $this->expediteurId   = (int)$data['expediteur_id'];
        $this->destinataireId = $data['destinataire_id'] !== null ? (int)$data['destinataire_id'] : null;
        $this->coursId        = $data['cours_id'] !== null ? (int)$data['cours_id'] : null;
        $this->contenu        = (string)$data['contenu'];
        $this->createdAt      = $data['created_at'];
    }

    public function getContenu(): string  { return $this->contenu; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getExpediteurId(): int { return $this->expediteurId; }

    /** Règle de visibilité — polymorphe. */
    abstract public function estVisiblePar(Utilisateur $u): bool;

    /** Insertion DB. */
    protected static function insert(array $params): int
    {
        $sql = 'INSERT INTO messages
                (expediteur_id, destinataire_id, cours_id, type, contenu, type_contenu)
                VALUES (:exp, :dest, :cours, :type, :contenu, :type_contenu)';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int)Database::getConnection()->lastInsertId();
    }
}
