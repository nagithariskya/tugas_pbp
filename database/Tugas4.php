<?php
$host = 'localhost';
$db   = 'pbp2026';
$user = 'root';
$pass = '';

// ==========================
// KONFIGURASI DATABASE
// ==========================
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Koneksi DB gagal: " . $e->getMessage());
}

// ==========================
// AMBIL DATA FAKULTAS
// ==========================
$fakultas = ['Fakultas_TEKNIK', 'fakultas_mipa','fkm'];

if (empty($fakultas)) {
    die("Data fakultas kosong.");
}

function update_accounts() {
    global $pdo, $fakultas;
    // ==========================
    // PREPARED STATEMENT
    // ==========================
    $updateUser = $pdo->prepare("
        UPDATE user SET password_hash = :password_hash, updated_at = :updated_at WHERE username = :username
    ");

    try {
        foreach ($fakultas as $row) {
            // Normalisasi nama fakultas (spasi -> underscore, lowercase)
            $fakultas_normalized = strtolower(trim($row));

            $username = "user_$fakultas_normalized";
            // PASSWORD BARU UNIK PER FAKULTAS
            $plainPassword = $fakultas_normalized . bin2hex(random_bytes(3));
            $passwordHash  = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 13]);

            // Update password_hash dan updated_at
            $updateUser->execute([
                ':username'       => $username,
                ':password_hash'  => $passwordHash,
                ':updated_at'     => time()
            ]);

            echo "\n========= \n";
            echo "user: $username \n";
            echo "password baru: $plainPassword \n";
        }

        echo "Update user berhasil.\n";

    } catch (Exception $e) {
        die("Update gagal: " . $e->getMessage());
    }
}

function main(){
    update_accounts();
}

main();

?>