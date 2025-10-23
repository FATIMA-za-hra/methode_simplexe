<?php
session_start();

if (!isset($_SESSION['historique'])) {
    $_SESSION['historique'] = [];
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $index = (int)$_GET['delete'];
    if ($index >= 0 && $index < count($_SESSION['historique'])) {
        array_splice($_SESSION['historique'], $index, 1);
        header('Location: historique.php');
        exit;
    }
}

if (isset($_GET['clear'])) {
    $_SESSION['historique'] = [];
    header('Location: historique.php');
    exit;
}

if (isset($_GET['reload']) && is_numeric($_GET['reload'])) {
    $index = (int)$_GET['reload'];
    if ($index >= 0 && $index < count($_SESSION['historique'])) {
        $probleme = $_SESSION['historique'][$index];
        header('Location: resoudre.php?n=' . $probleme['n'] . '&m=' . $probleme['m'] . '&c=' . urlencode(implode(' ', $probleme['c'])) . '&A=' . urlencode(implode(';', array_map(function($row) { return implode(' ', $row); }, $probleme['A']))) . '&b=' . urlencode(implode(' ', $probleme['b'])));
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique - Méthode du Simplexe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #87CEEB 0%, #4682B4 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #4682B4;
            text-decoration: none;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a:hover {
            background: #4682B4;
            color: white;
            transform: translateY(-2px);
        }

        nav a.active {
            background: #4682B4;
            color: white;
        }

        main {
            padding: 2rem 0;
        }

        .page-title {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .page-title h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .page-title p {
            font-size: 1.1rem;
            opacity: 0.9;
        }


        .actions-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            text-align: center;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #87CEEB 0%, #4682B4 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .history-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .empty-state h3 {
            color: #4682B4;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .empty-state p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .problem-card {
            background: white;
            border: 2px solid #e1e5e9;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .problem-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            border-color: #4682B4;
        }

        .problem-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .problem-title {
            color: #4682B4;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .problem-date {
            color: #666;
            font-size: 0.9rem;
        }

        .problem-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .problem-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #4682B4;
        }

        .detail-item h4 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-item p {
            color: #666;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.9rem;
        }

        .solution-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
        }

        .solution-section h4 {
            color: white;
            margin-bottom: 0.5rem;
        }

        .solution-values {
            font-family: 'Courier New', Courier, monospace;
            font-size: 1rem;
        }

        footer {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
        }

        footer p {
            margin: 0.5rem 0;
        }

        footer strong {
            color: #87CEEB;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            nav ul {
                gap: 1rem;
            }

            .page-title h1 {
                font-size: 2rem;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .problem-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .problem-actions {
                width: 100%;
                justify-content: center;
            }

            .problem-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">📊 Simplexe</a>
                <nav>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="resoudre.php">Résoudre un problème</a></li>
                        <li><a href="cours.php">Voir le cours</a></li>
                        <li><a href="historique.php" class="active">Historique</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="page-title">
                <h1>Historique des Solutions</h1>
                <p>Consultez vos problèmes précédemment résolus</p>
            </div>


            <div class="actions-section">
                <h2>🔧 Actions</h2>
                <div class="action-buttons">
                    <a href="resoudre.php" class="btn btn-primary">Résoudre un nouveau problème</a>
                    <?php if (count($_SESSION['historique']) > 0): ?>
                        <a href="historique.php?clear=1" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir vider tout l\'historique ?')">Vider l'historique</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="history-section">
                <h2>📋 Problèmes Résolus</h2>
                
                <?php if (empty($_SESSION['historique'])): ?>
                    <div class="empty-state">
                        <h3>📝 Aucun problème résolu</h3>
                        <p>Vous n'avez pas encore résolu de problème avec la méthode du simplexe.</p>
                        <a href="resoudre.php" class="btn btn-primary">Commencer à résoudre</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($_SESSION['historique'] as $index => $probleme): ?>
                        <div class="problem-card">
                            <div class="problem-header">
                                <div>
                                    <div class="problem-title">Problème #<?php echo $index + 1; ?></div>
                                    <div class="problem-date">Résolu le <?php echo date('d/m/Y à H:i', strtotime($probleme['date'])); ?></div>
                                </div>
                                <div class="problem-actions">
                                    <a href="historique.php?reload=<?php echo $index; ?>" class="btn btn-success btn-small">🔄 Recharger</a>
                                    <a href="historique.php?delete=<?php echo $index; ?>" class="btn btn-danger btn-small" onclick="return confirm('Supprimer ce problème ?')">🗑️ Supprimer</a>
                                </div>
                            </div>
                            
                            <div class="problem-details">
                                <div class="detail-item">
                                    <h4>Variables</h4>
                                    <p><?php echo $probleme['n']; ?> variables</p>
                                </div>
                                <div class="detail-item">
                                    <h4>Contraintes</h4>
                                    <p><?php echo $probleme['m']; ?> contraintes</p>
                                </div>
                                <div class="detail-item">
                                    <h4>Coefficients c</h4>
                                    <p>[<?php echo implode(', ', $probleme['c']); ?>]</p>
                                </div>
                                <div class="detail-item">
                                    <h4>Termes b</h4>
                                    <p>[<?php echo implode(', ', $probleme['b']); ?>]</p>
                                </div>
                            </div>

                            <div class="solution-section">
                                <h4>✅ Solution Optimale</h4>
                                <div class="solution-values">
                                    <strong>Variables :</strong> [<?php echo implode(', ', array_map(function($val) { return number_format($val, 2); }, $probleme['solution'])); ?>]<br>
                                    <strong>Valeur optimale :</strong> <?php echo number_format($probleme['valeur'], 2); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Méthode du Simplexe - Outil pédagogique pour la programmation linéaire</p>
            <p><strong>Équipe de développement :</strong> Fatima Zahra El Biyaali / Majdouline Kessia / Mariam Oulhou / Aya Izem</p>
        </div>
    </footer>
</body>
</html>
