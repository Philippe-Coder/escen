<?php

return [
	/**
	 * --------------------------------------------------------- CREATION DE COMPTE UTILISATEUR ---------------------------------------------------------
	 */

	"non-deletable-resource" => "Impossible de supprimer cette données car d'autres dépendent de son existence",
	"fr-non-deletable-resource" => "Impossible de supprimer cette données car d'autres dépendent de son existence",
	"en-non-deletable-resource" => "Impossible to delete this data because others depend on its existence",

	// Langue Française
	"fr-account-validation-confirm-message" => "Cela activera immédiatement le compte de l'utilisateur, lui permettant d'accéder à toutes les fonctionnalités de l'application mobile.",
	"en-account-validation-confirm-message" => "This will immediately activate the user's account, allowing them to access all features of the mobile application.",
	"fr-account-unValidation-confirm-message" => "Cette action empêchera la création du compte et l'utilisateur recevra une notification l'informant que sa demande a été rejetée.",
	"fr-account-verified-notification-content" => "Nous sommes ravis de te compter parmi nous. Que cette application soit 
		pour toi un moyen pratique et agréable de voyager en toute fraternité. Nous prions que chaque trajet soit béni et 
		que tu puisses rencontrer des personnes formidables au service de notre Seigneur. Si vous avez besoin d'aide ou si vous
		souhaitez en savoir plus sur le fonctionnement de l'application, n'hésiter pas à nous contacter. Ensemble, avançons 
		sur la route de la foi !",
	"fr-account-verified-notification-title" => "Bienvenue sur notre plateforme de covoiturage, cher frère en Christ !",
	"fr-account-suspended-notification-title" => "Validation d'identité suspendue",

	"fr-account-suspended-notification-content" => "La validation de votre compte a été suspendue pour le motif suivant : <br>
    <p style='font-weight: bold'><b>:motif</b></p>Nous vous invitons à nous contacter pour toute aide ou information supplémentaire. Merci pour votre 
    compréhension . <br>
		Fraternellement.",

	// Langue Anglaise
	"en-account-unValidation-confirm-message" => "This action will prevent the account from being created, and the user will receive a notification informing them that their request has been rejected.",
	"en-account-verified-notification-content" => "We are thrilled to have you with us. May this app be a practical and 
		enjoyable way for you to travel in fellowship. We pray that each journey is blessed, and that you meet wonderful people
	  serving our Lord. If you need any help or want to know more about how the app works, don’t hesitate to contact us. 
		Together, let’s move forward on the path of faith!",
	"en-account-verified-notification-title" => "Welcome to our carpooling platform, dear brother in Christ!",
	"en-account-suspended-notification-title" => "The validation of your account has been suspended",
	"en-account-suspended-notification-content" => "The validation of your account has been suspended for the following reason: 
	<p><strong>:motif</strong></p>. 
	Please feel free to contact us for any assistance or additional information. Thank you for your understanding.",


	/**
	 * --------------------------------------------------------- VALIDATION DES PIECES D"UNE AUTO ---------------------------------------------------------
	 */

	// Langue Française
	"fr-vehicle-validation-confirm-message" => "Cette voiture sera automatique mis ajouter à la liste des voitures pouvant effectuer leurs courses.",
	"fr-vehicle-verified-notification-title" => "Certification des pièces automobiles validé avec succès",
	"fr-vehicle-verified-notification-content" => "Les informations concernant les pièces votre engin ont été validées, vous pouvez désormais effectuer des courses au sein de cette application !",
	"fr-vehicle-suspended-notification-title" => "Validation de véhicule suspendue",
	"fr-vehicle-suspended-notification-content" => "La validation de vos pièces automobiles a été suspendue pour le motif suivant : <br> <p style='font-weight: bold'><b>:motif</b></p>Nous vous invitons à nous contacter pour toute aide ou information supplémentaire. Merci pour votre compréhension . <br>Fraternellement.",

	// Langue Anglaise
	"en-vehicle-validation-confirm-message" => "This car will automatically be put on the list of cars that can perform their races",
	"en-vehicle-verified-notification-title" => "Vehicle parts certification successfully validated",
	"en-vehicle-verified-notification-content" => "Information concerning the parts of your auto has been validated, you can now carry out races",
	"en-vehicle-suspended-notification-title" => "The validation of your vehicle has been suspended",
	"en-vehicle-suspended-notification-content" => "The validation of your automobile parts has been suspended for the following reason: 
	<p><strong>:motif</strong></p>. 
	We invite you to contact us for any assistance or additional information.",


	/**
	 * ---------------------------------------------------------SOUMISSION DES DEMANDES D'INTÉGRATION AUX TRAJET---------------------------------------------------------
	 */

	// Langue Française
	"fr-reservation-asking-message" => "Bonjour :giver, vous avez une nouvelle réservation de :appliquant pour le trajet de :departure à :arrival le :date. Cliquer ici pour voir les détails de la demande.",

	// Langue Anglaise
	"en-reservation-asking-message" => "Hello :giver, you have a new reservation from :appliquant for the trip from :departure to :arrival on :date. Click here to view the details of the request.",


	/**
	 * ---------------------------------------------------------VALIDATION DES DEMANDES D'INTÉGRATION AUX TRAJET---------------------------------------------------------
	 */

	// Langue Française
	"fr-reservation-confirm-message" => "Bonjour :appliquant, votre réservation de trajet :type à pour l'activité :activity du :date a été :status par :giver.", // Cliquer ici pour prendre contact.

	// Langue Anglaise
	"en-reservation-confirm-message" => "Hello :appliquant, your :type's ride booking for the activity :activity on :date has been :status by :giver.", // Click here to get in touch.

	/**
	 * ---------------------------------------------------------ANNULATION D'INTÉGRATION À UN TRAJET---------------------------------------------------------
	 */

	// Français
	"fr-canceling-reservation-message-body" => "Retrait de :appliquant",
	"fr-canceling-reservation-message-content" => "bonjour :initiator, :appliquant s'est :retired du trajet :type de l'activité :activity du :date",

	// Anglais
	"en-canceling-reservation-message-body" => "Withdrawal of :appliquant",
	"en-canceling-reservation-message-content" => "Hello :initiator, :appliquant has :retired from the :type ride of the :activity activity on :date"

];
