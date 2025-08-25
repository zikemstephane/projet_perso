<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $commande->reference }}</title>
    <style>
        /* Reset et polices */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');

        body {
            font-family: 'Roboto', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }

        /* En-tête */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3f51b5;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            color: #3f51b5;
            display: flex;
            align-items: center;
        }

        .logo:before {
            content: "";
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: #3f51b5;
            margin-right: 10px;
            border-radius: 50%;
        }

        .facture-info {
            text-align: right;
        }

        .facture-info h1 {
            color: #3f51b5;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .facture-info p {
            margin: 5px 0;
            color: #666;
        }

        /* Informations client */
        .client-info {
            background-color: #f5f7fa;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .client-info h2 {
            color: #3f51b5;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .client-info p {
            margin: 5px 0;
        }

        /* Détails commande */
        .details-commande {
            margin-bottom: 30px;
        }

        .details-commande h2 {
            color: #3f51b5;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        th {
            background-color: #3f51b5;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
        }

        td {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Total */
        .total {
            text-align: right;
            font-weight: 700;
            font-size: 20px;
            color: #3f51b5;
            margin: 30px 0;
            padding-top: 15px;
            border-top: 2px solid #3f51b5;
        }

        /* Pied de page */
        .footer {
            margin-top: 50px;
            font-size: 12px;
            text-align: center;
            color: #777;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        /* Badge statut */
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-left: 10px;
        }

        .status-completed {
            background-color: #4caf50;
            color: white;
        }

        .status-pending {
            background-color: #ff9800;
            color: white;
        }

        /* Responsive */
        @media print {
            body {
                padding: 0;
                font-size: 12px;
            }

            .header,
            .client-info,
            .details-commande {
                margin-bottom: 15px;
            }

            table {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">MaBoutique</div>
        <div class="facture-info">
            <h1>FACTURE
                <span class="status-badge status-completed">PAYÉE</span>
            </h1>
            <p>N° {{ $commande->reference }}</p>
            <p>Date: {{ $commande->created_at->format('d/m/Y') }}</p>
            <p>Échéance: {{ $commande->created_at->addDays(30)->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="client-info">
        <h2>INFORMATIONS CLIENT</h2>
        <p><strong>{{ $commande->client->nom ?? 'N/A' }}</strong></p>
        <p>Email: {{ $commande->client->email ?? 'N/A' }}</p>
        <p>Téléphone: {{ $commande->client->telephone ?? 'Non renseigné' }}</p>
        <p>Adresse: {{ $commande->client->adresse ?? 'Non renseignée' }}</p>
    </div>

    <div class="details-commande">
        <h2>DÉTAILS DE LA COMMANDE</h2>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $commande->produit->nom ?? 'N/A' }}</td>
                    <td>{{ number_format($commande->produit->prix ?? 0, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $commande->quantite }}</td>
                    <td>{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="total">
        TOTAL À PAYER: {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
    </div>

    <div class="footer">
        <p><strong>Conditions de paiement</strong>: Paiement dans les 30 jours suivant la date de facture</p>
        <p>Merci pour votre confiance !</p>
        <p>MaBoutique - 123 Rue Commerce, Abidjan - contact@maboutique.com - (+225) 01 23 45 67 89</p>
        <p>SIRET: 123 456 789 00045 - RCS Abidjan B 456 321</p>
    </div>
</body>

</html>