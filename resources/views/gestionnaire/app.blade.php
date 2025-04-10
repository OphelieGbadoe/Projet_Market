<!DOCTYPE html>

<html lang="en">

<head>
	<!--Title-->
	<title>YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template | DexignZone</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignZone">
	<meta name="robots" content="index, follow">

	<meta name="keywords"
		content="YashAdmin, sales Admin Dashboard, Bootstrap Template, Web Application, sales Management, Responsive Design, User Experience, Customizable, Modern UI, Dashboard Template, Admin Panel, Bootstrap 5, HTML5, CSS3, JavaScript, Analytics, Products, Admin Template, UI Kit, SASS, SCSS, CRM, Analytics, Responsive Dashboard, responsive admin dashboard, sales dashboard, ui kit, web app, Admin Dashboard, Template, Admin, CMS pages, Authentication, FrontEnd Integration, Web Application UI, Bootstrap Framework, User Interface Kit, Financial Dashboard, SASS Integration, Customizable Template, Product Management, HTML5/CSS3, CRM Dashboard, Analytics Dashboard, Admin Dashboard UI, Mobile-Friendly Design, UI Components, Dashboard Widgets, Dashboard Framework, Data Visualization, User Experience (UX), Dashboard Widgets, Real-time Analytics, Cross-Browser Compatibility, Interactive Charts, Product Processing, Performance Optimization, Multi-Purpose Template, Efficient Admin Tools, Task Management, Modern Web Technologies, Product Tracking, Responsive Tables, Dashboard Widgets, Invoice Management, Access Control, Modular Design, Product History, Trend Analysis, User-Friendly Interface">

	<meta name="description"
		content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">

	<meta property="og:title" content="YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template | DexignZone">
	<meta property="og:description"
		content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">
	<meta property="og:image" content="https://yashadmin.dexignzone.com/xhtml/social-image.png">

	<meta name="format-detection" content="telephone=no">

	<meta name="twitter:title" content="YashAdmin -Sales Management System Admin Dashboard Bootstrap HTML Template| DexignZone">
	<meta name="twitter:description"
		content="The Yash Admin Sales Management System is a robust and intuitive platform designed to streamline sales operations and enhance business productivity. This comprehensive admin dashboard offers a feature-rich environment tailored specifically for managing sales processes effectively.With its modern and responsive design, Yash Admin provides a seamless user experience across various devices and screen sizes. The user interface is highly customizable, allowing administrators to tailor the dashboard to their specific needs and branding requirements.">
	<meta name="twitter:image" content="https://yashadmin.dexignzone.com/xhtml/social-image.png">
	<meta name="twitter:card" content="summary_large_image">

	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/favicon.png">
	<link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
	<!-- Datatable -->
	<link href="vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">

	<link href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="vendor/datatables/responsive/responsive.css" rel="stylesheet">
	<link class="main-css" href="css/style.css" rel="stylesheet">


	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


	<style>
		/* Overlay pour masquer le contenu principal et afficher le formulaire */
		.overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(0, 0, 0, 0.5);
			/* Fond sombre semi-transparent */
			display: flex;
			justify-content: center;
			align-items: center;
			z-index: 9999;
			/* Assurer que l'overlay soit au-dessus du contenu */
		}

		/* Formulaire dans le canvas */
		.form-container {
			background-color: white;
			padding: 20px;
			border-radius: 8px;
			width: 400px;
			box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
		}

		#form-category,
		#form-article {
			position: relative;
			/* Nécessaire pour positionner la croix en haut à droite */
		}

		#close-category-form,
		#close-article-form {
			position: absolute;
			top: 10px;
			/* Espace du haut */
			right: 10px;
			/* Espace de la droite */
			background: transparent;
			border: none;
			font-size: 20px;
			/* Taille de la croix */
			color: #000;
			/* Couleur de la croix */
			cursor: pointer;
		}

		#close-category-form:hover,
		#close-article-form:hover {
			color: red;
			/* Change la couleur de la croix au survol */
		}

		/* Empêcher le changement de couleur au clic */


	</style>


</head>

<body>

	<!--*******************
        Preloader start
    ********************-->
	<div id="preloader">
		<div>
			<img src="images/pre.gif" alt="">
		</div>
	</div>
	<!--*******************
        Preloader end
    ********************-->


	<!--**********************************
        Main wrapper start
    ***********************************-->
	<div id="main-wrapper">

		<!--**********************************
            Nav header start
        ***********************************-->
		<div class="nav-header">
			<a href="index.html" class="brand-logo">
				<svg class="logo-abbr" width="32" height="30" viewBox="0 0 32 30" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M31.3287 2.96046L26.3411 0.0805375C26.1549 -0.0268458 25.9256 -0.0268458 25.7394 0.0805375C19.754 3.53731 12.3785 3.53785 6.39259 0.0816161L6.39043 0.0805375C6.20426 -0.0268458 5.97493 -0.0268458 5.78876 0.0805375L0.801104 2.95992C0.614937 3.0673 0.5 3.26588 0.5 3.48119V9.24049C0.5 9.4558 0.614937 9.65438 0.801104 9.76176C6.78759 13.2169 10.4753 19.6038 10.4753 26.5162V26.5184C10.4753 26.7332 10.5903 26.9323 10.7764 27.0397L15.7641 29.9196C15.8574 29.9736 15.961 30 16.0652 30C16.1693 30 16.2729 29.973 16.3663 29.9196L21.3539 27.0397C21.5401 26.9323 21.655 26.7337 21.655 26.5184C21.6545 19.6059 25.3422 13.2185 31.3287 9.7623L31.3298 9.76176C31.516 9.65438 31.6309 9.4558 31.6309 9.24049V3.48173C31.6293 3.26642 31.5149 3.06784 31.3287 2.96046ZM30.4259 8.89352L15.7635 17.359C15.5774 17.4664 15.4624 17.665 15.4624 17.8803V22.4168C14.9876 22.651 14.6692 23.1534 14.7043 23.7259C14.7458 24.3993 15.2854 24.9471 15.9589 24.9978C16.7591 25.0582 17.4272 24.4263 17.4272 23.639C17.4272 23.1026 17.1169 22.6386 16.6663 22.4163C16.6663 19.824 18.0493 17.4286 20.2941 16.1324L20.4496 16.0429L20.4501 26.1714L16.0641 28.7038L11.6781 26.1714V9.24103C11.6781 9.02627 11.5632 8.82715 11.377 8.71976L7.44754 6.45123C7.4497 6.42155 7.45078 6.39187 7.45078 6.36165C7.45078 5.59162 6.81187 4.97052 6.03537 5.0002C5.32901 5.02718 4.75378 5.60241 4.7268 6.30877C4.69712 7.08527 5.31822 7.72471 6.08825 7.72471C6.36885 7.72471 6.62948 7.63999 6.84587 7.49484C9.09066 8.79099 10.4737 11.1863 10.4737 13.7786V13.9573L1.70172 8.89406V3.82978L6.08771 1.29737L20.7501 9.76284C20.9363 9.87022 21.1656 9.87022 21.3518 9.76284L25.2807 7.4943C25.4993 7.64108 25.7631 7.72579 26.0464 7.72417C26.7895 7.71986 27.3998 7.10686 27.4009 6.36381C27.4019 5.60997 26.7916 4.99912 26.0383 4.99912C25.2856 4.99912 24.6758 5.60943 24.6758 6.36165C24.6758 6.39187 24.6769 6.42155 24.6791 6.45123C22.4337 7.74738 19.6676 7.74738 17.4223 6.45123L17.268 6.36219L26.0383 1.29737L30.4243 3.82978V8.89352H30.4259Z" fill="white" />
				</svg>
				<svg class="brand-title" width="111" height="24" viewBox="0 0 111 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<rect class="yesh" width="49" height="22" transform="translate(0 1)" fill="white" />
					<path class="admin1" d="M14.296 7.172L10.894 13.752V17H8.5V13.752L5.098 7.172H7.814L9.718 11.288L11.608 7.172H14.296ZM21.3786 15.264H17.7106L17.1226 17H14.6166L18.1726 7.172H20.9446L24.5006 17H21.9666L21.3786 15.264ZM20.7626 13.416L19.5446 9.818L18.3406 13.416H20.7626ZM29.1388 17.098C28.4202 17.098 27.7762 16.9813 27.2068 16.748C26.6375 16.5147 26.1802 16.1693 25.8348 15.712C25.4988 15.2547 25.3215 14.704 25.3028 14.06H27.8508C27.8882 14.424 28.0142 14.704 28.2288 14.9C28.4435 15.0867 28.7235 15.18 29.0688 15.18C29.4235 15.18 29.7035 15.1007 29.9088 14.942C30.1142 14.774 30.2168 14.5453 30.2168 14.256C30.2168 14.0133 30.1328 13.8127 29.9648 13.654C29.8062 13.4953 29.6055 13.3647 29.3628 13.262C29.1295 13.1593 28.7935 13.0427 28.3548 12.912C27.7202 12.716 27.2022 12.52 26.8008 12.324C26.3995 12.128 26.0542 11.8387 25.7648 11.456C25.4755 11.0733 25.3308 10.574 25.3308 9.958C25.3308 9.04333 25.6622 8.32933 26.3248 7.816C26.9875 7.29333 27.8508 7.032 28.9148 7.032C29.9975 7.032 30.8702 7.29333 31.5328 7.816C32.1955 8.32933 32.5502 9.048 32.5968 9.972H30.0068C29.9882 9.65467 29.8715 9.40733 29.6568 9.23C29.4422 9.04333 29.1668 8.95 28.8308 8.95C28.5415 8.95 28.3082 9.02933 28.1308 9.188C27.9535 9.33733 27.8648 9.55667 27.8648 9.846C27.8648 10.1633 28.0142 10.4107 28.3128 10.588C28.6115 10.7653 29.0782 10.9567 29.7128 11.162C30.3475 11.3767 30.8608 11.582 31.2528 11.778C31.6542 11.974 31.9995 12.2587 32.2888 12.632C32.5782 13.0053 32.7228 13.486 32.7228 14.074C32.7228 14.634 32.5782 15.1427 32.2888 15.6C32.0088 16.0573 31.5982 16.4213 31.0568 16.692C30.5155 16.9627 29.8762 17.098 29.1388 17.098ZM42.7081 7.172V17H40.3141V12.954H36.5901V17H34.1961V7.172H36.5901V11.022H40.3141V7.172H42.7081Z" fill="#222B40" />
					<path class="admin2" d="M63.484 16.016H59.292L58.62 18H55.756L59.82 6.768H62.988L67.052 18H64.156L63.484 16.016ZM62.78 13.904L61.388 9.792L60.012 13.904H62.78ZM72.4969 6.768C73.6809 6.768 74.7155 7.00267 75.6009 7.472C76.4862 7.94133 77.1689 8.60267 77.6489 9.456C78.1395 10.2987 78.3849 11.2747 78.3849 12.384C78.3849 13.4827 78.1395 14.4587 77.6489 15.312C77.1689 16.1653 76.4809 16.8267 75.5849 17.296C74.6995 17.7653 73.6702 18 72.4969 18H68.2889V6.768H72.4969ZM72.3209 15.632C73.3555 15.632 74.1609 15.3493 74.7369 14.784C75.3129 14.2187 75.6009 13.4187 75.6009 12.384C75.6009 11.3493 75.3129 10.544 74.7369 9.968C74.1609 9.392 73.3555 9.104 72.3209 9.104H71.0249V15.632H72.3209ZM92.6339 6.768V18H89.8979V11.264L87.3859 18H85.1779L82.6499 11.248V18H79.9139V6.768H83.1459L86.2979 14.544L89.4179 6.768H92.6339ZM97.3374 6.768V18H94.6014V6.768H97.3374ZM109.368 18H106.632L102.056 11.072V18H99.3201V6.768H102.056L106.632 13.728V6.768H109.368V18Z" fill="white" />
				</svg>
			</a>
			<div class="nav-control">
				<div class="hamburger">
					<span class="line">
						<svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.7468 5.58925C11.0722 5.26381 11.0722 4.73617 10.7468 4.41073C10.4213 4.0853 9.89369 4.0853 9.56826 4.41073L4.56826 9.41073C4.25277 9.72622 4.24174 10.2342 4.54322 10.5631L9.12655 15.5631C9.43754 15.9024 9.96468 15.9253 10.3039 15.6143C10.6432 15.3033 10.6661 14.7762 10.3551 14.4369L6.31096 10.0251L10.7468 5.58925Z" fill="#452B90" />
							<path opacity="0.3" d="M16.5801 5.58924C16.9056 5.26381 16.9056 4.73617 16.5801 4.41073C16.2547 4.0853 15.727 4.0853 15.4016 4.41073L10.4016 9.41073C10.0861 9.72622 10.0751 10.2342 10.3766 10.5631L14.9599 15.5631C15.2709 15.9024 15.798 15.9253 16.1373 15.6143C16.4766 15.3033 16.4995 14.7762 16.1885 14.4369L12.1443 10.0251L16.5801 5.58924Z" fill="#452B90" />
						</svg>
					</span>
				</div>
			</div>
		</div>
		<!--**********************************
            Nav header end
        ***********************************-->

		<!--**********************************
            Chat box start
        ***********************************-->
		<div class="chatbox">
			<div class="chatbox-close"></div>
			<div class="custom-tab-1">
				<ul class="nav nav-tabs">
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
					</li>
					<li class="nav-item">
						<a class="nav-link active" data-bs-toggle="tab" href="#chat">Chat</a>
					</li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane fade active show" id="chat" role="tabpanel">
						<div class="card mb-sm-3 mb-md-0 contacts_card dz-chat-user-box">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect fill="#000000" x="4" y="11" width="16" height="2" rx="1" />
											<rect fill="#000000" opacity="1.0" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1" />
										</g>
									</svg></a>
								<div>
									<h6 class="mb-1">Chat List</h6>
									<p class="mb-0">Show All</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24" />
											<circle fill="#000000" cx="5" cy="12" r="2" />
											<circle fill="#000000" cx="12" cy="12" r="2" />
											<circle fill="#000000" cx="19" cy="12" r="2" />
										</g>
									</svg></a>
							</div>
							<div class="card-body contacts_body p-0 dz-scroll  " id="DZ_W_Contacts_Body">
								<ul class="contacts">
									<li class="name-first-letter">A</li>
									<li class="active dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Archie Parker</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Alfie Mason</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>AharlieKane</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">B</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Bashid Samim</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Breddie Ronan</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Ceorge Carson</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">D</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Darry Parker</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Denry Hunter</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">J</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Jack Ronan</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Jacob Tucker</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>James Logan</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Joshua Weston</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">O</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Oliver Acker</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Oscar Weston</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
						<div class="card chat dz-chat-history-box d-none">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);" class="dz-chat-history-back">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<polygon points="0 0 24 0 24 24 0 24" />
											<rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000) " x="14" y="7" width="2" height="10" rx="1" />
											<path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997) " />
										</g>
									</svg>
								</a>
								<div>
									<h6 class="mb-1">Chat with Khelesh</h6>
									<p class="mb-0 text-success">Online</p>
								</div>
								<div class="dropdown">
									<a href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24" />
												<circle fill="#000000" cx="5" cy="12" r="2" />
												<circle fill="#000000" cx="12" cy="12" r="2" />
												<circle fill="#000000" cx="19" cy="12" r="2" />
											</g>
										</svg></a>
									<ul class="dropdown-menu dropdown-menu-end">
										<li class="dropdown-item"><i class="fa fa-user-circle text-primary me-2"></i> View profile</li>
										<li class="dropdown-item"><i class="fa fa-users text-primary me-2"></i> Add to btn-close friends</li>
										<li class="dropdown-item"><i class="fa fa-plus text-primary me-2"></i> Add to group</li>
										<li class="dropdown-item"><i class="fa fa-ban text-primary me-2"></i> Block</li>
									</ul>
								</div>
							</div>
							<div class="card-body msg_card_body dz-scroll" id="DZ_W_Contacts_Body3">
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Hi, how are you samim?
										<span class="msg_time">8:40 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Hi Khalid i am good tnx how about you?
										<span class="msg_time_send">8:55 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am good too, thank you for your chat template
										<span class="msg_time">9:00 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										You are welcome
										<span class="msg_time_send">9:05 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am looking for your next templates
										<span class="msg_time">9:07 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Ok, thank you have a good day
										<span class="msg_time_send">9:10 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Bye, see you
										<span class="msg_time">9:12 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Hi, how are you samim?
										<span class="msg_time">8:40 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Hi Khalid i am good tnx how about you?
										<span class="msg_time_send">8:55 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am good too, thank you for your chat template
										<span class="msg_time">9:00 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										You are welcome
										<span class="msg_time_send">9:05 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am looking for your next templates
										<span class="msg_time">9:07 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Ok, thank you have a good day
										<span class="msg_time_send">9:10 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Bye, see you
										<span class="msg_time">9:12 AM, Today</span>
									</div>
								</div>
							</div>
							<div class="card-footer type_msg">
								<div class="input-group">
									<textarea class="form-control" placeholder="Type your message..."></textarea>
									<div class="input-group-append">
										<button type="button" class="btn btn-primary"><i class="fa fa-location-arrow"></i></button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="alerts" role="tabpanel">
						<div class="card mb-sm-3 mb-md-0 contacts_card">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24" />
											<circle fill="#000000" cx="5" cy="12" r="2" />
											<circle fill="#000000" cx="12" cy="12" r="2" />
											<circle fill="#000000" cx="19" cy="12" r="2" />
										</g>
									</svg></a>
								<div>
									<h6 class="mb-1">Notications</h6>
									<p class="mb-0">Show All</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24" />
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="1" />
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
										</g>
									</svg></a>
							</div>
							<div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body1">
								<ul class="contacts">
									<li class="name-first-letter">SEVER STATUS</li>
									<li class="active">
										<div class="d-flex bd-highlight">
											<div class="img_cont primary">KK</div>
											<div class="user_info">
												<span>David Nester Birthday</span>
												<p class="text-primary">Today</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">SOCIAL</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont success">RU</div>
											<div class="user_info">
												<span>Perfection Simplified</span>
												<p>Jame Smith commented on your status</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">SEVER STATUS</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont primary">AU</div>
											<div class="user_info">
												<span>AharlieKane</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont info">MO</div>
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
								</ul>
							</div>
							<div class="card-footer"></div>
						</div>
					</div>
					<div class="tab-pane fade" id="notes">
						<div class="card mb-sm-3 mb-md-0 note_card">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect fill="#000000" x="4" y="11" width="16" height="2" rx="1" />
											<rect fill="#000000" opacity="1.0" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1" />
										</g>
									</svg></a>
								<div>
									<h6 class="mb-1">Notes</h6>
									<p class="mb-0">Add New Nots</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24" />
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="1" />
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
										</g>
									</svg></a>
							</div>
							<div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body2">
								<ul class="contacts">
									<li class="active">
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>New order placed..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>Youtube, a video-sharing website..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>john just buy your product..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--**********************************
            Chat box End
        ***********************************-->
		<!--**********************************
            Header start
        ***********************************-->
		<div class="header">
			<div class="header-content">
				<nav class="navbar navbar-expand">
					<div class="collapse navbar-collapse justify-content-between">
						<div class="header-left">
							<img src="{{ asset('images/LOGO_JOJO_CORRECT.png')}}" height="50px" width="50px" alt="">
						
							<div class="dashboard_bar">
								BE-MARKET
							</div>
						</div>
						<div class="header-right d-flex align-items-center">
							<div class="input-group search-area">
								<input type="text" class="form-control" placeholder="Search here...">
								<span class="input-group-text"><a href="javascript:void(0)">
										<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<g clip-path="url(#clip0_1_450)">
												<path opacity="0.3" d="M14.2929 16.7071C13.9024 16.3166 13.9024 15.6834 14.2929 15.2929C14.6834 14.9024 15.3166 14.9024 15.7071 15.2929L19.7071 19.2929C20.0976 19.6834 20.0976 20.3166 19.7071 20.7071C19.3166 21.0976 18.6834 21.0976 18.2929 20.7071L14.2929 16.7071Z" fill="#452B90" />
												<path d="M11 16C13.7614 16 16 13.7614 16 11C16 8.23859 13.7614 6.00002 11 6.00002C8.23858 6.00002 6 8.23859 6 11C6 13.7614 8.23858 16 11 16ZM11 18C7.13401 18 4 14.866 4 11C4 7.13402 7.13401 4.00002 11 4.00002C14.866 4.00002 18 7.13402 18 11C18 14.866 14.866 18 11 18Z" fill="#452B90" />
											</g>
											<defs>
												<clipPath id="clip0_1_450">
													<rect width="24" height="24" fill="white" />
												</clipPath>
											</defs>
										</svg>
									</a></span>
							</div>
							<ul class="navbar-nav">
								<li class="nav-item dropdown notification_dropdown">
									<a class="nav-link bell dz-theme-mode" href="javascript:void(0);">
										<svg id="icon-light" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24" />
												<path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" fill-rule="nonzero" />
												<path d="M19.5,10.5 L21,10.5 C21.8284271,10.5 22.5,11.1715729 22.5,12 C22.5,12.8284271 21.8284271,13.5 21,13.5 L19.5,13.5 C18.6715729,13.5 18,12.8284271 18,12 C18,11.1715729 18.6715729,10.5 19.5,10.5 Z M16.0606602,5.87132034 L17.1213203,4.81066017 C17.7071068,4.22487373 18.6568542,4.22487373 19.2426407,4.81066017 C19.8284271,5.39644661 19.8284271,6.34619408 19.2426407,6.93198052 L18.1819805,7.99264069 C17.5961941,8.57842712 16.6464466,8.57842712 16.0606602,7.99264069 C15.4748737,7.40685425 15.4748737,6.45710678 16.0606602,5.87132034 Z M16.0606602,18.1819805 C15.4748737,17.5961941 15.4748737,16.6464466 16.0606602,16.0606602 C16.6464466,15.4748737 17.5961941,15.4748737 18.1819805,16.0606602 L19.2426407,17.1213203 C19.8284271,17.7071068 19.8284271,18.6568542 19.2426407,19.2426407 C18.6568542,19.8284271 17.7071068,19.8284271 17.1213203,19.2426407 L16.0606602,18.1819805 Z M3,10.5 L4.5,10.5 C5.32842712,10.5 6,11.1715729 6,12 C6,12.8284271 5.32842712,13.5 4.5,13.5 L3,13.5 C2.17157288,13.5 1.5,12.8284271 1.5,12 C1.5,11.1715729 2.17157288,10.5 3,10.5 Z M12,1.5 C12.8284271,1.5 13.5,2.17157288 13.5,3 L13.5,4.5 C13.5,5.32842712 12.8284271,6 12,6 C11.1715729,6 10.5,5.32842712 10.5,4.5 L10.5,3 C10.5,2.17157288 11.1715729,1.5 12,1.5 Z M12,18 C12.8284271,18 13.5,18.6715729 13.5,19.5 L13.5,21 C13.5,21.8284271 12.8284271,22.5 12,22.5 C11.1715729,22.5 10.5,21.8284271 10.5,21 L10.5,19.5 C10.5,18.6715729 11.1715729,18 12,18 Z M4.81066017,4.81066017 C5.39644661,4.22487373 6.34619408,4.22487373 6.93198052,4.81066017 L7.99264069,5.87132034 C8.57842712,6.45710678 8.57842712,7.40685425 7.99264069,7.99264069 C7.40685425,8.57842712 6.45710678,8.57842712 5.87132034,7.99264069 L4.81066017,6.93198052 C4.22487373,6.34619408 4.22487373,5.39644661 4.81066017,4.81066017 Z M4.81066017,19.2426407 C4.22487373,18.6568542 4.22487373,17.7071068 4.81066017,17.1213203 L5.87132034,16.0606602 C6.45710678,15.4748737 7.40685425,15.4748737 7.99264069,16.0606602 C8.57842712,16.6464466 8.57842712,17.5961941 7.99264069,18.1819805 L6.93198052,19.2426407 C6.34619408,19.8284271 5.39644661,19.8284271 4.81066017,19.2426407 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
											</g>
										</svg>
										<svg id="icon-dark" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24" />
												<path d="M12.0700837,4.0003006 C11.3895108,5.17692613 11,6.54297551 11,8 C11,12.3948932 14.5439081,15.9620623 18.9299163,15.9996994 C17.5467214,18.3910707 14.9612535,20 12,20 C7.581722,20 4,16.418278 4,12 C4,7.581722 7.581722,4 12,4 C12.0233848,4 12.0467462,4.00010034 12.0700837,4.0003006 Z" fill="#000000" />
											</g>
										</svg>
									</a>
								</li>
								<li class="nav-item dropdown notification_dropdown">
									<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
										<svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd" d="M17.5 12H19C19.8284 12 20.5 12.6716 20.5 13.5C20.5 14.3284 19.8284 15 19 15H6C5.17157 15 4.5 14.3284 4.5 13.5C4.5 12.6716 5.17157 12 6 12H7.5L8.05827 6.97553C8.30975 4.71226 10.2228 3 12.5 3C14.7772 3 16.6903 4.71226 16.9417 6.97553L17.5 12Z" fill="#222B40" />
											<path opacity="0.3" d="M14.5 18C14.5 16.8954 13.6046 16 12.5 16C11.3954 16 10.5 16.8954 10.5 18C10.5 19.1046 11.3954 20 12.5 20C13.6046 20 14.5 19.1046 14.5 18Z" fill="#222B40" />
										</svg>
									</a>
									<div class="dropdown-menu dropdown-menu-end">
										<div id="DZ_W_Notification1" class="widget-media dz-scroll p-2" style="height:380px;">
											<ul class="timeline">
												<li>
													<div class="timeline-panel">
														<div class="media me-2">
															<img alt="image" width="50" src="images/avatar/1.jpg">
														</div>
														<div class="media-body">
															<h6 class="mb-1">Dr sultads Send you Photo</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-info">
															KG
														</div>
														<div class="media-body">
															<h6 class="mb-1">Resport created successfully</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-success">
															<i class="fa fa-home"></i>
														</div>
														<div class="media-body">
															<h6 class="mb-1">Reminder : Treatment Time!</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2">
															<img alt="image" width="50" src="images/avatar/1.jpg">
														</div>
														<div class="media-body">
															<h6 class="mb-1">Dr sultads Send you Photo</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-danger">
															KG
														</div>
														<div class="media-body">
															<h6 class="mb-1">Resport created successfully</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-primary">
															<i class="fa fa-home"></i>
														</div>
														<div class="media-body">
															<h6 class="mb-1">Reminder : Treatment Time!</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2">
															<img alt="image" width="50" src="images/avatar/1.jpg">
														</div>
														<div class="media-body">
															<h6 class="mb-1">Dr sultads Send you Photo</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-info">
															KG
														</div>
														<div class="media-body">
															<h6 class="mb-1">Resport created successfully</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-success">
															<i class="fa fa-home"></i>
														</div>
														<div class="media-body">
															<h6 class="mb-1">Reminder : Treatment Time!</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2">
															<img alt="image" width="50" src="images/avatar/1.jpg">
														</div>
														<div class="media-body">
															<h6 class="mb-1">Dr sultads Send you Photo</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-danger">
															KG
														</div>
														<div class="media-body">
															<h6 class="mb-1">Resport created successfully</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media me-2 media-primary">
															<i class="fa fa-home"></i>
														</div>
														<div class="media-body">
															<h6 class="mb-1">Reminder : Treatment Time!</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
											</ul>
										</div>
										<a class="all-notification" href="javascript:void(0);">See all notifications <i class="ti-arrow-end"></i></a>
									</div>
								</li>
								<li class="nav-item dropdown notification_dropdown">
									<a class="nav-link bell-link" href="javascript:void(0);">
										<svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<g clip-path="url(#clip0_1_463)">
												<path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M6.5 2H18.5C19.0523 2 19.5 2.44772 19.5 3V13C19.5 13.5523 19.0523 14 18.5 14H6.5C5.94772 14 5.5 13.5523 5.5 13V3C5.5 2.44772 5.94772 2 6.5 2ZM14.3 4C13.6562 4 12.9033 4.72985 12.5 5.2C12.0967 4.72985 11.3438 4 10.7 4C9.5604 4 8.9 4.88887 8.9 6.02016C8.9 7.27339 10.1 8.6 12.5 10C14.9 8.6 16.1 7.3 16.1 6.1C16.1 4.96871 15.4396 4 14.3 4Z" fill="#222B40" />
												<path fill-rule="evenodd" clip-rule="evenodd" d="M4.29275 6.57254L12.5 12.5L20.7073 6.57254C20.9311 6.41086 21.2437 6.46127 21.4053 6.68514C21.4669 6.77034 21.5 6.87278 21.5 6.97788V17C21.5 18.1046 20.6046 19 19.5 19H5.5C4.39543 19 3.5 18.1046 3.5 17V6.97788C3.5 6.70174 3.72386 6.47788 4 6.47788C4.10511 6.47788 4.20754 6.511 4.29275 6.57254Z" fill="#222B40" />
											</g>
											<defs>
												<clipPath id="clip0_1_463">
													<rect width="24" height="24" fill="white" transform="translate(0.5)" />
												</clipPath>
											</defs>
										</svg>
									</a>
								</li>
								<li class="nav-item dropdown notification_dropdown">
									<a class="nav-link " href="javascript:void(0);" data-bs-toggle="dropdown">
										<svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd" d="M3.5 16.87V9.257H21.5V16.931C21.5 20.07 19.5241 22 16.3628 22H8.62733C5.49561 22 3.5 20.03 3.5 16.87ZM8.45938 14.41C8.00494 14.431 7.62953 14.07 7.60977 13.611C7.60977 13.151 7.96542 12.771 8.41987 12.75C8.86443 12.75 9.22997 13.101 9.23985 13.55C9.2596 14.011 8.90395 14.391 8.45938 14.41ZM12.5198 14.41C12.0653 14.431 11.6899 14.07 11.6701 13.611C11.6701 13.151 12.0258 12.771 12.4802 12.75C12.9248 12.75 13.2903 13.101 13.3002 13.55C13.32 14.011 12.9643 14.391 12.5198 14.41ZM16.5505 18.09C16.096 18.08 15.7305 17.7 15.7305 17.24C15.7206 16.78 16.0862 16.401 16.5406 16.391H16.5505C17.0148 16.391 17.3902 16.771 17.3902 17.24C17.3902 17.71 17.0148 18.09 16.5505 18.09ZM11.6701 17.24C11.6899 17.7 12.0653 18.061 12.5198 18.04C12.9643 18.021 13.32 17.641 13.3002 17.181C13.2903 16.731 12.9248 16.38 12.4802 16.38C12.0258 16.401 11.6701 16.78 11.6701 17.24ZM7.59989 17.24C7.61965 17.7 7.99506 18.061 8.44951 18.04C8.89407 18.021 9.24973 17.641 9.22997 17.181C9.22009 16.731 8.85456 16.38 8.40999 16.38C7.95554 16.401 7.59989 16.78 7.59989 17.24ZM15.7404 13.601C15.7404 13.141 16.096 12.771 16.5505 12.761C16.9951 12.761 17.3507 13.12 17.3705 13.561C17.3804 14.021 17.0247 14.401 16.5801 14.41C16.1257 14.42 15.7503 14.07 15.7404 13.611V13.601Z" fill="#222B40" />
											<path opacity="0.4" d="M3.50336 9.2569C3.5162 8.6699 3.5656 7.5049 3.65846 7.1299C4.13267 5.0209 5.74298 3.6809 8.04485 3.4899H16.9559C19.238 3.6909 20.8681 5.0399 21.3423 7.1299C21.4342 7.4949 21.4836 8.6689 21.4964 9.2569H3.50336Z" fill="#222B40" />
											<path d="M8.80489 6.59C9.23958 6.59 9.56559 6.261 9.56559 5.82V2.771C9.56559 2.33 9.23958 2 8.80489 2C8.3702 2 8.04419 2.33 8.04419 2.771V5.82C8.04419 6.261 8.3702 6.59 8.80489 6.59Z" fill="#222B40" />
											<path d="M16.195 6.59C16.6198 6.59 16.9557 6.261 16.9557 5.82V2.771C16.9557 2.33 16.6198 2 16.195 2C15.7603 2 15.4343 2.33 15.4343 2.771V5.82C15.4343 6.261 15.7603 6.59 16.195 6.59Z" fill="#222B40" />
										</svg>
									</a>
									<div class="dropdown-menu dropdown-menu-end">
										<div id="DZ_W_TimeLine02" class="widget-timeline dz-scroll style-1 p-3 height370">
											<ul class="timeline">
												<li>
													<div class="timeline-badge primary"></div>
													<a class="timeline-panel text-muted" href="javascript:void(0);">
														<span>10 minutes ago</span>
														<h6 class="mb-0">Youtube, a video-sharing website, goes live <strong class="text-primary">$500</strong>.</h6>
													</a>
												</li>
												<li>
													<div class="timeline-badge info">
													</div>
													<a class="timeline-panel text-muted" href="javascript:void(0);">
														<span>20 minutes ago</span>
														<h6 class="mb-0">New order placed <strong class="text-info">#XF-2356.</strong></h6>
														<p class="mb-0">Quisque a consequat ante Sit amet magna at volutapt...</p>
													</a>
												</li>
												<li>
													<div class="timeline-badge danger">
													</div>
													<a class="timeline-panel text-muted" href="javascript:void(0);">
														<span>30 minutes ago</span>
														<h6 class="mb-0">john just buy your product <strong class="text-warning">Sell $250</strong></h6>
													</a>
												</li>
												<li>
													<div class="timeline-badge success">
													</div>
													<a class="timeline-panel text-muted" href="javascript:void(0);">
														<span>15 minutes ago</span>
														<h6 class="mb-0">StumbleUpon is acquired by eBay. </h6>
													</a>
												</li>
												<li>
													<div class="timeline-badge warning">
													</div>
													<a class="timeline-panel text-muted" href="javascript:void(0);">
														<span>20 minutes ago</span>
														<h6 class="mb-0">Mashable, a news website and blog, goes live.</h6>
													</a>
												</li>
												<li>
													<div class="timeline-badge dark">
													</div>
													<a class="timeline-panel text-muted" href="javascript:void(0);">
														<span>20 minutes ago</span>
														<h6 class="mb-0">Mashable, a news website and blog, goes live.</h6>
													</a>
												</li>
											</ul>
										</div>
									</div>
								</li>
								<li class="nav-item ps-3">
									<div class="dropdown header-profile2">
										<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-expanded="false">
											<div class="header-info2 d-flex align-items-center">
												<div class="header-media">
													<img src="{{ auth()->User()->photo}}" alt="">
												</div>
											</div>
										</a>
										<div class="dropdown-menu dropdown-menu-end">
											<div class="card border-0 mb-0">
												<div class="card-header py-2">
													<div class="products">
														<img src="{{ auth()->User()->photo}}" alt="">
														<div>
															<h6>{{ auth()->User()->name }}</h6>
															<span>{{ auth()->User()->role }}</span>
														</div>
													</div>
												</div>
												<div class="card-body px-0 py-2">
													<a href="app-profile-1.html" class="dropdown-item ai-icon ">
														<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path fill-rule="evenodd" clip-rule="evenodd" d="M11.9848 15.3462C8.11714 15.3462 4.81429 15.931 4.81429 18.2729C4.81429 20.6148 8.09619 21.2205 11.9848 21.2205C15.8524 21.2205 19.1543 20.6348 19.1543 18.2938C19.1543 15.9529 15.8733 15.3462 11.9848 15.3462Z" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
															<path fill-rule="evenodd" clip-rule="evenodd" d="M11.9848 12.0059C14.5229 12.0059 16.58 9.94779 16.58 7.40969C16.58 4.8716 14.5229 2.81445 11.9848 2.81445C9.44667 2.81445 7.38857 4.8716 7.38857 7.40969C7.38 9.93922 9.42381 11.9973 11.9524 12.0059H11.9848Z" stroke="var(--primary)" stroke-width="1.42857" stroke-linecap="round" stroke-linejoin="round" />
														</svg>

														<span class="ms-2">Profile </span>
													</a>
													<a href="my-project.html" class="dropdown-item ai-icon ">
														<svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-pie-chart">
															<path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
															<path d="M22 12A10 10 0 0 0 12 2v10z"></path>
														</svg>

														<span class="ms-2">My Project</span><span class="badge badge-sm badge-primary rounded-circle text-white ms-2">4</span>
													</a>
													<a href="chat.html" class="dropdown-item ai-icon ">
														<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M17.9026 8.85114L13.4593 12.4642C12.6198 13.1302 11.4387 13.1302 10.5992 12.4642L6.11844 8.85114" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
															<path fill-rule="evenodd" clip-rule="evenodd" d="M16.9089 21C19.9502 21.0084 22 18.5095 22 15.4384V8.57001C22 5.49883 19.9502 3 16.9089 3H7.09114C4.04979 3 2 5.49883 2 8.57001V15.4384C2 18.5095 4.04979 21.0084 7.09114 21H16.9089Z" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														</svg>

														<span class="ms-2">Message </span>
													</a>
													<a href="notifications.html" class="dropdown-item ai-icon ">
														<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path fill-rule="evenodd" clip-rule="evenodd" d="M12 17.8476C17.6392 17.8476 20.2481 17.1242 20.5 14.2205C20.5 11.3188 18.6812 11.5054 18.6812 7.94511C18.6812 5.16414 16.0452 2 12 2C7.95477 2 5.31885 5.16414 5.31885 7.94511C5.31885 11.5054 3.5 11.3188 3.5 14.2205C3.75295 17.1352 6.36177 17.8476 12 17.8476Z" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
															<path d="M14.3888 20.8572C13.0247 22.372 10.8967 22.3899 9.51947 20.8572" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														</svg>

														<span class="ms-2">Notification </span>
													</a>
												</div>
												<div class="card-footer px-0 py-2">
													<a href="javascript:void(0);" class="dropdown-item ai-icon ">
														<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path fill-rule="evenodd" clip-rule="evenodd" d="M20.8066 7.62355L20.1842 6.54346C19.6576 5.62954 18.4907 5.31426 17.5755 5.83866V5.83866C17.1399 6.09528 16.6201 6.16809 16.1307 6.04103C15.6413 5.91396 15.2226 5.59746 14.9668 5.16131C14.8023 4.88409 14.7139 4.56833 14.7105 4.24598V4.24598C14.7254 3.72916 14.5304 3.22834 14.17 2.85761C13.8096 2.48688 13.3145 2.2778 12.7975 2.27802H11.5435C11.0369 2.27801 10.5513 2.47985 10.194 2.83888C9.83666 3.19791 9.63714 3.68453 9.63958 4.19106V4.19106C9.62457 5.23686 8.77245 6.07675 7.72654 6.07664C7.40418 6.07329 7.08843 5.98488 6.8112 5.82035V5.82035C5.89603 5.29595 4.72908 5.61123 4.20251 6.52516L3.53432 7.62355C3.00838 8.53633 3.31937 9.70255 4.22997 10.2322V10.2322C4.82187 10.574 5.1865 11.2055 5.1865 11.889C5.1865 12.5725 4.82187 13.204 4.22997 13.5457V13.5457C3.32053 14.0719 3.0092 15.2353 3.53432 16.1453V16.1453L4.16589 17.2345C4.41262 17.6797 4.82657 18.0082 5.31616 18.1474C5.80575 18.2865 6.33061 18.2248 6.77459 17.976V17.976C7.21105 17.7213 7.73116 17.6515 8.21931 17.7821C8.70746 17.9128 9.12321 18.233 9.37413 18.6716C9.53867 18.9488 9.62708 19.2646 9.63043 19.5869V19.5869C9.63043 20.6435 10.4869 21.5 11.5435 21.5H12.7975C13.8505 21.5 14.7055 20.6491 14.7105 19.5961V19.5961C14.7081 19.088 14.9088 18.6 15.2681 18.2407C15.6274 17.8814 16.1154 17.6806 16.6236 17.6831C16.9451 17.6917 17.2596 17.7797 17.5389 17.9393V17.9393C18.4517 18.4653 19.6179 18.1543 20.1476 17.2437V17.2437L20.8066 16.1453C21.0617 15.7074 21.1317 15.1859 21.0012 14.6963C20.8706 14.2067 20.5502 13.7893 20.111 13.5366V13.5366C19.6717 13.2839 19.3514 12.8665 19.2208 12.3769C19.0902 11.8872 19.1602 11.3658 19.4153 10.9279C19.5812 10.6383 19.8213 10.3981 20.111 10.2322V10.2322C21.0161 9.70283 21.3264 8.54343 20.8066 7.63271V7.63271V7.62355Z" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
															<circle cx="12.175" cy="11.889" r="2.63616" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
														</svg>

														<span class="ms-2">Settings </span>
													</a>
													<a href="{{route('logout')}}" class="dropdown-item ai-icon">
														<svg class="logout-svg" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
															<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
															<polyline points="16 17 21 12 16 7"></polyline>
															<line x1="21" y1="12" x2="9" y2="12"></line>
														</svg>
														<span class="ms-2 text-danger">Logout </span>
													</a>
												</div>
											</div>

										</div>
									</div>
								</li>
							</ul>
						</div>
					</div>
				</nav>
			</div>
		</div>

		<!--**********************************
            Header end ti-comment-alt
        ***********************************-->

		<!--**********************************
            Sidebar start
        ***********************************-->
		<div class="deznav">
			<div class="deznav-scroll">
				<ul class="metismenu" id="menu">
					<li class="menu-title">STOCK</li>
						<li><a class="" href="javascript:void(0);" aria-expanded="false"> <a href="{{ route('categorie') }}" class="nav-text">
									<div class="menu-icon">
										<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" width="24" height="24" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 40 40" enable-background="new 0 0 40 40" xml:space="preserve" fill="#79667a">
											<g id="SVGRepo_bgCarrier" stroke-width="0"></g>
											<g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
											<g id="SVGRepo_iconCarrier">
												<g display="none">
													<path display="inline" d="M20.01,36.5c-0.277,0-0.537-0.137-0.693-0.368L9.468,21.529c-1.171-1.861-1.79-3.993-1.79-6.162 C7.678,8.824,13.206,3.5,20,3.5c6.795,0,12.322,5.324,12.322,11.867c0,2.164-0.612,4.284-1.77,6.129l-9.851,14.636 C20.547,36.363,20.287,36.5,20.01,36.5L20.01,36.5z M20,5.17c-5.873,0-10.652,4.574-10.652,10.197c0,1.854,0.525,3.669,1.52,5.251 l9.14,13.55l9.146-13.581c0.981-1.566,1.499-3.371,1.499-5.22C30.652,9.744,25.873,5.17,20,5.17L20,5.17z"></path>
													<path display="inline" d="M20,20.857c-3.159,0-5.728-2.482-5.728-5.535c0-3.051,2.569-5.534,5.728-5.534s5.729,2.483,5.729,5.534 C25.729,18.375,23.158,20.857,20,20.857L20,20.857z M20,11.458c-2.237,0-4.057,1.734-4.057,3.864c0,2.13,1.82,3.865,4.057,3.865 s4.058-1.734,4.058-3.865C24.058,13.192,22.236,11.458,20,11.458L20,11.458z"></path>
												</g>
												<path display="none" d="M36.705,34.289L26.059,23.615c3.918-4.69,3.688-11.708-0.707-16.114C23.1,5.243,20.104,4,16.919,4 S10.74,5.243,8.488,7.501c-4.647,4.66-4.647,12.241,0,16.899c2.253,2.257,5.248,3.5,8.431,3.5c2.866,0,5.573-1.015,7.728-2.86 l10.639,10.665C35.479,35.902,35.738,36,35.994,36s0.514-0.098,0.709-0.293C37.096,35.316,37.097,34.68,36.705,34.289z M9.766,23.126c-3.945-3.958-3.945-10.395,0-14.351c1.912-1.914,4.452-2.97,7.153-2.97s5.243,1.056,7.153,2.97 c3.946,3.956,3.946,10.394,0,14.351c-1.91,1.914-4.452,2.969-7.153,2.969S11.678,25.04,9.766,23.126z"></path>
												<path display="none" d="M25.38,34.848c-0.066,0-0.136-0.009-0.206-0.024l-10.498-2.561l-10.61,2.561 c-0.069,0.016-0.139,0.024-0.205,0.024c-0.191,0-0.38-0.064-0.532-0.184C3.12,34.5,3,34.252,3,33.986V8.635 c0-0.397,0.27-0.741,0.657-0.836l10.76-2.623l0.407,0.003l10.504,2.558l10.607-2.561c0.065-0.016,0.135-0.023,0.203-0.023 c0.195,0,0.38,0.063,0.533,0.183C36.881,5.499,37,5.746,37,6.012v25.352c0,0.397-0.27,0.741-0.656,0.837l-10.759,2.622 C25.516,34.839,25.446,34.848,25.38,34.848L25.38,34.848z M15.481,30.688l9.039,2.203V9.311l-9.039-2.203V30.688z M26.24,9.311 v23.58l9.039-2.202V7.108L26.24,9.311z M4.721,9.311v23.58l9.039-2.202V7.108L4.721,9.311z"></path>
												<g display="none">
													<path display="inline" d="M9.708,35C7.112,35,5,32.893,5,30.303c0-2.592,2.112-4.699,4.708-4.699c2.595,0,4.707,2.107,4.707,4.699 C14.415,32.893,12.303,35,9.708,35L9.708,35z M9.708,27.445c-1.578,0-2.863,1.281-2.863,2.857c0,1.574,1.285,2.855,2.863,2.855 c1.578,0,2.861-1.281,2.861-2.855C12.568,28.727,11.285,27.445,9.708,27.445L9.708,27.445z"></path>
													<path display="inline" d="M24.574,35c-0.621,0-1.125-0.505-1.125-1.126c0-9.552-7.771-17.324-17.323-17.324 C5.505,16.55,5,16.045,5,15.425s0.505-1.126,1.126-1.126c10.792,0,19.573,8.781,19.573,19.575C25.699,34.495,25.193,35,24.574,35 L24.574,35z"></path>
													<path display="inline" d="M33.916,35c-0.597,0-1.082-0.486-1.082-1.084c0-14.75-12-26.751-26.751-26.751 C5.486,7.165,5,6.68,5,6.083C5,5.486,5.486,5,6.083,5C22.027,5,35,17.972,35,33.916C35,34.514,34.514,35,33.916,35L33.916,35z"></path>
												</g>
												<g display="none">
													<path display="inline" fill-rule="evenodd" clip-rule="evenodd" d="M20,29.616c-6.911,0-13.412-3.681-17-9.615 c3.588-5.935,10.089-9.617,17-9.617c6.91,0,13.412,3.682,17,9.617C33.412,25.936,26.91,29.616,20,29.616L20,29.616z M19.998,12.254 c-5.817,0-11.309,2.848-14.687,7.618l-0.088,0.125l0.088,0.124c3.378,4.77,8.87,7.618,14.687,7.618 c5.82,0,11.311-2.849,14.687-7.618l0.089-0.124l-0.089-0.125C31.309,15.103,25.818,12.254,19.998,12.254L19.998,12.254z"></path>
													<path display="inline" fill-rule="evenodd" clip-rule="evenodd" d="M19.987,13.521c-3.574,0-6.478,2.9-6.478,6.479 c0,3.579,2.904,6.478,6.478,6.478c3.581,0,6.478-2.898,6.478-6.478C26.465,16.42,23.568,13.521,19.987,13.521z M19.987,24.857 c-2.68,0-4.858-2.175-4.858-4.858s2.178-4.859,4.858-4.859c2.686,0,4.858,2.175,4.858,4.859S22.673,24.857,19.987,24.857z"></path>
												</g>
												<path display="none" d="M7.336,35.5c-0.399,0-0.725-0.325-0.725-0.726v-7.599c0-0.4,0.326-0.725,0.725-0.725h3.181v-6.336 c0-0.342,0.276-0.619,0.619-0.619h8.247v-5.949h-3.181c-0.398,0-0.725-0.325-0.725-0.726V5.223c0-0.399,0.326-0.723,0.725-0.723 h7.598c0.398,0,0.725,0.324,0.725,0.723v7.599c0,0.401-0.326,0.726-0.725,0.726H20.62v5.949h8.245c0.341,0,0.618,0.277,0.618,0.619 v6.336h3.182c0.397,0,0.724,0.324,0.724,0.725v7.599c0,0.399-0.326,0.725-0.724,0.725h-7.599c-0.4,0-0.726-0.325-0.726-0.725v-7.599 c0-0.4,0.325-0.725,0.726-0.725h3.179v-5.717H11.754v5.717h3.18c0.399,0,0.725,0.324,0.725,0.725v7.599 c0,0.4-0.325,0.726-0.725,0.726H7.336z M8.061,34.051h6.149V27.9H8.061V34.051z M25.79,34.051h6.149V27.9H25.79V34.051z M16.927,12.099h6.146V5.949h-6.146V12.099z"></path>
												<g display="none">
													<path display="inline" d="M11.018,35.01c-0.402,0-0.736-0.314-0.759-0.717L8.879,9.946H5.75c-0.419,0-0.76-0.342-0.76-0.76 c0-0.419,0.341-0.761,0.76-0.761h3.59L9.495,8.45L9.6,8.426h5.171V5.75c0-0.419,0.34-0.76,0.76-0.76h8.939 c0.419,0,0.76,0.341,0.76,0.76v2.676h5.174l0.175,0.028l0.118-0.028h3.554c0.419,0,0.76,0.342,0.76,0.761 c0,0.418-0.341,0.76-0.76,0.76h-3.128l-1.36,24.346c-0.023,0.402-0.356,0.718-0.759,0.718H11.018z M11.735,33.49h16.549L29.6,9.946 H10.4L11.735,33.49z M16.29,8.426h7.42V6.51h-7.42V8.426z"></path>
													<path display="inline" d="M14.302,12.201c-0.249,0.012-0.435,0.102-0.57,0.252c-0.135,0.152-0.203,0.348-0.192,0.551l0.998,17.608 c0.024,0.401,0.357,0.716,0.759,0.716v0.19l0.045-0.19c0.417-0.024,0.737-0.385,0.715-0.804l-0.999-17.606 C15.034,12.516,14.702,12.201,14.302,12.201L14.302,12.201z"></path>
													<path display="inline" d="M25.709,12.202c-0.445,0-0.776,0.314-0.8,0.716l-1,17.606c-0.022,0.419,0.298,0.779,0.717,0.804 l0.044,0.19v-0.19c0.402,0,0.735-0.314,0.757-0.716l1.001-17.608c0.011-0.203-0.058-0.398-0.192-0.551 c-0.136-0.15-0.321-0.24-0.523-0.251C25.711,12.202,25.71,12.202,25.709,12.202L25.709,12.202z"></path>
													<path display="inline" d="M20,12.201c-0.419,0-0.76,0.341-0.76,0.76v17.607c0,0.419,0.341,0.76,0.76,0.76s0.76-0.341,0.76-0.76 V12.961C20.76,12.542,20.419,12.201,20,12.201L20,12.201z"></path>
												</g>
												<g display="none">
													<path display="inline" d="M8.236,15.765C5.901,15.765,4,17.665,4,20c0,2.336,1.901,4.234,4.236,4.234 c2.336,0,4.235-1.898,4.235-4.234C12.472,17.665,10.572,15.765,8.236,15.765z M8.236,22.824c-1.557,0-2.823-1.268-2.823-2.824 c0-1.557,1.267-2.824,2.823-2.824c1.558,0,2.822,1.267,2.822,2.824C11.059,21.557,9.794,22.824,8.236,22.824z"></path>
													<path display="inline" d="M20,15.765c-2.334,0-4.236,1.899-4.236,4.235c0,2.336,1.902,4.234,4.236,4.234 c2.337,0,4.236-1.898,4.236-4.234C24.236,17.665,22.337,15.765,20,15.765z M20,22.824c-1.557,0-2.822-1.268-2.822-2.824 c0-1.557,1.266-2.824,2.822-2.824c1.559,0,2.822,1.267,2.822,2.824C22.822,21.557,21.559,22.824,20,22.824z"></path>
													<path display="inline" d="M31.764,15.765c-2.334,0-4.235,1.899-4.235,4.235c0,2.336,1.901,4.234,4.235,4.234 C34.101,24.234,36,22.336,36,20C36,17.665,34.101,15.765,31.764,15.765z M31.764,22.824c-1.556,0-2.822-1.268-2.822-2.824 c0-1.557,1.267-2.824,2.822-2.824c1.559,0,2.823,1.267,2.823,2.824C34.587,21.557,33.322,22.824,31.764,22.824z"></path>
												</g>
												<path display="none" d="M33.125,19.125H8.98L20.841,7.5c0.345-0.338,0.351-0.892,0.013-1.237s-0.892-0.35-1.237-0.012L6.262,19.339 C6.095,19.503,6,19.729,6,19.965c0,0.005,0,0.011,0,0.017C6,19.989,6,19.994,6,20c0,0.319,0.171,0.598,0.427,0.751L19.69,33.75 c0.17,0.167,0.392,0.25,0.613,0.25c0.227,0,0.453-0.088,0.625-0.262c0.338-0.346,0.332-0.9-0.013-1.238L9.055,20.875h24.07 C33.607,20.875,34,20.483,34,20S33.607,19.125,33.125,19.125z"></path>
												<path display="none" d="M34,20c0-0.32-0.172-0.599-0.428-0.751L20.31,6.25c-0.345-0.338-0.899-0.333-1.237,0.012 S18.738,7.161,19.084,7.5l11.861,11.625H6.875C6.393,19.125,6,19.517,6,20s0.393,0.875,0.875,0.875H31.02L19.158,32.5 c-0.344,0.339-0.35,0.893-0.012,1.238C19.318,33.912,19.545,34,19.771,34c0.221,0,0.442-0.083,0.612-0.25l13.353-13.089 C33.904,20.497,34,20.271,34,20.035c0-0.005-0.001-0.011-0.001-0.017C33.999,20.011,34,20.006,34,20z"></path>
												<path display="none" d="M33.75,19.616L20.66,6.262C20.496,6.095,20.271,6,20.037,6c-0.007,0-0.014,0.001-0.02,0.001S20.006,6,20,6 c-0.32,0-0.598,0.172-0.751,0.428L6.25,19.69c-0.338,0.345-0.332,0.899,0.013,1.237c0.171,0.167,0.391,0.25,0.612,0.25 c0.227-0.001,0.454-0.088,0.625-0.263l11.625-11.86v24.07C19.125,33.607,19.518,34,20,34c0.483,0,0.875-0.393,0.875-0.875V8.981 L32.5,20.841c0.338,0.345,0.893,0.35,1.237,0.013C34.082,20.515,34.088,19.96,33.75,19.616z"></path>
												<path display="none" d="M33.737,19.071c-0.345-0.337-0.899-0.332-1.237,0.014l-11.625,11.86V6.875C20.875,6.392,20.483,6,20,6 c-0.482,0-0.875,0.392-0.875,0.875V31.02L7.5,19.159c-0.338-0.345-0.892-0.351-1.237-0.013c-0.345,0.338-0.351,0.892-0.013,1.237 l13.09,13.354C19.504,33.905,19.729,34,19.965,34c0.005,0,0.012-0.001,0.018-0.001C19.989,33.999,19.994,34,20,34 c0.32,0,0.599-0.172,0.752-0.428L33.75,20.31C34.088,19.965,34.082,19.41,33.737,19.071z"></path>
												<path display="none" d="M26.714,34c-0.222,0-0.442-0.083-0.612-0.251l-13.429-13.16c-0.167-0.164-0.262-0.39-0.262-0.624 c0-0.236,0.095-0.462,0.262-0.626L26.027,6.251c0.344-0.339,0.898-0.334,1.237,0.011c0.338,0.346,0.331,0.899-0.013,1.237 L14.536,19.965l12.79,12.536c0.345,0.337,0.351,0.892,0.013,1.237C27.168,33.912,26.939,34,26.714,34z"></path>
												<path display="none" d="M13.36,34c-0.225,0-0.453-0.088-0.624-0.262c-0.339-0.346-0.333-0.899,0.01-1.237l12.717-12.466 L12.673,7.499c-0.345-0.339-0.35-0.893-0.013-1.237c0.34-0.344,0.894-0.35,1.238-0.012l13.429,13.161 c0.167,0.164,0.262,0.39,0.262,0.624c0,0.236-0.094,0.461-0.262,0.625L13.974,33.75C13.803,33.917,13.581,34,13.36,34z"></path>
												<path display="none" d="M5.938,28.131c-0.236,0-0.474-0.089-0.657-0.269c-0.368-0.362-0.375-0.956-0.012-1.325L19.37,12.149 c0.176-0.179,0.417-0.28,0.669-0.28s0.493,0.101,0.669,0.28l14.023,14.308c0.363,0.369,0.356,0.963-0.012,1.326 c-0.37,0.361-0.965,0.356-1.326-0.014L20.039,14.146L6.608,27.85C6.423,28.037,6.182,28.13,5.938,28.131z"></path>
												<path display="none" d="M19.962,28.131c-0.253,0-0.493-0.102-0.67-0.281L5.27,13.542c-0.364-0.37-0.357-0.963,0.011-1.326 c0.372-0.362,0.965-0.356,1.326,0.013l13.354,13.625l13.433-13.704c0.361-0.37,0.954-0.376,1.326-0.015 c0.368,0.363,0.375,0.957,0.013,1.327L20.632,27.85C20.454,28.029,20.214,28.131,19.962,28.131z"></path>
												<g display="none">
													<path display="inline" d="M6.72,34C6.323,34,6,33.678,6,33.281v-5.811c0-0.396,0.323-0.721,0.72-0.721h5.81 c0.397,0,0.72,0.324,0.72,0.721v5.811c0,0.396-0.323,0.719-0.72,0.719H6.72z M7.439,32.561h4.371v-4.371H7.439V32.561z"></path>
													<path display="inline" d="M17.095,34c-0.396,0-0.72-0.322-0.72-0.719v-5.811c0-0.396,0.323-0.721,0.72-0.721h5.811 c0.396,0,0.72,0.324,0.72,0.721v5.811c0,0.396-0.323,0.719-0.72,0.719H17.095z M17.815,32.561h4.371v-4.371h-4.371V32.561z"></path>
													<path display="inline" d="M27.471,34c-0.397,0-0.721-0.322-0.721-0.719v-5.811c0-0.396,0.323-0.721,0.721-0.721h5.81 c0.396,0,0.72,0.324,0.72,0.721v5.811C34,33.678,33.677,34,33.28,34H27.471z M28.189,32.561h4.371v-4.371h-4.371V32.561z"></path>
													<path display="inline" d="M6.72,23.625c-0.396,0-0.72-0.322-0.72-0.719v-5.811c0-0.397,0.323-0.72,0.72-0.72h5.81 c0.397,0,0.72,0.323,0.72,0.72v5.811c0,0.396-0.323,0.719-0.72,0.719H6.72z M7.439,22.186h4.371v-4.371H7.439V22.186z"></path>
													<path display="inline" d="M17.095,23.625c-0.396,0-0.72-0.322-0.72-0.719v-5.811c0-0.397,0.323-0.72,0.72-0.72h5.811 c0.396,0,0.72,0.323,0.72,0.72v5.811c0,0.396-0.323,0.719-0.72,0.719H17.095z M17.815,22.186h4.371v-4.371h-4.371V22.186z"></path>
													<path display="inline" d="M27.471,23.625c-0.397,0-0.721-0.322-0.721-0.719v-5.811c0-0.397,0.323-0.72,0.721-0.72h5.81 c0.396,0,0.72,0.323,0.72,0.72v5.811c0,0.396-0.323,0.719-0.72,0.719H27.471z M28.189,22.186h4.371v-4.371h-4.371V22.186z"></path>
													<path display="inline" d="M6.72,13.25C6.323,13.25,6,12.927,6,12.531v-5.81C6,6.324,6.323,6,6.72,6h5.81 c0.397,0,0.72,0.323,0.72,0.72v5.81c0,0.396-0.323,0.719-0.72,0.719H6.72z M7.439,11.811h4.371V7.439H7.439V11.811z"></path>
													<path display="inline" d="M17.095,13.25c-0.396,0-0.72-0.322-0.72-0.719v-5.81c0-0.397,0.323-0.72,0.72-0.72h5.811 c0.396,0,0.72,0.323,0.72,0.72v5.81c0,0.396-0.323,0.719-0.72,0.719H17.095z M17.815,11.811h4.371V7.439h-4.371V11.811z"></path>
													<path display="inline" d="M27.471,13.25c-0.397,0-0.721-0.322-0.721-0.719v-5.81c0-0.397,0.323-0.72,0.721-0.72h5.81 C33.677,6,34,6.324,34,6.721v5.81c0,0.396-0.323,0.719-0.72,0.719H27.471z M28.189,11.811h4.371V7.439h-4.371V11.811z"></path>
												</g>
												<g display="none">
													<path display="inline" d="M16.225,8.013h16.949C33.63,8.013,34,7.642,34,7.185c0-0.455-0.37-0.826-0.826-0.826H16.225 c-0.457,0-0.827,0.371-0.827,0.826C15.398,7.642,15.768,8.013,16.225,8.013z"></path>
													<path display="inline" d="M33.174,11.423H16.225c-0.457,0-0.827,0.369-0.827,0.826s0.37,0.826,0.827,0.826h16.949 c0.456,0,0.826-0.369,0.826-0.826S33.63,11.423,33.174,11.423z"></path>
													<path display="inline" d="M33.174,16.692H16.225c-0.457,0-0.827,0.371-0.827,0.827s0.37,0.827,0.827,0.827h16.949 c0.456,0,0.826-0.371,0.826-0.827S33.63,16.692,33.174,16.692z"></path>
													<path display="inline" d="M33.174,21.653H16.225c-0.457,0-0.827,0.371-0.827,0.827s0.37,0.827,0.827,0.827h16.949 c0.456,0,0.826-0.371,0.826-0.827S33.63,21.653,33.174,21.653z"></path>
													<path display="inline" d="M33.174,27.027H16.225c-0.457,0-0.827,0.37-0.827,0.827c0,0.456,0.37,0.826,0.827,0.826h16.949 c0.456,0,0.826-0.37,0.826-0.826C34,27.397,33.63,27.027,33.174,27.027z"></path>
													<path display="inline" d="M33.174,31.987H16.225c-0.457,0-0.827,0.371-0.827,0.828c0,0.455,0.37,0.826,0.827,0.826h16.949 c0.456,0,0.826-0.371,0.826-0.826C34,32.358,33.63,31.987,33.174,31.987z"></path>
													<path display="inline" d="M6.717,33.53C6.322,33.53,6,33.21,6,32.815v-4.961c0-0.396,0.322-0.717,0.717-0.717h4.961 c0.395,0,0.717,0.321,0.717,0.717v4.961c0,0.395-0.322,0.715-0.717,0.715H6.717z M7.434,32.098h3.526V28.57H7.434V32.098z"></path>
													<path display="inline" d="M6.717,23.196C6.322,23.196,6,22.876,6,22.48V17.52c0-0.396,0.322-0.717,0.717-0.717h4.961 c0.395,0,0.717,0.321,0.717,0.717v4.961c0,0.396-0.322,0.716-0.717,0.716H6.717z M7.434,21.763h3.526v-3.527H7.434V21.763z"></path>
													<path display="inline" d="M6.717,12.862C6.322,12.862,6,12.541,6,12.146V7.185C6,6.79,6.322,6.468,6.717,6.468h4.961 c0.395,0,0.717,0.322,0.717,0.717v4.961c0,0.396-0.322,0.717-0.717,0.717H6.717z M7.434,11.429h3.526V7.901H7.434V11.429z"></path>
												</g>
												<g display="none">
													<path display="inline" d="M34.063,10.625H5.938C5.419,10.625,5,10.204,5,9.688C5,9.17,5.419,8.75,5.938,8.75h28.125 C34.58,8.75,35,9.17,35,9.688C35,10.204,34.58,10.625,34.063,10.625"></path>
													<path display="inline" d="M34.063,20.938H5.938C5.419,20.938,5,20.517,5,20c0-0.518,0.419-0.938,0.938-0.938h28.125 C34.58,19.063,35,19.482,35,20C35,20.517,34.58,20.938,34.063,20.938"></path>
													<path display="inline" d="M34.063,31.25H5.938C5.419,31.25,5,30.829,5,30.313c0-0.518,0.419-0.938,0.938-0.938h28.125 c0.518,0,0.938,0.42,0.938,0.938C35,30.829,34.58,31.25,34.063,31.25"></path>
													<path display="inline" d="M34.063,20.938H5.938C5.419,20.938,5,20.517,5,20c0-0.518,0.419-0.938,0.938-0.938h28.125 C34.58,19.063,35,19.482,35,20C35,20.517,34.58,20.938,34.063,20.938"></path>
												</g>
												<path display="none" d="M21.414,20L33.207,8.207c0.391-0.39,0.391-1.023,0-1.414c-0.391-0.391-1.023-0.391-1.414,0L20,18.586 L8.207,6.793c-0.39-0.391-1.023-0.391-1.414,0c-0.391,0.391-0.391,1.023,0,1.414L18.586,20L6.793,31.793 c-0.391,0.391-0.391,1.023,0,1.414C6.988,33.402,7.245,33.5,7.5,33.5c0.256,0,0.511-0.098,0.707-0.293L20,21.414l11.793,11.793 c0.195,0.195,0.451,0.293,0.707,0.293s0.512-0.098,0.707-0.293c0.391-0.391,0.391-1.023,0-1.414L21.414,20z"></path>
												<path display="none" d="M9.411,35C9,35,8.653,34.658,8.653,34.254V5.758C8.653,5.34,8.992,5,9.411,5h14.706 c0.198,0,0.394,0.084,0.546,0.236l6.449,6.461c0.15,0.13,0.235,0.324,0.235,0.535v22.021C31.347,34.658,31,35,30.589,35H9.411z M10.17,33.496h19.672V12.989h-5.726c-0.419,0-0.759-0.34-0.759-0.757V6.504H10.17V33.496z M24.875,11.485h3.9l-3.9-3.914V11.485z"></path>
												<g display="none">
													<path display="inline" d="M12.966,17.262c-0.483,0-0.878,0.395-0.878,0.878s0.395,0.877,0.878,0.877h13.518 c0.483,0,0.878-0.394,0.878-0.877s-0.395-0.878-0.878-0.878H12.966L12.966,17.262z"></path>
													<path display="inline" d="M9.411,35C9,35,8.652,34.658,8.652,34.254V5.758C8.652,5.34,8.992,5,9.411,5h14.704 c0.2,0,0.395,0.084,0.547,0.236l6.449,6.461c0.15,0.13,0.236,0.324,0.236,0.534v22.022c0,0.404-0.349,0.746-0.759,0.746H9.411z M10.17,33.496h19.672V12.989h-5.727c-0.417,0-0.758-0.34-0.758-0.757V6.504H10.17V33.496z M24.875,11.485h3.9l-3.9-3.915V11.485z"></path>
													<path display="inline" d="M12.966,21.164c-0.483,0-0.878,0.395-0.878,0.878s0.395,0.878,0.878,0.878h13.518 c0.483,0,0.878-0.395,0.878-0.878s-0.395-0.878-0.878-0.878H12.966L12.966,21.164z"></path>
													<path display="inline" d="M12.966,25.065c-0.483,0-0.878,0.395-0.878,0.878c0,0.484,0.395,0.877,0.878,0.877h13.518 c0.483,0,0.878-0.393,0.878-0.877c0-0.483-0.395-0.878-0.878-0.878H12.966L12.966,25.065z"></path>
												</g>
												<g display="none">
													<path display="inline" d="M14.766,16.227c0,0.45,0.367,0.816,0.817,0.816h12.578c0.449,0,0.817-0.367,0.817-0.816 c0-0.451-0.368-0.817-0.817-0.817H15.583C15.133,15.41,14.766,15.776,14.766,16.227z"></path>
													<path display="inline" d="M32.468,10.232l-6.002-6.013C26.324,4.078,26.144,4,25.959,4H12.274c-0.389,0-0.706,0.316-0.706,0.706 v26.516c0,0.377,0.323,0.694,0.706,0.694h14.757v2.685H8.727V9.484H11.5v-1.4H8.02c-0.389,0-0.706,0.317-0.706,0.707v26.515 C7.313,35.683,7.637,36,8.02,36h19.706c0.383,0,0.706-0.317,0.706-0.694v-3.39h3.549c0.383,0,0.706-0.317,0.706-0.694V10.729 C32.687,10.533,32.607,10.354,32.468,10.232z M26.664,6.393l3.63,3.642h-3.63V6.393z M31.286,30.516H12.981V5.399h12.271v5.33 c0,0.388,0.315,0.705,0.706,0.705h5.327V30.516z"></path>
													<path display="inline" d="M28.161,19.041H15.583c-0.45,0-0.817,0.367-0.817,0.817c0,0.45,0.367,0.816,0.817,0.816h12.578 c0.449,0,0.817-0.367,0.817-0.816C28.979,19.407,28.61,19.041,28.161,19.041z"></path>
													<path display="inline" d="M28.161,22.672H15.583c-0.45,0-0.817,0.365-0.817,0.816s0.367,0.816,0.817,0.816h12.578 c0.449,0,0.817-0.365,0.817-0.816S28.61,22.672,28.161,22.672z"></path>
													<path display="inline" d="M11.5,19.495h-0.172c-0.45,0-0.817,0.367-0.817,0.816c0,0.451,0.367,0.818,0.817,0.818H11.5V19.495z"></path>
													<path display="inline" d="M11.5,23.125h-0.172c-0.45,0-0.817,0.367-0.817,0.816c0,0.451,0.367,0.818,0.817,0.818H11.5V23.125z"></path>
													<path display="inline" d="M10.511,27.573c0,0.45,0.367,0.816,0.817,0.816H11.5v-1.634h-0.172 C10.878,26.756,10.511,27.123,10.511,27.573z"></path>
												</g>
												<path display="none" d="M35.823,14.582c-0.145-0.174-0.359-0.274-0.585-0.274h-2.286V8.381c0-0.42-0.341-0.762-0.762-0.762H7.81 c-0.421,0-0.762,0.341-0.762,0.762v3.279H4.762c-0.222,0-0.435,0.097-0.579,0.267c-0.145,0.169-0.208,0.394-0.173,0.614 l3.048,19.197c0.06,0.369,0.377,0.643,0.752,0.643H32.19c0.367,0,0.683-0.264,0.75-0.625l3.048-16.549 C36.028,14.985,35.969,14.755,35.823,14.582z M8.571,9.144h22.857v5.165H16.437l-3.621-2.512c-0.127-0.089-0.277-0.136-0.435-0.136 h-3.81V9.144z M31.558,30.856H8.46L5.655,13.184h6.487l3.621,2.511c0.127,0.089,0.28,0.137,0.435,0.137h18.125L31.558,30.856z"></path>
												<path display="none" d="M8.944,35c-1.054,0-2.044-0.41-2.789-1.156C5.41,33.1,5,32.109,5,31.056s0.41-2.044,1.155-2.788 l12.549-12.549l-0.896-3.995c-0.074-0.276,0.004-0.569,0.202-0.768l5.727-5.724C23.887,5.083,24.084,5,24.295,5 c0.069,0,0.138,0.009,0.203,0.027L28.8,6.18c0.271,0.072,0.485,0.285,0.558,0.556c0.072,0.272-0.006,0.564-0.203,0.762l-4.27,4.271 l0.609,2.497l2.623,0.883l4.383-4.301c0.15-0.15,0.348-0.232,0.56-0.232c0.069,0,0.138,0.009,0.204,0.026 c0.271,0.073,0.484,0.288,0.557,0.559l1.152,4.302c0.074,0.272-0.004,0.563-0.203,0.761l-5.727,5.726 c-0.149,0.15-0.347,0.231-0.558,0.231c-0.069,0-0.138-0.009-0.203-0.027l-3.673-0.983l-2.324,2.084L11.733,33.845 C10.988,34.59,9.997,35,8.944,35L8.944,35z M19.449,11.75l1.035,3.862c0.072,0.271-0.006,0.563-0.204,0.761L7.27,29.382 c-0.447,0.446-0.694,1.042-0.694,1.674c0,0.633,0.247,1.227,0.694,1.673c0.449,0.448,1.043,0.695,1.674,0.695 c0.632,0,1.227-0.247,1.674-0.695l13.009-13.005c0.146-0.147,0.35-0.231,0.559-0.231c0.069,0,0.138,0.009,0.203,0.026l3.672,0.983 l5.131-4.89l-0.387-2.106l-0.154-0.579l-3.672,3.673c-0.149,0.149-0.348,0.231-0.558,0.231c-0.069,0-0.138-0.009-0.203-0.026 l-3.521-0.943c-0.271-0.072-0.484-0.285-0.557-0.556l-0.943-3.521c-0.072-0.272,0.006-0.564,0.203-0.762l3.673-3.672l-2.544-0.68 L19.449,11.75z"></path>
												<path display="none" d="M35.667,18.241L20.476,7.193C20.338,7.091,20.173,7.038,20,7.038s-0.337,0.054-0.477,0.155l-6.715,4.884 v-1.85c0-0.53-0.371-0.961-0.828-0.961H8.334c-0.457,0-0.828,0.432-0.828,0.961v5.706l-3.173,2.308 c-0.361,0.263-0.441,0.771-0.178,1.132c0.151,0.208,0.397,0.332,0.655,0.332c0.172,0,0.336-0.053,0.477-0.154l2.321-1.688v14.29 c0,0.447,0.363,0.811,0.81,0.811h8.178c0.447,0,0.81-0.363,0.81-0.811v-9.715h5.191v9.715c0,0.447,0.362,0.811,0.809,0.811h8.178 c0.447,0,0.811-0.363,0.811-0.811v-14.29l2.322,1.688c0.137,0.101,0.301,0.154,0.475,0.154c0.259,0,0.504-0.124,0.656-0.332 C36.107,19.011,36.027,18.504,35.667,18.241z M9.162,11.188h1.991v2.092l-1.991,1.448V11.188z M30.772,31.342h-6.558v-9.714 c0-0.446-0.363-0.81-0.811-0.81h-6.809c-0.447,0-0.81,0.364-0.81,0.81v9.714H9.228V16.684L20,8.85l10.772,7.834V31.342z"></path>
												<g display="none">
													<path display="inline" d="M9.196,36c-0.43,0-0.766-0.338-0.766-0.767c0-0.431,0.336-0.768,0.766-0.768h2.006V10.234l-0.071-0.021 c-0.667-0.201-1.228-0.588-1.666-1.148c-0.436-0.555-0.656-1.201-0.656-1.92c0-0.88,0.308-1.63,0.915-2.229 C10.337,4.308,11.092,4,11.968,4c0.888,0,1.627,0.299,2.26,0.915c0.617,0.604,0.93,1.354,0.93,2.229 c0,0.708-0.226,1.354-0.672,1.92c-0.449,0.576-0.998,0.951-1.681,1.147l-0.072,0.021v0.956l10.374,2.568 c0.359,0.089,0.602,0.397,0.602,0.77v2.013l9.285,2.478c0.355,0.093,0.543,0.315,0.572,0.681c0.027,0.363-0.113,0.622-0.417,0.77 l-9.903,4.772c-0.1,0.066-0.202,0.098-0.32,0.098c-0.144,0-0.285-0.043-0.418-0.125c-0.237-0.148-0.348-0.357-0.348-0.656v-1.558 l-9.426,3.362v8.104h2.037c0.438,0,0.782,0.337,0.782,0.768c0,0.429-0.343,0.767-0.782,0.767H9.196z M12.734,24.729l9.426-3.359 v-6.242l-9.426-2.334V24.729z M23.709,23.33l6.888-3.335l-6.888-1.85V23.33z M11.964,5.534c-0.433,0-0.836,0.166-1.137,0.468 c-0.625,0.624-0.625,1.654-0.001,2.297c0.297,0.306,0.701,0.474,1.138,0.474c0.437,0,0.848-0.168,1.16-0.473 c0.321-0.312,0.497-0.726,0.494-1.165C13.615,6.702,13.439,6.3,13.123,6C12.808,5.7,12.396,5.534,11.964,5.534L11.964,5.534z"></path>
												</g>
												<path display="none" d="M33.334,12.095h-6.857v-1.143c0-1.996-1.623-3.619-3.619-3.619h-5.714c-1.995,0-3.619,1.623-3.619,3.619 v1.143H6.667C5.196,12.095,4,13.292,4,14.762v5.714V30c0,1.471,1.196,2.666,2.667,2.666h26.667C34.805,32.666,36,31.471,36,30 v-9.524v-5.714C36,13.292,34.805,12.095,33.334,12.095z M15.048,10.952c0-1.154,0.94-2.095,2.095-2.095h5.714 c1.155,0,2.095,0.941,2.095,2.095v1.143h-9.904V10.952z M5.524,14.762c0-0.631,0.513-1.143,1.143-1.143h26.667 c0.631,0,1.143,0.512,1.143,1.143v4.953H5.524V14.762z M24.762,21.238h3.81v2.158h-3.81V21.238z M11.43,21.238h3.81v2.158h-3.81 V21.238z M33.334,31.143H6.667c-0.63,0-1.143-0.514-1.143-1.143v-8.762h4.382v2.92c0,0.422,0.34,0.762,0.762,0.762h5.333 c0.421,0,0.762-0.34,0.762-0.762v-2.92h6.476v2.92c0,0.422,0.342,0.762,0.762,0.762h5.334c0.421,0,0.762-0.34,0.762-0.762v-2.92 h4.381V30C34.477,30.629,33.965,31.143,33.334,31.143z"></path>
												<path display="none" d="M25.033,14.427v-5.28c1.936-0.543,3.324-2.324,3.324-4.388c0-0.42-0.34-0.76-0.76-0.76H12.402 c-0.419,0-0.76,0.339-0.76,0.76c0,2.063,1.389,3.844,3.324,4.388v5.28c-1.935,0.543-3.324,2.324-3.324,4.389v1.899 c0,0.419,0.34,0.759,0.76,0.759h5.01c0.125,3.184,0.419,6.59,0.821,9.459c0.186,1.328,0.384,2.461,0.572,3.277 C19.009,35.09,19.218,36,20,36c0.781,0,0.991-0.91,1.195-1.789c0.188-0.816,0.386-1.949,0.572-3.277 c0.402-2.869,0.697-6.275,0.822-9.459h5.008c0.42,0,0.76-0.34,0.76-0.759v-1.899C28.357,16.751,26.969,14.97,25.033,14.427z M20,32.434c-0.412-2.4-0.888-6.395-1.068-10.959h2.137C20.891,26.039,20.414,30.033,20,32.434z M26.838,19.956h-4.982h-3.711 h-4.982v-1.14c0-1.531,1.144-2.826,2.659-3.015c0.38-0.047,0.665-0.371,0.665-0.754V8.527c0-0.383-0.285-0.706-0.665-0.753 c-1.256-0.156-2.258-1.073-2.563-2.254h13.482c-0.305,1.181-1.306,2.098-2.561,2.254c-0.38,0.047-0.667,0.371-0.667,0.753v6.521 c0,0.383,0.287,0.707,0.667,0.754c1.516,0.189,2.657,1.484,2.657,3.015V19.956z"></path>
												<g display="none">
													<path display="inline" d="M27.758,32.244L34,19.074V7.756H21.241V19.76h4.87l-4.87,12.484H27.758z M23.146,17.855V9.662h8.948 v8.983l-5.543,11.693h-2.522l4.868-12.482H23.146z"></path>
													<path display="inline" d="M12.517,32.244l6.242-13.17V7.756H6V19.76h4.871L6,32.244H12.517z M7.905,17.855V9.662h8.948v8.983 l-5.542,11.693H8.789l4.868-12.482H7.905z"></path>
												</g>
												<g display="none">
													<path display="inline" d="M23.83,28.146c-0.414,0-0.75,0.337-0.75,0.75v5.25H8.287V5.854H23.08v5.25c0,0.414,0.336,0.75,0.75,0.75 s0.75-0.336,0.75-0.75v-6c0-0.414-0.336-0.75-0.75-0.75H7.537c-0.414,0-0.75,0.336-0.75,0.75v29.793c0,0.415,0.336,0.75,0.75,0.75 H23.83c0.414,0,0.75-0.335,0.75-0.75v-6C24.58,28.483,24.244,28.146,23.83,28.146z"></path>
													<path display="inline" d="M34.168,24.248l-2.48-8.688c-0.08-0.277-0.311-0.484-0.594-0.533c-0.285-0.05-0.572,0.069-0.738,0.304 L29.307,16.8c-1.635-1.122-3.586-1.735-5.693-1.783c-0.02-0.001-0.037,0-0.057,0.001c-4.104,0.216-6.771,1.523-10.574,5.178 c-0.258,0.248-0.305,0.642-0.115,0.942c0.191,0.302,0.568,0.426,0.902,0.3c1.627-0.619,3.34-0.946,4.955-0.946 c1.795,0,4.295,0.403,6.336,2.252l-0.947,1.327c-0.162,0.229-0.186,0.529-0.057,0.779s0.387,0.407,0.668,0.407h8.738l0,0 c0.416,0,0.75-0.336,0.75-0.75C34.213,24.416,34.197,24.329,34.168,24.248z M26.182,23.757l0.475-0.665 c0.209-0.292,0.18-0.692-0.068-0.953c-1.961-2.059-4.68-3.147-7.863-3.147c-0.754,0-1.527,0.063-2.305,0.188 c2.352-1.809,4.373-2.511,7.188-2.663c2.041,0.052,3.906,0.717,5.391,1.925c0.162,0.131,0.369,0.189,0.574,0.161 c0.205-0.027,0.391-0.139,0.51-0.308l0.59-0.826l1.795,6.288H26.182z"></path>
												</g>
												<path display="none" d="M11.087,35.498c-0.655,0-1.272-0.256-1.737-0.719l-4.128-4.13C4.756,30.185,4.5,29.567,4.5,28.912 c0-0.656,0.256-1.274,0.722-1.738l8.354-8.355c0.466-0.464,1.083-0.719,1.738-0.719c0.656,0,1.274,0.255,1.736,0.719l1.483,1.484 l1.771-1.771l-1.485-1.482c-0.463-0.464-0.72-1.082-0.72-1.738s0.257-1.272,0.72-1.737l8.356-8.354 c0.463-0.465,1.08-0.72,1.737-0.72s1.274,0.254,1.737,0.72l4.13,4.128c0.464,0.463,0.72,1.08,0.72,1.737s-0.256,1.275-0.72,1.738 l-8.355,8.355c-0.464,0.465-1.081,0.72-1.738,0.72c-0.654,0-1.272-0.255-1.736-0.72l-1.483-1.484l-1.77,1.771l1.483,1.482 c0.466,0.464,0.72,1.081,0.72,1.736c0,0.656-0.254,1.273-0.72,1.738l-8.354,8.355C12.361,35.242,11.744,35.498,11.087,35.498 L11.087,35.498z M15.313,19.747c-0.125,0-0.365,0.03-0.571,0.236l-8.356,8.356c-0.206,0.206-0.237,0.448-0.237,0.573 s0.031,0.366,0.237,0.572l4.13,4.13c0.207,0.207,0.447,0.237,0.571,0.237c0.125,0,0.367-0.03,0.573-0.237l8.356-8.354 c0.207-0.207,0.236-0.448,0.236-0.574c0-0.124-0.029-0.364-0.236-0.57l-1.483-1.486l-2.482,2.484 c-0.155,0.156-0.362,0.242-0.581,0.242c-0.222,0-0.428-0.086-0.582-0.242c-0.321-0.322-0.321-0.844-0.002-1.163l2.484-2.483 l-1.483-1.483C15.679,19.777,15.438,19.747,15.313,19.747L15.313,19.747z M24.651,14.526c0.219,0,0.426,0.085,0.58,0.24 c0.156,0.156,0.244,0.363,0.244,0.583s-0.088,0.426-0.242,0.581l-2.604,2.602l1.485,1.483c0.206,0.206,0.446,0.236,0.571,0.236 c0.126,0,0.367-0.03,0.574-0.235l8.354-8.356c0.208-0.206,0.237-0.448,0.237-0.574c0-0.125-0.029-0.365-0.235-0.573l-4.129-4.128 c-0.208-0.208-0.449-0.238-0.574-0.238s-0.367,0.03-0.573,0.238l-8.354,8.354c-0.208,0.206-0.239,0.448-0.239,0.573 s0.031,0.366,0.236,0.573l1.483,1.483l2.601-2.602C24.225,14.612,24.431,14.526,24.651,14.526L24.651,14.526z"></path>
												<g display="none">
													<path display="inline" fill-rule="evenodd" clip-rule="evenodd" d="M13.786,29.113c-1.022,0-1.853-0.829-1.853-1.85l-0.245-1.479 l-0.287-1.924c-0.052-0.188-0.076-0.348-0.076-0.498L9.373,9.702L9.035,7.667H5.377C4.894,7.667,4.5,7.274,4.5,6.791 c0-0.482,0.394-0.875,0.877-0.875h3.899c0.056,0,0.111,0.014,0.169,0.03l0.025,0.006l0.075,0.007 C9.652,5.93,9.708,5.915,9.763,5.915c0.484,0,0.878,0.393,0.878,0.875l0.186,1.122l0.097-0.017 c0.099-0.017,0.199-0.033,0.304-0.033h22.421c1.021,0,1.852,0.831,1.852,1.853v11.699c0,1.021-0.83,1.851-1.852,1.851 c-0.092,0.001-9.072,0.071-14.472,0.638c-2.596,0.273-5.058,1.01-5.75,1.229l-0.079,0.025l0.329,2.203h18.997 c0.482,0,0.877,0.394,0.877,0.877s-0.395,0.876-0.877,0.876H13.786z M12.445,9.618c-0.592,0-1.073,0.48-1.073,1.071l1.626,11.387 c-0.001,0.578,0.481,1.059,1.074,1.059c0.054-0.015,1.638-0.682,4.483-1.018c4.797-0.565,14.026-0.605,14.12-0.605 c0.59,0,1.072-0.48,1.072-1.073v-9.75c0-0.59-0.482-1.071-1.072-1.071H12.445z"></path>
													<path display="inline" fill-rule="evenodd" clip-rule="evenodd" d="M15.948,30.188c-1.076,0-1.948,0.872-1.948,1.949 c0,1.076,0.872,1.948,1.948,1.948c1.079,0,1.951-0.872,1.951-1.948C17.899,31.06,17.027,30.188,15.948,30.188z"></path>
													<circle display="inline" fill-rule="evenodd" clip-rule="evenodd" cx="29.598" cy="32.136" r="1.949"></circle>
												</g>
												<path display="none" fill="#010101" d="M32,10.465c0-0.948-0.66-2.295-3.808-3.337C25.993,6.4,23.084,6,20,6 c-3.083,0-5.993,0.4-8.192,1.128C8.661,8.169,8,9.517,8,10.465c0,0.008,0,0.014,0.001,0.022C8.001,10.491,8,10.495,8,10.496v6.326 c0,0.007,0,0.014,0.001,0.023C8.001,16.848,8,16.851,8,16.853v6.325c0,0.008,0,0.016,0.001,0.023c0,0.003-0.001,0.007-0.001,0.01 v6.324c0,0.947,0.661,2.295,3.808,3.337C14.007,33.6,16.917,34,20,34c3.084,0,5.993-0.4,8.192-1.128 C31.34,31.83,32,30.482,32,29.535v-6.324c0-0.003,0-0.007,0-0.01c0-0.008,0-0.016,0-0.023v-6.325c0-0.002,0-0.005,0-0.008 c0-0.009,0-0.016,0-0.023v-6.326c0-0.001,0-0.005,0-0.009C32,10.479,32,10.473,32,10.465z M30.5,29.535 c0,1.215-4.09,2.977-10.5,2.977S9.5,30.75,9.5,29.535v-4.052c0.557,0.371,1.306,0.732,2.308,1.063 c2.199,0.729,5.109,1.129,8.192,1.129c3.084,0,5.993-0.4,8.192-1.129c1.001-0.331,1.751-0.692,2.308-1.063V29.535z M30.5,23.178 c0,1.214-4.09,2.977-10.5,2.977S9.5,24.392,9.5,23.178v-4.052c0.557,0.371,1.306,0.733,2.308,1.065 c2.199,0.728,5.109,1.127,8.192,1.127c3.084,0,5.993-0.4,8.192-1.127c1.001-0.332,1.751-0.694,2.308-1.065V23.178z M30.5,16.822 c0,1.213-4.09,2.975-10.5,2.975S9.5,18.035,9.5,16.822v-4.053c0.557,0.371,1.306,0.733,2.308,1.065 c2.199,0.728,5.109,1.128,8.192,1.128c3.084,0,5.993-0.4,8.192-1.128c1.001-0.332,1.751-0.694,2.308-1.065V16.822z M20,13.44 c-6.41,0-10.5-1.762-10.5-2.975c0-1.214,4.09-2.976,10.5-2.976s10.5,1.762,10.5,2.976C30.5,11.678,26.41,13.44,20,13.44z"></path>
												<path display="none" fill="#010101" d="M31,10V6.667C31,6.299,30.647,6,30.214,6H9.785C9.353,6,9,6.299,9,6.667V10 c0,0.369,0.353,0.667,0.785,0.667h1.179v0.996c0,3.418,2.296,6.533,5.893,8.052v0.569c-3.596,1.518-5.893,4.629-5.893,8.049v1.002 H9.785C9.353,29.334,9,29.633,9,29.999v3.335C9,33.702,9.353,34,9.785,34h20.429C30.647,34,31,33.702,31,33.334v-3.335 c0-0.366-0.353-0.665-0.786-0.665h-1.179v-1.002c0-3.42-2.297-6.533-5.896-8.051v-0.565c3.599-1.518,5.896-4.632,5.896-8.054v-0.996 h1.179C30.647,10.667,31,10.369,31,10z M28.572,30.666h0.855v2H10.571v-2h1.179h16.5H28.572z M27.18,13.566 c-0.148,0.574-0.566,1.333-0.566,1.333c-0.914,1.655-2.516,3.018-4.575,3.783c-0.286,0.106-0.47,0.346-0.47,0.611v1.413 c0,0.265,0.184,0.504,0.47,0.611c3.296,1.226,5.427,3.979,5.427,7.016v1.003h-0.686h-2.015h-9.532h-1.998h-0.7v-1.002 c0-3.037,2.13-5.789,5.423-7.016c0.286-0.105,0.47-0.344,0.47-0.609V19.29c0-0.264-0.184-0.503-0.47-0.61 c-2.057-0.766-3.658-2.127-4.572-3.782c-0.344-0.56-0.565-1.333-0.565-1.333c-0.187-0.613-0.286-1.252-0.286-1.903v-0.985h14.93 v0.985C27.465,12.313,27.365,12.953,27.18,13.566z M29.428,9.333H28.25c-0.046,0-0.09,0.004-0.134,0.01H11.883 c-0.043-0.006-0.087-0.01-0.133-0.01h-1.179v-2h18.856V9.333z"></path>
												<path display="none" fill="#010101" d="M29.112,30.927H9.876C6.085,30.927,3,27.842,3,24.051c0-3.617,2.806-6.591,6.356-6.858 c0.77-2.392,3.021-4.066,5.583-4.066c0.369,0,0.744,0.041,1.133,0.125c1.362-2.559,4.023-4.177,6.963-4.177 c3.729,0,6.934,2.659,7.688,6.276C34.342,16.105,37,19.311,37,23.039C37,27.389,33.462,30.927,29.112,30.927z M9.833,18.791 c-2.879,0.024-5.215,2.375-5.215,5.26c0,2.898,2.359,5.258,5.258,5.258h19.236c3.457,0,6.271-2.813,6.271-6.27 c0-3.122-2.35-5.78-5.466-6.185c-0.364-0.048-0.651-0.334-0.698-0.699c-0.404-3.115-3.063-5.463-6.184-5.463 c-2.527,0-4.794,1.504-5.779,3.831c-0.163,0.387-0.596,0.584-0.996,0.453c-0.48-0.156-0.912-0.232-1.32-0.232 c-2.018,0-3.769,1.434-4.164,3.409c-0.076,0.377-0.408,0.65-0.793,0.65C9.921,18.803,9.869,18.796,9.833,18.791z"></path>
												<g display="none">
													<path display="inline" fill="#010101" d="M29.364,15.71c-0.431,0-0.78,0.35-0.78,0.78v3.901c0,4.733-3.851,8.585-8.584,8.585 s-8.585-3.852-8.585-8.585v-3.901c0-0.431-0.35-0.78-0.78-0.78c-0.432,0-0.78,0.35-0.78,0.78v3.901 c0,5.331,4.134,9.716,9.365,10.116v3.932h-5.463c-0.432,0-0.781,0.349-0.781,0.78c0,0.431,0.35,0.78,0.781,0.78h12.486 c0.431,0,0.78-0.35,0.78-0.78c0-0.432-0.35-0.78-0.78-0.78H20.78v-3.932c5.23-0.4,9.365-4.785,9.365-10.116v-3.901 C30.146,16.06,29.796,15.71,29.364,15.71z"></path>
													<path display="inline" fill="#010101" d="M20,27.025c3.657,0,6.633-2.975,6.633-6.633v-9.76C26.633,6.976,23.657,4,20,4 s-6.633,2.976-6.633,6.633v9.76C13.367,24.051,16.343,27.025,20,27.025z M14.928,10.633c0-2.797,2.275-5.072,5.072-5.072 s5.072,2.275,5.072,5.072v9.76c0,2.797-2.275,5.072-5.072,5.072s-5.072-2.275-5.072-5.072V10.633z"></path>
												</g>
												<g display="none">
													<path display="inline" fill="#010101" d="M22.603,19.604c1.136-0.807,1.88-2.131,1.88-3.626c0-2.452-1.994-4.446-4.444-4.446 c-2.451,0-4.445,1.994-4.445,4.446c0,1.495,0.745,2.82,1.881,3.627l-5.008,14.432c-0.132,0.378,0.068,0.791,0.447,0.924 C12.991,34.986,13.072,35,13.15,35c0.3,0,0.581-0.188,0.684-0.488l1.02-2.933h10.37l1.017,2.933C26.344,34.813,26.626,35,26.927,35 c0.078,0,0.157-0.014,0.237-0.039c0.378-0.133,0.578-0.546,0.446-0.924L22.603,19.604z M20.038,12.991 c1.646,0,2.986,1.34,2.986,2.987c0,1.646-1.34,2.986-2.986,2.986c-1.647,0-2.986-1.34-2.986-2.986 C17.052,14.331,18.391,12.991,20.038,12.991z M20.038,20.423c0.435,0,0.854-0.064,1.252-0.181l1.603,4.622h-5.709l1.604-4.622 C19.185,20.359,19.604,20.423,20.038,20.423z M15.356,30.129l1.324-3.814h6.715l1.325,3.814H15.356z"></path>
													<path display="inline" fill="#010101" d="M14.12,21.617c0.142,0.142,0.327,0.212,0.511,0.212c0.187,0,0.373-0.07,0.515-0.212 c0.282-0.283,0.282-0.743,0-1.025c-1.234-1.231-1.913-2.87-1.913-4.613c0-1.743,0.678-3.381,1.911-4.613 c0.282-0.283,0.282-0.742,0-1.026c-0.285-0.282-0.743-0.282-1.025,0c-1.507,1.506-2.336,3.508-2.336,5.639 C11.782,18.108,12.612,20.111,14.12,21.617z"></path>
													<path display="inline" fill="#010101" d="M12.581,23.154c-1.919-1.916-2.974-4.465-2.974-7.176c0-2.71,1.055-5.259,2.973-7.178 c0.283-0.283,0.283-0.742,0-1.025c-0.284-0.283-0.743-0.282-1.025,0.001c-2.191,2.191-3.398,5.104-3.398,8.202 s1.208,6.011,3.4,8.202c0.142,0.142,0.326,0.212,0.512,0.212s0.372-0.07,0.513-0.212C12.864,23.896,12.864,23.438,12.581,23.154z"></path>
													<path display="inline" fill="#010101" d="M5.982,15.979c0-3.678,1.432-7.137,4.034-9.741c0.283-0.283,0.283-0.742,0-1.025 c-0.283-0.283-0.743-0.283-1.025,0c-2.876,2.877-4.46,6.7-4.46,10.766c0,4.065,1.584,7.889,4.46,10.766 c0.142,0.141,0.327,0.211,0.513,0.211s0.372-0.07,0.513-0.211c0.283-0.284,0.283-0.744,0-1.026 C7.415,23.115,5.982,19.656,5.982,15.979z"></path>
													<path display="inline" fill="#010101" d="M26.768,15.979c0,1.742-0.679,3.38-1.911,4.612c-0.282,0.282-0.282,0.741,0,1.024 c0.142,0.142,0.328,0.213,0.514,0.213c0.185,0,0.37-0.071,0.512-0.213c1.507-1.506,2.337-3.508,2.337-5.637 c0-2.131-0.831-4.134-2.338-5.64c-0.283-0.283-0.741-0.282-1.026,0c-0.282,0.283-0.282,0.742,0.001,1.025 C26.089,12.596,26.768,14.235,26.768,15.979z"></path>
													<path display="inline" fill="#010101" d="M28.445,7.775c-0.285-0.283-0.744-0.282-1.026,0.001c-0.284,0.283-0.284,0.742,0,1.024 c1.917,1.917,2.973,4.466,2.973,7.178c0,2.709-1.055,5.258-2.971,7.178c-0.284,0.282-0.284,0.74,0,1.024 c0.142,0.142,0.328,0.212,0.513,0.212c0.186,0,0.372-0.07,0.513-0.212c2.19-2.192,3.397-5.105,3.397-8.202 C31.844,12.879,30.636,9.966,28.445,7.775z"></path>
													<path display="inline" fill="#010101" d="M31.007,5.212c-0.282-0.282-0.741-0.282-1.025,0c-0.283,0.283-0.283,0.743,0,1.025 c2.603,2.603,4.037,6.063,4.037,9.741c0,3.677-1.434,7.136-4.035,9.74c-0.283,0.283-0.283,0.741,0,1.025 c0.141,0.141,0.327,0.211,0.513,0.211c0.185,0,0.371-0.07,0.513-0.211c2.876-2.879,4.459-6.701,4.459-10.766 C35.468,11.912,33.884,8.089,31.007,5.212z"></path>
												</g>
												<g display="none">
													<path display="inline" fill="#010101" d="M26.197,5c-4.854,0-8.803,3.948-8.803,8.802c0,0.704,0.084,1.402,0.249,2.082L5,28.554V35 h6.979v-3.542h3.542v-3.542h3.541v-3.541h3.056l2.014-2.016c0.674,0.163,1.367,0.244,2.066,0.244c4.853,0,8.803-3.947,8.803-8.801 C35,8.949,31.05,5,26.197,5z M26.197,20.938c-0.705,0-1.403-0.103-2.074-0.307l-0.476-0.144l-2.223,2.221h-4.03v3.542h-3.541v3.541 h-3.541v3.542H6.667v-4.091l12.851-12.875l-0.146-0.479c-0.205-0.674-0.311-1.376-0.311-2.086c0-3.935,3.2-7.136,7.136-7.136 c3.935,0,7.135,3.201,7.135,7.136C33.332,17.737,30.132,20.938,26.197,20.938z"></path>
													<circle display="inline" fill="#010101" cx="27.671" cy="12.348" r="1.666"></circle>
												</g>
												<path display="none" fill="#040305" d="M5.812,35.5V7.128h6.317V4.5h1.594v2.628h12.402V4.5h1.604v2.628h6.458V35.5H5.812z M32.584,33.896V14.626H7.416v19.269H32.584z M32.584,13.022V8.733h-4.854v1.675h-1.604V8.733H13.723v1.675h-1.594V8.733H7.416 v4.289H32.584z"></path>
												<path display="none" fill-rule="evenodd" clip-rule="evenodd" d="M22.672,29.195l-7.148,3.457c-0.331-0.021-0.63-0.235-0.951-0.766 L5,6.985c0.013-0.354,0.356-0.697,0.778-0.697l28.958,15.838c0.131,0.141,0.304,0.615,0.256,0.94 c-0.018,0.122-0.063,0.202-0.135,0.239l-6.256,3.024v5.654c0,0.926-0.731,1.685-1.646,1.726L22.672,29.195z M23.732,28.689 l2.346,2.471c0.339,0.345,0.504,0.492,0.673,0.492h0.001c0.115,0,0.261-0.062,0.297-0.363c0.016-0.135,0.018-0.341,0.018-0.622 v-3.22l0.012-0.011l0.012-0.133l-0.014-0.102l-0.007-0.004l-0.003-0.651l-0.003,0.002c0.008-0.487,0.029-1.026,0.029-1.026 l0.005-0.103l-8.106-5.941l-0.256,0.283l5.957,6.661l0.036-0.019l0.786,0.937l0.293,0.328L23.732,28.689z M9.12,9.995 c-0.448,0-0.812,0.363-0.812,0.811l7.175,18.895c0.195,0.325,0.464,0.665,0.957,0.665l6.112-2.922l0.146-0.038l1.488-0.735 l-9.567-10.689l13.229,8.908l3.224-1.551c0.103-0.054,0.224-0.163,0.259-0.392c0.043-0.292-0.086-0.704-0.281-0.898L9.169,9.995 H9.12z"></path>
												<path display="none" d="M34.285,10H5.714C5.32,10,5,10.319,5,10.714v18.571C5,29.68,5.32,30,5.714,30h28.571 C34.681,30,35,29.68,35,29.285V10.714C35,10.319,34.681,10,34.285,10z M6.429,12.269l8.818,7.068l-8.818,8.124V12.269z M20,21.318 l-12.335-9.89h24.671L20,21.318z M16.374,20.241l3.178,2.548c0.001,0,0.003,0.002,0.004,0.002c0.007,0.006,0.015,0.012,0.021,0.017 c0.013,0.009,0.025,0.019,0.038,0.026c0.008,0.006,0.016,0.01,0.024,0.015c0.014,0.009,0.029,0.017,0.043,0.024 c0.007,0.002,0.013,0.006,0.019,0.01c0.022,0.009,0.045,0.018,0.067,0.025c0.001,0,0.002,0,0.003,0.002 c0.021,0.006,0.044,0.014,0.066,0.017c0.006,0.002,0.011,0.004,0.017,0.004c0.019,0.005,0.037,0.007,0.056,0.009 c0.005,0.002,0.012,0.002,0.017,0.002c0.024,0.004,0.047,0.006,0.071,0.006h0l0,0c0.024,0,0.048-0.002,0.072-0.006 c0.005,0,0.011,0,0.016-0.002c0.02-0.002,0.039-0.004,0.057-0.009c0.006,0,0.012-0.002,0.017-0.004 c0.022-0.003,0.044-0.011,0.066-0.017c0.001-0.002,0.002-0.002,0.003-0.002c0.023-0.008,0.045-0.017,0.067-0.025 c0.007-0.004,0.013-0.008,0.019-0.01c0.015-0.008,0.029-0.016,0.045-0.024c0.008-0.005,0.016-0.009,0.023-0.015 c0.012-0.008,0.025-0.018,0.037-0.026c0.008-0.005,0.016-0.011,0.022-0.017c0.001,0,0.003-0.002,0.004-0.002l3.178-2.548l9.043,8.33 H7.332L16.374,20.241z M24.754,19.337l8.817-7.068v15.175L24.754,19.337z"></path>
												<g display="none">
													<g display="inline">
														<path d="M20.01,5.5C12.008,5.5,5.5,12.005,5.5,20c0,7.997,6.508,14.5,14.51,14.5c2.701,0,5.34-0.75,7.633-2.166 c0.209-0.13,0.354-0.332,0.408-0.568c0.057-0.238,0.016-0.481-0.112-0.689c-0.17-0.273-0.462-0.438-0.782-0.438 c-0.168,0-0.333,0.049-0.477,0.138c-2,1.239-4.307,1.895-6.67,1.895c-6.99,0-12.677-5.687-12.677-12.67 c0-6.984,5.687-12.667,12.677-12.667c4.227,0,8.162,2.095,10.525,5.603c1.17,1.739,1.895,3.758,2.094,5.841 c0.047,0.494,0.152,2.249-0.475,4.098c-0.588,1.732-2.268,2.978-3.943,2.903c-1.047-0.038-1.807-0.407-2.326-1.126 c-1.666-2.338-0.511-7.771,0.074-9.666c0.145-0.472-0.105-0.969-0.571-1.134c-0.199-0.069-2.062-0.694-4.348-0.694 c-1.554,0-2.929,0.292-4.088,0.863c-1.801,0.888-3.064,2.42-3.755,4.554c-0.87,2.684-0.403,5.274,1.249,6.928 c0.991,0.993,2.305,1.537,3.696,1.537c0.549,0,1.096-0.086,1.624-0.258c1.015-0.323,1.929-0.933,2.718-1.811l0.923-1.025 l0.649,1.216c0.101,0.189,0.213,0.371,0.332,0.54c0.846,1.189,2.148,1.846,3.767,1.904c0.063,0.002,0.124,0.002,0.186,0.002 c2.401,0,4.737-1.742,5.552-4.148c0.723-2.141,0.635-4.112,0.563-4.858c-0.229-2.388-1.059-4.699-2.396-6.688 C29.349,7.898,24.846,5.5,20.01,5.5z M18.139,25.214L18.139,25.214c-0.901,0-1.752-0.356-2.397-1.003 c-1.173-1.176-1.466-3.023-0.804-5.069c0.538-1.658,1.456-2.794,2.808-3.473c0.922-0.459,2.026-0.69,3.285-0.69 c0.688,0,1.834,0.153,1.883,0.158l0.981,0.133l-0.156,0.979c-0.013,0.078-0.317,1.959-0.844,4.058 c-0.604,2.413-1.983,4.186-3.69,4.737C18.853,25.157,18.495,25.214,18.139,25.214z"></path>
													</g>
												</g>
												<path display="none" d="M34.949,21.604L30.081,8.122c-0.106-0.297-0.39-0.496-0.706-0.496h-18.75c-0.315,0-0.598,0.199-0.705,0.496 L5.051,21.604C5.019,21.688,5.001,21.777,5,21.871l0,0c0,0.002,0,0.002,0,0.002l0,0l0,0v0.002l0,0v9.749 c0,0.414,0.336,0.75,0.75,0.75h28.5c0.415,0,0.75-0.336,0.75-0.75v-9.749l0,0v-0.002l0,0l0,0c0,0,0,0,0-0.002l0,0 C35,21.777,34.982,21.688,34.949,21.604z M11.151,9.125H28.85l4.333,12h-1.682l-2.024-6.004c-0.104-0.305-0.389-0.51-0.711-0.51 H11.71c-0.314,0-0.596,0.197-0.704,0.492l-2.207,6.022h-1.98L11.151,9.125z M29.918,21.125h-4.293c-0.283,0-0.543,0.16-0.67,0.414 l-1.668,3.336h-6.573l-1.668-3.336c-0.127-0.254-0.387-0.414-0.671-0.414h-3.978l1.837-5.014h15.992L29.918,21.125z M33.5,30.874 h-27v-8.249h7.412l1.668,3.335c0.127,0.254,0.387,0.414,0.67,0.414h7.5c0.285,0,0.545-0.16,0.672-0.414l1.668-3.335h7.41V30.874z"></path>
												<g>
													<path d="M20,21.569c-0.095,0-0.189-0.021-0.282-0.062L5.434,15.115C5.165,14.995,4.994,14.72,5,14.413 c0.006-0.303,0.191-0.578,0.46-0.683l14.286-5.681C19.828,8.017,19.913,8,20,8c0.086,0,0.172,0.017,0.254,0.049l14.285,5.679 c0.275,0.11,0.455,0.378,0.461,0.683c0.008,0.308-0.163,0.584-0.434,0.704L20.281,21.51C20.192,21.549,20.096,21.569,20,21.569 L20,21.569z M7.626,14.468l12.339,5.522l12.409-5.522L20,9.549L7.626,14.468z"></path>
													<path d="M5.434,20.49c-0.361-0.163-0.53-0.604-0.376-0.983c0.113-0.275,0.372-0.454,0.659-0.454c0.097,0,0.191,0.021,0.282,0.062 l13.967,6.249l14.037-6.249c0.092-0.042,0.186-0.062,0.283-0.062c0.286,0,0.544,0.177,0.656,0.454 c0.155,0.379-0.014,0.82-0.376,0.983L20,27.008L5.434,20.49z"></path>
													<path d="M5.434,25.48c-0.362-0.164-0.531-0.604-0.376-0.981c0.113-0.275,0.372-0.454,0.659-0.454c0.097,0,0.191,0.021,0.282,0.061 l13.967,6.25l14.037-6.25c0.09-0.039,0.186-0.061,0.283-0.061c0.286,0,0.544,0.179,0.656,0.454 c0.155,0.378-0.014,0.819-0.375,0.981L20,32L5.434,25.48z"></path>
												</g>
											</g>
										</svg>
									</div>
									<span class="nav-text">CATEGORIES</span>
								</a>
							</a>
						</li>
						<li>
							<a class="" href="javascript:void(0);" aria-expanded="false"><a href="{{ route('article') }}" class="nav-text">
									<div class="menu-icon">
									<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" width="193PX" height="193PX" fill="#78667a" stroke="#78667a"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><defs><style>.a{fill:none;stroke:#7f6c78;stroke-linecap:round;stroke-linejoin:round;}</style></defs><path class="a" d="M24.0152,23.6062c7.0647.0717,8.62,10.6443,16.1734,7.6037,6.3671-2.5627,1.8993-14.0562.181-17.828-2.0731-4.5511-5.4238-6.1231-8.0836-6.15-3.1794-.0325-5.3475,2.73-8.1319,2.702S19.2579,7.1,16.0787,7.0671c-2.66-.027-6.0412,1.4761-8.2071,5.985C6.077,16.7882,1.3768,28.1886,7.6905,30.88,15.1807,34.0729,16.95,23.5344,24.0152,23.6062Z"></path><circle class="a" cx="15.608" cy="16.5799" r="3.5533"></circle><circle class="a" cx="31.0049" cy="14.6999" r="1.4961"></circle><circle class="a" cx="34.9108" cy="18.6859" r="1.4961"></circle><polygon class="a" points="24 27.679 25.514 30.747 28.901 31.239 26.45 33.628 27.029 37.001 24 35.408 20.971 37.001 21.55 33.628 19.099 31.239 22.486 30.747 24 27.679"></polygon><polygon class="a" points="34.979 33.655 36.161 36.051 38.805 36.435 36.892 38.3 37.343 40.933 34.979 39.69 32.614 40.933 33.066 38.3 31.152 36.435 33.796 36.051 34.979 33.655"></polygon><polygon class="a" points="13.021 33.655 14.204 36.051 16.848 36.435 14.934 38.3 15.386 40.933 13.021 39.69 10.657 40.933 11.108 38.3 9.195 36.435 11.839 36.051 13.021 33.655"></polygon></g></svg>
									</div>
									<span class="nav-text">ARTICLES</span>
								</a>
							</a>
						</li>
					</li>
				</ul>>
	
			</div>

		</div>
	</div>
	<!--**********************************
            Sidebar end
        ***********************************-->
	@yield('content')

	<!--**********************************
            Footer start
        ***********************************-->
	<div class="footer out-footer">
		<div class="copyright">
			<p>Copyright © Developed by <a href="https://dexignzone.com/" target="_blank">DexignZone</a> <span class="current-year">2024</span></p>
		</div>
	</div>
	<!--**********************************
            Footer end
        ***********************************-->



	</div>
	<!--**********************************
        Main wrapper end
    ***********************************-->

	<!--**********************************
        Scripts
    ***********************************-->
	<!-- Required vendors -->
	<script src="vendor/global/global.min.js"></script>
	<script src="vendor/chart-js/chart.bundle.min.js"> </script>
	<!-- Apex Chart -->
	<script src="vendor/apexchart/apexchart.js"></script>



	<!-- Datatable -->
	<script src="vendor/datatables/js/jquery.dataTables.min.js"></script>
	<script src="vendor/datatables/responsive/responsive.js"></script>
	<script src="js/plugins-init/datatables.init.js"></script>

	<!-- responsive -->


	<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>

	<script src="js/custom.min.js"></script>
	<script src="js/deznav-init.js"></script>



	<!-- code-highlight -->
	<script src="js/highlight.min.js"></script>
	<script>
		hljs.highlightAll();
		hljs.configure({
			ignoreUnescapedHTML: true
		})
	</script>

	<script>
		document.addEventListener('DOMContentLoaded', (event) => {
			document.querySelectorAll('pre code').forEach((el) => {
				hljs.highlightElement(el);
			});
		});
	</script>


	<script>
		document.addEventListener('DOMContentLoaded', function() {
			// Afficher le modal d'ajout
			document.getElementById('home-tab-2').addEventListener('click', function() {
				document.getElementById('category-overlay').style.display = 'flex';
				document.getElementById('but').style.display = 'flex';
				document.getElementById('but2').style.display = 'none';
				document.getElementById('category-form').reset(); // Réinitialise le formulaire
				document.getElementById('category-id').value = ''; // Assure qu'on est en mode "ajout"
			});

			// Fermer le modal
			document.getElementById('close-category-form').addEventListener('click', function() {
				document.getElementById('category-overlay').style.display = 'none';
			});

			// Enregistrement (Ajout / Modification)
			document.getElementById('but').addEventListener('click', function(event) {
				event.preventDefault(); // Empêche la soumission classique du formulaire

				// Récupération des valeurs du formulaire
				const categoryName = document.getElementById('category-name').value.trim();
				const categoryComment = document.getElementById('category-comment').value.trim();
				const categoryPhoto = document.getElementById('category-photo').files[0];
				const idExist = document.getElementById('category-id').value.trim();

				if (!categoryName) {
					alert("Le champ 'Nom de la catégorie' est obligatoire !");
					return;
				}

				let formData = new FormData();
				formData.append('name', categoryName);
				formData.append('comment', categoryComment);

				if (categoryPhoto) {
					formData.append('photo', categoryPhoto);
				}

				let url, method;

				if (idExist) {
					// Mode Mise à jour
					console.log("Mise à jour de la catégorie...");
					url = `/categorie/${idExist}`;
					method = 'POST'; // Utilisation de POST avec `_method=PUT`
					formData.append('_method', 'PUT');
				} else {
					// Mode Ajout
					console.log("Création d'une nouvelle catégorie...");
					url = "{{ route('addCategorie') }}";
					method = 'POST';
				}

				fetch(url, {
						method: method,
						body: formData,
						headers: {
							'X-CSRF-TOKEN': '{{ csrf_token() }}',
							'Accept': 'application/json',
						}
					})
					.then(response => response.json())
					.then(data => {
						if (data.success) {
							console.log('Opération réussie', data);

							if (idExist) {
								// ✅ Recharge la page après modification
								location.reload();
							} else {
								// Ajout d'une nouvelle catégorie dans le tableau
								const table = document.getElementById('example3').getElementsByTagName('tbody')[0];
								const row = table.insertRow(-1);
								row.innerHTML = `
							<td><img src="${categoryPhoto ? URL.createObjectURL(categoryPhoto) : ''}" alt="Photo" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;"></td>
							<td>${data.name}</td>
							<td>0</td>
							<td>0</td>
							<td>${data.comment}</td>
							<td>
								<div style="display:flex; gap:1rem; align-items:center">
									<a href="#" class="btn btn-primary shadow btn-xs sharp me-1">
										<i class="fas fa-pencil-alt"></i>
									</a>
									<a href="#" class="btn btn-danger shadow btn-xs sharp">
										<i class="fa fa-trash"></i>
									</a>
								</div>
							</td>
						`;
								location.reload();
							}
							const divToUse = data.success ? document.getElementById('addCategorySucess') : document.getElementById('addCategoryError')
							divToUse.style.display = 'block'

							divToUse.innerHTML = data.message

							// Fermer le modal et réinitialiser le formulaire
							document.getElementById('category-form').reset();
							document.getElementById('category-overlay').style.display = 'none';
						} else {
							console.error('Erreur lors de l\'opération', data.message);
							alert(data.message);
						}
					})
					.catch(error => {
						console.error('Erreur réseau ou serveur:', error);
						alert('Une erreur s\'est produite.');
					});
			});
		});
	</script>

	<script>
		function openCategoryEditModal(id, name, comment, ) {

			console.log("Catgegorie Data ", {
				id,
				name,
				comment,
			})
			// Set the modal fields with the category data
			document.getElementById('category-name').value = name; // Category Name
			document.getElementById('category-comment').value = comment; // Category Comment

			// Optionally, you can pass the category ID if needed in the form
			document.getElementById('category-id').value = id;

			// Show the modal
			document.getElementById('category-overlay').style.display = 'flex';
		}

		document.getElementById('close-category-form').onclick = function() {
			document.getElementById('category-overlay').style.display = 'none';
		}
	</script>


	<script>
		function openDeleteModal(deleteUrl) {
			// Mettre l'URL de suppression dans un attribut de l'élément de confirmation
			document.getElementById('confirmDeleteButton').setAttribute('data-url', deleteUrl);
			// Afficher la modale
			$('#deleteModal').modal('show');
		}

		// Soumettre le formulaire après confirmation
		document.getElementById('confirmDeleteButton').addEventListener('click', function() {
			var url = this.getAttribute('data-url');
			var deleteForm = document.createElement('form');
			deleteForm.action = url;
			deleteForm.method = 'POST';

			var csrfToken = document.createElement('input');
			csrfToken.type = 'hidden';
			csrfToken.name = '_token';
			csrfToken.value = '{{ csrf_token() }}'; // Laravel CSRF token

			var methodField = document.createElement('input');
			methodField.type = 'hidden';
			methodField.name = '_method';
			methodField.value = 'DELETE';

			deleteForm.appendChild(csrfToken);
			deleteForm.appendChild(methodField);
			document.body.appendChild(deleteForm);
			deleteForm.submit();
		});
	</script>




	<!--ARTICLES-->

	<script>
		// Afficher le formulaire comme un canvas (overlay)
		document.getElementById('profile-tab-4').addEventListener('click', function() {
			document.getElementById('article-overlay').style.display = 'flex'; // Afficher le formulaire (overlay)

		});

		// Fermer le formulaire en cliquant sur la croix
		document.getElementById('close-article-form').addEventListener('click', function() {
			document.getElementById('article-overlay').style.display = 'none'; // Cacher l'overlay (fermer le formulaire)
		});

		// Enregistrement de la catégorie
		document.getElementById('but').addEventListener('click', function(event) {
			event.preventDefault(); // Empêche la soumission normale du formulaire

			// Créer un objet FormData avec les données du formulaire
			const formData = new FormData();
			formData.append('name', document.getElementById('name').value);
			formData.append('quantity', document.getElementById('quantity').value);
			formData.append('unity_price', document.getElementById('unity_price').value);
			formData.append('total_price', document.getElementById('total_price').value);
			formData.append('comment', document.getElementById('comment').value);
			formData.append('categorie', document.getElementById('categorie').value);
			formData.append('statut', document.getElementById('statut').value);
			
			// Envoyer les données au serveur via AJAX 	
			fetch("{{ route('addArticle') }}", {
					method: 'POST',
					body: formData,
					
					headers: {
						'X-CSRF-TOKEN': '{{ csrf_token() }}',  // CSRF token nécessaire pour Laravel
						'Accept': 'application/json',
					}
					
				})
				.then(response => response.json()) // Si la réponse est en JSON
				.then(data => {
					// Vérifier si l'ajout a été effectué avec succès
					if (data.success) {
						// Ajouter la nouvelle catégorie à la table
						const table = document.getElementById('example5').getElementsByTagName('tbody')[0];
						const row = table.insertRow(-1); // Insertion de la ligne en haut de la table
						row.innerHTML = `
						<td></td>
                <td>${data.name}</td>
                <td>${data.quantity}</td>
                <td>${data.unity_price}</td>
                <td>${data.total_price}</td>
                <td>${data.comment}</td>
                 <td></td> <!-- Affichage du nom de la catégorie -->
                <td>${data.statut}</td>
                <td>
                    <div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
                        <a href="#" class="btn btn-primary shadow btn-xs sharp me-1">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <a href="#" class="btn btn-danger shadow btn-xs sharp">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            `;
			location.reload();
					}

					const divToUse = data.success ? document.getElementById('addArticleSucess') : document.getElementById('addArticleError')
					divToUse.style.display = 'block'

					divToUse.innerHTML = data.message
					// Réinitialiser et cacher le formulaire
					document.getElementById('article-form').reset();
					document.getElementById('article-overlay').style.display = 'none'; // Cacher l'overlay
				})

				.catch(error => {
					console.error('Erreur lors de l\'ajout de l\'article:', error);
				});
		});
	</script>
<!--ARTICLES-->
<!-- <script>
	// Afficher le formulaire comme un canvas (overlay)
	document.getElementById('profile-tab-4').addEventListener('click', function() {
		document.getElementById('article-overlay').style.display = 'flex'; // Afficher le formulaire (overlay)

	});

	// Fermer le formulaire en cliquant sur la croix
	document.getElementById('close-article-form').addEventListener('click', function() {
		document.getElementById('article-overlay').style.display = 'none'; // Cacher l'overlay (fermer le formulaire)
	});

	// Enregistrement de la catégorie
	document.getElementById('but').addEventListener('click', function(event) {
		event.preventDefault(); // Empêche la soumission normale du formulaire

		// Créer un objet FormData avec les données du formulaire
		const formData = new FormData();
		formData.append('name', document.getElementById('name').value);
		formData.append('quantity', document.getElementById('quantity').value);
		formData.append('unity_price', document.getElementById('unity_price').value);
		formData.append('total_price', document.getElementById('total_price').value);
		formData.append('comment', document.getElementById('comment').value);
		formData.append('categorie', document.getElementById('categorie').value);
		formData.append('statut', document.getElementById('statut').value);

		// Envoyer les données au serveur via AJAX
		fetch("{{ route('addArticle') }}", {
				method: "POST",
				body: formData,
				headers: {
					'X-CSRF-TOKEN': '{{ csrf_token() }}', // CSRF token nécessaire pour Laravel
					'Accept': 'application/json',
				}
			})
			.then(response => response.json()) // Si la réponse est en JSON
			.then(data => {
				// Vérifier si l'ajout a été effectué avec succès
				if (data.success) {
					// Ajouter la nouvelle catégorie à la table
					const table = document.getElementById('example5').getElementsByTagName('tbody')[0];
					const row = table.insertRow(-1); // Insertion de la ligne en haut de la table
					row.innerHTML = `
						<td></td>
                <td>${data.name}</td>
                <td>${data.quantity}</td>
                <td>${data.unity_price}</td>
                <td>${data.total_price}</td>
                <td>${data.comment}</td>
                <td></td>
                <td>${data.statut}</td>
                <td>
                    <div style="display:flex; gap:1rem; align-items:center" class="flex items-center space-x-4 text-sm">
                        <a href="#" class="btn btn-primary shadow btn-xs sharp me-1">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <a href="#" class="btn btn-danger shadow btn-xs sharp">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            `;
				}

				const divToUse = data.success ? document.getElementById('addArticleSucess') : document.getElementById('addArticleError')
				divToUse.style.display = 'block'

				divToUse.innerHTML = data.message
				// Réinitialiser et cacher le formulaire
				document.getElementById('article-form').reset();
				document.getElementById('article-overlay').style.display = 'none'; // Cacher l'overlay
			})

			.catch(error => {
				console.error('Erreur lors de l\'ajout de l\'article:', error);
			});
	});
</script> -->

<script>
	document.addEventListener('DOMContentLoaded', function () {
		const quantityInput = document.getElementById('quantity');
		const unityPriceInput = document.getElementById('unity_price');
		const totalPriceInput = document.getElementById('total_price');

		function updateTotalPrice() {
			const quantity = parseFloat(quantityInput.value) || 0;
			const unityPrice = parseFloat(unityPriceInput.value) || 0;
			const total = quantity * unityPrice;

			totalPriceInput.value = total.toFixed(0); // arrondi à 2 décimales
		}

		// Ajout des événements
		quantityInput.addEventListener('input', updateTotalPrice);
		unityPriceInput.addEventListener('input', updateTotalPrice);
	});
</script>


</body>

</html>

