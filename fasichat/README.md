# FasiChat Classroom

Plateforme de messagerie académique — PHP POO natif + MySQL (XAMPP).

## Installation (XAMPP)

1. Copier le dossier `fasichat/` dans `C:\xampp\htdocs\`
2. Démarrer Apache + MySQL depuis XAMPP
3. Ouvrir phpMyAdmin → **Importer** → choisir `database/fasichat.sql` → Exécuter
4. Accéder à : http://localhost/fasichat/public/

## Comptes de test (mot de passe : `password`)

| Rôle        | Email                       |
|-------------|-----------------------------|
| Doyen       | doyen@fasichat.bf           |
| Vice-Doyen  | vicedoyen@fasichat.bf       |
| Apparitaire | apparitaire@fasichat.bf     |
| Enseignant  | enseignant@fasichat.bf      |
| Assistant   | assistant@fasichat.bf       |
| Étudiant    | etudiant@fasichat.bf        |

## Architecture POO

```
classes/
├── Users/
│   ├── Utilisateur.php       (abstract)
│   ├── Etudiant.php
│   ├── Enseignant.php
│   ├── Assistant.php
│   ├── Doyen.php             (implements Convocable)
│   ├── ViceDoyen.php         (implements Convocable)
│   └── Apparitaire.php
├── Messages/
│   ├── Message.php           (abstract)
│   ├── MessagePrive.php
│   ├── MessagePublic.php
│   └── Convocation.php
├── Files/
│   ├── Fichier.php           (abstract)
│   ├── Image.php             (compression GD)
│   ├── Video.php
│   └── Document.php
├── Interfaces/
│   └── Convocable.php
├── Valve.php
├── MurPedagogique.php
└── Session.php
config/
└── Database.php              (PDO singleton)
```

## Sécurité

- PDO + requêtes préparées (anti-injection SQL)
- `htmlspecialchars()` sur toutes les sorties (anti-XSS)
- `password_hash()` / `password_verify()` (bcrypt)
- Vérification de rôle avant chaque action sensible
- Validation type + taille fichiers (max 20 Mo)
- Compression GD pour les images
