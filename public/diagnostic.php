<?php
/**
 * Fichier de diagnostic pour page blanche
 *
 * Instructions:
 * 1. Téléchargez ce fichier dans votre dossier public_html (ou public)
 * 2. Accédez-y via votre navigateur: https://votre-domaine.com/diagnostic.php
 * 3. Copiez les résultats et partagez-les pour le dépannage
 * 4. SUPPRIMEZ ce fichier après utilisation pour des raisons de sécurité
 *
 * Sécurité : en production (APP_ENV=production) ou hors localhost, ce script
 * renvoie 404 pour éviter la divulgation d'informations.
 */

// Ne pas exposer le diagnostic en production ou depuis l'extérieur du serveur
$envPath = dirname(__DIR__) . '/.env';
$isLocalhost = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$isProduction = false;
if (file_exists($envPath)) {
    $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        if (strpos(trim($line), 'APP_ENV=') === 0) {
            $isProduction = (trim(explode('=', $line, 2)[1] ?? '') === 'production');
            break;
        }
    }
}
if ($isProduction || !$isLocalhost) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Not Found');
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Diagnostic Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { background: white; padding: 20px; border-radius: 5px; max-width: 900px; }
        .success { color: green; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; }
        .section { margin: 20px 0; padding: 15px; background: #f9f9f9; border-left: 4px solid #007bff; }
        pre { background: #f4f4f4; padding: 10px; overflow-x: auto; }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Diagnostic Laravel - Page Blanche</h1>
        <p><strong>Date:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>

        <?php
        // 1. Vérifier PHP
        echo '<div class="section">';
        echo '<h2>1. Version PHP</h2>';
        $phpVersion = phpversion();
        echo '<p>Version PHP: <strong>' . $phpVersion . '</strong> ';
        if (version_compare($phpVersion, '8.2.0', '>=')) {
            echo '<span class="success">✓ OK</span></p>';
        } else {
            echo '<span class="error">✗ Version trop ancienne (minimum 8.2 requis)</span></p>';
        }
        echo '</div>';

        // 2. Vérifier les extensions PHP
        echo '<div class="section">';
        echo '<h2>2. Extensions PHP Requises</h2>';
        $required = ['mbstring', 'openssl', 'pdo', 'pdo_mysql', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath'];
        $missing = [];
        foreach ($required as $ext) {
            $loaded = extension_loaded($ext);
            echo '<p>' . $ext . ': ';
            if ($loaded) {
                echo '<span class="success">✓ Installé</span>';
            } else {
                echo '<span class="error">✗ Manquant</span>';
                $missing[] = $ext;
            }
            echo '</p>';
        }
        if (!empty($missing)) {
            echo '<p class="error">Extensions manquantes: ' . implode(', ', $missing) . '</p>';
        }
        echo '</div>';

        // 3. Vérifier la structure des fichiers
        echo '<div class="section">';
        echo '<h2>3. Structure des Fichiers</h2>';
        $basePath = dirname(__DIR__);
        $checks = [
            'vendor/autoload.php' => 'Autoloader Composer',
            'bootstrap/app.php' => 'Bootstrap Laravel',
            '.env' => 'Fichier de configuration',
            'storage' => 'Dossier storage',
            'storage/logs' => 'Dossier logs',
            'bootstrap/cache' => 'Dossier cache',
        ];
        
        foreach ($checks as $path => $desc) {
            $fullPath = $basePath . '/' . $path;
            $exists = file_exists($fullPath);
            echo '<p>' . $desc . ' (' . $path . '): ';
            if ($exists) {
                echo '<span class="success">✓ Existe</span>';
                if (is_dir($fullPath)) {
                    $writable = is_writable($fullPath);
                    echo ' - ';
                    if ($writable) {
                        echo '<span class="success">✓ Écriture autorisée</span>';
                    } else {
                        echo '<span class="error">✗ Pas d\'écriture (permissions requises: 755 ou 775)</span>';
                    }
                }
            } else {
                echo '<span class="error">✗ Manquant</span>';
            }
            echo '</p>';
        }
        echo '</div>';

        // 4. Vérifier les permissions
        echo '<div class="section">';
        echo '<h2>4. Permissions des Dossiers</h2>';
        $dirs = [
            'storage',
            'storage/app',
            'storage/framework',
            'storage/logs',
            'bootstrap/cache',
        ];
        
        foreach ($dirs as $dir) {
            $fullPath = $basePath . '/' . $dir;
            if (file_exists($fullPath)) {
                $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
                $writable = is_writable($fullPath);
                echo '<p>' . $dir . ': ';
                echo 'Permissions: <strong>' . $perms . '</strong> - ';
                if ($writable) {
                    echo '<span class="success">✓ Écriture OK</span>';
                } else {
                    echo '<span class="error">✗ Pas d\'écriture</span>';
                }
                echo '</p>';
            }
        }
        echo '</div>';

        // 5. Vérifier le fichier .env
        echo '<div class="section">';
        echo '<h2>5. Configuration .env</h2>';
        $envPath = $basePath . '/.env';
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            $envLines = explode("\n", $envContent);
            
            $requiredVars = ['APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'DB_CONNECTION', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'];
            foreach ($requiredVars as $var) {
                $found = false;
                foreach ($envLines as $line) {
                    if (strpos($line, $var . '=') === 0) {
                        $found = true;
                        $value = substr($line, strlen($var) + 1);
                        if ($var === 'DB_PASSWORD') {
                            $value = '***masqué***';
                        }
                        echo '<p>' . $var . ': <strong>' . htmlspecialchars($value) . '</strong> <span class="success">✓</span></p>';
                        break;
                    }
                }
                if (!$found) {
                    echo '<p>' . $var . ': <span class="error">✗ Manquant</span></p>';
                }
            }
        } else {
            echo '<p class="error">✗ Fichier .env introuvable</p>';
        }
        echo '</div>';

        // 6. Tester la connexion à la base de données
        echo '<div class="section">';
        echo '<h2>6. Test de Connexion Base de Données</h2>';
        if (file_exists($envPath)) {
            $env = parse_ini_file($envPath);
            if (isset($env['DB_CONNECTION']) && $env['DB_CONNECTION'] === 'mysql') {
                try {
                    $host = $env['DB_HOST'] ?? '127.0.0.1';
                    $port = $env['DB_PORT'] ?? '3306';
                    $database = $env['DB_DATABASE'] ?? '';
                    $username = $env['DB_USERNAME'] ?? '';
                    $password = $env['DB_PASSWORD'] ?? '';
                    
                    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
                    $pdo = new PDO($dsn, $username, $password);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    echo '<p class="success">✓ Connexion réussie à la base de données</p>';
                } catch (PDOException $e) {
                    echo '<p class="error">✗ Erreur de connexion: ' . htmlspecialchars($e->getMessage()) . '</p>';
                }
            }
        }
        echo '</div>';

        // 7. Tester le chargement de Laravel
        echo '<div class="section">';
        echo '<h2>7. Test de Chargement Laravel</h2>';
        try {
            $autoloadPath = $basePath . '/vendor/autoload.php';
            if (file_exists($autoloadPath)) {
                require_once $autoloadPath;
                echo '<p class="success">✓ Autoloader chargé</p>';
                
                $bootstrapPath = $basePath . '/bootstrap/app.php';
                if (file_exists($bootstrapPath)) {
                    $app = require_once $bootstrapPath;
                    echo '<p class="success">✓ Application Laravel chargée</p>';
                    echo '<p>Version Laravel: <strong>' . $app->version() . '</strong></p>';
                } else {
                    echo '<p class="error">✗ Fichier bootstrap/app.php introuvable</p>';
                }
            } else {
                echo '<p class="error">✗ Autoloader introuvable (vendor/autoload.php)</p>';
            }
        } catch (Throwable $e) {
            echo '<p class="error">✗ Erreur lors du chargement: ' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        }
        echo '</div>';

        // 8. Vérifier les logs
        echo '<div class="section">';
        echo '<h2>8. Dernières Erreurs dans les Logs</h2>';
        $logPath = $basePath . '/storage/logs/laravel.log';
        if (file_exists($logPath) && is_readable($logPath)) {
            $logContent = file_get_contents($logPath);
            $lines = explode("\n", $logContent);
            $recentLines = array_slice($lines, -50);
            echo '<pre style="max-height: 300px; overflow-y: auto;">' . htmlspecialchars(implode("\n", $recentLines)) . '</pre>';
        } else {
            echo '<p class="warning">⚠ Fichier de log introuvable ou non lisible</p>';
        }
        echo '</div>';

        // 9. Informations système
        echo '<div class="section">';
        echo '<h2>9. Informations Système</h2>';
        echo '<p>Chemin de base: <code>' . htmlspecialchars($basePath) . '</code></p>';
        echo '<p>Chemin actuel: <code>' . htmlspecialchars(__DIR__) . '</code></p>';
        echo '<p>Serveur: <code>' . htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Inconnu') . '</code></p>';
        echo '<p>Document Root: <code>' . htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'Inconnu') . '</code></p>';
        echo '</div>';

        // 10. Recommandations
        echo '<div class="section">';
        echo '<h2>10. Recommandations</h2>';
        echo '<ol>';
        echo '<li>Si APP_DEBUG=false, activez-le temporairement: <code>APP_DEBUG=true</code> dans le .env</li>';
        echo '<li>Vérifiez les permissions: <code>chmod -R 755 storage bootstrap/cache</code></li>';
        echo '<li>Videz le cache: <code>php artisan cache:clear</code> et <code>php artisan config:clear</code></li>';
        echo '<li>Vérifiez que le Document Root pointe vers le dossier <code>public</code></li>';
        echo '<li>Consultez les logs dans <code>storage/logs/laravel.log</code></li>';
        echo '</ol>';
        echo '</div>';
        ?>

        <div class="section" style="background: #fff3cd; border-left-color: #ffc107;">
            <h2>⚠️ Sécurité</h2>
            <p class="error"><strong>IMPORTANT:</strong> Supprimez ce fichier après utilisation pour des raisons de sécurité!</p>
        </div>
    </div>
</body>
</html>
