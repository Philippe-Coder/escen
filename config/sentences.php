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
	"fr-account-verified-notification-content" => "Nous sommes ravis de te compter parmi nous. Que cette application soit pour toi un moyen pratique et agréable de voyager en toute fraternité. Nous prions que chaque trajet soit béni et
		que tu puisses rencontrer des personnes formidables au service de notre Seigneur. Si vous avez besoin d'aide ou si vous
		souhaitez en savoir plus sur le fonctionnement de l'application, n'hésiter pas à nous contacter. Ensemble, avançons
		sur la route de la foi !",
	"fr-account-verified-notification-title" => "Bienvenue sur notre plateforme de covoiturage, cher frère en Christ !",
	"fr-account-suspended-notification-title" => "Validation d'identité suspendue",

	"fr-account-suspended-notification-content" => "<p>
		La validation de votre compte a été suspendue pour les motifs suivants :
    <p><strong>:motif</strong></p>Nous vous invitons à nous contacter pour toute aide ou information supplémentaire. Merci pour votre
    compréhension.
</p>",

	// Langue Anglaise
	"en-account-unValidation-confirm-message" => "This action will prevent the account from being created, and the user will receive a notification informing them that their request has been rejected.",
	"en-account-verified-notification-content" => "We are thrilled to have you with us. May this app be a practical and
		enjoyable way for you to travel in fellowship. We pray that each journey is blessed, and that you meet wonderful people
	  serving our Lord. If you need any help or want to know more about how the app works, don’t hesitate to contact us.
		Together, let’s move forward on the path of faith!",
	"en-account-verified-notification-title" => "Welcome to our carpooling platform, dear brother in Christ!",
	"en-account-suspended-notification-title" => "The validation of your account has been suspended",
	"en-account-suspended-notification-content" => "The validation of your account has been suspended for the following reasons:
	<p><strong>:motif</strong></p>.
	Please feel free to contact us for any assistance or additional information. Thank you for your understanding.",


	/**
	 * --------------------------------------------------------- VALIDATION DES PIECES D"UNE AUTO ---------------------------------------------------------
	 */

	// Langue Française
	"fr-vehicle-validation-confirm-message" => "Ce véhicule sera automatique ajouter à la flotte de véhicules pouvant effectuer leurs trajets.",
	"fr-vehicle-verified-notification-title" => "Certification des pièces automobiles validé avec succès",
	"fr-vehicle-verified-notification-content" => "Votre véhicule <strong>:vehicleData</strong> dispose désormais de toutes les
 pièces valides requises. <br> Vous pouvez commencer à proposer des trajets en toute tranquillité.
  <br> Que Dieu vous bénisse.",
	"fr-vehicle-suspended-notification-title" => "Validation de véhicule suspendue",
	"fr-vehicle-suspended-notification-content" => "<p>
		La validation des pièces de votre véhicule <strong>:vehicleData</strong> a été suspendue pour le motif suivant : <br><strong>:motif</strong></br>
		Nous vous invitons à mettre à jour les papiers que vous avez fournis ou nous contacter pour toute aide ou information
		supplémentaire. Merci pour votre compréhension.
		</p>",
	"fr-vehicle-partial-validation-confirm-message" => "Voulez-vous vraiment valider la <strong>:paper</strong> de ce véhicule ?",
	"fr-vehicle-partial-unValidation-confirm-message" => "Voulez-vous vraiment invalider la <strong>:paper</strong> de ce véhicule ?",

	// Langue Anglaise
	"en-vehicle-validation-confirm-message" => "This vehicle will be automatically added to the fleet of vehicles able to perform their routes.",
	"en-vehicle-verified-notification-title" => "Vehicle parts certification successfully validated",
	"en-vehicle-verified-notification-content" => "Your vehicle <strong>:vehicleData</strong> now has all the required valid parts. <br>
You can start offering rides with peace of mind. <br>
May God bless you.",
	"en-vehicle-suspended-notification-title" => "The validation of your vehicle has been suspended",
	"en-vehicle-suspended-notification-content" => "<p>
		The validation of the documents for your vehicle <strong>:vehicleData</strong> has been suspended for the following reason:
		<br><strong>:motif</strong></br>
		We invite you to update the documents you have provided or contact us for any help or further information.
		Thank you for your understanding.
		</p>",
	"en-vehicle-partial-validation-confirm-message" => "Do you really want to validate the <strong>:paper</strong> of this vehicle?",
	"en-vehicle-partial-unValidation-confirm-message" => "Do you really want to invalidate the <strong>:paper</strong> of this vehicle?",


	/**
	 * ---------------------------------------------------------SOUMISSION DES DEMANDES D'INTÉGRATION AUX TRAJET---------------------------------------------------------
	 */

	// Langue Française
	"fr-reservation-asking-message" => "<p style='text-align: justify'>
			Bonjour :giver, vous avez une nouvelle réservation pour <b>:places places</b> de la part de <b>:appliquant</b> pour le trajet <b>:type</b> pour l'activité <b>:activity</b> du <b>:date</b>.
			</p>",

	// Langue Anglaise
	"en-reservation-asking-message" => "<p>
		Hello :giver, you have a new reservation for <b>:places places</b> from <b>:appliquant</b> for the trip <b>:type</b> for the activity <b>:activity</b> on <b>:date</b>.
		</p>",


	/**
	 * ---------------------------------------------------------VALIDATION DES DEMANDES D'INTÉGRATION AUX TRAJET---------------------------------------------------------
	 */

	// Langue Française
	"fr-reservation-confirm-message" => "<p>
		Bonjour :appliquant, votre réservation de trajet :type pour l'activité <b>:activity</b> du :date a été :status par :giver.
		</p>", // Cliquer ici pour prendre contact.

	// Langue Anglaise
	"en-reservation-confirm-message" => "<p>
		Hello :appliquant, your :type's ride booking for the activity <b>:activity</b> on :date has been :status by :giver.
		</p>", // Click here to get in touch.

	"fr-reservation-rejection-reason" => "Le motif est le suivant: <p>:reason</p>",
	"en-reservation-rejection-reason" => "The reason is: <p>:reason</p>",

	/**
	 * ---------------------------------------------------------ANNULATION D'INTÉGRATION À UN TRAJET---------------------------------------------------------
	 */

	// Français
	"fr-canceling-reservation-message-body" => "Retrait de :appliquant",
	"fr-canceling-reservation-message-content" => "
		<p>bonjour :initiator, :appliquant s'est <p>:retired</p> du trajet :type de l'activité <span style='text-decoration: underline'>:activity</span> du :date</p>
	",

	// Anglais
	"en-canceling-reservation-message-body" => "Withdrawal of :appliquant",
	"en-canceling-reservation-message-content" => "<p>Hello :initiator, :appliquant has <p>:retired</p> from the :type ride of the <span style='text-decoration: underline'>:activity</span> activity on :date</p>",


	/**
	 * ---------------------------------------------------------mail de création d'un compte admin---------------------------------------------------------
	 */
	// Anglais
	"en-admin-account-creating-mail" => "
			We are pleased to inform you that your administrator account has been successfully created on the carpooling application.
			You can now access the management interface and carry out your administrative tasks. <br>

			Here are your login credentials:
			<ul>
			    <li>Email: :email</li>
			    <li>Default password: :password</li>
			    <li>Login link: <a href=':login-url'>:login-url</a></li>
			</ul> <br>

			We recommend that you log in as soon as possible and change your password to secure your account.
			<h3>How to change your password:</h3>
			<ol>
			    <li>Log in to your account using the information above.</li>
			    <li>Click on your profile at the top right of the interface.</li>
			    <li>Select \"Change Password\" and follow the instructions.</li>
			</ol>

			<p>If you have any questions or encounter difficulties when logging in, feel free to contact us
			at <a href='mailto::support-mail' style='color: #6610f2; text-decoration: none;'>:support-mail</a>
			or by phone at <a href='tel::support-phone' style='color: #6610f2; text-decoration: none;'><strong>:support-phone</strong></a>.</p>

			<p>Thank you for being part of the team, and we look forward to working with you on this carpooling project.</p>",

	// Français
	"fr-admin-account-creating-mail" => "
				Nous sommes ravis de vous informer que votre compte administrateur a été créé avec succès sur l'application de covoiturage.
				Vous pourrez désormais accéder à l'interface de gestion et effectuer vos tâches administratives. <br>

				Voici vos identifiants de connexion :
				<ul>
					<li>E-mail : :email</li>
			    <li>Mot de passe par défaut : :password</li>
			    <li>Lien de connexion: <a href=':login-url'>:login-url</a></li>
				</ul> <br>

				Nous vous recommandons de vous connecter dès que possible et de changer votre mot de passe afin de sécuriser votre compte.
				<h3>Comment changer votre mot de passe :</h3>
        <ol>
            <li>Connectez-vous à votre compte à l'aide des informations ci-dessus.</li>
            <li>Cliquez sur votre profil en haut à droite de l'interface.</li>
            <li>Sélectionnez \"Changer de mot de passe\" et suivez les instructions.</li>
        </ol>

        <p>Si vous avez des questions ou rencontrez des difficultés lors de la connexion, n'hésitez pas à nous contacter
        sur <a href='mailto::support-mail' style='color: #6610f2; text-decoration: none;'>:support-mail</a>
        ou par téléphone au <a href='tel::support-phone' style='color: #6610f2; text-decoration: none;'><strong>:support-phone</strong></a>.</p>

        <p>Merci de faire partie de l'équipe et au plaisir de collaborer avec vous sur ce projet de covoiturage.</p>",


	/**
	 * ---------------------------------------------------------mail de réinitialisation de mot de passe---------------------------------------------------------
	 */

	"fr-user-password-reset-link-message" => "
	    <p>Nous avons reçu une demande de réinitialisation de votre mot de passe pour votre compte sur <strong>:appName</strong>.
	     Si vous avez fait cette demande, veuillez cliquer sur le lien ci-dessous pour réinitialiser votre mot de passe :</p>

	    <p style='text-align: center;'>
	        <a href=':url' style='display: inline-block; background-color: #6610f2; color: #ffffff; padding: 10px 20px;
	        	text-decoration: none; border-radius: 5px; font-weight: bold;'>Réinitialiser mon mot de passe</a>
	    </p>

	    <p><strong>Remarque :</strong> Ce lien est valable pour les 60 prochaines minutes. Si vous n'avez pas demandé de
	    réinitialisation de mot de passe, veuillez ignorer cet e-mail ou nous contacter immédiatement.</p>

	    <p>Pour assurer la sécurité de votre compte, nous vous recommandons de choisir un mot de passe fort et de ne pas le partager avec d'autres personnes.</p>

	    <p>Si vous avez des questions ou avez besoin d'assistance supplémentaire, n'hésitez pas à nous contacter à
	    <a href='mailto::support-mail' style='color: #6610f2; text-decoration: none;'>:support-mail</a>
	    ou par téléphone au <a href='tel::support-phone' style='color: #6610f2; text-decoration: none;'><strong>:support-phone</strong></a>.</p>
    ",


	"en-user-password-reset-link-message" => "<p>We have received a request to reset the password for your account on
			<strong>:appName</strong>. If you made this request, please click the link below to reset your password:</p>

			<p style='text-align: center;'>
			    <a href=':url' style='display: inline-block; background-color: #6610f2; color: #ffffff; padding: 10px 20px;
			    text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset my password</a>
			</p>

			<strong>Note:</strong> This link is valid for the next 60 minutes. If you did not request a password reset, please ignore this email or contact us immediately.

			To ensure the security of your account, we recommend choosing a strong password and not sharing it with others.

			If you have any questions or need further assistance, feel free to contact us at
			<a href='mailto::support-mail' style='color: #6610f2; text-decoration: none;'>:support-mail</a>
			or by phone at <a href='tel::support-phone' style='color: #6610f2; text-decoration: none;'><strong>:support-phone</strong></a>.",


	"en-user-password-reset-bottom-link" => "If you're having trouble clicking the \"Reset My Password\" button, copy and
		paste the URL below into your web browser: <a href=':url' style='color: #6610f2; '>:url</a>",


	"fr-user-password-reset-bottom-link" => "Si vous avez des difficultés à cliquer sur le bouton \"Réinitialiser mon mot
		de passe\", copiez et collez l'URL ci-dessous dans votre navigateur web : <a href=':url' style='color: #6610f2;'>:url</a>",


	/**
	 * ---------------------------------------------------------Notification de demande de validation d'un nouveau compte---------------------------------------------------------
	 */

	"fr-new-account-to-validate" => "Bonjour; nouvelle demande de vérification de compte de la part de :fullName. Cliquez sur le bouton ci-dessous pour procéder au traitement.",
	"en-new-account-to-validate" => "Hello; new account verification request from :fullName. Click the button below to proceed with the processing.",


	/**
	 * ---------------------------------------------------------Notification de demande de validation d'un nouveau compte---------------------------------------------------------
	 */

	"fr-new-vehicle-to-validate" => "Bonjour; nouvelle demande de validation de pièces de véhicule de la part de :fullName. Cliquez sur le bouton ci-dessous pour procéder au traitement.",
	"en-new-vehicle-to-validate" => "Hello; new vehicle document validation request from :fullName. Click the button below to proceed with the process.",


	/**
	 * ---------------------------------------------------------Notification de création d'une nouvelle activité---------------------------------------------------------
	 */

	"fr-new-activity-scheduled" => "<p style='text-align: justify'>Bonjour :fullName, l'activité <strong>:activity</strong> concernant particulièrement votre :source vient d'être programmée pour la date du <b>:date</b>.</p>",
	"en-new-activity-scheduled" => "<p style='text-align: justify'>Hello :fullName, the activity <strong>:activity</strong> specifically concerning your :source has just been scheduled for the date of <b>:date</b>.</p>",


	/**
	 * ---------------------------------------------------------Notification d'annulation d'une activité---------------------------------------------------------
	 */

	'fr-activity-canceled' => "<p style='text-align: justify'>
		Chers membres :source <strong>:name</strong>, <br> Nous vous informons avec regret que l’activité <strong>:activity</strong> prévue dans le cadre du programme <strong>:program</strong> pour le :date a été annulée.</p>
		<p>Nous comprenons que cette annulation puisse causer des désagréments, et nous vous remercions pour votre compréhension.</p>
		<p>En cas de questions ou si vous avez besoin de plus de précisions, n’hésitez pas à nous contacter.</p>
		<strong>Fraternellement</strong>",
	'en-activity-canceled' => "
		<p style='text-align: justify'>
		Dear members :source <strong>:name</strong>, <br> We regret to inform you that the <strong>:activity</strong> activity planned as part of the <strong>:program</strong> program for :date has been canceled.</p>
		<p>We understand that this cancellation may cause inconvenience, and we thank you for your understanding.</p>
		<p>If you have any questions or require further information, please do not hesitate to contact us.</p>
		<strong>Brotherly</strong>
	",


	/**
	 * ---------------------------------------------------------SUPPRESSION OU ANNULATION D'UN TRAJET---------------------------------------------------------
	 */

	"fr-trip-deleting-or-canceling" => "Bonjour :appliquant, :initiator vient <b>d'annuler</b> son trajet <b>:type</b> pour l'activité :activity initialement prévu pour le <b>:date.</b>",

	"en-trip-deleting-or-canceling" => "Hello :applicant, :initiator has just <b>cancelled</b> its journey <b>:type</b> for activity :activity initially planned for <b>:date</b>.",

	/**
	 * ---------------------------------------------------------SUSPENSION D'UNE VÉHICULE SUITE À L'EXPIRATION D'UNE PIÉCE---------------------------------------------------------
	 */

	"fr-vehicle-disabled" => "
	Bonjour :fullName, <b>:paper</b> de votre véhicule <b>:vehicle</b> vient de s'expirer. Votre véhicle est donc retiré de la flotte jusqu'au renouvellement de la pièce.
	",

	"en-vehicle-disabled" => "
	Hello :fullName, <b>:paper</b> of your vehicle <b>:vehicle</b> has just expired. Your vehicle is therefore removed from the fleet until the part is renewed.
	",


	/**
	 * ---------------------------------------------------------Invitation à aller noter un conducteur---------------------------------------------------------
	 */

	"fr-rate-initiator" => "
	Bonjour :appliquant, veuillez évaluer le trajet que vous venez de terminer en compagnie de :initiator.
	",

	"en-rate-initiator" => "
	Hello :appliquant, please rate the trip you just completed with :initiator.
	",


	/**
	 * ---------------------------------------------------------Invitation à aller noter un conducteur---------------------------------------------------------
	 */

	"fr-appliquant-has-been-accepted" => "
	Bonjour :initiator, :appliquant vient d'être accepté(e) sur un autre trajet pour l'activité :activity. Merci pour votre disponibilité.
	",

	"en-appliquant-has-been-accepted" => "Hello :initiator, :appliquant has just been accepted on another trip for the activity :activity. Thank you for your availability.",


	/**
	 * ---------------------------------------------------------Initiation de la procédure de suppression de compte---------------------------------------------------------
	 */

	"fr-init-account-deleting" => "Bonjour :initiator, votre demande de suppression de compte a été lancée. Toutes vos données seront effacées dans 30 jours. Vous pouvez encore annuler cette action en vous reconnectant d'ici là.",

	"en-init-account-deleting" => "Hello: initiator, your account deletion request has been initiated. All your data will be deleted in 30 days. You can still undo this action by reconnecting between now and then.",


	/**
	 * ---------------------------------------------------------Annulation de la procédure de suppression de compte---------------------------------------------------------
	 */

	'fr-cancel-account-deleting' => "Bonjour :initiator, votre demande de suppression de compte a bien été annulée. Votre compte et vos données resteront inchangés. N’hésitez pas à nous contacter pour toute autre assistance.",

	'en-cancel-account-deleting' => 'Hello :initiator, your account deletion request has been successfully canceled. Your account and data will remain unchanged. Feel free to contact us if you need any further assistance.',

	/**
	 * ---------------------------------------------------------Politique de gestion des demandes de suppression des comptes---------------------------------------------------------
	 */


	/**
	 * ---------------------------------------------------------Enregistrement des pièces d'identité---------------------------------------------------------
	 */

	'fr-papers-registered-successfully' => "Bonjour :user, vos pièces d’identité ont bien été enregistrées. Notre équipe les examinera dans les plus brefs délais. Vous serez notifié dès qu’une décision sera prise.",

	'en-papers-registered-successfully' => 'Hello :user, your ID documents have been successfully recorded. Our team will review them as soon as possible. You will be notified once a decision is made.',

	/**
	 * ---------------------------------------------------------Politique de gestion des demandes de suppression des comptes---------------------------------------------------------
	 */

	'fr-paragraph-1' => "Chez ICC-Covoiturage, nous nous engageons à protéger la confidentialité et la sécurité de vos données. Si vous
			souhaitez supprimer votre compte, veuillez suivre les instructions ci-dessous. Notez que cette action est soumise
			à un délai d'attente de 30 jours pendant lequel vous pouvez annuler la demande. Passé ce délai, la suppression de
			votre compte sera définitive et irréversible.",

	'en-paragraph-1' => "At ICC-Covoiturage, we are committed to protecting the confidentiality and security of your data. If you
			would like to delete your account, please follow the instructions below. Note that this action is subject
			has a waiting period of 30 days during which you can cancel the request. After this period, the deletion of
			your account will be final and irreversible.",

	'fr-paragraph-2' => "Si aucune action n'est prise pour annuler la demande de suppression, les données suivantes seront définitivement
			effacées :",

	'en-paragraph-2' => "If no action is taken to cancel the deletion request, the following data will be permanently deleted:",

	'fr-paragraph-3' => "Pour toute question concernant la suppression de votre compte ou si vous rencontrez des difficultés, veuillez nous contacter à",
	'en-paragraph-3' => "If you have any questions regarding deleting your account or if you are experiencing any difficulties, please contact us contact at",

	'fr-paragraph-4' => "Nous vous remercions d'avoir utilisé ICC-Covoiturage et espérons pouvoir répondre à vos besoins à l'avenir.",
	'en-paragraph-4' => "We thank you for using ICC-Carpooling and hope to meet your needs in the future.",


	/**
	 * --------------------------------------------------------- Trajets annulés à cause de l'annulation de l'activité ---------------------------------------------------------
	 */
	'fr-trip-cancelled-by-activity-for-appliquant' => "Le trajet lié à l’activité :activity (:startDateTime) est annulé car l’activité a été annulée.
	Merci pour votre compréhension",

	'en-trip-cancelled-by-activity-for-appliquant' => "The trip linked to activity :activity (:startDateTime) is canceled because the activity has been canceled.
	Thank you for your understanding.",

	'fr-trip-cancelled-by-activity-for-initiator' => 'Votre trajet lié à l’activité :activity (:startDateTime) est annulé car l’activité a été annulée.
	Merci pour votre compréhension',

	'en-trip-cancelled-by-activity-for-initiator' => 'Your trip linked to activity :activity (:startDateTime) is canceled because the activity has been canceled.
	Thank you for your understanding.',


	/**
	 * --------------------------------------------------------- Alerte d'annulation d'une activité ---------------------------------------------------------
	 */
	'fr-activity-cancelling-alert' => "Êtes-vous sûr de vouloir annuler cette activité ? Cette action est <strong>irréversible</strong>,
						toutes les personnes concernées seront <strong>immédiatement notifiées</strong>, et tous les trajets liés
						seront automatiquement annulés.",

	'en-activity-cancelling-alert' => "Are you sure you want to cancel this activity? This action is <strong>irreversible</strong>.
		All affected parties will be <strong>immediately notified</strong>, and all related trips
		will be automatically canceled.",


	/**
	 * --------------------------------------------------------- Alerte de lancement automatique d'un trajet ---------------------------------------------------------
	 */
	'fr-trip-auto-launch' => "Votre trajet :type prévu à :date pour l'activité :activity vient d'être lancé. <br> <strong>Ps: 121.8</strong>",

	'en-trip-auto-launch' => "Your trip :type planned for :date for the activity :activity has just been launched. <br> <strong>Ps: 121.8</strong>",


	/**
	 * --------------------------------------------------------- Nomination d'un pilote de famille d'impact ---------------------------------------------------------
	 */
	'fr-impact-family-new-pilot' => "Bienvenue sur l'application Covoiturage ICC Togo – Votre rôle de Pilote de Famille",
	'en-impact-family-new-pilot' => "Welcome to the ICC Togo Carpooling App – You are now an Impact Family Pilot.",


	/**
	 * --------------------------------------------------------- Nomination d'un hôte de famille d'impact ---------------------------------------------------------
	 */
	'fr-impact-family-new-host' => "Bienvenue sur l'application Covoiturage ICC Togo – Vous êtes maintenant Hôte de Famille d'Impact",
	'en-impact-family-new-host' => "Welcome to the ICC Togo Carpooling App – You are now an Impact Family Host.",


	/**
	 * --------------------------------------------------------- Activation du compte Responsable d'un département ---------------------------------------------------------
	 */
	'fr-department-new-respo' => "Activation de votre compte Responsable de Département – Application ICC",
	'en-department-new-respo' => "Your Department Leader Account Has Been Activated – ICC Application.",


	/**
	 * --------------------------------------------------------- Mise à jour du role utilisateur ---------------------------------------------------------
	 */
	'fr-update-role-assign' => "Mise à jour de votre rôle – Vous avez été assigné(e) en tant que ",
	'en-update-role-assign' => "Role Update – You have been assigned as ",


	/**
	 * --------------------------------------------------------- Aucune église n'est liée à l'utilisateur ---------------------------------------------------------
	 */
	'fr-admin-doesnt-have-church' => "Vous semblez n'être lié à aucun campus.  <br> Veuillez contacter notre
			<a href='mailto::support-mail'><strong>service support</strong></a> ou nous joindre sur le <a href='tel::support-phone'><strong>:support-phone</strong>
			</a> dans les plus brefs délais afin de résoudre ce désagrément. <br> Merci pour votre compréhension.",
	'en-admin-doesnt-have-church' => "You don't appear to be affiliated with any campus.  <br> Please contact our
			<a href='mailto::support-mail'><strong>support service</strong></a> or reach us at <a href='tel::support-phone'><strong>:support-phone</strong>
			</a> as soon as possible to resolve this inconvenience. <br> Thank you for your understanding.",


	/**
	 * --------------------------------------------------------- Compte utilisateur créé avec succès ---------------------------------------------------------
	 */
	'fr-account-created-successfully' => "
			<p>Bienvenue sur l’application ICC Covoiturage ! Votre inscription a bien été prise en compte. Vous êtes rattaché(e) à l’église locale <strong>:church</strong> :department_section :impact_family_section.</p>
			<p>Pour profiter pleinement de l'application, complétez votre profil, activez les notifications et suivez les étapes de certification pour accéder à toutes les fonctionnalités.</p>
		",
	'en-account-created-successfully' => "
			<p>Welcome to the ICC Carpooling app! Your registration has been successfully processed. You are now linked to the local church <strong>:church</strong> :department_section :impact_family_section.</p>
			<p>To get the most out of the app, please complete your profile, enable notifications, and follow the certification steps to access all features.</p>
	",


	/**
	 * --------------------------------------------------------- Nouvelle connexion détectée ---------------------------------------------------------
	 */
	'fr-new-connection-detected' => "
			<p>Une connexion vient d’être établie depuis l’appareil <strong>:brand</strong> <strong>:model</strong>. <br>
			Si vous ne reconnaissez pas cet appareil, veuillez sécuriser votre compte immédiatement.</p>",
	'en-new-connection-detected' => "
			<p>A connection has just been established from the device <strong>:brand</strong> <strong>:model</strong>. <br>
			If you do not recognize this device, please secure your account immediately. </p>",

	/**
	 * --------------------------------------------------------- Nouvelle connexion détectée ---------------------------------------------------------
	 */
	'fr-vehicle-updated-notification' => "
			<p>Votre véhicule <strong>:data</strong> vient d’être mis à jour avec de nouveaux documents. Il ne sera à nouveau disponible pour le covoiturage
			qu’après validation par notre équipe. Vous recevrez un retour dans les plus brefs délais.</p>",
	'en-vehicle-updated-notification' => "
			<p>Your vehicle <strong>:data</strong> has just been updated with new documents. It will only be available again for carpooling
			after validation by our team. You will receive feedback as soon as possible.</p>",


	/**
	 * --------------------------------------------------------- Password confirm ---------------------------------------------------------
	 */
	'fr-password-confirm' => "Ceci est une zone sécurisée de l'application. <br> Veuillez confirmer votre mot de passe avant de continuer.",
	'en-password-confirm' => "This is a secure area of the app. <br> Please confirm your password before continuing.",


	/**
	 * --------------------------------------------------------- Password confirm ---------------------------------------------------------
	 */
	'fr-vehicle-paper-verified-notification-content' => "La <strong>:paper</strong> de votre véhicule <strong>:vehicle</strong> vient d'être validée avec succès.",
	'en-vehicle-paper-verified-notification-content' => "The <strong>:paper</strong> of your <strong>:vehicle</strong> vehicle has just been successfully validated.",

	/**
	 * --------------------------------------------------------- Password confirm ---------------------------------------------------------
	 */
	'fr-vehicle-paper-unverified-notification-content' => "La <strong>:paper</strong> de votre véhicule <strong>:vehicle</strong> n'a pas passé la validation. <br>
		Voici le motif énoncé : <strong>:reason</strong>. <br> Nous vous invitons à corriger cette situation en soumettant une nouvelle version conforme dès que possible. <br>
		Pour toute question ou assistance, n’hésitez pas à nous contacter.",
	'en-vehicle-paper-unverified-notification-content' => "The <strong>:paper</strong> of your <strong>:vehicle</strong> vehicle has not passed validation. <br>
		The reason given is: <strong>:reason</strong>. <br> We encourage you to correct this situation by submitting a new, compliant version as soon as possible. <br>
		For any questions or assistance, please do not hesitate to contact us.",

	/**
	 * --------------------------------------------------------- Missing private and public key ---------------------------------------------------------
	 */
	'fr-missing-private-and-public-key' => "Oups ! Il manque quelques infos importantes pour sécuriser votre compte. On vous laisse compléter ça pour terminer votre inscription.",
	'en-missing-private-and-public-key' => "Oops ! Some important information is missing to secure your account. We let you complete it to finish your registration.",




];
