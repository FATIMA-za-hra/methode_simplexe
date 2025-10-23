<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours - Méthode du Simplexe</title>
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
            line-height: 1.6;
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

        .content-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .content-section h2 {
            color: #4682B4;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            border-bottom: 3px solid #4682B4;
            padding-bottom: 0.5rem;
        }

        .content-section h3 {
            color: #4682B4;
            margin: 1.5rem 0 1rem 0;
            font-size: 1.3rem;
        }

        .content-section h4 {
            color: #333;
            margin: 1rem 0 0.5rem 0;
            font-size: 1.1rem;
        }

        .content-section p {
            margin-bottom: 1rem;
            text-align: justify;
        }

        .content-section ul, .content-section ol {
            margin: 1rem 0 1rem 2rem;
        }

        .content-section li {
            margin-bottom: 0.5rem;
        }

        .highlight-box {
            background: linear-gradient(135deg, #87CEEB 0%, #4682B4 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 1.5rem 0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .highlight-box h4 {
            color: white;
            margin-bottom: 1rem;
        }

        .formula {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #4682B4;
            margin: 1rem 0;
            font-family: 'Courier New', Courier, monospace;
            text-align: center;
            font-size: 1.1rem;
        }

        .step-box {
            background: #e8f4fd;
            border: 2px solid #17a2b8;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1rem 0;
        }

        .step-box h4 {
            color: #17a2b8;
            margin-bottom: 1rem;
        }

        .example-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1rem 0;
        }

        .example-box h4 {
            color: #856404;
            margin-bottom: 1rem;
        }

        .table-container {
            overflow-x: auto;
            margin: 1rem 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 0.75rem;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background: #4682B4;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        .algorithm-steps {
            counter-reset: step-counter;
        }

        .algorithm-steps li {
            counter-increment: step-counter;
            position: relative;
            padding-left: 3rem;
            margin-bottom: 1rem;
        }

        .algorithm-steps li::before {
            content: counter(step-counter);
            position: absolute;
            left: 0;
            top: 0;
            background: #4682B4;
            color: white;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .advantages-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }

        .advantage-item {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
        }

        .advantage-item h5 {
            color: #155724;
            margin-bottom: 0.5rem;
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

            .advantages-list {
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
                        <li><a href="cours.php" class="active">Voir le cours</a></li>
                        <li><a href="historique.php">Historique</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="page-title">
                <h1>Cours : Méthode du Simplexe</h1>
                <p>Apprenez la théorie et la pratique de l'algorithme du simplexe</p>
            </div>

            <div class="content-section">
                <h2>🎯 Introduction à la Méthode du Simplexe</h2>
                <p>La méthode du simplexe est un algorithme fondamental en programmation linéaire développé par George Dantzig en 1947. Elle permet de résoudre des problèmes d'optimisation linéaire en trouvant la solution optimale d'un système de contraintes linéaires.</p>
                
                <div class="highlight-box">
                    <h4>📋 Définition</h4>
                    <p>La méthode du simplexe est un algorithme itératif qui explore les sommets (points extrêmes) du polyèdre défini par les contraintes pour trouver le point optimal qui maximise ou minimise la fonction objectif.</p>
                </div>

                <h3>🔍 Forme Standard d'un Problème de Programmation Linéaire</h3>
                <p>Tout problème de programmation linéaire peut être mis sous forme standard :</p>
                
                <div class="formula">
                    <strong>Maximiser :</strong> z = c₁x₁ + c₂x₂ + ... + cₙxₙ<br><br>
                    <strong>Sous les contraintes :</strong><br>
                    a₁₁x₁ + a₁₂x₂ + ... + a₁ₙxₙ ≤ b₁<br>
                    a₂₁x₁ + a₂₂x₂ + ... + a₂ₙxₙ ≤ b₂<br>
                    ...<br>
                    aₘ₁x₁ + aₘ₂x₂ + ... + aₘₙxₙ ≤ bₘ<br><br>
                    <strong>Avec :</strong> x₁, x₂, ..., xₙ ≥ 0
                </div>
            </div>

            <div class="content-section">
                <h2>📚 Étapes de l'Algorithme du Simplexe</h2>
                
                <div class="step-box">
                    <h4>Étape 1 : Mise en Forme Standard</h4>
                    <p>Convertir le problème en forme standard en ajoutant des variables d'écart (slack variables) pour transformer les inégalités en égalités.</p>
                </div>

                <div class="step-box">
                    <h4>Étape 2 : Construction du Tableau Initial</h4>
                    <p>Créer le tableau du simplexe avec les coefficients des contraintes, les variables d'écart et la fonction objectif.</p>
                </div>

                <div class="step-box">
                    <h4>Étape 3 : Test d'Optimalité</h4>
                    <p>Vérifier si la solution actuelle est optimale en examinant les coefficients de la ligne objectif. L'algorithme s'arrête quand tous les coefficients sont ≤ 0 .</p>
                </div>

                <div class="step-box">
                    <h4>Étape 4 : Sélection de la Variable Entrante</h4>
                    <p>Choisir la variable non-basique avec le coefficient le plus positif dans la ligne objectif.</p>
                </div>

                <div class="step-box">
                    <h4>Étape 5 : Sélection de la Variable Sortante</h4>
                    <p>Utiliser le critère du ratio minimum pour déterminer quelle variable basique doit sortir de la base.</p>
                </div>

                <div class="step-box">
                    <h4>Étape 6 : Opération de Pivot</h4>
                    <p>Effectuer les opérations élémentaires sur les lignes pour créer une nouvelle base.</p>
                </div>

                <div class="step-box">
                    <h4>Étape 7 : Itération</h4>
                    <p>Répéter les étapes 3 à 6 jusqu'à atteindre l'optimalité ou détecter un problème non borné.</p>
                </div>
            </div>

            <div class="content-section">
                <h2>⚙️ Algorithme Détaillé</h2>
                
                <ol class="algorithm-steps">
                    <li><strong>Initialisation :</strong> Construire le tableau initial avec les variables d'écart comme variables de base. La fonction objectif reste avec ses coefficients originaux (pas de multiplication par -1).</li>
                    <li><strong>Test d'optimalité :</strong> Si tous les coefficients de la ligne objectif sont ≤ 0, la solution est optimale. L'algorithme s'arrête.</li>
                    <li><strong>Choix de la variable entrante :</strong> Sélectionner la colonne avec le coefficient le plus positif dans la ligne objectif.</li>
                    <li><strong>Calcul des ratios :</strong> Pour chaque ligne i, calculer bᵢ/aᵢⱼ où aᵢⱼ > 0.</li>
                    <li><strong>Choix de la variable sortante :</strong> Sélectionner la ligne avec le ratio minimum positif.</li>
                    <li><strong>Opération de pivot :</strong> Normaliser la ligne pivot et éliminer les autres éléments de la colonne pivot.</li>
                    <li><strong>Mise à jour :</strong> Mettre à jour les indices des variables de base et retourner à l'étape 2.</li>
                </ol>
            </div>

            <div class="content-section">
                <h2>📊 Exemple Illustratif</h2>
                
                <div class="example-box">
                    <h4>Problème :</h4>
                    <p><strong>Maximiser :</strong> z = 3x₁ + 2x₂</p>
                    <p><strong>Sous les contraintes :</strong></p>
                    <ul>
                        <li>x₁ + x₂ ≤ 4</li>
                        <li>2x₁ + x₂ ≤ 5</li>
                        <li>x₁, x₂ ≥ 0</li>
                    </ul>
                </div>

                <h3>Solution étape par étape :</h3>
                
                <h4>1. Mise en forme standard :</h4>
                <div class="formula">
                    z = 3x₁ + 2x₂ + 0s₁ + 0s₂<br><br>
                    x₁ + x₂ + s₁ = 4<br>
                    2x₁ + x₂ + s₂ = 5<br><br>
                    x₁, x₂, s₁, s₂ ≥ 0
                </div>

                <h4>2. Tableau initial :</h4>
                <div class="table-container">
                    <table>
                        <tr>
                            <th>Base</th>
                            <th>x₁</th>
                            <th>x₂</th>
                            <th>s₁</th>
                            <th>s₂</th>
                            <th>RHS</th>
                        </tr>
                        <tr>
                            <td>s₁</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>0</td>
                            <td>4</td>
                        </tr>
                        <tr>
                            <td>s₂</td>
                            <td>2</td>
                            <td>1</td>
                            <td>0</td>
                            <td>1</td>
                            <td>5</td>
                        </tr>
                        <tr>
                            <td>z</td>
                            <td>-3</td>
                            <td>-2</td>
                            <td>0</td>
                            <td>0</td>
                            <td>0</td>
                        </tr>
                    </table>
                </div>

                <h4>3. Itérations successives :</h4>
                <p>L'algorithme effectue des opérations de pivot jusqu'à obtenir tous les coefficients de la ligne objectif ≤ 0.</p>
            </div>

            <div class="content-section">
                <h2>✅ Avantages et Caractéristiques</h2>
                
                <div class="advantages-list">
                    <div class="advantage-item">
                        <h5>🎯 Efficacité</h5>
                        <p>Algorithme polynomial en moyenne</p>
                    </div>
                    <div class="advantage-item">
                        <h5>🔍 Méthodique</h5>
                        <p>Approche systématique et fiable</p>
                    </div>
                    <div class="advantage-item">
                        <h5>📈 Optimalité</h5>
                        <p>Garantit la solution optimale globale</p>
                    </div>
                    <div class="advantage-item">
                        <h5>🔧 Polyvalent</h5>
                        <p>Applicable à de nombreux domaines</p>
                    </div>
                </div>
            </div>

            <div class="content-section">
                <h2>⚠️ Cas Particuliers et Limitations</h2>
                
                <h3>Problèmes non bornés :</h3>
                <p>Si aucune variable sortante ne peut être trouvée (tous les ratios sont négatifs ou infinis), le problème est non borné et n'a pas de solution optimale finie.</p>
                
                <h3>Solutions multiples :</h3>
                <p>Si une variable non-basique a un coefficient zéro dans la ligne objectif finale, il existe des solutions optimales multiples.</p>
                
                <h3>Dégénérescence :</h3>
                <p>Quand plusieurs ratios sont égaux au minimum, le problème est dégénéré et peut nécessiter des règles de dégénérescence.</p>
            </div>

            <div class="content-section">
                <h2>🚀 Applications Pratiques</h2>
                
                <ul>
                    <li><strong>Gestion de production :</strong> Optimisation des ressources et de la production</li>
                    <li><strong>Transport :</strong> Minimisation des coûts de transport</li>
                    <li><strong>Finance :</strong> Optimisation de portefeuilles</li>
                    <li><strong>Agriculture :</strong> Planification des cultures</li>
                    <li><strong>Énergie :</strong> Optimisation de la distribution d'énergie</li>
                    <li><strong>Marketing :</strong> Allocation des budgets publicitaires</li>
                </ul>
            </div>

            <div class="highlight-box">
                <h4>💡 Conseil Pratique</h4>
                <p>Pour bien comprendre la méthode du simplexe, il est recommandé de résoudre plusieurs exemples à la main avant d'utiliser des outils informatiques. Cela permet de saisir l'intuition derrière chaque étape de l'algorithme.</p>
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
