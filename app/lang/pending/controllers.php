<?php

return [
    // AuthController
    'email_obligatoire' => ['L\'email est obligatoire.', 'The email field is required.'],
    'jeton_manquant' => ['Jeton manquant.', 'Missing token.'],
    'jeton_invalide' => ['Jeton invalide ou expiré.', 'Invalid or expired token.'],
    'confirmer_mot_de_passe_trop_court' => ['Veuillez confirmer le mot de passe (min 8 caractères).', 'Please confirm the password (min 8 characters).'],
    'verifier_mot_de_passe_confirmation' => ['Vérifiez le mot de passe et sa confirmation.', 'Check the password and its confirmation.'],
    'ancien_mot_de_passe_incorrect' => ['L\'ancien mot de passe est incorrect.', 'The old password is incorrect.'],
    'erreur_serveur_validation' => ['Erreur serveur lors de la validation.', 'Server error during validation.'],
    'trop_de_tentatives' => ['Trop de tentatives.', 'Too many attempts.'],
    'email_ou_mot_de_passe_incorrect' => ['Email ou mot de passe incorrect.', 'Incorrect email or password.'],
    'nom_trop_court' => ['Le nom doit contenir au moins 2 caractères.', 'The name must be at least 2 characters long.'],
    'prenom_trop_court' => ['Le prénom doit contenir au moins 2 caractères.', 'The first name must be at least 2 characters long.'],
    'email_deja_utilise' => ['Cet email est déjà utilisé.', 'This email is already in use.'],
    'email_lie_a_aucun_compte' => ['L\'email n\'est lié à aucun compte.', 'This email is not linked to any account.'],

    // AdminController
    'role_invalide' => ['Rôle invalide.', 'Invalid role.'],
    'role_mis_a_jour' => ['Rôle mis à jour avec succès.', 'Role updated successfully.'],
    'erreur_maj_role' => ['Erreur lors de la mise à jour du rôle.', 'Error while updating the role.'],
    'type_entretien_cree' => ['Type d\'entretien créé avec succès.', 'Maintenance type created successfully.'],
    'erreur_lors_de_la_creation' => ['Erreur lors de la création.', 'Error during creation.'],
    'type_entretien_introuvable' => ['Type d\'entretien introuvable.', 'Maintenance type not found.'],
    'erreur_lors_de_la_suppression' => ['Erreur lors de la suppression.', 'Error during deletion.'],
    'libelle_obligatoire' => ['Le libellé est obligatoire.', 'The label is required.'],
    'description_obligatoire' => ['La description est obligatoire.', 'The description is required.'],
    'temps_estimation_obligatoire' => ['Le temps d\'estimation est obligatoire.', 'The estimated time is required.'],
    'prix_doit_etre_positif' => ['Le prix doit être un nombre positif.', 'The price must be a positive number.'],

    // VehiculeController
    'enregistrement_vehicule_echoue' => ['L\'enregistrement du véhicule a échoué. Veuillez réessayer.', 'Saving the vehicle failed. Please try again.'],
    'modification_vehicule_echouee' => ['La modification du véhicule a échoué. Veuillez réessayer.', 'Editing the vehicle failed. Please try again.'],
    'suppression_vehicule_echouee' => ['La suppression du véhicule a échoué. Veuillez réessayer.', 'Deleting the vehicle failed. Please try again.'],
    'nom_vehicule_obligatoire' => ['Le nom du véhicule est obligatoire.', 'The vehicle name is required.'],
    'immatriculation_obligatoire' => ['L\'immatriculation est obligatoire.', 'The license plate is required.'],
    'numero_immatriculation_obligatoire' => ['Le numéro (4 chiffres) est obligatoire.', 'The number (4 digits) is required.'],
    'serie_province_obligatoire' => ['La série (province) est obligatoire.', 'The series (province) is required.'],
    'format_immatriculation_invalide' => ['Format d\'immatriculation invalide (ex: 1234 TAB).', 'Invalid license plate format (e.g. 1234 TAB).'],
    'selectionner_categorie_valide' => ['Veuillez sélectionner une catégorie valide.', 'Please select a valid category.'],
    'selectionner_marque_valide' => ['Veuillez sélectionner une marque valide.', 'Please select a valid brand.'],

    // EntretienController
    'date_debut_invalide' => ['La date de début est invalide.', 'The start date is invalid.'],
    'date_fin_invalide' => ['La date de fin est invalide.', 'The end date is invalid.'],
    'date_fin_apres_date_debut' => ['La date de fin doit être égale ou postérieure à la date de début.', 'The end date must be on or after the start date.'],
    'statut_selectionne_invalide' => ['Le statut sélectionné est invalide.', 'The selected status is invalid.'],
    'statut_demande_invalide' => ['Le statut demandé est invalide.', 'The requested status is invalid.'],
    'statut_mis_a_jour_paiement' => ['Le statut a été mis à jour. Le paiement a été enregistré si l\'entretien est terminé.', 'The status has been updated. Payment was recorded if the maintenance is completed.'],
    'maj_echouee_aucun_changement' => ['La mise à jour a échoué. Aucun changement n\'a été enregistré.', 'The update failed. No change was recorded.'],
    'vehicule_introuvable_ou_non_appartient' => ['Le véhicule sélectionné est introuvable ou ne vous appartient pas.', 'The selected vehicle was not found or does not belong to you.'],
    'selectionner_marque' => ['Veuillez sélectionner une marque.', 'Please select a brand.'],
    'selectionner_categorie' => ['Veuillez sélectionner une catégorie.', 'Please select a category.'],
    'date_entretien_obligatoire' => ['La date d\'entretien est obligatoire.', 'The maintenance date is required.'],
    'selectionner_type_entretien' => ['Veuillez sélectionner un type d\'entretien.', 'Please select a maintenance type.'],
];
