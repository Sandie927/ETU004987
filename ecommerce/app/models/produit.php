<?php

function produits_par_categorie($idCategorie)
{
    $requete = Flight::db()->prepare(
        'SELECT id, nom, prix, description, note, photo
         FROM produit
         WHERE categorie_id = :categorie_id
         ORDER BY id'
    );

    $requete->execute([
        'categorie_id' => $idCategorie
    ]);

    return $requete->fetchAll();
}
