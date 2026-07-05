<?php
/**
 * Sécurise l'affichage des données provenant des utilisateurs (Faille XSS)
 */
function esc($donnee) {
    return htmlentities($donnee, ENT_QUOTES, 'UTF-8');
}