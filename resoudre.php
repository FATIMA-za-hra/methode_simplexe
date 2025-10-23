<?php
session_start();


if (!isset($_SESSION['historique'])) {
    $_SESSION['historique'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    function display_tableau($tableau, $idxecarts, $iteration, $n, $m) {
        global $output;
        $output .= "<div class='iteration'>--- Itération $iteration ---</div>\n";
        
        
        $header = array();
        $header[] = "Base";
        for ($i = 1; $i <= $n; $i++) {
            $header[] = "x$i";
        }
        for ($i = 1; $i <= $m; $i++) {
            $header[] = "s$i";
        }
        $header[] = "RHS";
        
        $header_str = "";
        foreach ($header as $col) {
            $header_str .= str_pad($col, 10, " ", STR_PAD_LEFT) . " | ";
        }
        $header_str = rtrim($header_str, " | ");
        $output .= "<pre>" . $header_str . "</pre>\n";
        
        
        for ($i = 0; $i < $m + 1; $i++) {
            $row = $tableau[$i];
            if ($i < $m) {
                if ($idxecarts[$i] < $n) {
                    $var = "x" . ($idxecarts[$i] + 1);
                } else {
                    $var = "s" . ($idxecarts[$i] - $n + 1);
                }
            } else {
                $var = "z";
            }
            
            $row_str = str_pad($var, 10, " ", STR_PAD_LEFT) . " | ";
            foreach ($row as $val) {
                $row_str .= str_pad(number_format($val, 3), 10, " ", STR_PAD_LEFT) . " | ";
            }
            $row_str = rtrim($row_str, " | ");
            $output .= "<pre>" . $row_str . "</pre>\n";
        }
        $output .= "<br>\n";
        return $output;
    }

    
    function simplex($c, $A, $b) {
        global $output, $n, $m;
        $m = count($A);
        $n = count($A[0]);
        
        
        $tableau = array();
        for ($i = 0; $i <= $m; $i++) {
            $tableau[$i] = array_fill(0, $n + $m + 1, 0.0);
        }
        
        
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $tableau[$i][$j] = $A[$i][$j];
            }
            $tableau[$i][$n + $i] = 1.0; 
            $tableau[$i][$n + $m] = $b[$i];
        }
        
        
        for ($j = 0; $j < $n; $j++) {
            $tableau[$m][$j] = $c[$j]; 
        }
        
        $idxecarts = range($n, $n + $m - 1);
        
      
        display_tableau($tableau, $idxecarts, 0, $n, $m);
        
        $count = 0;
        $max_count = 100;
        
        while ($count < $max_count) {
            $ligne_obj = array_slice($tableau[$m], 0, $n + $m);
            
            
            $all_negative = true;
            for ($j = 0; $j < $n + $m; $j++) {
                if ($ligne_obj[$j] > 0) {
                    $all_negative = false;
                    break;
                }
            }
            
            if ($all_negative) {
                break; 
            }
            
            
            $max_val = -PHP_FLOAT_MAX;
            $colonne_pivot = -1;
            for ($j = 0; $j < $n + $m; $j++) {
                if ($ligne_obj[$j] > $max_val) {
                    $max_val = $ligne_obj[$j];
                    $colonne_pivot = $j;
                }
            }
            
            
            $col = array();
            $rhs = array();
            for ($i = 0; $i < $m; $i++) {
                $col[] = $tableau[$i][$colonne_pivot];
                $rhs[] = $tableau[$i][$n + $m];
            }
            
            $ratios = array_fill(0, $m, PHP_FLOAT_MAX);
            $min_ratio = PHP_FLOAT_MAX;
            $ligne_pivot = -1;
            
            for ($i = 0; $i < $m; $i++) {
                if ($col[$i] > 0) {
                    $ratios[$i] = $rhs[$i] / $col[$i];
                    if ($ratios[$i] < $min_ratio) {
                        $min_ratio = $ratios[$i];
                        $ligne_pivot = $i;
                    }
                }
            }
            
            if ($ligne_pivot == -1) {
                $output .= "<div class='error'>Problème non borné.</div>\n";
                return [null, null];
            }
            
            
            $pivot = $tableau[$ligne_pivot][$colonne_pivot];
            for ($j = 0; $j <= $n + $m; $j++) {
                $tableau[$ligne_pivot][$j] /= $pivot;
            }
            
            for ($i = 0; $i <= $m; $i++) {
                if ($i != $ligne_pivot) {
                    $coefficient = $tableau[$i][$colonne_pivot];
                    for ($j = 0; $j <= $n + $m; $j++) {
                        $tableau[$i][$j] -= $coefficient * $tableau[$ligne_pivot][$j];
                    }
                }
            }
            
            $idxecarts[$ligne_pivot] = $colonne_pivot;
            $count++;
            
            
            display_tableau($tableau, $idxecarts, $count, $n, $m);
        }
        
        if ($count == $max_count) {
            $output .= "<div class='error'>Erreur: Boucle infinie détectée.</div>\n";
            return [null, null];
        }
        
       
        $x = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $m; $i++) {
            if ($idxecarts[$i] < $n) {
                $x[$idxecarts[$i]] = $tableau[$i][$n + $m];
            }
        }
        
        $z = -$tableau[$m][$n + $m]; 
        return [$x, $z];
    }

    
    $errors = [];
    $output = "";
    
    $n = filter_input(INPUT_POST, 'n', FILTER_VALIDATE_INT);
    $m = filter_input(INPUT_POST, 'm', FILTER_VALIDATE_INT);
    
    if ($n === false || $n <= 0) {
        $errors[] = "Le nombre de variables doit être un entier positif.";
    }
    if ($m === false || $m <= 0) {
        $errors[] = "Le nombre de contraintes doit être un entier positif.";
    }
    
    if ($n > 0 && $m > 0) {
        
        $c = [];
        for ($i = 0; $i < $n; $i++) {
            $c_val = filter_input(INPUT_POST, "c_$i", FILTER_VALIDATE_FLOAT);
            if ($c_val === false && $c_val !== 0) {
                $errors[] = "Coefficient c" . ($i + 1) . " invalide.";
            } else {
                $c[] = $c_val;
            }
        }
        
        
        $A = [];
        for ($i = 0; $i < $m; $i++) {
            $A[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $A_val = filter_input(INPUT_POST, "A_{$i}_{$j}", FILTER_VALIDATE_FLOAT);
                if ($A_val === false && $A_val !== 0) {
                    $errors[] = "Coefficient a" . ($i + 1) . "," . ($j + 1) . " invalide.";
                } else {
                    $A[$i][] = $A_val;
                }
            }
        }
        
        
        $b = [];
        for ($i = 0; $i < $m; $i++) {
            $b_val = filter_input(INPUT_POST, "b_$i", FILTER_VALIDATE_FLOAT);
            if ($b_val === false && $b_val !== 0) {
                $errors[] = "Terme b" . ($i + 1) . " invalide.";
            } else {
                if ($b_val < 0) {
                    $errors[] = "Le terme b" . ($i + 1) . " doit être non négatif.";
                }
                $b[] = $b_val;
            }
        }
    }
    
    if (empty($errors)) {
        $output .= "<div class='result'>Résolution du problème de programmation linéaire</div>\n";
        $output .= "<div>Fonction objectif c = [" . implode(", ", $c) . "]</div>\n";
        $output .= "<div>Matrice des contraintes A =<br>";
        foreach ($A as $row) {
            $output .= "[" . implode(", ", $row) . "]<br>";
        }
        $output .= "</div>\n";
        $output .= "<div>Termes constants b = [" . implode(", ", $b) . "]</div><br>\n";
        
        list($x, $z) = simplex($c, $A, $b);
        if ($x === null) {
            $output .= "<div class='error'>Problème non borné.</div>\n";
        } else {
            $output .= "<div class='result'>Résultats :</div>\n";
            $output .= "<div>Solution optimale x : [" . implode(", ", array_map(function($val) { return number_format($val, 2); }, $x)) . "]</div>\n";
            $output .= "<div>Valeur optimale z : " . number_format($z, 2) . "</div>\n";
            
            
            $probleme = [
                'date' => date('Y-m-d H:i:s'),
                'n' => $n,
                'm' => $m,
                'c' => $c,
                'A' => $A,
                'b' => $b,
                'solution' => $x,
                'valeur' => $z
            ];
            array_unshift($_SESSION['historique'], $probleme);
            
            
            if (count($_SESSION['historique']) > 10) {
                $_SESSION['historique'] = array_slice($_SESSION['historique'], 0, 10);
            }
        }
    } else {
        foreach ($errors as $error) {
            $output .= "<div class='error'>Erreur : $error</div>\n";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résoudre un Problème - Méthode du Simplexe</title>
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
            margin-bottom: 2rem;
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

        .form-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
        }

        input, textarea {
            padding: 0.75rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4682B4;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #87CEEB 0%, #4682B4 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            display: block;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .output {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        .result {
            color: #28a745;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .error {
            color: #dc3545;
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .iteration {
            color: #17a2b8;
            font-weight: bold;
            font-size: 1.1rem;
            margin: 1.5rem 0 0.5rem 0;
            padding: 0.5rem;
            background: rgba(23, 162, 184, 0.1);
            border-radius: 5px;
        }

        pre {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            font-family: 'Courier New', Courier, monospace;
            margin: 0.5rem 0;
            white-space: pre;
            border-left: 4px solid #17a2b8;
            overflow-x: auto;
        }

        .help-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        .help-section h3 {
            color: #667eea;
            margin-bottom: 1rem;
        }

        .help-section ul {
            margin-left: 1.5rem;
        }

        .help-section li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        
        .coefficients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .coeff-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .coeff-item label {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: #4682B4;
            font-weight: bold;
        }

        .coeff-item input {
            width: 100%;
            max-width: 120px;
            text-align: center;
            font-weight: bold;
        }

        .matrix-container {
            margin-top: 1rem;
        }

        .constraint-row {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #4682B4;
        }

        .constraint-label {
            font-weight: bold;
            color: #333;
            margin-right: 1rem;
            min-width: 120px;
        }

        .matrix-coeffs {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .matrix-coeffs .coeff-item {
            min-width: 100px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .page-title h1 {
                font-size: 2rem;
            }

            .coefficients-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }

            .constraint-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .constraint-label {
                margin-bottom: 1rem;
                min-width: auto;
            }

            .matrix-coeffs {
                width: 100%;
                justify-content: center;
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
                        <li><a href="resoudre.php" class="active">Résoudre un problème</a></li>
                        <li><a href="cours.php">Voir le cours</a></li>
                        <li><a href="historique.php">Historique</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="page-title">
                <h1>Résoudre un Problème</h1>
                <p>Entrez les données de votre problème de programmation linéaire</p>
            </div>

            <div class="form-container">
                <form method="POST" id="simplexForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="n">Nombre de variables (n) :</label>
                            <input type="number" id="n" name="n" required min="1" value="<?php echo isset($_POST['n']) ? $_POST['n'] : ''; ?>" onchange="generateCoefficientInputs()">
                        </div>
                        
                        <div class="form-group">
                            <label for="m">Nombre de contraintes (m) :</label>
                            <input type="number" id="m" name="m" required min="1" value="<?php echo isset($_POST['m']) ? $_POST['m'] : ''; ?>" onchange="generateCoefficientInputs()">
                        </div>
                    </div>
                    
                    <div id="coefficients-container">
                        <?php if (isset($_POST['n']) && isset($_POST['m'])): ?>
                            <?php 
                            $n = (int)$_POST['n'];
                            $m = (int)$_POST['m'];
                            ?>
                            
                            <div class="form-group">
                                <label>Coefficients de la fonction objectif (c) :</label>
                                <div class="coefficients-grid">
                                    <?php for ($i = 0; $i < $n; $i++): ?>
                                        <div class="coeff-item">
                                            <label for="c_<?php echo $i; ?>">c<sub><?php echo $i + 1; ?></sub> :</label>
                                            <input type="number" step="any" id="c_<?php echo $i; ?>" name="c_<?php echo $i; ?>" required 
                                                   value="<?php echo isset($_POST["c_$i"]) ? $_POST["c_$i"] : ''; ?>">
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Matrice des contraintes (A) :</label>
                                <div class="matrix-container">
                                    <?php for ($i = 0; $i < $m; $i++): ?>
                                        <div class="constraint-row">
                                            <span class="constraint-label">Contrainte <?php echo $i + 1; ?> :</span>
                                            <div class="matrix-coeffs">
                                                <?php for ($j = 0; $j < $n; $j++): ?>
                                                    <div class="coeff-item">
                                                        <label for="A_<?php echo $i; ?>_<?php echo $j; ?>">a<sub><?php echo $i + 1; ?>,<?php echo $j + 1; ?></sub> :</label>
                                                        <input type="number" step="any" id="A_<?php echo $i; ?>_<?php echo $j; ?>" name="A_<?php echo $i; ?>_<?php echo $j; ?>" required 
                                                               value="<?php echo isset($_POST["A_{$i}_{$j}"]) ? $_POST["A_{$i}_{$j}"] : ''; ?>">
                                                    </div>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Termes constants (b) :</label>
                                <div class="coefficients-grid">
                                    <?php for ($i = 0; $i < $m; $i++): ?>
                                        <div class="coeff-item">
                                            <label for="b_<?php echo $i; ?>">b<sub><?php echo $i + 1; ?></sub> :</label>
                                            <input type="number" step="any" id="b_<?php echo $i; ?>" name="b_<?php echo $i; ?>" required min="0"
                                                   value="<?php echo isset($_POST["b_$i"]) ? $_POST["b_$i"] : ''; ?>">
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="submit-btn">Exécuter Simplex</button>
                </form>
            </div>
            
            <?php if (!empty($output)): ?>
                <div class="output">
                    <?php echo $output; ?>
                </div>
            <?php endif; ?>

            <div class="help-section">
                <h3>💡 Comment utiliser cet outil :</h3>
                <ul>
                    <li><strong>Variables (n) :</strong> Nombre de variables de décision dans votre problème</li>
                    <li><strong>Contraintes (m) :</strong> Nombre de contraintes d'inégalité</li>
                    <li><strong>Coefficients c :</strong> Coefficients de la fonction objectif à maximiser</li>
                    <li><strong>Matrice A :</strong> Coefficients des contraintes (une ligne par contrainte)</li>
                    <li><strong>Termes b :</strong> Valeurs des membres droits des contraintes</li>
                </ul>
                <p><strong>Exemple :</strong> Pour le problème max 3x₁ + 2x₂ sous les contraintes x₁ + x₂ ≤ 4 et 2x₁ + x₂ ≤ 5, entrez n=2, m=2, c="3 2", A="1 1; 2 1", b="4 5"</p>
            </div>
        </div>
    </main>

    <script>
        function generateCoefficientInputs() {
            const n = document.getElementById('n').value;
            const m = document.getElementById('m').value;
            const container = document.getElementById('coefficients-container');
            
            if (n > 0 && m > 0) {
                let html = '';
                
                
                html += '<div class="form-group">';
                html += '<label>Coefficients de la fonction objectif (c) :</label>';
                html += '<div class="coefficients-grid">';
                for (let i = 0; i < n; i++) {
                    html += '<div class="coeff-item">';
                    html += '<label for="c_' + i + '">c<sub>' + (i + 1) + '</sub> :</label>';
                    html += '<input type="number" step="any" id="c_' + i + '" name="c_' + i + '" required>';
                    html += '</div>';
                }
                html += '</div></div>';
                
                
                html += '<div class="form-group">';
                html += '<label>Matrice des contraintes (A) :</label>';
                html += '<div class="matrix-container">';
                for (let i = 0; i < m; i++) {
                    html += '<div class="constraint-row">';
                    html += '<span class="constraint-label">Contrainte ' + (i + 1) + ' :</span>';
                    html += '<div class="matrix-coeffs">';
                    for (let j = 0; j < n; j++) {
                        html += '<div class="coeff-item">';
                        html += '<label for="A_' + i + '_' + j + '">a<sub>' + (i + 1) + ',' + (j + 1) + '</sub> :</label>';
                        html += '<input type="number" step="any" id="A_' + i + '_' + j + '" name="A_' + i + '_' + j + '" required>';
                        html += '</div>';
                    }
                    html += '</div></div>';
                }
                html += '</div></div>';
                
                
                html += '<div class="form-group">';
                html += '<label>Termes constants (b) :</label>';
                html += '<div class="coefficients-grid">';
                for (let i = 0; i < m; i++) {
                    html += '<div class="coeff-item">';
                    html += '<label for="b_' + i + '">b<sub>' + (i + 1) + '</sub> :</label>';
                    html += '<input type="number" step="any" id="b_' + i + '" name="b_' + i + '" required min="0">';
                    html += '</div>';
                }
                html += '</div></div>';
                
                container.innerHTML = html;
            } else {
                container.innerHTML = '';
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const n = document.getElementById('n').value;
            const m = document.getElementById('m').value;
            if (n > 0 && m > 0) {
                generateCoefficientInputs();
            }
        });
    </script>

    <footer>
        <div class="container">
            <p>&copy; 2025 Méthode du Simplexe - Outil pédagogique pour la programmation linéaire</p>
            <p><strong>Équipe de développement :</strong> Fatima Zahra El Biyaali / Majdouline Kessia / Mariam Oulhou / Aya Izem</p>
        </div>
    </footer>
</body>
</html>
