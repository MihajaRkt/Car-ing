<?php

// Clés ajoutées directement par la refactorisation centrale
// (routes 404, middleware 403, messages du modèle EntretienModel).
return [
    'page_introuvable_message' => [
        'La page que vous recherchez n\'existe pas ou a été déplacée.',
        'The page you are looking for does not exist or has been moved.',
    ],
    'acces_interdit_message' => [
        'Vous n\'avez pas les autorisations nécessaires pour accéder à cette page.',
        'You do not have the required permissions to access this page.',
    ],
    'entretien_statut_introuvable' => [
        'Cet entretien ou le statut demandé n\'existe pas.',
        'This maintenance record or the requested status does not exist.',
    ],
    'transition_statut_invalide' => [
        'Transition de statut invalide. Respectez les étapes autorisées.',
        'Invalid status transition. Follow the allowed steps.',
    ],
    'aucun_prix_valide' => [
        'Aucun prix valide n\'est défini pour cet entretien.',
        'No valid price is set for this maintenance record.',
    ],
    'statut_deja_modifie' => [
        'Le statut a déjà été modifié. Rechargez la liste puis réessayez.',
        'The status has already been changed. Reload the list and try again.',
    ],
];
