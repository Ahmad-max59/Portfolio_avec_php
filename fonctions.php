<?php

/**
 * Vérifie qu'un champ n'est pas vide après nettoyage.
 * @param string $valeur  La valeur à vérifier
 * @return bool           true si le champ est valide, false sinon
 */
function champ_requis(string $valeur): bool {
    return !empty(trim($valeur));
}

/**
 * Nettoie une valeur pour l'afficher sans risque dans du HTML.
 * @param string $valeur  La valeur brute
 * @return string         La valeur nettoyée
 */
function nettoyer(string $valeur): string {
    return htmlspecialchars(trim($valeur));
}

/**
 * Affiche un message d'erreur stylisé si une erreur existe pour un champ donné.
 * @param array  $erreurs  Le tableau des erreurs
 * @param string $cle      La clé du champ concerné
 */
function afficher_erreur(array $erreurs, string $cle): void {
    if (!empty($erreurs[$cle])) {
        echo '<span class="form-error">' . htmlspecialchars($erreurs[$cle]) . '</span>';
    }
}
