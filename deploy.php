<?php
/**
 * GitHub Webhook Auto-Deploy Script for cPanel
 * 
 * Script ini akan otomatis melakukan git pull ketika ada push ke repository GitHub.
 * 
 * SETUP:
 * 1. Upload file ini ke root folder project di hosting
 * 2. Set SECRET_KEY di bawah dengan nilai yang sama di GitHub Webhook
 * 3. Di GitHub: Settings > Webhooks > Add webhook
 *    - Payload URL: https://sigenba.gstf.my.id/deploy.php
 *    - Content type: application/json
 *    - Secret: [sama dengan SECRET_KEY di bawah]
 *    - Events: Just the push event
 * 4. Pastikan folder project sudah di-clone via Git di cPanel
 */

// =====================================================
// KONFIGURASI - UBAH SESUAI KEBUTUHAN
// =====================================================

// Secret key untuk validasi webhook (buat yang unik dan aman!)
define('SECRET_KEY', 'your-secret-key-here-change-this');

// Branch yang akan di-deploy
define('BRANCH', 'main');

// Path ke folder project di server (absolute path)
// Contoh: /home/username/public_html/sigenba
define('PROJECT_PATH', '/home/YOUR_CPANEL_USERNAME/public_html');

// Log file untuk debugging
define('LOG_FILE', PROJECT_PATH . '/deploy-log.txt');

// =====================================================
// JANGAN UBAH KODE DI BAWAH INI
// =====================================================

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Function untuk logging
function logMessage($message)
{
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] {$message}\n";
    file_put_contents(LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);
}

// Function untuk menjalankan command
function execCommand($command)
{
    $output = [];
    $returnCode = 0;
    exec($command . ' 2>&1', $output, $returnCode);
    return [
        'output' => implode("\n", $output),
        'code' => $returnCode
    ];
}

// Header response
header('Content-Type: application/json');

// Cek request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Ambil payload
$payload = file_get_contents('php://input');
$data = json_decode($payload, true);

// Validasi signature (jika menggunakan secret)
if (SECRET_KEY !== 'your-secret-key-here-change-this') {
    $signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
    $expectedSignature = 'sha256=' . hash_hmac('sha256', $payload, SECRET_KEY);

    if (!hash_equals($expectedSignature, $signature)) {
        logMessage('ERROR: Invalid signature');
        http_response_code(403);
        echo json_encode(['error' => 'Invalid signature']);
        exit;
    }
}

// Cek apakah push ke branch yang benar
$ref = $data['ref'] ?? '';
$expectedRef = 'refs/heads/' . BRANCH;

if ($ref !== $expectedRef) {
    logMessage("INFO: Push to different branch ({$ref}), skipping deployment");
    echo json_encode(['message' => 'Push to different branch, skipping']);
    exit;
}

// Log informasi push
$pusher = $data['pusher']['name'] ?? 'unknown';
$commitMessage = $data['head_commit']['message'] ?? 'No message';
logMessage("===== DEPLOYMENT STARTED =====");
logMessage("Pusher: {$pusher}");
logMessage("Commit: {$commitMessage}");

// Pindah ke direktori project
chdir(PROJECT_PATH);

// Reset local changes dan pull dari GitHub
$commands = [
    'git fetch --all',
    'git reset --hard origin/' . BRANCH,
    'git pull origin ' . BRANCH
];

$success = true;
$results = [];

foreach ($commands as $cmd) {
    logMessage("Executing: {$cmd}");
    $result = execCommand($cmd);
    $results[] = [
        'command' => $cmd,
        'output' => $result['output'],
        'code' => $result['code']
    ];
    logMessage("Output: {$result['output']}");

    if ($result['code'] !== 0) {
        $success = false;
        logMessage("ERROR: Command failed with code {$result['code']}");
        break;
    }
}

// Set permission untuk folder tertentu jika diperlukan
if ($success) {
    // Pastikan folder cache dan logs bisa ditulis
    execCommand('chmod -R 755 application/cache');
    execCommand('chmod -R 755 application/logs');
    logMessage("Permissions updated");
}

logMessage("===== DEPLOYMENT " . ($success ? "COMPLETED" : "FAILED") . " =====\n");

// Response
if ($success) {
    echo json_encode([
        'success' => true,
        'message' => 'Deployment successful',
        'results' => $results
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Deployment failed',
        'results' => $results
    ]);
}
