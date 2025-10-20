<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';
use App\Database\Database;

session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$userId = $_SESSION['user_id'];
$role = $_SESSION['user_role'] ?? 'user';

require __DIR__ . '/../templates/header.php';

// Topbar header
echo '<div class="topbar">';
echo '<div class="container">';
echo '<div style="display:flex;align-items:center;justify-content:space-between;">';
echo '<div style="font-weight:700;">TP Login - Panel</div>';
echo '<div>'; 
echo htmlspecialchars((string)($_SESSION['user_role'] ?? 'user')) . ' | ';
echo '<a href="logout.php">Cerrar sesión</a>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';

// Main container (full-width style) similar to Bootstrap container/row
echo '<div class="container">';
echo '<div class="row">';
echo '<div class="col">';

if ($role === 'admin') {
    echo '<h2>Panel de administrador - Últimos eventos</h2>';
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT ae.*, u.email FROM auth_events ae LEFT JOIN users u ON ae.user_id = u.id ORDER BY ae.created_at DESC LIMIT 100');
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<div class="events-wrapper">';
    echo '<table class="events-table">';
    echo '<thead><tr><th>User</th><th>Event</th><th>IP</th><th>Meta</th><th>Date</th></tr></thead>';
    echo '<tbody>';
    foreach ($events as $e) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars((string)$e['email'] ?? $e['user_id']) . '</td>';
        echo '<td>' . htmlspecialchars((string)$e['event_type']) . '</td>';
        echo '<td>' . htmlspecialchars((string)$e['ip']) . '</td>';
        echo '<td><pre style="white-space:pre-wrap">' . htmlspecialchars((string)$e['meta']) . '</pre></td>';
        echo '<td>' . htmlspecialchars((string)$e['created_at']) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    echo '</div>'; // events-wrapper

} else {
    echo '<h2>Bienvenido</h2>';
    echo '<p>Has iniciado sesión correctamente. Aquí puedes poner contenido para usuarios normales.</p>';
}

echo '<div class="links"><a href="logout.php">Cerrar sesión</a></div>';

echo '</div>'; // col
echo '</div>'; // row
echo '</div>'; // container

require __DIR__ . '/../templates/footer.php';
