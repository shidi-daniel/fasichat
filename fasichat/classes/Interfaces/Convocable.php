<?php
/**
 * Interface implémentée par les rôles ayant le droit de convoquer
 * une réunion (Doyen, Vice-Doyen). Evite la duplication de code.
 */
interface Convocable
{
    public function convoquer(string $objet, string $dateReunion, string $lieu, ?string $message): int;
}
