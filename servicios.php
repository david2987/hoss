<?php
$pageTitle = "Servicios";
include 'includes/header.php';
?>

<!-- Page Title Section -->
<div class="page-title-section">
    <div class="container">
        <h1 class="page-title">SERVICIOS</h1>
        <div class="page-title-underline"></div>
    </div>
</div>

<!-- Services Section -->
<div class="services-section">
    <div class="container">
        <div class="services-grid">
            <!-- Dólar Service -->
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="25" y="15" width="70" height="90" rx="8" fill="white" opacity="0.3"/>
                        <rect x="30" y="20" width="60" height="80" rx="5" fill="white"/>
                        <circle cx="60" cy="60" r="25" fill="#4a76e0"/>
                        <text x="60" y="68" font-family="Arial, sans-serif" font-size="32" font-weight="bold" fill="white" text-anchor="middle">$</text>
                    </svg>
                </div>
                <h3 class="service-title">Dólar</h3>
            </div>

            <!-- Financiamiento Service -->
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M35 50 L45 40 L55 50 L65 40 L75 50" stroke="white" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="45" cy="40" r="10" fill="white"/>
                        <circle cx="65" cy="40" r="10" fill="white"/>
                        <path d="M40 50 L40 75 L50 75 L50 50" stroke="white" stroke-width="4" fill="none"/>
                        <path d="M60 50 L60 75 L70 75 L70 50" stroke="white" stroke-width="4" fill="none"/>
                    </svg>
                </div>
                <h3 class="service-title">Financiamiento</h3>
            </div>

            <!-- Inversiones Service -->
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25 80 L35 55 L45 65 L55 40 L65 55 L75 25 L85 40" stroke="white" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M80 20 L85 25 L80 30" stroke="white" stroke-width="4" fill="none" stroke-linecap="round"/>
                        <circle cx="55" cy="75" r="15" fill="white"/>
                        <text x="55" y="81" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#4a76e0" text-anchor="middle">$</text>
                    </svg>
                </div>
                <h3 class="service-title">Inversiones</h3>
            </div>

            <!-- Otros Service -->
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="60" cy="60" r="40" fill="white" opacity="0.2" stroke="white" stroke-width="3"/>
                        <path d="M60 60 L60 20 A40 40 0 0 1 90 45 Z" fill="white"/>
                        <path d="M60 60 L90 45 A40 40 0 0 1 60 100 Z" fill="white" opacity="0.6"/>
                        <path d="M60 60 L60 100 A40 40 0 0 1 30 45 Z" fill="white" opacity="0.3"/>
                    </svg>
                </div>
                <h3 class="service-title">Otros</h3>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

