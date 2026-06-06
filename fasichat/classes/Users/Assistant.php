<?php
/**
 * Assistant — partage les privilèges pédagogiques de l'Enseignant.
 * On hérite d'Enseignant pour réutiliser mesCours() et mesEtudiants().
 */
class Assistant extends Enseignant
{
    public function getRoleLabel(): string { return 'Assistant'; }
}
