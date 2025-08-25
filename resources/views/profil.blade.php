<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Client</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary: #3a7bd5;
      --secondary: #00d2ff;
      --dark: #2c3e50;
      --light: #f8f9fa;
      --gray: #95a5a6;
      --border: #ecf0f1;
    }

    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--dark);
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
    }

    .profile-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    .profile-header {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      text-align: center;
      color: white;
      padding: 40px 20px;
    }

    .profile-pic {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      border: 4px solid white;
      object-fit: cover;
      margin-bottom: 15px;
      background: #eee;
    }

    .profile-name {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 5px;
    }

    .profile-role {
      font-size: 14px;
      background: #ff9800;
      padding: 5px 15px;
      border-radius: 20px;
      display: inline-block;
      margin-top: 8px;
    }

    .profile-body {
      padding: 25px;
    }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 15px;
      border-bottom: 2px solid var(--border);
      padding-bottom: 6px;
      display: flex;
      align-items: center;
    }

    .section-title i {
      margin-right: 10px;
    }

    .info-item {
      display: flex;
      margin-bottom: 12px;
    }

    .info-label {
      font-weight: 500;
      color: var(--gray);
      width: 120px;
    }

    .info-value {
      flex: 1;
    }

    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }

    .stat-card {
      background: var(--light);
      border-radius: 8px;
      padding: 15px;
      text-align: center;
    }

    .stat-value {
      font-size: 22px;
      font-weight: bold;
      color: var(--primary);
    }

    .stat-label {
      font-size: 13px;
      color: var(--gray);
    }

    /* Responsive */
    @media(max-width:768px) {
      .info-item {
        flex-direction: column;
      }
      .info-label {
        width: 100%;
        margin-bottom: 3px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="profile-card">
      <div class="profile-header">
        <img src="https://via.placeholder.com/150" alt="Photo de profil" class="profile-pic">
        <h1 class="profile-name">{{ $client->nom }} {{ $client->prenom }}</h1>
        <span class="profile-role">Client</span>
      </div>
      <div class="profile-body">
        <!-- Informations -->
        <div class="info-section">
          <h3 class="section-title"><i class="fas fa-info-circle"></i> Informations</h3>
          <div class="info-item">
            <span class="info-label">Email :</span>
            <span class="info-value">{{ $client->email }}</span>
          </div>
          <div class="info-item">
            <span class="info-label">Téléphone :</span>
            <span class="info-value">{{ $client->telephone }}</span>
          </div>
          <div class="info-item">
            <span class="info-label">Adresse :</span>
            <span class="info-value">{{ $client->adresse }}</span>
          </div>
        </div>

        <!-- Statistiques -->
        <div class="info-section">
          <h3 class="section-title"><i class="fas fa-chart-line"></i> Activité</h3>
          <div class="stats-container">
            <div class="stat-card">
              <div class="stat-value">{{$prod}}</div>
              <div class="stat-label">Commandes</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">5</div>
              <div class="stat-label">Avis laissés</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">{{$favo}}</div>
              <div class="stat-label">Favoris</div>
            </div>
          </div>
        </div>

        <!-- À propos -->
        <div class="info-section">
          <h3 class="section-title"><i class="fas fa-file-alt"></i> À propos</h3>
          <p>{{ $client->about ?? "Ce client n’a pas encore renseigné sa description." }}</p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
