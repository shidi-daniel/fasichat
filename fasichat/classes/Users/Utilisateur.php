<?php
/**
 * Classe abstraite Utilisateur — racine de la hiérarchie des rôles.
 * Implémente l'encapsulation et expose les comportements communs.
 */
abstract class Utilisateur
{
    protected int $id;
    protected string $matricule;
    protected string $nom;
    protected string $prenom;
    protected string $email;
    protected string $role;
    protected ?int $promotionId;

    public function __construct(array $data)
    {
        $this->id          = (int)$data['id'];
        $this->matricule   = $data['matricule'];
        $this->nom         = $data['nom'];
        $this->prenom      = $data['prenom'];
        $this->email       = $data['email'];
        $this->role        = $data['role'];
        $this->promotionId = $data['promotion_id'] !== null ? (int)$data['promotion_id'] : null;
    }

    public function getId(): int            { return $this->id; }
    public function getNomComplet(): string { return $this->prenom . ' ' . $this->nom; }
    public function getEmail(): string      { return $this->email; }
    public function getRole(): string       { return $this->role; }
    public function getPromotionId(): ?int  { return $this->promotionId; }

    /** Libellé lisible du rôle — polymorphe. */
    abstract public function getRoleLabel(): string;

    /** Factory : instancie la bonne classe fille selon le rôle. */
    public static function fromRow(array $row): Utilisateur
    {
        return match ($row['role']) {
            'etudiant'    => new Etudiant($row),
            'enseignant'  => new Enseignant($row),
            'assistant'   => new Assistant($row),
            'doyen'       => new Doyen($row),
            'vice_doyen'  => new ViceDoyen($row),
            'apparitaire' => new Apparitaire($row),
            default       => throw new RuntimeException('Rôle inconnu: ' . $row['role']),
        };
    }

    /** Authentification. Retourne l'utilisateur ou null. */
    public static function authentifier(string $email, string $motDePasse): ?Utilisateur
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM utilisateurs WHERE email = :e LIMIT 1'
        );
        $stmt->execute([':e' => $email]);
        $row = $stmt->fetch();
        if (!$row) return null;
        if (!password_verify($motDePasse, $row['mot_de_passe'])) return null;
        return self::fromRow($row);
    }

    public static function findById(int $id): ?Utilisateur
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM utilisateurs WHERE id = :i');
        $stmt->execute([':i' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function tousParRole(string $role): array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM utilisateurs WHERE role = :r');
        $stmt->execute([':r' => $role]);
        return array_map(fn($r) => self::fromRow($r), $stmt->fetchAll());
    }
}
