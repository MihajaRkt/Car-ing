<?php

// Langues disponibles
$languages = ['fr' => 'Français', 'en' => 'English'];

// Traductions communes (index 0 = français, 1 = anglais)
$translations = [
    // Navigation
    'mes_vehicules' => ['Mes véhicules', 'My vehicles'],
    'entretiens' => ['Entretiens', 'Maintenance'],
    'deconnexion' => ['Déconnexion', 'Logout'],
    'connexion' => ['Connexion', 'Login'],
    'creer_compte' => ['Créer un compte', 'Create account'],
    'tableau_de_bord' => ['Tableau de bord', 'Dashboard'],
    'utilisateurs' => ['Utilisateurs', 'Users'],
    'types_entretien' => ['Types d\'entretien', 'Maintenance types'],
    'journal' => ['Journal', 'Journal'],
    
    // Pages
    'mon_garage' => ['Mon garage', 'My garage'],
    'ajouter_vehicule' => ['Ajouter un véhicule', 'Add a vehicle'],
    'modifier_vehicule' => ['Modifier un véhicule', 'Edit vehicle'],
    'fiche_vehicule' => ['Fiche véhicule', 'Vehicle details'],
    'nom_vehicule' => ['Nom du véhicule', 'Vehicle name'],
    'immatriculation' => ['Immatriculation', 'License plate'],
    'marque' => ['Marque', 'Brand'],
    'categorie' => ['Catégorie', 'Category'],
    'enregistrer_vehicule' => ['Enregistrer le véhicule', 'Save vehicle'],
    'enregistrer_modifications' => ['Enregistrer les modifications', 'Save changes'],
    'annuler' => ['Annuler', 'Cancel'],
    'confirmer_suppression' => ['Confirmer la suppression', 'Confirm deletion'],
    'supprimer' => ['Supprimer', 'Delete'],
    'retour_vehicules' => ['Retour aux véhicules', 'Back to vehicles'],
    'faire_entretien' => ['Faire un entretien', 'Schedule maintenance'],
    'modifier' => ['Modifier', 'Edit'],
    
    // Entretiens
    'mes_entretiens' => ['Mes entretiens', 'My maintenance'],
    'reservations' => ['Réservations', 'Reservations'],
    'nom_vehicule_search' => ['Nom du véhicule', 'Vehicle name'],
    'date_debut' => ['Date début', 'Start date'],
    'date_fin' => ['Date fin', 'End date'],
    'statut' => ['Statut', 'Status'],
    'tous_statuts' => ['Tous les statuts', 'All statuses'],
    'filtrer' => ['Filtrer', 'Filter'],
    'reinitialiser' => ['Réinitialiser', 'Reset'],
    'aucune_reservation' => ['Aucune réservation trouvée', 'No reservation found'],
    'aucun_vehicule' => ['Aucun véhicule enregistré', 'No vehicle registered'],
    'reference' => ['Référence', 'Reference'],
    'client' => ['Client', 'Client'],
    'type' => ['Type', 'Type'],
    'prix' => ['Prix', 'Price'],
    'date' => ['Date', 'Date'],
    'gestionnaire' => ['Gestionnaire', 'Manager'],
    'paiement' => ['Paiement', 'Payment'],
    'actions' => ['Actions', 'Actions'],
    'ouvrir_fiche' => ['Ouvrir la fiche', 'Open details'],
    'paye' => ['Payé', 'Paid'],
    'paiement_manquant' => ['Paiement manquant', 'Missing payment'],
    'apres_cloture' => ['Après clôture', 'After closure'],
    'non_assigne' => ['Non assigné', 'Unassigned'],
    'non_defini' => ['Non défini', 'Not defined'],
    
    // Services
    'services_disponibles' => ['Services disponibles', 'Available services'],
    'services_description' => ['Découvrez nos services d\'entretien et réservez votre rendez-vous', 'Discover our maintenance services and book your appointment'],
    'reserver_entretien' => ['Réserver un entretien', 'Book maintenance'],
    'aucun_service' => ['Aucun service disponible', 'No services available'],
    
    // Auth
    'email' => ['Email', 'Email'],
    'mot_de_passe' => ['Mot de passe', 'Password'],
    'confirmer_mot_de_passe' => ['Confirmer le mot de passe', 'Confirm password'],
    'nom' => ['Nom', 'Last name'],
    'prenom' => ['Prénom', 'First name'],
    'telephone' => ['Téléphone', 'Phone'],
    'se_connecter' => ['Se connecter', 'Sign in'],
    's_inscrire' => ['S\'inscrire', 'Sign up'],
    'mot_de_passe_oublie' => ['Mot de passe oublié ?', 'Forgot password?'],
    'demande_reinitialisation' => ['Demande de réinitialisation', 'Password reset request'],
    'email_envoye' => ['Si cet email existe, un lien de réinitialisation a été envoyé.', 'If this email exists, a reset link has been sent.'],
    'nouveau_mot_de_passe' => ['Nouveau mot de passe', 'New password'],
    'changer_mot_de_passe' => ['Changer le mot de passe', 'Change password'],
    
    // Profile
    'profil' => ['Profil', 'Profile'],
    'modifier_profil' => ['Modifier le profil', 'Edit profile'],
    'preferences' => ['Préférences', 'Preferences'],
    'langue' => ['Langue', 'Language'],
    'notifications' => ['Notifications', 'Notifications'],
    'notifications_actives' => ['Activer les notifications', 'Enable notifications'],
    'francais' => ['Français', 'French'],
    'anglais' => ['Anglais', 'English'],
    'enregistrer' => ['Enregistrer', 'Save'],
    'profil_mis_a_jour' => ['Profil mis à jour avec succès', 'Profile updated successfully'],
    'mot_de_passe_change' => ['Mot de passe changé avec succès', 'Password changed successfully'],
    
    // Admin
    'administration' => ['Administration', 'Administration'],
    'ca_recus' => ['CA reçus (terminés & payés)', 'Revenue (completed & paid)'],
    'total_utilisateurs' => ['Utilisateurs', 'Users'],
    'total_vehicules' => ['Véhicules actifs', 'Active vehicles'],
    'total_entretiens' => ['Total entretiens', 'Total maintenance'],
    'entretiens_termines' => ['Entretiens terminés', 'Completed maintenance'],
    'actions_rapides' => ['Actions rapides', 'Quick actions'],
    'gerer_utilisateurs' => ['Gérer les utilisateurs', 'Manage users'],
    'gerer_types_entretien' => ['Types d\'entretien', 'Maintenance types'],
    'voir_reservations' => ['Réservations', 'Reservations'],
    'role_actuel' => ['Rôle actuel', 'Current role'],
    'nouveau_role' => ['Nouveau rôle', 'New role'],
    'modifier_role' => ['Modifier', 'Update'],
    'ajouter_type' => ['Ajouter un type', 'Add type'],
    'libelle' => ['Libellé', 'Label'],
    'description' => ['Description', 'Description'],
    'temps_estimation' => ['Temps d\'estimation', 'Estimated time'],
    'creer_type_entretien' => ['Créer le type d\'entretien', 'Create maintenance type'],
    'supprimer_type' => ['Supprimer un type d\'entretien', 'Delete maintenance type'],
    'attention_irreversible' => ['Attention : Cette action est irréversible.', 'Warning: This action is irreversible.'],
    'confirmer_suppression_type' => ['Confirmer la suppression', 'Confirm deletion'],
    'type_supprime' => ['Type d\'entretien supprimé avec succès', 'Maintenance type deleted successfully'],
    'journal_actions' => ['Journal des actions sensibles', 'Audit log'],
    'action' => ['Action', 'Action'],
    'utilisateur' => ['Utilisateur', 'User'],
    'entite' => ['Entité', 'Entity'],
    'details' => ['Détails', 'Details'],
    'toutes_actions' => ['Toutes les actions', 'All actions'],
    'tous_utilisateurs' => ['Tous les utilisateurs', 'All users'],
    'aucune_entree' => ['Aucune entrée', 'No entries'],
    'connexion_echouee' => ['Connexion échouée', 'Failed login'],
    'suppression_vehicule' => ['Suppression véhicule (logique)', 'Vehicle deletion (soft)'],
    'changement_role' => ['Changement de rôle', 'Role change'],
    'suppression_type_entretien' => ['Suppression type d\'entretien', 'Maintenance type deletion'],
    
    // Messages
    'vehicule_enregistre' => ['Véhicule enregistré avec succès', 'Vehicle saved successfully'],
    'modifications_enregistrees' => ['Modifications enregistrées avec succès', 'Changes saved successfully'],
    'erreur_enregistrement' => ['L\'enregistrement a échoué. Veuillez réessayer.', 'Save failed. Please try again.'],
    'champs_obligatoires' => ['Veuillez remplir tous les champs obligatoires.', 'Please fill in all required fields.'],
    'email_invalide' => ['L\'email n\'est pas valide.', 'Invalid email address.'],
    'telephone_invalide' => ['Le téléphone doit contenir entre 8 et 15 chiffres.', 'Phone must be 8-15 digits.'],
    'mot_de_passe_trop_court' => ['Le mot de passe doit contenir au moins 8 caractères.', 'Password must be at least 8 characters.'],
    'mots_de_passe_differents' => ['Les mots de passe ne correspondent pas.', 'Passwords do not match.'],
    'acces_interdit' => ['Accès interdit', 'Access denied'],
    'page_introuvable' => ['Page introuvable', 'Page not found'],
    
    // Status
    'en_attente' => ['En attente', 'Pending'],
    'en_cours' => ['En cours', 'In progress'],
    'termine' => ['Terminé', 'Completed'],
    'annule' => ['Annulé', 'Cancelled'],
    'actif' => ['Actif', 'Active'],
    
    // Corbeille
    'corbeille' => ['Corbeille', 'Trash'],
    'retour_admin' => ['Retour à l\'administration', 'Back to admin'],
    'vehicule_restaure_succes' => ['Véhicule restauré avec succès', 'Vehicle restored successfully'],
    'vehicule_supprime_definitif_succes' => ['Véhicule supprimé définitivement', 'Vehicle permanently deleted'],
    'vehicule_introuvable' => ['Véhicule introuvable', 'Vehicle not found'],
    'echec_restauration' => ['Échec de la restauration', 'Restore failed'],
    'echec_suppression_definitive' => ['Échec de la suppression définitive', 'Permanent delete failed'],
    'erreur_inconnue' => ['Erreur inconnue', 'Unknown error'],
    'rechercher' => ['Rechercher', 'Search'],
    'rechercher_vehicule_proprio' => ['Rechercher véhicule, propriétaire...', 'Search vehicle, owner...'],
    'effacer' => ['Effacer', 'Clear'],
    'corbeille_vide' => ['La corbeille est vide', 'Trash is empty'],
    'proprietaire' => ['Propriétaire', 'Owner'],
    'confirmer_restauration' => ['Voulez-vous vraiment restaurer ce véhicule ?', 'Do you really want to restore this vehicle?'],
    'confirmer_suppression_definitive' => ['Attention : Cette action est irréversible. Voulez-vous vraiment supprimer définitivement ce véhicule ?', 'Warning: This action is irreversible. Do you really want to permanently delete this vehicle?'],
    'restaurer' => ['Restaurer', 'Restore'],
    'supprimer_definitif' => ['Supprimer définitivement', 'Delete permanently'],
    'pagination' => ['Pagination', 'Pagination'],
    'precedent' => ['Précédent', 'Previous'],
    'suivant' => ['Suivant', 'Next'],
];

// Fonction d'aide pour traduire
function t(string $key): string
{
    global $translations;
    // La session est prioritaire : elle contient la langue choisie par l'utilisateur.
    $current_lang = $_SESSION['user']['language'] ?? ($GLOBALS['current_lang'] ?? 'fr');
    $current_lang = in_array($current_lang, ['fr', 'en'], true) ? $current_lang : 'fr';

    // Les fichiers fr.php/en.php sont la source principale des traductions.
    static $catalogues = [];
    if (!isset($catalogues[$current_lang])) {
        $file = __DIR__ . '/' . $current_lang . '.php';
        $catalogues[$current_lang] = is_file($file) ? (array) require $file : [];
    }

    if (array_key_exists($key, $catalogues[$current_lang])) {
        return (string) $catalogues[$current_lang][$key];
    }

    // Compatibilité avec les anciennes clés encore présentes dans ce fichier.
    $langIndex = $current_lang === 'fr' ? 0 : 1;
    return isset($translations[$key][$langIndex]) ? (string) $translations[$key][$langIndex] : $key;
}
