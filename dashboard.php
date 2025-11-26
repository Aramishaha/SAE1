<?php
//session_start();
require('securityAction.php'); // Vérifie que l'utilisateur est connecté
?>
<?php include 'head.php'; ?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">🚗 CovoitIUT</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Tableau de bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="createTrajet.php">Créer un trajet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mesTrajets.php">Mes trajets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="rechercherTrajet.php">Rechercher</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profil.php">Mon profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="logout.php">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <!-- Message de bienvenue -->
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">👋 Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h4>
                    <p>Vous êtes connecté(e) avec succès. Vous pouvez maintenant créer des trajets ou rechercher des covoiturages.</p>
                </div>
            </div>
        </div>

        <!-- Carte d'informations utilisateur -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>📋 Mes informations</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Nom complet :</strong> <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?></p>
                        <p><strong>Email :</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                        <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($_SESSION['telephone']); ?></p>
                        <p><strong>Rôle :</strong> 
                            <span class="badge bg-info">
                                <?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?>
                            </span>
                        </p>
                        <p><strong>ID utilisateur :</strong> #<?php echo htmlspecialchars($_SESSION['id']); ?></p>
                        <a href="profil.php" class="btn btn-sm btn-outline-primary mt-2">Modifier mon profil</a>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>⚡ Actions rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h1 class="text-primary">🚗</h1>
                                        <h5 class="card-title">Proposer un trajet</h5>
                                        <p class="card-text">Vous partez quelque part ? Proposez des places !</p>
                                        <a href="createTrajet.php" class="btn btn-primary">Créer un trajet</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <h1 class="text-info">🔍</h1>
                                        <h5 class="card-title">Rechercher un trajet</h5>
                                        <p class="card-text">Trouvez un covoiturage pour votre destination</p>
                                        <a href="rechercherTrajet.php" class="btn btn-info">Rechercher</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="card mt-3">
                    <div class="card-header bg-warning">
                        <h5>📊 Mes statistiques</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <h3 class="text-primary">0</h3>
                                <p>Trajets créés</p>
                            </div>
                            <div class="col-4">
                                <h3 class="text-success">0</h3>
                                <p>Réservations</p>
                            </div>
                            <div class="col-4">
                                <h3 class="text-info">0€</h3>
                                <p>Économisés</p>
                            </div>
                        </div>
                        <hr>
                        <p class="text-muted small">Les statistiques seront mises à jour automatiquement</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Derniers trajets disponibles (aperçu) -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5>🗺️ Trajets récents disponibles</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Aucun trajet disponible pour le moment.</p>
                        <a href="rechercherTrajet.php" class="btn btn-outline-secondary">Voir tous les trajets</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3">
            © 2024 CovoitIUT - Application de covoiturage pour étudiants de l'IUT Amiens
        </div>
    </footer>

</body>
</html>