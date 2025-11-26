<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Connexion - SAE1</title>
</head>
<body>
    <br><br>
    <div class="container">
        <h1>Connexion</h1>
        
        {if isset($errorMsg)}
            <div class="alert alert-danger">{$errorMsg}</div>
        {/if}
        
        <form method="POST" action="/SAE1/TP3/login">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
            </div>
            
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" name="mot_de_passe" id="mot_de_passe" required>
            </div>
            
            <button type="submit" class="btn btn-primary" name="validate">Se connecter</button>
            <br><br>
            <a href="/SAE1/TP3/signup">S'inscrire</a>
        </form>
    </div>
</body>
</html>