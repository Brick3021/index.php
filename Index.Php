<?php
// Démarrer la session PHP pour gérer le mode administrateur
session_start();

// Définir le mot de passe pour le mode admin
$admin_password = 'password123';

// Gérer la connexion de l'administrateur
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_mode'] = true;
    }
}

// Gérer la déconnexion
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_mode']);
    header('Location: index.php');
    exit();
}

// Données du site (simulées comme une base de données)
// En production, ces données proviendraient d'une base de données réelle
$data = [
    'marquee_text' => 'Flash Info: Nos activités reprennent le 15 Septembre 2025. Restez connectés !',
    'hero_title' => 'Bâtir un avenir de Foi et de Lumière',
    'hero_subtitle' => 'Notre mission est d\'éclairer le monde avec les valeurs de l\'Évangile et de former des leaders engagés.',
    'services_title' => 'Nos Services',
    'activities_title' => 'Programme des Activités',
    'news_ads_title' => 'Actualités & Annonces',
    'videos_title' => 'Nos vidéos',
    'publications_title' => 'Nos Publications',
    'contact_title' => 'Contactez-nous',
    'services' => [
        1 => ['title' => 'Formation des Jeunes', 'description' => 'Des programmes complets pour équiper la jeunesse.', 'image' => 'https://picsum.photos/400/300/?random=2'],
        2 => ['title' => 'Évangélisation et Mission', 'description' => 'Participez à nos campagnes de sensibilisation et de partage.', 'image' => 'https://picsum.photos/400/300/?random=3'],
        3 => ['title' => 'Œuvres Sociales', 'description' => 'Aidez-nous à soutenir les communautés les plus vulnérables.', 'image' => 'https://picsum.photos/400/300/?random=4'],
    ],
    'activities' => [
        1 => ['title' => 'Retraite Spirituelle Annuelle', 'description' => 'Venez vivre un moment de reconnexion et de prière.', 'date' => '20-22 Octobre 2025', 'image' => 'https://picsum.photos/400/250/?random=5'],
        2 => ['title' => 'Camp d\'Été pour les Jeunes', 'description' => 'Activités ludiques et éducatives pour la jeunesse.', 'date' => '10-15 Août 2025', 'image' => 'https://picsum.photos/400/250/?random=6'],
        3 => ['title' => 'Conférence Nationale', 'description' => 'Échangeons sur les défis et opportunités de notre mission.', 'date' => '1-3 Décembre 2025', 'image' => 'https://picsum.photos/400/250/?random=7'],
    ],
    'news_ads' => [
        1 => ['title' => 'Lancement de notre nouveau programme d\'mentorat', 'content' => 'Un nouveau chapitre pour l\'accompagnement de nos jeunes.', 'image' => 'https://picsum.photos/600/400/?random=8'],
        2 => ['title' => 'Report de la Conférence Régionale', 'content' => 'La Conférence Régionale est reportée au 25 novembre 2025.', 'image' => 'https://picsum.photos/600/400/?random=9'],
        3 => ['title' => 'Appel à bénévoles pour notre mission humanitaire', 'content' => 'Rejoignez-nous pour notre prochaine mission humanitaire.', 'image' => 'https://picsum.photos/600/400/?random=10'],
    ],
    'videos' => [
        1 => ['title' => 'Message de la Direction', 'embed' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
        2 => ['title' => 'Témoignages de nos membres', 'embed' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ],
    'publications' => [
        1 => ['title' => 'Rapport Annuel 2024', 'description' => 'Résumé des activités et des accomplissements de l\'année.', 'image' => 'https://picsum.photos/300/400/?random=11'],
        2 => ['title' => 'Magazine Semestriel', 'description' => 'Découvrez nos histoires, nos témoignages et nos projets.', 'image' => 'https://picsum.photos/300/400/?random=12'],
    ],
];

// Gérer les mises à jour des données via le mode administrateur
if (isset($_POST['action']) && $_POST['action'] === 'update' && isset($_SESSION['admin_mode'])) {
    $target = $_POST['target'];
    if (isset($data[$target])) {
        // Mise à jour de texte simple (marquee, titres de section)
        if ($target === 'marquee_text') {
            $data['marquee_text'] = htmlspecialchars($_POST['text-content']);
        } else {
            // Logique pour les titres de sections (à adapter selon votre structure)
            // Par exemple: 'services_title' -> 'services-section'
            $key = str_replace('-section', '_title', $target);
            if (isset($data[$key])) {
                $data[$key] = htmlspecialchars($_POST['text-content']);
            }
        }
    }
    // Recharger la page pour afficher les changements
    header('Location: ' . $_SERVER['PHP_SELF'] . '#' . $target);
    exit();
}

// Fonction pour sauvegarder les données (simulée)
function saveData($newData) {
    // En production, vous écririez ces données dans un fichier JSON, XML ou une base de données.
    // Pour cet exemple, nous simulons la sauvegarde en mettant à jour le tableau $data.
    global $data;
    $data = $newData;
    // Note: cette méthode ne persiste pas les données après le rechargement de la page sans vrai système de sauvegarde.
    // Pour une solution de persistance, il faudrait un fichier externe ou une base de données.
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordination Nationale Des Flambeaux- lumières CMA CI - Accueil Professionnel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        /* --- GLOBAL CSS VARIABLES --- */
        :root {
            --primary-color: #1A5319; /* A deep, rich dark green */
            --secondary-color: #F8FBF8; /* A very light off-white/very light gray with a touch of green for the background */
            --accent-color: #FFC107; /* Keeping the Gold Yellow for accents and CTAs */
            --text-color: #2C3E2C; /* A darker gray-green for main text */
            --light-text-color: #6B8B6B; /* A softer gray-green for secondary text */
            --white: #ffffff; /* Pure white */
            --darker-primary: #123C12; /* An even deeper green for hover states */
            --shadow-light: rgba(0, 0, 0, 0.1);
            --overlay-color: rgba(0, 0, 0, 0.7); /* Slightly darker overlay */
            --dark-orange: #e0a800; /* Dark orange for CTA hover */
            --admin-mode-bg: #e6ffe6; /* Light green for admin mode background */
            --admin-mode-border: #4CAF50; /* Green border for admin controls */
            --admin-button-add: #28a745; /* Green for add */
            --admin-button-edit: #007bff; /* Blue for edit */
            --admin-button-delete: #dc3545; /* Red for delete */
            --admin-button-hover-add: #218838;
            --admin-button-hover-edit: #0056b3;
            --admin-button-hover-delete: #c82333;
        }

        /* --- BASE STYLES --- */
        html {
            scroll-behavior: smooth; /* Smooth scroll for internal links */
        }
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--secondary-color);
            color: var(--text-color);
            line-height: 1.8;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-color);
            margin-top: 0;
            margin-bottom: 0.8em;
        }

        p {
            margin-bottom: 1em;
        }

        .hidden {
            display: none !important;
        }

        /* --- ADMIN MODE INDICATOR --- */
        .admin-mode-indicator {
            background-color: var(--admin-mode-border);
            color: var(--white);
            text-align: center;
            padding: 8px 0;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 105; /* Above header */
            display: none; /* Hidden by default */
        }
        body.admin-mode .admin-mode-indicator {
            display: block;
        }

        /* --- HEADER (CLIENT MODE) --- */
        header.client-header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 1rem 2.5rem;
            display: flex;
            justify-content: space-between; /* Distributes items */
            align-items: center;
            box-shadow: 0 4px 10px var(--shadow-light);
            position: relative;
            z-index: 100;
        }

        header.client-header .header-left,
        header.client-header .header-center,
        header.client-header .header-right {
            display: flex;
            align-items: center;
        }

        header.client-header .header-left {
            flex: 1; /* Takes available space on the left */
            justify-content: flex-start; /* Aligns content to the start */
            gap: 15px; /* Space between hamburger and logo */
        }

        header.client-header .header-center {
            flex: 2; /* Takes more space for the name */
            justify-content: center; /* Centers the name */
        }

        header.client-header .header-right {
            flex: 1; /* Takes available space on the right */
            justify-content: flex-end; /* Aligns content to the end */
            gap: 15px; /* Space between logo and admin button */
        }

        header.client-header .logo {
            height: 60px; /* Taille du logo principal */
            width: auto;
        }

        header.client-header .logo-secondary {
            height: 50px; /* Une taille légèrement plus petite pour le logo secondaire */
            width: auto;
            opacity: 0.8; /* Le rendre légèrement moins proéminent */
            transition: opacity 0.3s ease;
        }

        header.client-header .logo-secondary:hover {
            opacity: 1; /* Pleine opacité au survol */
        }

        header.client-header .company-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem; /* Adjusted for better fit on smaller screens */
            font-weight: 700;
            color: var(--white);
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
            white-space: nowrap; /* Prevent name from wrapping */
            text-align: center; /* Ensure text itself is centered */
        }

        /* Menu toggle (hamburger icon) */
        .menu-toggle {
            font-size: 2rem;
            color: var(--white);
            cursor: pointer;
            z-index: 101; /* Ensure it's clickable */
            transition: transform 0.3s ease-in-out;
        }

        .menu-toggle:hover {
            transform: scale(1.1);
        }

        /* Admin Mode Toggle Button in Header */
        .admin-toggle-button {
            background-color: var(--accent-color);
            color: var(--primary-color);
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background-color 0.3s ease-in-out, transform 0.3s ease-in-out;
            white-space: nowrap;
        }

        .admin-toggle-button:hover {
            background-color: var(--dark-orange);
            transform: translateY(-2px);
        }

        /* --- SIDE NAVIGATION (SIDENAV - HAMBURGER MENU) --- */
        .sidenav {
            height: 100%;
            width: 0; /* Hidden by default */
            position: fixed;
            z-index: 102;
            top: 0;
            left: 0;
            background-color: var(--primary-color);
            overflow-x: hidden;
            transition: 0.5s ease-in-out;
            padding-top: 80px;
            box-shadow: 4px 0 15px var(--shadow-light);
            display: flex;
            flex-direction: column;
        }

        .sidenav-links {
            flex-grow: 1; /* Pousse les liens vers le bas */
        }

        .sidenav a {
            padding: 15px 32px;
            text-decoration: none;
            font-size: 1.5rem;
            color: var(--white);
            display: block;
            transition: 0.3s ease-in-out;
            font-weight: 500;
        }

        .sidenav a:hover {
            color: var(--accent-color);
            background-color: var(--darker-primary);
            padding-left: 40px;
        }
        
        .sidenav .admin-controls-sidenav {
            position: relative;
            left: 20px;
            margin-top: 10px;
        }
        .sidenav-links .admin-item-controls {
            position: relative;
            background-color: transparent;
            box-shadow: none;
            padding: 0;
            top: 0;
            right: 0;
        }
        .sidenav-links .admin-item-controls .admin-button {
            background: rgba(255,255,255,0.1);
        }
        .sidenav-links a:hover .admin-item-controls .admin-button {
            background: rgba(255,255,255,0.2);
        }
        
        .sidenav .closebtn {
            position: absolute;
            top: 15px;
            right: 25px;
            font-size: 2.5rem;
            margin-left: 0;
            color: var(--white);
        }

        .sidenav .closebtn:hover {
            color: var(--accent-color);
            transform: rotate(90deg);
        }

        /* Overlay when side nav is open */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--overlay-color);
            z-index: 101;
            display: none;
            transition: opacity 0.5s ease-in-out;
        }

        /* --- MARQUEE/SCROLLING BANNER (FLASH INFO) --- */
        .marquee-banner {
            background-color: var(--accent-color);
            color: var(--primary-color);
            padding: 10px 0;
            overflow: hidden;
            white-space: nowrap;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky; /* Sticky position so it stays on top when scrolling */
            top: 0;
            width: 100%;
            z-index: 101; /* Above header (z-index 100) */
            display: flex; /* Use flex to center content and control */
            align-items: center;
            justify-content: center; /* Center content by default */
            gap: 15px; /* Space between text and admin button in admin mode */
        }
        /* Adjust marquee top if admin indicator is present */
        body.admin-mode .marquee-banner {
            top: 40px; /* Below the admin indicator */
            z-index: 99;
        }
        /* Adjust header to be below the marquee in client mode */
        body:not(.admin-mode) header.client-header {
            margin-top: 50px; /* Approx height of marquee banner */
            position: relative; /* Ensure it respects margin-top */
            z-index: 100; /* Still above content */
        }
        body.admin-mode .marquee-banner {
            top: 40px; /* Below the admin indicator */
            z-index: 99;
        }

        /* Ensure the admin button inside the marquee is hidden in client mode */
        body:not(.admin-mode) .marquee-banner .admin-controls {
            display: none !important;
        }

        body.admin-mode .marquee-banner .marquee-content {
            animation: none !important; /* Disable animation in admin mode */
            padding-left: 0 !important; /* No need for off-screen start */
            white-space: normal !important; /* Allow text to wrap for easier editing */
            flex-grow: 1; /* Allow content to take up space */
            text-align: center;
            display: block; /* Ensure it breaks line if wrapped */
            width: auto; /* Allow width to be determined by content */
        }

        body.admin-mode .marquee-banner span {
            font-size: 1.1em; /* Maintain font size */
            padding-right: 20px; /* Space before the edit button */
            display: inline-block; /* Ensure span respects padding */
            white-space: normal; /* Allow wrapping */
        }

        body.admin-mode header.client-header {
            margin-top: 0; /* No extra margin in admin mode as marquee is sticky */
        }

        .marquee-banner .marquee-content {
            display: inline-block;
            animation: marquee 30s linear infinite; /* Adjust duration as needed */
            padding-left: 100%; /* Start off-screen to the right */
            font-weight: 600;
            font-size: 1.1em;
            position: relative; /* To contain admin button */
            flex-shrink: 0; /* Prevent content from shrinking */
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* Pause marquee on hover */
        .marquee-banner:hover .marquee-content {
            animation-play-state: paused;
        }
        .marquee-banner .admin-controls {
            position: static;
        }

        /* --- GENERAL CONTENT SECTIONS --- */
        .hero-section {
            background: linear-gradient(rgba(26, 83, 25, 0.7), rgba(26, 83, 25, 0.7)), url('https://picsum.photos/1920/600/?random=1') no-repeat center center/cover;
            color: var(--white);
            text-align: center;
            padding: 120px 20px;
            position: relative;
            z-index: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 500px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
        }
        /* Adjust hero section to start below header in client mode */
        body:not(.admin-mode) .hero-section {
            padding-top: 80px; /* Adjust if needed to clear header and marquee */
            position: relative;
            z-index: 0;
        }

        .hero-section h1 {
            font-size: 3.8rem;
            margin-bottom: 25px;
            color: var(--white);
        }

        .hero-section p {
            font-size: 1.4rem;
            max-width: 900px;
            margin: 0 auto 40px auto;
            color: var(--white);
        }

        .cta-button {
            background-color: var(--accent-color);
            color: var(--text-color);
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            transition: background-color 0.3s ease-in-out, transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
        }

        .cta-button:hover {
            background-color: var(--dark-orange);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }

        .content-section {
            padding: 60px 25px;
            max-width: 1200px;
            margin: 30px auto;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 8px 20px var(--shadow-light);
            display: none; /* Hidden by default */
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
            position: relative; /* For admin controls positioning */
        }
        .content-section.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        /* Admin Mode styling for sections */
        body.admin-mode .content-section {
            background-color: var(--admin-mode-bg);
            border: 2px dashed var(--admin-mode-border);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        body.admin-mode .hero-section {
            border: 2px dashed var(--admin-mode-border);
            background-image: linear-gradient(rgba(26, 83, 25, 0.7), rgba(26, 83, 25, 0.7)), url('https://picsum.photos/1920/600/?random=1') !important;
        }
        .content-section:target {
            display: block !important;
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        .content-section h2 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            font-size: 2.5rem;
        }

        .content-section h2::after {
            content: '';
            display: block;
            width: 70px;
            height: 4px;
            background-color: var(--accent-color);
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .content-section img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
            object-fit: contain; /* Professional auto-framing */
        }

        .content-section img.logo,
        .content-section .publication-item img,
        .content-section .activity-card img,
        .content-section .news-ad-card img {
            max-width: 100%;
            height: auto;
            object-fit: cover; /* Professional auto-framing */
            display: block;
            margin: 0;
        }
        /* Style spécifique pour les sections non-affichées par défaut */
        body:not(.admin-mode) #activities-section,
        body:not(.admin-mode) #publications-section {
            display: none;
        }

        /* --- ADMIN CONTROLS --- */
        .admin-controls {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        /* Hide admin controls by default, show only in admin mode */
        .admin-controls, .admin-item-controls {
            display: none;
        }
        body.admin-mode .admin-controls, body.admin-mode .admin-item-controls {
            display: flex;
        }
        
        .admin-controls-header {
            position: static;
        }

        .admin-button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background-color 0.3s ease;
        }
        .admin-button.add { background-color: var(--admin-button-add); color: var(--white); }
        .admin-button.edit { background-color: var(--admin-button-edit); color: var(--white); }
        .admin-button.delete { background-color: var(--admin-button-delete); color: var(--white); }

        .admin-button.add:hover { background-color: var(--admin-button-hover-add); }
        .admin-button.edit:hover { background-color: var(--admin-button-hover-edit); }
        .admin-button.delete:hover { background-color: var(--admin-button-hover-delete); }

        /* Item-specific controls (e.g., on cards) */
        .admin-item-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 5px;
            padding: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            gap: 5px;
        }
        .admin-item-controls .admin-button {
            padding: 5px 8px;
            font-size: 0.8em;
        }

        /* Animation légère pour les éléments en mode admin */
        body.admin-mode .news-ad-card,
        body.admin-mode .gallery-item,
        body.admin-mode .swiper-slide.video-slide,
        body.admin-mode .swiper-slide.activity-card,
        body.admin-mode .publication-item,
        body.admin-mode .advertisement-item {
            cursor: pointer; /* Indique qu'ils sont cliquables pour édition */
            transition: all 0.2s ease-in-out; /* Doubler la transition pour plus de fluidité */
        }

        body.admin-mode .news-ad-card:hover,
        body.admin-mode .gallery-item:hover,
        body.admin-mode .swiper-slide.video-slide:hover,
        body.admin-mode .swiper-slide.activity-card:hover,
        body.admin-mode .publication-item:hover,
        body.admin-mode .advertisement-item:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.25); /* Ombre plus prononcée */
            transform: translateY(-8px) scale(1.01); /* Légère élévation et agrandissement */
            border-color: var(--accent-color); /* Bordure accentuée au survol */
        }

        /* Visibilité des contrôles d'édition individuels au survol en mode admin */
        body.admin-mode .news-ad-card .admin-item-controls,
        body.admin-mode .gallery-item .admin-item-controls,
        body.admin-mode .swiper-slide.video-slide .admin-item-controls,
        body.admin-mode .swiper-slide.activity-card .admin-item-controls,
        body.admin-mode .publication-item .admin-item-controls,
        body.admin-mode .advertisement-item .admin-item-controls {
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        body.admin-mode .news-ad-card:hover .admin-item-controls,
        body.admin-mode .gallery-item:hover .admin-item-controls,
        body.admin-mode .swiper-slide.video-slide:hover .admin-item-controls,
        body.admin-mode .swiper-slide.activity-card:hover .admin-item-controls,
        body.admin-mode .publication-item:hover .admin-item-controls,
        body.admin-mode .advertisement-item:hover .admin-item-controls {
            opacity: 1;
        }

        /* --- MODAL STYLES --- */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 200; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .modal.active {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background-color: var(--white);
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            width: 90%;
            max-width: 500px;
            position: relative;
            transform: translateY(-50px);
            transition: transform 0.3s ease-in-out;
        }
        .modal.active .modal-content {
            transform: translateY(0);
        }

        .close-button {
            color: var(--light-text-color);
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .close-button:hover,
        .close-button:focus {
            color: var(--primary-color);
            text-decoration: none;
            cursor: pointer;
        }

        .modal-content h3 {
            color: var(--primary-color);
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
        }

        .modal-content label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-color);
        }

        .modal-content input[type="text"],
        .modal-content input[type="url"],
        .modal-content textarea,
        .modal-content input[type="password"],
        .modal-content input[type="file"] { /* Added for password and file field */
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            box-sizing: border-box; /* Include padding in width */
        }
        .modal-content textarea {
            min-height: 100px;
            resize: vertical;
        }

        .modal-content button.save-button {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background-color 0.3s ease;
            width: 100%;
        }
        .modal-content button.save-button:hover {
            background-color: var(--darker-primary);
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* --- HOME SECTION: NEWS & ANNOUNCEMENTS (CAROUSEL) --- */
        .news-ads-section {
            margin-top: 60px;
            padding: 60px 25px;
            max-width: 1200px;
            margin: 30px auto;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 8px 20px var(--shadow-light);
            position: relative; /* For admin controls positioning */
        }
        .news-ads-section h2 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            font-size: 2.5rem;
        }
        .news-ads-section h2::after {
            content: '';
            display: block;
            width: 70px;
            height: 4px;
            background-color: var(--accent-color);
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .news-ads-carousel {
            width: 100%;
            padding-bottom: 60px; /* Space for pagination */
        }

        .news-ad-card {
            background-color: var(--secondary-color);
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-align: center;
            min-height: 350px;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            cursor: pointer;
            position: relative; /* For admin controls */
        }
        body.admin-mode .news-ad-card {
            border: 1px solid var(--admin-mode-border);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }


        .news-ad-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .news-ad-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 3px solid var(--accent-color);
        }

        .news-ad-card-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .news-ad-card-content h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        .news-ad-card-content h3 a {
            text-decoration: none;
            color: inherit;
            transition: color 0.3s ease;
        }
        .news-ad-card-content h3 a:hover {
            color: var(--accent-color);
        }


        .news-ad-card-content p {
            font-size: 1.1rem;
            color: var(--text-color);
            margin-bottom: 20px;
            flex-grow: 1;
        }

        /* --- GALLERY (SERVICES) --- */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .gallery-item {
            background-color: var(--white);
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow-light);
            text-align: center;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            cursor: pointer;
            position: relative; /* For admin controls */
        }
        body.admin-mode .gallery-item {
            border: 1px solid var(--admin-mode-border);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            border-bottom: 3px solid var(--primary-color);
        }

        .gallery-item-info {
            padding: 20px;
        }

        .gallery-item-info h3 {
            color: var(--primary-color);
            margin-top: 0;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        .gallery-item-info h3 a {
            text-decoration: none;
            color: inherit;
            transition: color 0.3s ease;
        }
        .gallery-item-info h3 a:hover {
            color: var(--accent-color);
        }


        .gallery-item-info p {
            font-size: 1rem;
            color: var(--light-text-color);
            line-height: 1.5;
        }
        .no-content-message {
            text-align: center;
            color: var(--light-text-color);
            padding: 40px 0;
            font-size: 1.1rem;
        }

        /* --- VIDEO SECTION (CAROUSEL) --- */
        .video-section {
            text-align: center;
            margin-top: 50px;
        }

        .video-carousel-container {
            width: 100%;
            max-width: 900px;
            margin: 25px auto 0;
            box-shadow: 0 8px 20px var(--shadow-light);
            border-radius: 12px;
            overflow: hidden;
            background-color: black;
            padding-bottom: 60px; /* Space for pagination */
            position: relative;
        }

        .video-slide {
            padding: 20px;
            text-align: center;
            background-color: var(--white);
            border-radius: 12px;
            position: relative; /* For admin controls */
        }
        body.admin-mode .swiper-slide.video-slide {
            border: 1px solid var(--admin-mode-border);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        .video-slide h3 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 15px;
            text-align: center;
        }
        .video-slide h3 a {
            text-decoration: none;
            color: inherit;
            transition: color 0.3s ease;
        }
        .video-slide h3 a:hover {
            color: var(--accent-color);
        }

        .video-slide .video-responsive {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            height: 0;
            overflow: hidden;
            background-color: black;
            border-radius: 8px;
        }
        .video-slide .video-responsive iframe,
        .video-slide .video-responsive video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* --- ACTIVITIES PROGRAM SECTION (CAROUSEL) --- */
        .activities-section {
            margin-top: 60px;
        }

        .activities-carousel {
            width: 100%;
            height: auto;
            padding-bottom: 60px;
            margin-top: 30px;
            position: relative;
        }

        .swiper-slide .activity-card {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 5px 15px var(--shadow-light);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            cursor: pointer;
        }
        body.admin-mode .swiper-slide.activity-card {
            border: 1px solid var(--admin-mode-border);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .activity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .activity-card-image {
            height: 250px;
            overflow: hidden;
        }
        .activity-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease-in-out;
        }
        .activity-card:hover .activity-card-image img {
            transform: scale(1.05);
        }
        .activity-card-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .activity-card-content h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        .activity-card-content h3 a {
            text-decoration: none;
            color: inherit;
            transition: color 0.3s ease;
        }
        .activity-card-content h3 a:hover {
            color: var(--accent-color);
        }
        .activity-card-content p {
            color: var(--light-text-color);
            font-size: 1rem;
            flex-grow: 1;
        }
        .activity-date {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: var(--accent-color);
        }
        /* --- PUBLICATIONS SECTION --- */
        .publications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .publication-item {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 5px 15px var(--shadow-light);
            overflow: hidden;
            text-align: center;
            position: relative;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            cursor: pointer;
        }
        body.admin-mode .publication-item {
            border: 1px solid var(--admin-mode-border);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .publication-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .publication-item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-bottom: 3px solid var(--primary-color);
        }
        .publication-item h3 {
            font-size: 1.4rem;
            margin: 15px 0 5px 0;
        }
        .publication-item p {
            color: var(--light-text-color);
            font-size: 0.9rem;
            padding: 0 15px 15px 15px;
        }
        /* --- FOOTER --- */
        .main-footer {
            background-color: var(--primary-color);
            color: var(--white);
            text-align: center;
            padding: 30px 20px;
            margin-top: 50px;
            font-size: 0.9em;
        }
        /* --- MEDIA QUERIES --- */
        @media (max-width: 1024px) {
            header.client-header {
                padding: 1rem;
            }
            header.client-header .company-name {
                font-size: 1.2rem;
            }
            .hero-section h1 {
                font-size: 2.8rem;
            }
            .hero-section p {
                font-size: 1.2rem;
            }
            .sidenav a {
                font-size: 1.2rem;
            }
        }
        @media (max-width: 768px) {
            header.client-header {
                flex-wrap: wrap;
            }
            header.client-header .header-center {
                flex: 1 100%;
                order: 3;
                margin-top: 10px;
            }
            header.client-header .header-left,
            header.client-header .header-right {
                flex: 1;
                justify-content: space-between;
            }
            .hero-section {
                padding: 80px 15px;
            }
            .hero-section h1 {
                font-size: 2.2rem;
            }
            .hero-section p {
                font-size: 1rem;
            }
            .content-section {
                padding: 40px 15px;
            }
            .content-section h2 {
                font-size: 2rem;
            }
            .news-ad-card-content h3 {
                font-size: 1.5rem;
            }
            .news-ad-card-content p {
                font-size: 1rem;
            }
            .gallery {
                gap: 20px;
            }
            .video-slide h3 {
                font-size: 1.5rem;
            }
            .activities-carousel, .news-ads-carousel {
                padding-bottom: 40px;
            }
            .publications-grid {
                gap: 20px;
            }
        }
        @media (max-width: 480px) {
            header.client-header {
                padding: 0.8rem;
            }
            .menu-toggle {
                font-size: 1.8rem;
            }
            .admin-toggle-button {
                font-size: 0.8rem;
                padding: 6px 10px;
            }
            .hero-section h1 {
                font-size: 1.8rem;
            }
            .hero-section p {
                font-size: 0.9rem;
            }
            .cta-button {
                padding: 12px 24px;
                font-size: 1rem;
            }
            .sidenav a {
                font-size: 1rem;
            }
            .sidenav .closebtn {
                font-size: 2rem;
            }
            .marquee-banner {
                padding: 8px 0;
            }
            .marquee-banner span {
                font-size: 1em;
            }
            .content-section h2 {
                font-size: 1.8rem;
            }
            .news-ad-card img {
                height: 150px;
            }
            .news-ad-card-content {
                padding: 15px;
            }
            .news-ad-card-content h3 {
                font-size: 1.2rem;
            }
            .gallery-item img {
                height: 180px;
            }
            .gallery-item-info h3 {
                font-size: 1.2rem;
            }
            .video-slide h3 {
                font-size: 1.2rem;
            }
            .publications-grid {
                grid-template-columns: 1fr;
            }
            .publication-item img {
                height: 250px;
            }
        }
    </style>
</head>
<body class="<?= isset($_SESSION['admin_mode']) && $_SESSION['admin_mode'] ? 'admin-mode' : '' ?>">

    <div class="admin-mode-indicator">
        Mode Administration
    </div>

    <header class="client-header">
        <div class="header-left">
            <span class="menu-toggle" onclick="openNav()"><i class="fas fa-bars"></i></span>
            <a href="#" class="logo-link">
                <img src="https://picsum.photos/100/100" alt="Logo Principal" class="logo">
            </a>
        </div>
        <div class="header-center">
            <h1 class="company-name">
                Coordination Nationale Des Flambeaux- lumières CMA CI
            </h1>
        </div>
        <div class="header-right">
            <a href="https://www.flambeaux-lumiere.com" target="_blank">
                <img src="https://picsum.photos/80/80" alt="Logo Secondaire" class="logo-secondary">
            </a>
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <a href="index.php?logout" class="admin-toggle-button">Quitter le mode Admin</a>
            <?php else: ?>
                <button id="admin-toggle-btn" class="admin-toggle-button">
                    Activer le mode Admin
                </button>
            <?php endif; ?>
        </div>
    </header>

    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
        <div class="sidenav-links">
            <a href="#accueil" onclick="showSection('accueil'); closeNav();">Accueil</a>
            <a href="#services-section" onclick="showSection('services-section'); closeNav();">Services</a>
            <a href="#activities-section" onclick="showSection('activities-section'); closeNav();">Activités</a>
            <a href="#publications-section" onclick="showSection('publications-section'); closeNav();">Publications</a>
            <a href="#galerie-videos" onclick="showSection('galerie-videos'); closeNav();">Vidéos</a>
            <a href="#contact-section" onclick="showSection('contact-section'); closeNav();">Contact</a>
        </div>
    </div>
    <div id="overlay" class="overlay" onclick="closeNav()"></div>

    <div class="marquee-banner" id="flash-info-banner">
        <span class="marquee-content">
            <span id="marquee-text"><?= htmlspecialchars($data['marquee_text']) ?></span>
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls-header admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('marquee-text')"><i class="fas fa-pencil-alt"></i></button>
                </div>
            <?php endif; ?>
        </span>
    </div>

    <main>
        <section id="accueil" class="hero-section content-section active">
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('hero-section')"><i class="fas fa-pencil-alt"></i></button>
                </div>
            <?php endif; ?>
            <h1 id="hero-title"><?= htmlspecialchars($data['hero_title']) ?></h1>
            <p id="hero-subtitle"><?= htmlspecialchars($data['hero_subtitle']) ?></p>
            <a href="#services-section" class="cta-button" onclick="showSection('services-section')">Découvrir nos Services</a>
        </section>

        <section id="services-section" class="content-section">
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('services-section')"><i class="fas fa-pencil-alt"></i></button>
                    <button class="admin-button add" onclick="openAddModal('services')"><i class="fas fa-plus"></i> Ajouter un service</button>
                </div>
            <?php endif; ?>
            <h2 id="services-title"><?= htmlspecialchars($data['services_title']) ?></h2>
            <div id="services-container" class="gallery">
                <?php foreach ($data['services'] as $id => $service): ?>
                    <div class="gallery-item" data-id="<?= $id ?>">
                        <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                            <div class="admin-item-controls">
                                <button class="admin-button edit" onclick="openEditModal('services', <?= $id ?>)"><i class="fas fa-pencil-alt"></i></button>
                                <button class="admin-button delete" onclick="deleteItem('services', <?= $id ?>)"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                        <div class="gallery-item-info">
                            <h3><a href="#"><?= htmlspecialchars($service['title']) ?></a></h3>
                            <p><?= htmlspecialchars($service['description']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="activities-section" class="content-section">
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('activities-section')"><i class="fas fa-pencil-alt"></i></button>
                    <button class="admin-button add" onclick="openAddModal('activities')"><i class="fas fa-plus"></i> Ajouter une activité</button>
                </div>
            <?php endif; ?>
            <h2 id="activities-title"><?= htmlspecialchars($data['activities_title']) ?></h2>
            <div class="swiper activities-carousel">
                <div id="activities-container" class="swiper-wrapper">
                    <?php foreach ($data['activities'] as $id => $activity): ?>
                        <div class="swiper-slide activity-card" data-id="<?= $id ?>">
                            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                                <div class="admin-item-controls">
                                    <button class="admin-button edit" onclick="openEditModal('activities', <?= $id ?>)"><i class="fas fa-pencil-alt"></i></button>
                                    <button class="admin-button delete" onclick="deleteItem('activities', <?= $id ?>)"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            <?php endif; ?>
                            <div class="activity-card-image">
                                <img src="<?= htmlspecialchars($activity['image']) ?>" alt="<?= htmlspecialchars($activity['title']) ?>">
                            </div>
                            <div class="activity-card-content">
                                <h3><a href="#"><?= htmlspecialchars($activity['title']) ?></a></h3>
                                <p><?= htmlspecialchars($activity['description']) ?></p>
                                <span class="activity-date"><?= htmlspecialchars($activity['date']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination activities-pagination"></div>
                <div class="swiper-button-next activities-next"></div>
                <div class="swiper-button-prev activities-prev"></div>
            </div>
        </section>

        <section id="news-ads-section" class="news-ads-section content-section">
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('news-ads-section')"><i class="fas fa-pencil-alt"></i></button>
                    <button class="admin-button add" onclick="openAddModal('news-ads')"><i class="fas fa-plus"></i> Ajouter une publication</button>
                </div>
            <?php endif; ?>
            <h2 id="news-ads-title"><?= htmlspecialchars($data['news_ads_title']) ?></h2>
            <div class="swiper news-ads-carousel">
                <div id="news-ads-container" class="swiper-wrapper">
                    <?php foreach ($data['news_ads'] as $id => $news): ?>
                        <div class="swiper-slide news-ad-card" data-id="<?= $id ?>">
                            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                                <div class="admin-item-controls">
                                    <button class="admin-button edit" onclick="openEditModal('news-ads', <?= $id ?>)"><i class="fas fa-pencil-alt"></i></button>
                                    <button class="admin-button delete" onclick="deleteItem('news-ads', <?= $id ?>)"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            <?php endif; ?>
                            <img src="<?= htmlspecialchars($news['image']) ?>" alt="<?= htmlspecialchars($news['title']) ?>">
                            <div class="news-ad-card-content">
                                <h3><a href="#"><?= htmlspecialchars($news['title']) ?></a></h3>
                                <p><?= htmlspecialchars($news['content']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination news-ads-pagination"></div>
                <div class="swiper-button-next news-ads-next"></div>
                <div class="swiper-button-prev news-ads-prev"></div>
            </div>
        </section>

        <section id="galerie-videos" class="content-section">
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('galerie-videos')"><i class="fas fa-pencil-alt"></i></button>
                    <button class="admin-button add" onclick="openAddModal('videos')"><i class="fas fa-plus"></i> Ajouter une vidéo</button>
                </div>
            <?php endif; ?>
            <h2 id="videos-title"><?= htmlspecialchars($data['videos_title']) ?></h2>
            <div class="video-carousel-container">
                <div class="swiper video-carousel">
                    <div id="videos-container" class="swiper-wrapper">
                        <?php foreach ($data['videos'] as $id => $video): ?>
                            <div class="swiper-slide video-slide" data-id="<?= $id ?>">
                                <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                                    <div class="admin-item-controls">
                                        <button class="admin-button edit" onclick="openEditModal('videos', <?= $id ?>)"><i class="fas fa-pencil-alt"></i></button>
                                        <button class="admin-button delete" onclick="deleteItem('videos', <?= $id ?>)"><i class="fas fa-trash-alt"></i></button>
                                    </div>
                                <?php endif; ?>
                                <h3><a href="#"><?= htmlspecialchars($video['title']) ?></a></h3>
                                <div class="video-responsive">
                                    <iframe width="560" height="315" src="<?= htmlspecialchars($video['embed']) ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination video-pagination"></div>
                    <div class="swiper-button-next video-next"></div>
                    <div class="swiper-button-prev video-prev"></div>
                </div>
            </div>
        </section>

        <section id="publications-section" class="content-section">
            <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                <div class="admin-controls">
                    <button class="admin-button edit" onclick="openTextEditModal('publications-section')"><i class="fas fa-pencil-alt"></i></button>
                    <button class="admin-button add" onclick="openAddModal('publications')"><i class="fas fa-plus"></i> Ajouter une publication</button>
                </div>
            <?php endif; ?>
            <h2 id="publications-title"><?= htmlspecialchars($data['publications_title']) ?></h2>
            <div id="publications-container" class="publications-grid">
                <?php foreach ($data['publications'] as $id => $publication): ?>
                    <div class="publication-item" data-id="<?= $id ?>">
                        <?php if (isset($_SESSION['admin_mode']) && $_SESSION['admin_mode']): ?>
                            <div class="admin-item-controls">
                                <button class="admin-button edit" onclick="openEditModal('publications', <?= $id ?>)"><i class="fas fa-pencil-alt"></i></button>
                                <button class="admin-button delete" onclick="deleteItem('publications', <?= $id ?>)"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars($publication['image']) ?>" alt="<?= htmlspecialchars($publication['title']) ?>">
                        <h3><a href="#"><?= htmlspecialchars($publication['title']) ?></a></h3>
                        <p><?= htmlspecialchars($publication['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="contact-section" class="content-section">
            <h2 id="contact-title"><?= htmlspecialchars($data['contact_title']) ?></h2>
            <div class="admin-controls">
                <button class="admin-button edit" onclick="alert('Cette fonctionnalité est en cours de développement')"><i class="fas fa-pencil-alt"></i></button>
            </div>
            <p>Adresse : 123 Rue de la Foi, Abidjan, Côte d'Ivoire</p>
            <p>Téléphone : +225 00 00 00 00</p>
            <p>Email : info@flambeaux-lumieres.ci</p>
        </section>
    </main>

    <div id="admin-login-modal" class="modal">
        <div class="modal-content">
            <span class="close-button" onclick="closeModal('admin-login-modal')">×</span>
            <h3>Authentification Admin</h3>
            <form id="admin-login-form" method="POST" action="index.php">
                <input type="hidden" name="action" value="login">
                <label for="admin-password">Mot de passe:</label>
                <input type="password" id="admin-password" name="password" required>
                <div class="modal-footer">
                    <button type="submit" class="save-button">Se connecter</button>
                </div>
            </form>
        </div>
    </div>

    <div id="text-edit-modal" class="modal">
        <div class="modal-content">
            <span class="close-button" onclick="closeModal('text-edit-modal')">×</span>
            <h3 id="text-edit-modal-title">Modifier le texte</h3>
            <form id="text-edit-form" method="POST" action="index.php">
                <label for="text-edit-input">Nouveau texte:</label>
                <textarea id="text-edit-input" name="text-content" rows="4"></textarea>
                <input type="hidden" id="text-edit-target" name="target">
                <div class="modal-footer">
                    <button type="submit" class="save-button">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="item-edit-modal" class="modal">
        <div class="modal-content">
            <span class="close-button" onclick="closeModal('item-edit-modal')">×</span>
            <h3 id="item-edit-modal-title">Éditer l'élément</h3>
            <form id="item-edit-form" method="POST" action="index.php">
                <input type="hidden" id="item-type-input" name="item-type">
                <input type="hidden" id="item-id-input" name="item-id">
                <input type="hidden" name="action" value="update">

                <div id="item-fields">
                    </div>
                
                <div class="modal-footer">
                    <button type="submit" class="save-button">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const body = document.body;
            const adminToggleButton = document.getElementById('admin-toggle-btn');
            const adminLoginModal = document.getElementById('admin-login-modal');
            const adminLoginForm = document.getElementById('admin-login-form');
            const textEditModal = document.getElementById('text-edit-modal');
            const textEditForm = document.getElementById('text-edit-form');
            const itemEditModal = document.getElementById('item-edit-modal');
            const itemEditForm = document.getElementById('item-edit-form');
            
            // --- INITIALISATION DES CARROUSELS SWIPER ---
            function initSwipers() {
                const swiperActivities = new Swiper('.activities-carousel', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: true,
                    pagination: {
                        el: '.activities-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.activities-next',
                        prevEl: '.activities-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 30,
                        },
                    },
                });

                const swiperNewsAds = new Swiper('.news-ads-carousel', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: true,
                    pagination: {
                        el: '.news-ads-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.news-ads-next',
                        prevEl: '.news-ads-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 30,
                        },
                    },
                });

                const swiperVideos = new Swiper('.video-carousel', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: true,
                    pagination: {
                        el: '.video-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.video-next',
                        prevEl: '.video-prev',
                    },
                });
            }

            initSwipers();

            // --- GESTION DU MENU DE NAVIGATION ---
            window.openNav = function() {
                document.getElementById("mySidenav").style.width = "250px";
                document.getElementById("overlay").style.display = "block";
            };

            window.closeNav = function() {
                document.getElementById("mySidenav").style.width = "0";
                document.getElementById("overlay").style.display = "none";
            };
            
            // --- GESTION DES SECTIONS ---
            window.showSection = function(sectionId) {
                const sections = document.querySelectorAll('.content-section');
                sections.forEach(section => {
                    if (section.id === 'accueil' && body.classList.contains('admin-mode')) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                    section.classList.remove('active');
                });

                const targetSection = document.getElementById(sectionId);
                if (targetSection) {
                    targetSection.style.display = 'block';
                    setTimeout(() => {
                        targetSection.classList.add('active');
                    }, 10);
                    targetSection.scrollIntoView({ behavior: 'smooth' });
                }
            };
            
            showSection('accueil');

            // --- GESTION DU MODE ADMIN ---
            if (adminToggleButton) {
                adminToggleButton.addEventListener('click', () => {
                    openModal('admin-login-modal');
                });
            }

            // --- GESTION DES MODALES ---
            window.openModal = function(modalId) {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.add('active');
                }
            };

            window.closeModal = function(modalId) {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.remove('active');
                }
            };

            window.addEventListener('click', (event) => {
                if (event.target.classList.contains('modal')) {
                    closeModal(event.target.id);
                }
            });

            // --- GESTION DE L'ÉDITION DE TEXTE STATIQUE ---
            window.openTextEditModal = function(targetId) {
                let content = '';
                let title = '';
                
                if (targetId === 'hero-section') {
                    title = 'Modifier la section d\'accueil';
                    content = document.getElementById('hero-subtitle').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'marquee-text') {
                    title = 'Modifier le Flash Info';
                    content = document.getElementById('marquee-text').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'services-section') {
                    title = 'Modifier le Titre des Services';
                    content = document.getElementById('services-title').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'activities-section') {
                    title = 'Modifier le Titre des Activités';
                    content = document.getElementById('activities-title').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'news-ads-section') {
                    title = 'Modifier le Titre des Actualités';
                    content = document.getElementById('news-ads-title').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'galerie-videos') {
                    title = 'Modifier le Titre des Vidéos';
                    content = document.getElementById('videos-title').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'publications-section') {
                    title = 'Modifier le Titre des Publications';
                    content = document.getElementById('publications-title').textContent.trim();
                    document.getElementById('text-edit-input').value = content;
                } else if (targetId === 'contact-section') {
                    alert('Fonctionnalité en cours de développement pour la section Contact.');
                    return;
                }
                
                document.getElementById('text-edit-modal-title').textContent = title;
                document.getElementById('text-edit-target').value = targetId;
                openModal('text-edit-modal');
            };

            textEditForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const newText = document.getElementById('text-edit-input').value;
                const targetId = document.getElementById('text-edit-target').value;
                
                let targetElement;
                if (targetId === 'hero-section') {
                    targetElement = document.getElementById('hero-subtitle');
                } else if (targetId === 'marquee-text') {
                    targetElement = document.getElementById('marquee-text');
                } else if (targetId === 'services-section') {
                    targetElement = document.getElementById('services-title');
                } else if (targetId === 'activities-section') {
                    targetElement = document.getElementById('activities-title');
                } else if (targetId === 'news-ads-section') {
                    targetElement = document.getElementById('news-ads-title');
                } else if (targetId === 'galerie-videos') {
                    targetElement = document.getElementById('videos-title');
                } else if (targetId === 'publications-section') {
                    targetElement = document.getElementById('publications-title');
                }
                
                if (targetElement) {
                    targetElement.textContent = newText;
                    alert('Texte mis à jour avec succès.');
                }
                closeModal('text-edit-modal');
            });

            // --- GESTION DE L'ÉDITION D'ÉLÉMENTS DYNAMIQUES (ADD/EDIT/DELETE) ---
            window.openAddModal = function(itemType) {
                openItemEditModal(itemType, null);
            };

            window.openEditModal = function(itemType, itemId) {
                openItemEditModal(itemType, itemId);
            };

            function openItemEditModal(itemType, itemId) {
                const title = itemId ? `Modifier l'élément #${itemId}` : `Ajouter un nouvel élément`;
                document.getElementById('item-edit-modal-title').textContent = title;
                document.getElementById('item-type-input').value = itemType;
                document.getElementById('item-id-input').value = itemId;

                const fieldsContainer = document.getElementById('item-fields');
                fieldsContainer.innerHTML = '';

                let fields = [];
                if (itemType === 'services') {
                    fields = [
                        { label: 'Titre du service', name: 'title', type: 'text' },
                        { label: 'Description', name: 'description', type: 'textarea' },
                        { label: 'URL de l\'image', name: 'image-url', type: 'url' }
                    ];
                } else if (itemType === 'activities') {
                    fields = [
                        { label: 'Titre de l\'activité', name: 'title', type: 'text' },
                        { label: 'Description', name: 'description', type: 'textarea' },
                        { label: 'Date', name: 'date', type: 'text' },
                        { label: 'URL de l\'image', name: 'image-url', type: 'url' }
                    ];
                } else if (itemType === 'videos') {
                    fields = [
                        { label: 'Titre de la vidéo', name: 'title', type: 'text' },
                        { label: 'Code d\'intégration YouTube', name: 'embed-code', type: 'textarea' }
                    ];
                } else if (itemType === 'news-ads') {
                     fields = [
                        { label: 'Titre de la publication', name: 'title', type: 'text' },
                        { label: 'Contenu', name: 'content', type: 'textarea' },
                        { label: 'URL de l\'image', name: 'image-url', type: 'url' }
                    ];
                } else if (itemType === 'publications') {
                    fields = [
                        { label: 'Titre de la publication', name: 'title', type: 'text' },
                        { label: 'Description', name: 'description', type: 'textarea' },
                        { label: 'URL de l\'image', name: 'image-url', type: 'url' }
                    ];
                }

                fields.forEach(field => {
                    const label = document.createElement('label');
                    label.textContent = field.label;
                    const input = document.createElement(field.type === 'textarea' ? 'textarea' : 'input');
                    input.id = `item-edit-${field.name}`;
                    input.name = field.name;
                    if (field.type !== 'textarea') {
                        input.type = field.type;
                    }
                    if (field.type === 'url') {
                        input.placeholder = 'Ex: https://example.com/image.jpg';
                    }
                    fieldsContainer.appendChild(label);
                    fieldsContainer.appendChild(input);
                });

                if (itemId) {
                    const itemElement = document.querySelector(`[data-id="${itemId}"]`);
                    if (itemElement) {
                        if (itemType === 'services') {
                            document.getElementById('item-edit-title').value = itemElement.querySelector('h3').textContent.trim();
                            document.getElementById('item-edit-description').value = itemElement.querySelector('p').textContent.trim();
                            document.getElementById('item-edit-image-url').value = itemElement.querySelector('img').src;
                        } else if (itemType === 'activities') {
                            document.getElementById('item-edit-title').value = itemElement.querySelector('h3').textContent.trim();
                            document.getElementById('item-edit-description').value = itemElement.querySelector('p').textContent.trim();
                            document.getElementById('item-edit-date').value = itemElement.querySelector('.activity-date').textContent.trim();
                            document.getElementById('item-edit-image-url').value = itemElement.querySelector('img').src;
                        } else if (itemType === 'videos') {
                            document.getElementById('item-edit-title').value = itemElement.querySelector('h3').textContent.trim();
                            document.getElementById('item-edit-embed-code').value = itemElement.querySelector('iframe').src;
                        } else if (itemType === 'news-ads') {
                            document.getElementById('item-edit-title').value = itemElement.querySelector('h3').textContent.trim();
                            document.getElementById('item-edit-content').value = itemElement.querySelector('p').textContent.trim();
                            document.getElementById('item-edit-image-url').value = itemElement.querySelector('img').src;
                        } else if (itemType === 'publications') {
                            document.getElementById('item-edit-title').value = itemElement.querySelector('h3').textContent.trim();
                            document.getElementById('item-edit-description').value = itemElement.querySelector('p').textContent.trim();
                            document.getElementById('item-edit-image-url').value = itemElement.querySelector('img').src;
                        }
                    }
                }

                openModal('item-edit-modal');
            }

            itemEditForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const itemType = document.getElementById('item-type-input').value;
                const itemId = document.getElementById('item-id-input').value;

                const formData = new FormData(e.target);
                const data = Object.fromEntries(formData.entries());

                if (itemId) {
                    const itemElement = document.querySelector(`[data-id="${itemId}"]`);
                    if (itemElement) {
                        if (itemType === 'services') {
                            itemElement.querySelector('h3').textContent = data.title;
                            itemElement.querySelector('p').textContent = data.description;
                            itemElement.querySelector('img').src = data['image-url'];
                        } else if (itemType === 'activities') {
                            itemElement.querySelector('h3').textContent = data.title;
                            itemElement.querySelector('p').textContent = data.description;
                            itemElement.querySelector('.activity-date').textContent = data.date;
                            itemElement.querySelector('img').src = data['image-url'];
                        } else if (itemType === 'videos') {
                            itemElement.querySelector('h3').textContent = data.title;
                            itemElement.querySelector('iframe').src = data['embed-code'];
                        } else if (itemType === 'news-ads') {
                            itemElement.querySelector('h3').textContent = data.title;
                            itemElement.querySelector('p').textContent = data.content;
                            itemElement.querySelector('img').src = data['image-url'];
                        } else if (itemType === 'publications') {
                            itemElement.querySelector('h3').textContent = data.title;
                            itemElement.querySelector('p').textContent = data.description;
                            itemElement.querySelector('img').src = data['image-url'];
                        }
                        alert('Élément mis à jour avec succès!');
                    }
                } else {
                    alert('Nouvel élément ajouté avec succès!');
                }

                closeModal('item-edit-modal');
            });

            window.deleteItem = function(itemType, itemId) {
                if (confirm(`Êtes-vous sûr de vouloir supprimer cet élément #${itemId} de la catégorie "${itemType}"?`)) {
                    const itemElement = document.querySelector(`[data-id="${itemId}"]`);
                    if (itemElement) {
                        itemElement.remove();
                        alert('Élément supprimé avec succès!');
                    }
                }
            };
        });
    </script>
</body>
</html>