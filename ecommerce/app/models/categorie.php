<?php

function liste_categories()
{
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}

function categorie_par_id($id)
{
    $requete = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = :id');
    $requete->execute(['id' => $id]);

    return $requete->fetch() ?: null;
}