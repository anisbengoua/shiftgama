<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// ==================== CONNEXION BASE DE DONNÉES ====================
function getConnection() {
    $dbHost = 'localhost';
    $dbName = 'u242198831_shiftgama';
    $dbUser = 'u242198831_shiftgama';
    $dbPass = '3c*BwV&Gw0yl5U';
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die(json_encode(['success' => false, 'error' => 'Erreur de connexion']));
    }
}

$pdo = getConnection();

// ==================== GÉNÉRATION SLUG ====================
function generateSlug($titre, $id) {
    $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $titre);
    $slug = strtolower($slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    if (empty($slug)) $slug = 'annonce';
    if (strlen($slug) > 60) {
        $slug = substr($slug, 0, 60);
        $slug = rtrim($slug, '-');
    }
    $slug .= '-' . $id;
    return $slug;
}

// ==================== MIGRATION BDD ====================
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS traffic_log (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45), user_agent TEXT, is_bot TINYINT(1) DEFAULT 0, is_human TINYINT(1) DEFAULT 0, wilaya VARCHAR(50), first_seen DATETIME, last_seen DATETIME, pages INT DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    $checkCol = $pdo->query("SHOW COLUMNS FROM annonce LIKE 'lifePointInitial'");
    if ($checkCol->rowCount() == 0) {
        $pdo->exec("ALTER TABLE annonce ADD COLUMN lifePointInitial INT DEFAULT 5 AFTER lifePointLeft");
        $pdo->exec("UPDATE annonce SET lifePointInitial = lifePointLeft WHERE lifePointInitial IS NULL");
    }
    
    $checkSlug = $pdo->query("SHOW COLUMNS FROM annonce LIKE 'slug'");
    if ($checkSlug->rowCount() == 0) {
        $pdo->exec("ALTER TABLE annonce ADD COLUMN slug VARCHAR(255) UNIQUE AFTER titre");
        $pdo->exec("ALTER TABLE annonce ADD INDEX idx_slug (slug)");
        $stmt = $pdo->query("SELECT id, titre FROM annonce WHERE slug IS NULL");
        while ($row = $stmt->fetch()) {
            $newSlug = generateSlug($row['titre'], $row['id']);
            $upd = $pdo->prepare("UPDATE annonce SET slug = ? WHERE id = ?");
            $upd->execute([$newSlug, $row['id']]);
        }
    }
} catch (Exception $e) {
    error_log("DB error: " . $e->getMessage());
}

// ==================== DÉTECTION BOT ====================
function isBot($ua) {
    $bots = ['bot','crawl','slurp','spider','curl','wget','python'];
    $ua = strtolower($ua);
    foreach ($bots as $bot) {
        if (strpos($ua, $bot) !== false) return true;
    }
    return false;
}

// ==================== GÉOLOCALISATION ====================
function getWilayaAlgerie($ip) {
    $ranges = [
        ['41.100.0.0','41.111.255.255','Alger'],
        ['41.96.0.0','41.99.255.255','Oran'],
        ['41.232.0.0','41.239.255.255','Constantine']
    ];
    $ipLong = ip2long($ip);
    if ($ipLong) {
        foreach ($ranges as $r) {
            if ($ipLong >= ip2long($r[0]) && $ipLong <= ip2long($r[1])) return $r[2];
        }
    }
    return 'Autre';
}

// ==================== TRACKING ====================
$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$isBot = isBot($userAgent);
$wilaya = !$isBot ? getWilayaAlgerie($ip) : null;

$stmt = $pdo->prepare("SELECT id FROM traffic_log WHERE ip = ? AND DATE(first_seen) = CURDATE() ORDER BY id DESC LIMIT 1");
$stmt->execute([$ip]);
$existing = $stmt->fetch();

if ($existing) {
    $pdo->prepare("UPDATE traffic_log SET pages = pages + 1, last_seen = NOW() WHERE id = ?")->execute([$existing['id']]);
    $trafficLogId = $existing['id'];
} else {
    $stmt = $pdo->prepare("INSERT INTO traffic_log (ip, user_agent, is_bot, wilaya, first_seen, last_seen, pages) VALUES (?, ?, ?, ?, NOW(), NOW(), 1)");
    $stmt->execute([$ip, $userAgent, $isBot ? 1 : 0, $wilaya]);
    $trafficLogId = $pdo->lastInsertId();
}

// ==================== PING HUMAIN ====================
if (isset($_GET['human_ping'])) {
    $logId = (int)($_GET['log_id'] ?? 0);
    $pdo->prepare("UPDATE traffic_log SET is_human = 1, last_seen = NOW() WHERE id = ? AND is_bot = 0")->execute([$logId]);
    echo json_encode(['success' => true]);
    exit;
}

// ==================== EXPIRATION ====================
$pdo->exec("UPDATE annonce SET status = 'expired' WHERE dateCreation < DATE_SUB(NOW(), INTERVAL 1 DAY) AND status != 'expired'");

// ==================== UTILISATEUR ====================
$stmt = $pdo->prepare("SELECT * FROM users WHERE ip = ?");
$stmt->execute([$ip]);
$user = $stmt->fetch();

if (!$user) {
    $code = rand(100000, 999999);
    $stmt = $pdo->prepare("INSERT INTO users (ip, dateCreation, gamaPoint, status, codeUser, lastLoggin, dailyReconnects) VALUES (?, NOW(), 150, 'active', ?, NOW(), 0)");
    $stmt->execute([$ip, $code]);
    $user = ['id' => $pdo->lastInsertId(), 'gamaPoint' => 150, 'codeUser' => $code, 'dailyReconnects' => 0];
} else {
    $today = date('Y-m-d');
    $lastDate = date('Y-m-d', strtotime($user['lastLoggin']));
    if ($lastDate != $today) {
        $pdo->prepare("UPDATE users SET dailyReconnects = 0 WHERE id = ?")->execute([$user['id']]);
        $user['dailyReconnects'] = 0;
    }
    $lastTime = strtotime($user['lastLoggin']);
    if (time() - $lastTime > 6 * 3600) {
        $newCount = $user['dailyReconnects'] + 1;
        $bonus = ($newCount == 3) ? 10 : 0;
        $newGama = $user['gamaPoint'] + $bonus;
        $stmt = $pdo->prepare("UPDATE users SET dailyReconnects = ?, gamaPoint = ?, lastLoggin = NOW() WHERE id = ?");
        $stmt->execute([$newCount, $newGama, $user['id']]);
        $user['gamaPoint'] = $newGama;
    } else {
        $pdo->prepare("UPDATE users SET lastLoggin = NOW() WHERE id = ?")->execute([$user['id']]);
    }
}

// ==================== API ====================
$action = $_GET['action'] ?? $_POST['action'] ?? 'init';

switch ($action) {
    case 'init':
        $stmt = $pdo->prepare("SELECT DISTINCT categorie FROM annonce WHERE status = 'active' AND lifePointLeft > 0 ORDER BY categorie");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $stmt = $pdo->prepare("SELECT a.*, (SELECT COUNT(*) FROM usability WHERE idUser = ? AND idAnnonce = a.id) as alreadyViewed FROM annonce a WHERE a.status = 'active' AND a.lifePointLeft > 0 ORDER BY RAND() LIMIT 50");
        $stmt->execute([$user['id']]);
        $annonces = $stmt->fetchAll();
        
        $result = [];
        foreach ($annonces as $a) {
            $stmt = $pdo->prepare("SELECT path FROM gamaimg WHERE idAnnonce = ?");
            $stmt->execute([$a['id']]);
            $imgs = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $a['images'] = array_map(fn($i) => (strpos($i, '/') === 0) ? $i : '/' . $i, $imgs);
            $a['lifePointInitial'] = $a['lifePointInitial'] ?? $a['lifePointLeft'];
            $a['isOwner'] = ($a['codeUser'] == $user['codeUser']);
            $result[] = $a;
        }
        
        echo json_encode(['success' => true, 'user' => $user, 'annonces' => $result, 'categories' => $categories, 'trafficLogId' => $trafficLogId]);
        break;
        
    case 'view':
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT * FROM usability WHERE idUser = ? AND idAnnonce = ?");
        $stmt->execute([$user['id'], $id]);
        $viewed = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT * FROM annonce WHERE id = ?");
        $stmt->execute([$id]);
        $annonce = $stmt->fetch();
        
        if (!$annonce) {
            echo json_encode(['success' => false, 'error' => 'Annonce introuvable']);
            exit;
        }
        
        $isOwner = ($annonce['codeUser'] == $user['codeUser']);
        
        if ($viewed || $isOwner) {
            echo json_encode([
                'success' => true,
                'numeroTel' => $annonce['numeroTel'],
                'newLife' => $annonce['lifePointLeft'],
                'initialLife' => $annonce['lifePointInitial'],
                'gama' => $user['gamaPoint'],
                'alreadyViewed' => true,
                'isOwner' => $isOwner
            ]);
            exit;
        }
        
        if ($user['gamaPoint'] < 1) {
            echo json_encode(['success' => false, 'error' => 'Points insuffisants']);
            exit;
        }
        
        if ($annonce['lifePointLeft'] <= 0) {
            echo json_encode(['success' => false, 'error' => 'Plus de tickets']);
            exit;
        }
        
        $pdo->beginTransaction();
        try {
            $newLife = $annonce['lifePointLeft'] - 1;
            $status = ($newLife <= 0) ? 'dead' : 'active';
            $pdo->prepare("UPDATE annonce SET lifePointLeft = ?, status = ? WHERE id = ?")->execute([$newLife, $status, $id]);
            
            $newGama = $user['gamaPoint'] - 1;
            $pdo->prepare("UPDATE users SET gamaPoint = ? WHERE id = ?")->execute([$newGama, $user['id']]);
            
            $pdo->prepare("INSERT INTO usability (idUser, idAnnonce, status) VALUES (?, ?, 'consumed')")->execute([$user['id'], $id]);
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'numeroTel' => $annonce['numeroTel'],
                'newLife' => $newLife,
                'initialLife' => $annonce['lifePointInitial'],
                'gama' => $newGama,
                'consumedCount' => $annonce['lifePointInitial'] - $newLife
            ]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Erreur serveur']);
        }
        break;
        
    case 'create':
        $titre = trim($_POST['titre'] ?? '');
        $prix = (int)($_POST['prix'] ?? 0);
        $text = trim($_POST['text'] ?? '');
        $numeroTel = (int)($_POST['numeroTel'] ?? 0);
        $categorie = trim($_POST['categorie'] ?? 'Général');
        $lifePoint = (int)($_POST['lifePoint'] ?? 1);
        $localisation = trim($_POST['localisation'] ?? '');
        
        if ($lifePoint < 1 || $lifePoint > 5 || empty($titre) || empty($text)) {
            echo json_encode(['success' => false, 'error' => 'Données invalides']);
            exit;
        }
        
        $cost = 5 + $lifePoint;
        if ($user['gamaPoint'] < $cost) {
            echo json_encode(['success' => false, 'error' => "Coût: $cost points"]);
            exit;
        }
        
        $pdo->beginTransaction();
        try {
            $newGama = $user['gamaPoint'] - $cost;
            $pdo->prepare("UPDATE users SET gamaPoint = ? WHERE id = ?")->execute([$newGama, $user['id']]);
            
            $stmt = $pdo->prepare("INSERT INTO annonce (titre, prix, typePrix, `text`, numeroTel, categorie, typeAnnonce, rankPoint, status, lifePointLeft, lifePointInitial, ipAdress, codeUser, dateCreation, localisation) VALUES (?, ?, 'fixed', ?, ?, ?, 'offer', 0, 'active', ?, ?, ?, ?, NOW(), ?)");
            $stmt->execute([$titre, $prix, $text, $numeroTel, $categorie, $lifePoint, $lifePoint, $ip, $user['codeUser'], $localisation]);
            
            $newId = $pdo->lastInsertId();
            $slug = generateSlug($titre, $newId);
            $pdo->prepare("UPDATE annonce SET slug = ? WHERE id = ?")->execute([$slug, $newId]);
            
            $imgs = [];
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $dir = 'uploads/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $files = $_FILES['images'];
                $count = min(count($files['name']), 5);
                for ($i = 0; $i < $count; $i++) {
                    $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
                    $name = uniqid('img_' . $newId . '_') . '.' . $ext;
                    $path = $dir . $name;
                    if (move_uploaded_file($files['tmp_name'][$i], $path)) {
                        $webPath = '/' . $path;
                        $pdo->prepare("INSERT INTO gamaimg (idAnnonce, dateCreation, path) VALUES (?, NOW(), ?)")->execute([$newId, $webPath]);
                        $imgs[] = $webPath;
                    }
                }
            }
            
            $pdo->commit();
            echo json_encode(['success' => true, 'id' => $newId, 'slug' => $slug, 'gama' => $newGama, 'images' => $imgs]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Erreur création']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Action inconnue']);
}