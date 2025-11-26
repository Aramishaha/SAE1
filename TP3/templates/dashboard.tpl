<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tableau de bord - SAE1</title>
</head>
<body>
    <br><br>
    <div class="container">
        <h1>Bienvenue {$prenom} {$nom} !</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Vos informations</h5>
                <p><strong>Email :</strong> {$email}</p>
                <p><strong>Téléphone :</strong> {$telephone}</p>
                <p><strong>Rôle :</strong> {$role}</p>
            </div>
        </div>
        
        <br>
        <a href="/SAE1/TP3/logout" class="btn btn-danger">Se déconnecter</a>
    </div>
</body>
</html>