@php use App\Models\Setting; @endphp
<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8"/>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	<!--[if !mso]><!-- -->
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<!--<![endif]-->
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<meta name="format-detection" content="telephone=no, date=no, address=no, email=no"/>
	<meta name="x-apple-disable-message-reformatting"/>
	<link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans:ital,wght@0,400;0,400;0,500;0,600;0,700"
				rel="stylesheet"/>
	<title>ICC - NEWS LETTER</title>
	<style>
		html, body {
			margin: 0 !important;
			padding: 0 !important;
			min-height: 100% !important;
			width: 100% !important;
			-webkit-font-smoothing: antialiased;
		}

		* {
			-ms-text-size-adjust: 100%;
		}

		#outlook a {
			padding: 0;
		}

		.ReadMsgBody, .ExternalClass {
			width: 100%;
		}

		.ExternalClass, .ExternalClass p, .ExternalClass td, .ExternalClass div, .ExternalClass span, .ExternalClass font {
			line-height: 100%;
		}

		table, td, th {
			mso-table-lspace: 0 !important;
			mso-table-rspace: 0 !important;
			border-collapse: collapse;
		}

		u + .body table, u + .body td, u + .body th {
			will-change: transform;
		}

		body, td, th, p, div, li, a, span {
			-webkit-text-size-adjust: 100%;
			-ms-text-size-adjust: 100%;
			mso-line-height-rule: exactly;
		}

		img {
			border: 0;
			outline: 0;
			line-height: 100%;
			text-decoration: none;
			-ms-interpolation-mode: bicubic;
		}

		a[x-apple-data-detectors] {
			color: inherit !important;
			text-decoration: none !important;
		}

		.body .pc-project-body {
			background-color: transparent !important;
		}


		@media (min-width: 621px) {
			.pc-lg-hide {
				display: none;
			}

			.pc-lg-bg-img-hide {
				background-image: none !important;
			}
		}
	</style>
	<style>
		@media (max-width: 620px) {
			.pc-project-body {
				min-width: 0px !important;
			}

			.pc-project-container {
				width: 100% !important;
			}

			.pc-sm-hide, .pc-w620-gridCollapsed-1 > tbody > tr > .pc-sm-hide {
				display: none !important;
			}

			.pc-sm-bg-img-hide {
				background-image: none !important;
			}

			.pc-w620-padding-0-0-0-0 {
				padding: 0px 0px 0px 0px !important;
			}

			table.pc-w620-spacing-0-0-214-0 {
				margin: 0px 0px 214px 0px !important;
			}

			td.pc-w620-spacing-0-0-214-0, th.pc-w620-spacing-0-0-214-0 {
				margin: 0 !important;
				padding: 0px 0px 214px 0px !important;
			}

			.pc-w620-padding-35-35-35-35 {
				padding: 35px 35px 35px 35px !important;
			}

			.pc-w620-radius-none {
				border-radius: 0px !important;
			}

			.pc-w620-itemsSpacings-12-0 {
				padding-left: 6px !important;
				padding-right: 6px !important;
				padding-top: 0px !important;
				padding-bottom: 0px !important;
			}

			.pc-w620-valign-top {
				vertical-align: top !important;
			}

			td.pc-w620-halign-left, th.pc-w620-halign-left {
				text-align: left !important;
			}

			table.pc-w620-halign-left {
				float: none !important;
				margin-right: auto !important;
				margin-left: 0 !important;
			}

			img.pc-w620-halign-left {
				margin-right: auto !important;
				margin-left: 0 !important;
			}

			.pc-w620-width-2 {
				width: 2px !important;
			}

			img.pc-w620-width-2-min {
				min-width: 2px !important;
			}

			.pc-w620-height-238 {
				height: 238px !important;
			}

			div.pc-w620-align-left, th.pc-w620-align-left, a.pc-w620-align-left, td.pc-w620-align-left {
				text-align: left !important;
				text-align-last: left !important;
			}

			table.pc-w620-align-left {
				float: none !important;
				margin-right: auto !important;
				margin-left: 0 !important;
			}

			img.pc-w620-align-left {
				margin-right: auto !important;
				margin-left: 0 !important;
			}

			.pc-w620-text-align-left {
				text-align: left !important;
				text-align-last: left !important;
			}

			.pc-w620-font-size-14px {
				font-size: 14px !important;
			}

			.pc-w620-padding-24-32-24-32 {
				padding: 24px 32px 24px 32px !important;
			}

			table.pc-w620-spacing-0-0-0-0 {
				margin: 0px 0px 0px 0px !important;
			}

			td.pc-w620-spacing-0-0-0-0, th.pc-w620-spacing-0-0-0-0 {
				margin: 0 !important;
				padding: 0px 0px 0px 0px !important;
			}

			table.pc-w620-spacing-0-0-16-0 {
				margin: 0px 0px 16px 0px !important;
			}

			td.pc-w620-spacing-0-0-16-0, th.pc-w620-spacing-0-0-16-0 {
				margin: 0 !important;
				padding: 0px 0px 16px 0px !important;
			}

			.pc-w620-itemsSpacings-0-30 {
				padding-left: 0px !important;
				padding-right: 0px !important;
				padding-top: 15px !important;
				padding-bottom: 15px !important;
			}

			.pc-w620-padding-20-20-20-20 {
				padding: 20px 20px 20px 20px !important;
			}

			.pc-w620-itemsSpacings-8-30 {
				padding-left: 4px !important;
				padding-right: 4px !important;
				padding-top: 15px !important;
				padding-bottom: 15px !important;
			}

			table.pc-w620-spacing-0-0-8-0 {
				margin: 0px 0px 8px 0px !important;
			}

			td.pc-w620-spacing-0-0-8-0, th.pc-w620-spacing-0-0-8-0 {
				margin: 0 !important;
				padding: 0px 0px 8px 0px !important;
			}

			.pc-w620-padding-32-16-0-16 {
				padding: 32px 16px 0px 16px !important;
			}

			.pc-w620-lineHeight-120pc {
				line-height: 120% !important;
			}

			table.pc-w620-spacing-0-0-24-0 {
				margin: 0px 0px 24px 0px !important;
			}

			td.pc-w620-spacing-0-0-24-0, th.pc-w620-spacing-0-0-24-0 {
				margin: 0 !important;
				padding: 0px 0px 24px 0px !important;
			}

			.pc-w620-fontSize-24px {
				font-size: 24px !important;
			}

			.pc-w620-itemsSpacings-12-16 {
				padding-left: 6px !important;
				padding-right: 6px !important;
				padding-top: 8px !important;
				padding-bottom: 8px !important;
			}

			td.pc-w620-halign-center, th.pc-w620-halign-center {
				text-align: center !important;
			}

			table.pc-w620-halign-center {
				float: none !important;
				margin-right: auto !important;
				margin-left: auto !important;
			}

			img.pc-w620-halign-center {
				margin-right: auto !important;
				margin-left: auto !important;
			}

			.pc-w620-width-fill {
				width: 100% !important;
			}

			.pc-w620-width-140 {
				width: 140px !important;
			}

			.pc-w620-height-auto {
				height: auto !important;
			}

			div.pc-w620-align-center, th.pc-w620-align-center, a.pc-w620-align-center, td.pc-w620-align-center {
				text-align: center !important;
				text-align-last: center !important;
			}

			table.pc-w620-align-center {
				float: none !important;
				margin-right: auto !important;
				margin-left: auto !important;
			}

			img.pc-w620-align-center {
				margin-right: auto !important;
				margin-left: auto !important;
			}

			.pc-w620-fontSize-14px {
				font-size: 14px !important;
			}

			div.pc-w620-textAlign-center, th.pc-w620-textAlign-center, a.pc-w620-textAlign-center, td.pc-w620-textAlign-center {
				text-align: center !important;
				text-align-last: center !important;
			}

			table.pc-w620-textAlign-center {
				float: none !important;
				margin-right: auto !important;
				margin-left: auto !important;
			}

			img.pc-w620-textAlign-center {
				margin-right: auto !important;
				margin-left: auto !important;
			}

			.pc-w620-padding-24-24-24-24 {
				padding: 24px 24px 24px 24px !important;
			}

			.pc-w620-itemsSpacings-0-20 {
				padding-left: 0px !important;
				padding-right: 0px !important;
				padding-top: 10px !important;
				padding-bottom: 10px !important;
			}

			table.pc-w620-spacing-0-0-20-0 {
				margin: 0px 0px 20px 0px !important;
			}

			td.pc-w620-spacing-0-0-20-0, th.pc-w620-spacing-0-0-20-0 {
				margin: 0 !important;
				padding: 0px 0px 20px 0px !important;
			}

			.pc-w620-valign-middle {
				vertical-align: middle !important;
			}

			td.pc-w620-halign-right, th.pc-w620-halign-right {
				text-align: right !important;
			}

			table.pc-w620-halign-right {
				float: none !important;
				margin-right: 0 !important;
				margin-left: auto !important;
			}

			img.pc-w620-halign-right {
				margin-right: 0 !important;
				margin-left: auto !important;
			}

			.pc-w620-itemsSpacings-10-0 {
				padding-left: 5px !important;
				padding-right: 5px !important;
				padding-top: 0px !important;
				padding-bottom: 0px !important;
			}

			.pc-w620-width-18 {
				width: 18px !important;
			}

			.pc-w620-itemsSpacings-4-0 {
				padding-left: 2px !important;
				padding-right: 2px !important;
				padding-top: 0px !important;
				padding-bottom: 0px !important;
			}

			.pc-w620-gridCollapsed-1 > tbody, .pc-w620-gridCollapsed-1 > tbody > tr, .pc-w620-gridCollapsed-1 > tr {
				display: inline-block !important;
			}

			.pc-w620-gridCollapsed-1.pc-width-fill > tbody, .pc-w620-gridCollapsed-1.pc-width-fill > tbody > tr, .pc-w620-gridCollapsed-1.pc-width-fill > tr {
				width: 100% !important;
			}

			.pc-w620-gridCollapsed-1.pc-w620-width-fill > tbody, .pc-w620-gridCollapsed-1.pc-w620-width-fill > tbody > tr, .pc-w620-gridCollapsed-1.pc-w620-width-fill > tr {
				width: 100% !important;
			}

			.pc-w620-gridCollapsed-1 > tbody > tr > td, .pc-w620-gridCollapsed-1 > tr > td {
				display: block !important;
				width: auto !important;
				padding-left: 0 !important;
				padding-right: 0 !important;
				margin-left: 0 !important;
			}

			.pc-w620-gridCollapsed-1.pc-width-fill > tbody > tr > td, .pc-w620-gridCollapsed-1.pc-width-fill > tr > td {
				width: 100% !important;
			}

			.pc-w620-gridCollapsed-1.pc-w620-width-fill > tbody > tr > td, .pc-w620-gridCollapsed-1.pc-w620-width-fill > tr > td {
				width: 100% !important;
			}

			.pc-w620-gridCollapsed-1 > tbody > .pc-grid-tr-first > .pc-grid-td-first, .pc-w620-gridCollapsed-1 > .pc-grid-tr-first > .pc-grid-td-first {
				padding-top: 0 !important;
			}

			.pc-w620-gridCollapsed-1 > tbody > .pc-grid-tr-last > .pc-grid-td-last, .pc-w620-gridCollapsed-1 > .pc-grid-tr-last > .pc-grid-td-last {
				padding-bottom: 0 !important;
			}

			.pc-w620-gridCollapsed-0 > tbody > .pc-grid-tr-first > td, .pc-w620-gridCollapsed-0 > .pc-grid-tr-first > td {
				padding-top: 0 !important;
			}

			.pc-w620-gridCollapsed-0 > tbody > .pc-grid-tr-last > td, .pc-w620-gridCollapsed-0 > .pc-grid-tr-last > td {
				padding-bottom: 0 !important;
			}

			.pc-w620-gridCollapsed-0 > tbody > tr > .pc-grid-td-first, .pc-w620-gridCollapsed-0 > tr > .pc-grid-td-first {
				padding-left: 0 !important;
			}

			.pc-w620-gridCollapsed-0 > tbody > tr > .pc-grid-td-last, .pc-w620-gridCollapsed-0 > tr > .pc-grid-td-last {
				padding-right: 0 !important;
			}

			.pc-w620-tableCollapsed-1 > tbody, .pc-w620-tableCollapsed-1 > tbody > tr, .pc-w620-tableCollapsed-1 > tr {
				display: block !important;
			}

			.pc-w620-tableCollapsed-1.pc-width-fill > tbody, .pc-w620-tableCollapsed-1.pc-width-fill > tbody > tr, .pc-w620-tableCollapsed-1.pc-width-fill > tr {
				width: 100% !important;
			}

			.pc-w620-tableCollapsed-1.pc-w620-width-fill > tbody, .pc-w620-tableCollapsed-1.pc-w620-width-fill > tbody > tr, .pc-w620-tableCollapsed-1.pc-w620-width-fill > tr {
				width: 100% !important;
			}

			.pc-w620-tableCollapsed-1 > tbody > tr > td, .pc-w620-tableCollapsed-1 > tr > td {
				display: block !important;
				width: auto !important;
			}

			.pc-w620-tableCollapsed-1.pc-width-fill > tbody > tr > td, .pc-w620-tableCollapsed-1.pc-width-fill > tr > td {
				width: 100% !important;
				box-sizing: border-box !important;
			}

			.pc-w620-tableCollapsed-1.pc-w620-width-fill > tbody > tr > td, .pc-w620-tableCollapsed-1.pc-w620-width-fill > tr > td {
				width: 100% !important;
				box-sizing: border-box !important;
			}
		}

		@media (max-width: 520px) {
			.pc-w520-padding-30-30-30-30 {
				padding: 30px 30px 30px 30px !important;
			}
		}
	</style>
	<!--[if !mso]><!-- -->
	<style>
		@font-face {
			font-family: 'Plus Jakarta Sans';
			font-style: normal;
			font-weight: 400;
			src: url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_qU79Qx_T.woff') format('woff'), url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_qU79Qx_V.woff2') format('woff2');
		}

		@font-face {
			font-family: 'Plus Jakarta Sans';
			font-style: normal;
			font-weight: 500;
			src: url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_m079Qx_T.woff') format('woff'), url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_m079Qx_V.woff2') format('woff2');
		}

		@font-face {
			font-family: 'Plus Jakarta Sans';
			font-style: normal;
			font-weight: 700;
			src: url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_Tkn9Qx_T.woff') format('woff'), url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_Tkn9Qx_V.woff2') format('woff2');
		}

		@font-face {
			font-family: 'Plus Jakarta Sans';
			font-style: normal;
			font-weight: 600;
			src: url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_d0n9Qx_T.woff') format('woff'), url('https://fonts.gstatic.com/s/plusjakartasans/v8/LDIbaomQNQcsA88c7O9yZ4KMCoOg4IA6-91aHEjcWuA_d0n9Qx_V.woff2') format('woff2');
		}
	</style>
	<!--<![endif]-->
	<!--[if mso]>
	<style type="text/css">
		.pc-font-alt {
			font-family: Arial, Helvetica, sans-serif !important;
		}
	</style>
	<![endif]-->
	<!--[if gte mso 9]>
	<xml>
		<o:OfficeDocumentSettings>
			<o:AllowPNG/>
			<o:PixelsPerInch>96</o:PixelsPerInch>
		</o:OfficeDocumentSettings>
	</xml>
	<![endif]-->
</head>

<body class="body pc-font-alt"
			style="width: 100% !important; min-height: 100% !important; margin: 0 !important; padding: 0 !important; font-weight: normal; color: #2D3A41; mso-line-height-rule: exactly; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; font-variant-ligatures: normal; text-rendering: optimizeLegibility; -moz-osx-font-smoothing: grayscale; background-color: #7b82ed;"
			bgcolor="#7b82ed">
<table class="pc-project-body" style="table-layout: fixed; width: 100%; min-width: 600px; background-color: #7b82ed;"
			 bgcolor="#7b82ed" border="0" cellspacing="0" cellpadding="0" role="presentation">
	<tr>
		<td align="center" valign="top" style="width:auto;">
			<table class="pc-project-container" align="center" style="width: 600px; max-width: 600px;" border="0"
						 cellpadding="0" cellspacing="0" role="presentation">
				<tr>
					<td class="pc-w620-padding-0-0-0-0" style="padding: 20px 0px 20px 0px;" align="left" valign="top">
						<table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
							<tr>
								<td valign="top">
									<table width="100%" border="0" cellspacing="0" cellpadding="0" role="presentation">
										<tr>
											<!--[if !gte mso 9]><!-- -->
											<td valign="top"
													class="pc-w620-radius-none pc-w520-padding-30-30-30-30 pc-w620-padding-35-35-35-35"
													style="background-image: url('{{asset("assets/images/mails/news-welcome-landing.jpg")}}'); background-size: cover; background-position: center; background-repeat: no-repeat; padding: 40px 40px 40px 64px; height: unset; background-color: #1B1B1B;"
													bgcolor="#1B1B1B" background="{{asset("assets/images/mails/news-welcome-landing.jpg")}}">
												<!--<![endif]-->
												<!--[if gte mso 9]>
												<td valign="top" class="pc-w620-radius-none" align="center"
														style="background-image: url('{{asset("assets/images/mails/news-welcome-landing.jpg")}}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-color: #1B1B1B; border-radius: 0px;"
														bgcolor="#1B1B1B" background="{{asset("assets/images/mails/news-welcome-landing.jpg")}}">
												<![endif]-->
												<!--[if gte mso 9]>
													 <v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width: 600px;">
															 <v:fill src="{{asset("assets/images/mails/news-welcome-landing.jpg")}}" color="#1B1B1B" type="frame" size="1,1" aspect="atleast" origin="0,0" position="0,0"/>
															 <v:textbox style="mso-fit-shape-to-text: true;" inset="0,0,0,0">
																	 <div style="font-size: 0; line-height: 0;">
																			 <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
																					 <tr>
																							 <td style="font-size: 14px; line-height: 1.5;" valign="top">
																									 <p style="margin:0;mso-hide:all"><o:p xmlns:o="urn:schemas-microsoft-com:office:office">&nbsp;</o:p></p>
																									 <table width="100%" border="0" cellspacing="0" cellpadding="0" role="presentation">
																											 <tr>
																													 <td colspan="3" height="40" style="line-height: 1px; font-size: 1px;">&nbsp;</td>
																											 </tr>
																											 <tr>
																													 <td width="40" valign="top" style="line-height: 1px; font-size: 1px;">&nbsp;</td>
																													 <td valign="top" align="left">
													 <![endif]-->
												<table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
													<tr>
														<td class="pc-w620-spacing-0-0-214-0" align="center" valign="top"
																style="padding: 0px 0px 405px 0px;">
															<table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
																<tr>
																	<td valign="top" class="pc-w620-padding-0-0-0-0" align="left">
																		<div class="pc-font-alt" style="text-decoration: none;">
																			<div
																				style="font-size: 48px;mso-line-height-alt:100%;line-height: 52.8px;text-align:left;text-align-last:left;color:#ffffff;font-style:normal;font-weight:600;letter-spacing:0px;">
																				<div><span
																						style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 110%;">Bienvenue dans la newsletter d’ICC Togo !</span>
																				</div>
																			</div>
																		</div>
																	</td>
																</tr>
															</table>
														</td>
													</tr>
												</table>
												<!--[if gte mso 9]>
																													 </td>
																													 <td width="64" style="line-height: 1px; font-size: 1px;" valign="top">&nbsp;</td>
																											 </tr>
																											 <tr>
																													 <td colspan="3" height="40" style="line-height: 1px; font-size: 1px;">&nbsp;</td>
																											 </tr>
																									 </table>
																							 </td>
																					 </tr>
																			 </table>
																	 </div>
																	 <p style="margin:0;mso-hide:all"><o:p xmlns:o="urn:schemas-microsoft-com:office:office">&nbsp;</o:p></p>
															 </v:textbox>
													 </v:rect>
													 <![endif]-->
											</td>
										</tr>
									</table>
								</td>
							</tr>
							<tr>
								<td valign="top">
									<table width="100%" border="0" cellspacing="0" cellpadding="0" role="presentation">
										<tr>
											<td class="pc-w620-spacing-0-0-0-0" width="100%" border="0" cellspacing="0" cellpadding="0"
													role="presentation">
												<table width="100%" border="0" cellspacing="0" cellpadding="0" role="presentation">
													<tr>
														<td valign="top" class="pc-w620-padding-24-32-24-32"
																style="padding: 40px 64px 40px 64px; height: unset; background-color: #ffffff;"
																bgcolor="#ffffff">
															<table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
																<tr>
																	<td class="pc-w620-valign-top pc-w620-halign-left" align="left">
																		<table class="pc-w620-halign-left" align="left" height="100%" border="0"
																					 cellpadding="0" cellspacing="0" role="presentation">
																			<tr>
																				<td valign="top">
																					<table class="pc-width-hug pc-w620-gridCollapsed-0 pc-w620-halign-left"
																								 height="100%" align="left" border="0" cellpadding="0" cellspacing="0"
																								 role="presentation">
																						<tr class="pc-grid-tr-first pc-grid-tr-last">
																							<td class="pc-grid-td-first pc-w620-itemsSpacings-12-0" valign="middle"
																									style="padding-top: 0px; padding-right: 10px; padding-bottom: 0px; padding-left: 0px;">
																								<table style="height: 100%;" border="0" cellpadding="0" cellspacing="0"
																											 role="presentation">
																									<tr>
																										<td class="pc-w620-halign-left pc-w620-valign-top" align="left"
																												valign="middle">
																											<table class="pc-w620-halign-left" align="left" width="100%"
																														 border="0" cellpadding="0" cellspacing="0"
																														 role="presentation">
																												<tr>
																													<td class="pc-w620-halign-left" align="left" valign="top"
																															style="line-height: 1;">
																														<table width="100%" border="0" cellpadding="0"
																																	 cellspacing="0" role="presentation">
																															<tr>
																																<td class="pc-w620-halign-left" align="left"
																																		valign="top">
																																	<img src="{{ asset("assets/images/mails/news-letters-side.png") }}"
																																			 class="pc-w620-width-2 pc-w620-height-238 pc-w620-align-left"
																																			 width="10" height="830" alt=""
																																			 style="display: block; outline: 0; line-height: 100%; -ms-interpolation-mode: bicubic; width: 10px; height: auto; max-width: 100%; border: 0;"/>
																																</td>
																															</tr>
																														</table>
																													</td>
																												</tr>
																											</table>
																										</td>
																									</tr>
																								</table>
																							</td>
																							<td class="pc-grid-td-last pc-w620-itemsSpacings-12-0" valign="middle"
																									style="padding-top: 0px; padding-right: 0px; padding-bottom: 0px; padding-left: 10px;">
																								<table style="width: 100%;" border="0" cellpadding="0" cellspacing="0"
																											 role="presentation">
																									<tr>
																										<td class="pc-w620-halign-left pc-w620-valign-top" align="left"
																												valign="middle">
																											<table class="pc-w620-halign-left" align="left" width="100%"
																														 border="0" cellpadding="0" cellspacing="0"
																														 role="presentation">
																												<tr>
																													<td class="pc-w620-halign-left" align="left" valign="top">
																														<table class="pc-w620-halign-left" align="left" border="0"
																																	 cellpadding="0" cellspacing="0" role="presentation">
																															<tr>
																																<td valign="top" style="padding: 0px 0px 12px 0px;">
																																	<table border="0" cellpadding="0" cellspacing="0"
																																				 role="presentation" width="100%">
																																		<tr>
																																			<td valign="top" align="left">
																																				<div class="pc-font-alt"
																																						 style="text-decoration: none;">
																																					<div
																																						style="font-size: 20px;mso-line-height-alt:100%;line-height: 34px;text-align:left;text-align-last:left;color:#9a9999;letter-spacing:0px;font-weight:700;font-style:normal;">
																																						<div class="pc-w620-text-align-left"><span
																																								style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">Bonjour ch</span><span
																																								style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">è</span><span
																																								style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">r.e,</span>
																																						</div>
																																					</div>
																																				</div>
																																			</td>
																																		</tr>
																																	</table>
																																</td>
																															</tr>
																														</table>
																													</td>
																												</tr>
																												<tr>
																													<td class="pc-w620-halign-left" align="left" valign="top">
																														<table border="0" cellpadding="0" cellspacing="0"
																																	 role="presentation" class="pc-w620-halign-left"
																																	 align="left">
																															<tr>
																																<td valign="top" align="left">
																																	<div class="pc-font-alt"
																																			 style="text-decoration: none;">
																																		<div
																																			style="font-size: 14px;mso-line-height-alt:100%;line-height: 23.8px;text-align:left;text-align-last:left;color:#121212;letter-spacing:0px;font-weight:400;font-style:normal;">
																																			<div class="pc-w620-text-align-left"><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;"
																																					class="pc-w620-font-size-14px">Nous </span><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">sommes ravis de vous compter parmi les abonnés à la newsletter d’</span><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-weight: 700;line-height: 170%;">Impact Centre Chrétien Togo !</span><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;"> </span><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">🎉</span>
																																			</div>
																																			<div style="line-height:170%;font-size:14px;">
																																				<br>
																																			</div>
																																			<div><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">Grâce à votre inscription, vous recevrez régulièrement des informations sur nos événements, enseignements, et activités pour grandir ensemble dans la foi.</span>
																																			</div>
																																			<div style="line-height:170%;font-size:14px;">
																																				<br>
																																			</div>
																																			<div><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">Nous vous remercions pour votre engagement et restons à votre disposition pour toute question.</span>
																																			</div>
																																			<div style="line-height:170%;font-size:14px;">
																																				<br>
																																			</div>
																																			<div style="font-weight:700;"><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">Soyez béni(e) !</span>
																																			</div>
																																			<div><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">ICC Togo</span>
																																			</div>
																																			<div style="line-height:170%;font-size:14px;">
																																				<br>
																																			</div>
																																			<div><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">📌 </span><span
																																					style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; font-weight: 700;line-height: 170%;">Suivez-nous sur nos réseaux sociaux :</span>
																																			</div>
																																			<div>
																																				<a href="{{ Setting::findByName(Setting::FACEBOOK_LINK)?->value ?? "javascript:void(0);" }}" target="_blank"
																																					 rel="noreferrer"
																																					 style="text-decoration:none;color:inherit;color: rgb(18, 18, 18);"><span
																																						style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%; text-decoration: underline;">Facebook </span></a>
																																				|
																																				<a href="{{ Setting::findByName(Setting::YOUTUBE_LINK)?->value ?? "javascript:void(0);" }}" target="_blank"
																																					 rel="noreferrer"
																																					 style="text-decoration:none;color:inherit;color: rgb(18, 18, 18);"><span
																																						style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%; text-decoration: underline;">YouTube </span></a>
																																				|
																																				<a href="{{ Setting::findByName(Setting::INSTAGRAM_LINK)?->value ?? "javascript:void(0);" }}" target="_blank"
																																					 rel="noreferrer"
																																					 style="text-decoration:none;color:inherit;color: rgb(18, 18, 18);"><span
																																						style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%; text-decoration: underline;">Instagram </span></a>
																																				|
																																				<a href="{{ Setting::findByName(Setting::TIKTOK_LINK)?->value ?? "javascript:void(0);" }}" target="_blank"
																																					 rel="noreferrer"
																																					 style="text-decoration:none;color:inherit;color: rgb(18, 18, 18);"><span
																																						style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%; text-decoration: underline;">TikTok </span></a>
																																				<!-- <span style="font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;line-height: 170%;">| Instagram | YouTube | Site Web</span> -->
																																			</div>
																																		</div>
																																	</div>
																																</td>
																															</tr>
																														</table>
																													</td>
																												</tr>
																											</table>
																										</td>
																									</tr>
																								</table>
																							</td>
																						</tr>
																					</table>
																				</td>
																			</tr>
																		</table>
																	</td>
																</tr>
															</table>
														</td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</body>

</html>
