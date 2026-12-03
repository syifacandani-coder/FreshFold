<?php
// ============================================================
//  FreshFold API  (semua aksi hanya untuk admin yang sudah login)
// ============================================================
require_once 'auth.php';
require_once 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');
require_login_api();

// Mencegah error PHP tampil sebagai HTML di JSON
error_reporting(0);
ini_set('display_errors', 0);
date_default_timezone_set('Asia/Jakarta');

// ---------- helper ----------
function out(array $d): void
{
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
    exit;
}
function ok(string $msg = '', array $extra = []): void
{
    out(['success' => true, 'message' => $msg] + $extra);
}
function fail(string $msg): void
{
    out(['success' => false, 'message' => $msg]);
}
function must_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Metode permintaan tidak valid');
}
function p(string $k, string $d = ''): string
{
    return isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : $d;
}
function g(string $k, string $d = ''): string
{
    return isset($_GET[$k]) && is_string($_GET[$k]) ? trim($_GET[$k]) : $d;
}
function valid_date(string $d): bool
{
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}
function rp($n): string
{
    return 'Rp' . number_format((float)$n, 0, ',', '.');
}
function norm_phone(string $s): string
{
    $d = preg_replace('/\D/', '', $s);
    if (strpos($d, '0') === 0) $d = '62' . substr($d, 1);
    elseif (strpos($d, '8') === 0) $d = '62' . $d;
    return $d;
}
function ids_in(array $ids): string
{
    return implode(',', array_map('intval', $ids));
}

const METHODS  = ['Tunai', 'Transfer', 'QRIS'];
const STATUSES = ['Menunggu Proses', 'Sedang Diproses', 'Selesai', 'Sudah Diambil', 'Dibatalkan'];

// ---------- skema tambahan (dibuat otomatis, aman dijalankan berulang) ----------
function ensure_schema(PDO $pdo): void
{
    if (!empty($_SESSION['schema_v1'])) return;
    $sqlite = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
    $pk     = $sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
    $suffix = $sqlite ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS journals (
            id $pk, journal_date DATE NOT NULL, description VARCHAR(255) NOT NULL,
            ref_type VARCHAR(20) DEFAULT NULL, ref_id INT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)$suffix");
        $pdo->exec("CREATE TABLE IF NOT EXISTS journal_lines (
            id $pk, journal_id INT NOT NULL, kode_akun VARCHAR(20) NOT NULL,
            debit DECIMAL(14,2) NOT NULL DEFAULT 0, credit DECIMAL(14,2) NOT NULL DEFAULT 0)$suffix");
        $_SESSION['schema_v1'] = true;
    } catch (Throwable $e) {
        // tabel jurnal tidak bisa dibuat (hak akses DB); fitur lain tetap jalan
    }
}
function journal_ok(): bool
{
    return !empty($_SESSION['schema_v1']);
}
ensure_schema($pdo);

// ---------- buku besar: saldo awal + mutasi per akun ----------
// Akun riil (Aset/Kewajiban/Ekuitas): saldo awal = seluruh mutasi sebelum tanggal awal periode.
// Akun nominal (Pendapatan/Beban): saldo awal = mutasi sejak 1 Januari tahun periode (tahun buku).
function ledger_data(PDO $pdo, array $acc, string $from, string $to): array
{
    $hasFrom = valid_date($from);
    $f = $hasFrom ? $from : '1900-01-01';
    $t = valid_date($to) ? $to : '2999-12-31';
    $opening = 0.0;
    if ($hasFrom) {
        $start = in_array($acc['kategori'], ['Pendapatan', 'Beban'], true) ? substr($from, 0, 4) . '-01-01' : '1900-01-01';
        $s = $pdo->prepare("SELECT COALESCE(SUM(l.debit),0) - COALESCE(SUM(l.credit),0) FROM journal_lines l JOIN journals j ON j.id = l.journal_id WHERE l.kode_akun = ? AND j.journal_date >= ? AND j.journal_date < ?");
        $s->execute([$acc['kode_akun'], $start, $from]);
        $opening = round((float)$s->fetchColumn(), 2);
    }
    $s = $pdo->prepare("SELECT j.id AS journal_id, j.ref_type, j.journal_date, j.description, l.debit, l.credit FROM journal_lines l JOIN journals j ON j.id = l.journal_id WHERE l.kode_akun = ? AND j.journal_date >= ? AND j.journal_date <= ? ORDER BY j.journal_date ASC, j.id ASC, l.id ASC");
    $s->execute([$acc['kode_akun'], $f, $t]);
    return ['account' => $acc, 'opening' => $opening, 'rows' => $s->fetchAll(PDO::FETCH_ASSOC)];
}

// ---------- pembayaran & jurnal otomatis ----------
function cash_account(string $method): string
{
    return $method === 'Tunai' ? '1-1100' : '1-1200';
}
function post_payment_journal(PDO $pdo, int $paymentId, string $code, float $amount, string $method, string $date): void
{
    if (!journal_ok() || $amount <= 0) return;
    $pdo->prepare("INSERT INTO journals (journal_date, description, ref_type, ref_id) VALUES (?,?,?,?)")
        ->execute([$date, "Pembayaran $code ($method)", 'payment', $paymentId]);
    $jid = (int)$pdo->lastInsertId();
    $ins = $pdo->prepare("INSERT INTO journal_lines (journal_id, kode_akun, debit, credit) VALUES (?,?,?,?)");
    $ins->execute([$jid, cash_account($method), $amount, 0]);
    $ins->execute([$jid, '4-1200', 0, $amount]);
}
function drop_payment_journal(PDO $pdo, int $paymentId): void
{
    if (!journal_ok()) return;
    $pdo->prepare("DELETE FROM journal_lines WHERE journal_id IN (SELECT id FROM journals WHERE ref_type='payment' AND ref_id=?)")->execute([$paymentId]);
    $pdo->prepare("DELETE FROM journals WHERE ref_type='payment' AND ref_id=?")->execute([$paymentId]);
}
function paid_of(PDO $pdo, int $orderId, float $total): float
{
    $s = $pdo->prepare("SELECT amount_paid, payment_status FROM payments WHERE order_id = ?");
    $s->execute([$orderId]);
    $sum = 0.0;
    foreach ($s->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $a = (float)$r['amount_paid'];
        if ($a <= 0 && $r['payment_status'] === 'Lunas') $a = $total; // data lama: Lunas tanpa nominal
        $sum += $a;
    }
    return $sum;
}
function get_order(PDO $pdo, int $id): ?array
{
    $s = $pdo->prepare("SELECT id, order_code, customer_id, service_id, weight, total_price, status FROM orders WHERE id = ?");
    $s->execute([$id]);
    $r = $s->fetch(PDO::FETCH_ASSOC);
    return $r ?: null;
}
function add_payment_row(PDO $pdo, array $order, float $amount, string $method, string $date): void
{
    $paid = paid_of($pdo, (int)$order['id'], (float)$order['total_price']);
    $label = ($paid + $amount >= (float)$order['total_price'] - 0.005) ? 'Lunas' : 'DP';
    $pdo->prepare("INSERT INTO payments (order_id, amount_paid, payment_date, payment_method, payment_status) VALUES (?,?,?,?,?)")
        ->execute([$order['id'], $amount, $date . ' ' . date('H:i:s'), $method, $label]);
    $pid = (int)$pdo->lastInsertId();
    post_payment_journal($pdo, $pid, $order['order_code'], $amount, $method, $date);
}
function remove_order_payments(PDO $pdo, int $orderId): void
{
    $s = $pdo->prepare("SELECT id FROM payments WHERE order_id = ?");
    $s->execute([$orderId]);
    foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $pid) drop_payment_journal($pdo, (int)$pid);
    $pdo->prepare("DELETE FROM payments WHERE order_id = ?")->execute([$orderId]);
}
function next_order_code(PDO $pdo): string
{
    $max = 0;
    foreach ($pdo->query("SELECT order_code FROM orders")->fetchAll(PDO::FETCH_COLUMN) as $c) {
        if (preg_match('/^LD-(\d+)$/', (string)$c, $m)) $max = max($max, (int)$m[1]);
    }
    return 'LD-' . str_pad((string)($max + 1), 3, '0', STR_PAD_LEFT);
}

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        // ================= DATA UTAMA =================
        case 'get_data':
            $orders = $pdo->query("
                SELECT o.id, o.order_code AS id_str, o.customer_id, o.service_id,
                       COALESCE(c.name, 'Pelanggan') AS name,
                       COALESCE(c.phone, '-') AS phone,
                       COALESCE(s.service_name, 'Layanan') AS service,
                       o.weight, o.total_price AS total, o.order_date AS date,
                       o.estimated_completion AS due, o.status
                FROM orders o
                LEFT JOIN customers c ON o.customer_id = c.id
                LEFT JOIN services s ON o.service_id = s.id
                ORDER BY o.id DESC")->fetchAll(PDO::FETCH_ASSOC);

            $payRows = $pdo->query("SELECT id, order_id, amount_paid, payment_date, payment_method, payment_status FROM payments ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
            $byOrder = [];
            foreach ($payRows as $r) $byOrder[$r['order_id']][] = $r;

            foreach ($orders as &$o) {
                $list = $byOrder[$o['id']] ?? [];
                $paid = 0.0;
                $o['payments'] = [];
                foreach ($list as $r) {
                    $a = (float)$r['amount_paid'];
                    if ($a <= 0 && $r['payment_status'] === 'Lunas') $a = (float)$o['total'];
                    if ($a <= 0) continue;
                    $paid += $a;
                    $o['payments'][] = [
                        'id' => (int)$r['id'], 'amount' => $a,
                        'date' => $r['payment_date'], 'method' => $r['payment_method'] ?: 'Tunai',
                    ];
                }
                $o['paid'] = $paid;
                $total = (float)$o['total'];
                $o['payment'] = $paid >= $total - 0.005 && $total > 0 ? 'Lunas' : ($paid > 0 ? 'Sebagian' : 'Belum Lunas');
            }
            unset($o);

            ok('', [
                'orders'    => $orders,
                'services'  => $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC),
                'employees' => $pdo->query("SELECT * FROM employees ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC),
                'customers' => $pdo->query("SELECT * FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC),
                'journal'   => journal_ok(),
            ]);

        // ================= PESANAN =================
        case 'add_order':
            must_post();
            $service_id = (int)p('service_id');
            $weight = (float)str_replace(',', '.', p('weight'));
            $date = p('date', date('Y-m-d'));
            $due  = p('due', date('Y-m-d'));
            if ($weight <= 0) fail('Berat harus lebih dari 0');
            if (!valid_date($date) || !valid_date($due)) fail('Format tanggal tidak valid');
            if ($due < $date) fail('Estimasi selesai tidak boleh sebelum tanggal masuk');

            $sv = $pdo->prepare("SELECT price_per_unit FROM services WHERE id = ?");
            $sv->execute([$service_id]);
            $price = $sv->fetchColumn();
            if ($price === false) fail('Layanan tidak ditemukan');
            $total = round((float)$price * $weight);

            $pdo->beginTransaction();
            $customer_id = (int)p('customer_id');
            if ($customer_id > 0) {
                $c = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE id = ?");
                $c->execute([$customer_id]);
                if (!$c->fetchColumn()) { $pdo->rollBack(); fail('Pelanggan tidak ditemukan'); }
            } else {
                $name = p('name');
                $phone = p('phone');
                if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 9) { $pdo->rollBack(); fail('Pelanggan belum dipilih atau data pelanggan baru belum lengkap'); }
                foreach ($pdo->query("SELECT id, phone FROM customers")->fetchAll(PDO::FETCH_ASSOC) as $c) {
                    if (norm_phone($c['phone']) === norm_phone($phone)) { $customer_id = (int)$c['id']; break; }
                }
                if ($customer_id <= 0) {
                    $pdo->prepare("INSERT INTO customers (name, phone) VALUES (?, ?)")->execute([$name, $phone]);
                    $customer_id = (int)$pdo->lastInsertId();
                }
            }
            $code = next_order_code($pdo);
            $pdo->prepare("INSERT INTO orders (order_code, customer_id, service_id, weight, total_price, order_date, estimated_completion, status) VALUES (?,?,?,?,?,?,?,'Menunggu Proses')")
                ->execute([$code, $customer_id, $service_id, $weight, $total, $date, $due]);
            $newOrderId = (int)$pdo->lastInsertId();
            // Pembayaran hanya ada dua cara: lunas di awal, atau nanti saat pengambilan (tanpa DP)
            if (p('pay_now') === 'Lunas' && $total > 0) {
                $method = p('payment_method', 'Tunai');
                if (!in_array($method, METHODS, true)) $method = 'Tunai';
                add_payment_row($pdo, ['id' => $newOrderId, 'order_code' => $code, 'total_price' => $total], (float)$total, $method, $date);
            }
            $pdo->commit();
            ok("Pesanan $code berhasil dibuat!", ['order_code' => $code]);

        case 'edit_order':
            must_post();
            $id = (int)p('order_id');
            $o = get_order($pdo, $id);
            if (!$o) fail('Pesanan tidak ditemukan');
            $customer_id = (int)p('customer_id');
            $service_id = (int)p('service_id');
            $weight = (float)str_replace(',', '.', p('weight'));
            $date = p('date');
            $due = p('due');
            if ($weight <= 0) fail('Berat harus lebih dari 0');
            if (!valid_date($date) || !valid_date($due)) fail('Format tanggal tidak valid');
            if ($due < $date) fail('Estimasi selesai tidak boleh sebelum tanggal masuk');
            $c = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE id = ?");
            $c->execute([$customer_id]);
            if (!$c->fetchColumn()) fail('Pelanggan tidak ditemukan');
            $sv = $pdo->prepare("SELECT price_per_unit FROM services WHERE id = ?");
            $sv->execute([$service_id]);
            $price = $sv->fetchColumn();
            if ($price === false) fail('Layanan tidak ditemukan');
            $total = round((float)$price * $weight);
            $paid = paid_of($pdo, $id, (float)$o['total_price']);
            if ($paid > $total + 0.005) fail('Total baru (' . rp($total) . ') lebih kecil dari pembayaran yang sudah masuk (' . rp($paid) . '). Hapus/ubah pembayaran dulu.');
            $pdo->prepare("UPDATE orders SET customer_id=?, service_id=?, weight=?, total_price=?, order_date=?, estimated_completion=? WHERE id=?")
                ->execute([$customer_id, $service_id, $weight, $total, $date, $due, $id]);
            ok("Pesanan {$o['order_code']} diperbarui. Total: " . rp($total));

        case 'update_order':
            must_post();
            $id = (int)p('order_id');
            $status = p('status');
            $pay = p('payment_status');           // opsional: 'Lunas' (lunasi sisa) / 'Belum Lunas' (hapus semua pembayaran)
            $method = p('payment_method', 'Tunai');
            $o = get_order($pdo, $id);
            if (!$o) fail('Pesanan tidak ditemukan');
            if ($status === '') $status = $o['status'];
            if (!in_array($status, STATUSES, true)) fail('Status tidak valid');
            if (!in_array($method, METHODS, true)) $method = 'Tunai';
            $total = (float)$o['total_price'];

            $pdo->beginTransaction();
            if ($status === 'Dibatalkan' && $o['status'] !== 'Dibatalkan' && paid_of($pdo, $id, $total) > 0) {
                $pdo->rollBack();
                fail('Pesanan sudah ada pembayaran. Hapus pembayarannya (refund) dulu sebelum membatalkan.');
            }
            $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);
            if ($pay === 'Lunas') {
                $remain = $total - paid_of($pdo, $id, $total);
                if ($remain > 0.005) add_payment_row($pdo, $o, $remain, $method, date('Y-m-d'));
            } elseif ($pay === 'Belum Lunas') {
                remove_order_payments($pdo, $id);
            }
            $pdo->commit();
            ok("Pesanan {$o['order_code']} berhasil diperbarui!");

        case 'delete_order':
            must_post();
            $id = (int)p('order_id');
            $o = get_order($pdo, $id);
            if (!$o) fail('Pesanan tidak ditemukan');
            $pdo->beginTransaction();
            remove_order_payments($pdo, $id);
            $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$id]);
            $pdo->commit();
            ok("Pesanan {$o['order_code']} dihapus.");

        case 'add_payment':
            must_post();
            $id = (int)p('order_id');
            $amount = round((float)str_replace(',', '.', p('amount')), 2);
            $method = p('method', 'Tunai');
            $date = p('date', date('Y-m-d'));
            $o = get_order($pdo, $id);
            if (!$o) fail('Pesanan tidak ditemukan');
            if ($o['status'] === 'Dibatalkan') fail('Pesanan sudah dibatalkan');
            if (!in_array($method, METHODS, true)) fail('Metode pembayaran tidak valid');
            if (!valid_date($date)) fail('Tanggal pembayaran tidak valid');
            if ($amount <= 0) fail('Nominal harus lebih dari 0');
            $remain = (float)$o['total_price'] - paid_of($pdo, $id, (float)$o['total_price']);
            if ($remain <= 0.005) fail('Pesanan ini sudah lunas');
            if (abs($amount - $remain) > 0.005) fail('Pembayaran harus lunas (' . rp($remain) . '), tidak ada DP/cicilan');
            $pdo->beginTransaction();
            add_payment_row($pdo, $o, $amount, $method, $date);
            $pdo->commit();
            $left = $remain - $amount;
            ok($left <= 0.005 ? "Pembayaran {$o['order_code']} LUNAS" : 'Pembayaran ' . rp($amount) . " dicatat. Sisa " . rp($left));

        case 'delete_payment':
            must_post();
            $pid = (int)p('payment_id');
            $pdo->beginTransaction();
            drop_payment_journal($pdo, $pid);
            $pdo->prepare("DELETE FROM payments WHERE id = ?")->execute([$pid]);
            $pdo->commit();
            ok('Pembayaran dihapus.');

        // ================= PELANGGAN =================
        case 'add_customer':
        case 'update_customer':
            must_post();
            $name = p('name');
            $phone = p('phone');
            if ($name === '' || $phone === '') fail('Nama dan nomor HP wajib diisi');
            if (strlen($phone) > 20) fail('Nomor HP terlalu panjang');
            if ($action === 'add_customer') {
                $pdo->prepare("INSERT INTO customers (name, phone) VALUES (?, ?)")->execute([$name, $phone]);
                ok("Pelanggan $name berhasil ditambahkan!");
            }
            $id = (int)p('id');
            $pdo->prepare("UPDATE customers SET name = ?, phone = ? WHERE id = ?")->execute([$name, $phone, $id]);
            ok("Pelanggan $name diperbarui.");

        case 'delete_customer':
            must_post();
            $id = (int)p('id');
            $c = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ?");
            $c->execute([$id]);
            if ($c->fetchColumn() > 0) fail('Pelanggan tidak bisa dihapus karena sudah punya pesanan.');
            $pdo->prepare("DELETE FROM customers WHERE id = ?")->execute([$id]);
            ok('Pelanggan dihapus.');

        // ================= KARYAWAN =================
        case 'add_employee':
        case 'update_employee':
            must_post();
            $name = p('name');
            $phone = p('phone');
            $pos = p('position');
            $hire = p('hire_date', date('Y-m-d'));
            $st = p('status', 'Aktif');
            if ($name === '' || $phone === '' || $pos === '') fail('Nama, nomor HP, dan jabatan wajib diisi');
            if (strlen($phone) > 12) fail('Nomor HP karyawan maksimal 12 karakter');
            if (!valid_date($hire)) fail('Tanggal masuk tidak valid');
            if (!in_array($st, ['Aktif', 'Nonaktif'], true)) fail('Status tidak valid');
            if ($action === 'add_employee') {
                $pdo->prepare("INSERT INTO employees (name, phone, position, hire_date, status) VALUES (?,?,?,?,?)")->execute([$name, $phone, $pos, $hire, $st]);
                ok("Karyawan $name ditambahkan.");
            }
            $pdo->prepare("UPDATE employees SET name=?, phone=?, position=?, hire_date=?, status=? WHERE id=?")->execute([$name, $phone, $pos, $hire, $st, (int)p('id')]);
            ok("Karyawan $name diperbarui.");

        case 'delete_employee':
            must_post();
            $pdo->prepare("DELETE FROM employees WHERE id = ?")->execute([(int)p('id')]);
            ok('Karyawan dihapus.');

        // ================= LAYANAN =================
        case 'add_service':
        case 'update_service':
            must_post();
            $name = p('service_name');
            $price = (float)str_replace(',', '.', p('price_per_unit'));
            $unit = p('unit', 'kg');
            $desc = p('description');
            if ($name === '' || $unit === '') fail('Nama layanan dan satuan wajib diisi');
            if ($price <= 0) fail('Harga harus lebih dari 0');
            if ($action === 'add_service') {
                $pdo->prepare("INSERT INTO services (service_name, price_per_unit, unit, description) VALUES (?,?,?,?)")->execute([$name, $price, $unit, $desc !== '' ? $desc : null]);
                ok("Layanan $name ditambahkan.");
            }
            $pdo->prepare("UPDATE services SET service_name=?, price_per_unit=?, unit=?, description=? WHERE id=?")->execute([$name, $price, $unit, $desc !== '' ? $desc : null, (int)p('id')]);
            ok("Layanan $name diperbarui. Pesanan lama tidak ikut berubah harganya.");

        case 'delete_service':
            must_post();
            $id = (int)p('id');
            $c = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE service_id = ?");
            $c->execute([$id]);
            if ($c->fetchColumn() > 0) fail('Layanan tidak bisa dihapus karena dipakai pesanan.');
            $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
            ok('Layanan dihapus.');

        // ================= ADMIN =================
        case 'get_admins':
            ok('', [
                'admins' => $pdo->query("SELECT id, username, name, created_at FROM admins ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC),
                'me' => (string)($_SESSION['admin_id'] ?? ''),
            ]);

        case 'add_admin':
            must_post();
            $name = p('name');
            $user = p('username');
            $pass = $_POST['password'] ?? '';
            if ($name === '' || $user === '') fail('Nama dan username wajib diisi');
            if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $user)) fail('Username 3-50 karakter: huruf, angka, titik, strip, atau garis bawah');
            if (strlen($pass) < 6) fail('Password minimal 6 karakter');
            $c = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
            $c->execute([$user]);
            if ($c->fetchColumn() > 0) fail("Username $user sudah dipakai");
            $pdo->prepare("INSERT INTO admins (name, username, password) VALUES (?,?,?)")->execute([$name, $user, password_hash($pass, PASSWORD_DEFAULT)]);
            ok("Admin $user ditambahkan.");

        case 'change_admin_password':
            must_post();
            $id = (int)p('admin_id');
            $new = $_POST['password'] ?? '';
            if (strlen($new) < 6) fail('Password baru minimal 6 karakter');
            $s = $pdo->prepare("SELECT id, username, password FROM admins WHERE id = ?");
            $s->execute([$id]);
            $a = $s->fetch(PDO::FETCH_ASSOC);
            if (!$a) fail('Admin tidak ditemukan');
            if ((string)$a['id'] === (string)($_SESSION['admin_id'] ?? '')) {
                $cur = $_POST['current_password'] ?? '';
                $stored = (string)$a['password'];
                if (!verify_password((string)$cur, $stored)) fail('Password saat ini salah');
            }
            $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_DEFAULT), $id]);
            ok("Password {$a['username']} berhasil diganti.");

        case 'delete_admin':
            must_post();
            $id = (int)p('admin_id');
            if ((string)$id === (string)($_SESSION['admin_id'] ?? '')) fail('Tidak bisa menghapus akun yang sedang dipakai.');
            if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() <= 1) fail('Minimal harus ada satu admin.');
            $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$id]);
            ok('Admin dihapus.');

        // ================= COA =================
        case 'get_coa':
            ok('', ['coa' => $pdo->query("SELECT * FROM coa ORDER BY kode_akun ASC")->fetchAll(PDO::FETCH_ASSOC)]);

        case 'add_coa':
        case 'update_coa':
            must_post();
            $old   = p('old_kode_akun');
            $kode  = p('kode_akun');
            $nama  = p('nama_akun');
            $kat   = p('kategori');
            $saldo = p('saldo_normal');
            if ($kode === '' || $nama === '') fail('Kode dan nama akun wajib diisi');
            if (!in_array($kat, ['Aset', 'Kewajiban', 'Ekuitas', 'Pendapatan', 'Beban'], true) || !in_array($saldo, ['Debit', 'Kredit'], true)) fail('Kategori atau saldo normal tidak valid');
            if ($action === 'add_coa' || $kode !== $old) {
                $cek = $pdo->prepare("SELECT COUNT(*) FROM coa WHERE kode_akun = ?");
                $cek->execute([$kode]);
                if ($cek->fetchColumn() > 0) fail("Kode akun $kode sudah dipakai");
            }
            if ($action === 'add_coa') {
                $pdo->prepare("INSERT INTO coa (kode_akun, nama_akun, kategori, saldo_normal) VALUES (?,?,?,?)")->execute([$kode, $nama, $kat, $saldo]);
                ok("Akun $kode berhasil ditambahkan!");
            }
            if ($old === '') fail('Akun asal tidak valid');
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE coa SET kode_akun=?, nama_akun=?, kategori=?, saldo_normal=? WHERE kode_akun=?")->execute([$kode, $nama, $kat, $saldo, $old]);
            if ($kode !== $old && journal_ok()) {
                $pdo->prepare("UPDATE journal_lines SET kode_akun=? WHERE kode_akun=?")->execute([$kode, $old]);
            }
            $pdo->commit();
            ok("Akun $kode berhasil diperbarui!");

        case 'delete_coa':
            must_post();
            $kode = p('kode_akun');
            if ($kode === '') fail('Kode akun tidak valid');
            if (journal_ok()) {
                $c = $pdo->prepare("SELECT COUNT(*) FROM journal_lines WHERE kode_akun = ?");
                $c->execute([$kode]);
                if ($c->fetchColumn() > 0) fail("Akun $kode sudah dipakai di jurnal, tidak bisa dihapus.");
            }
            $pdo->prepare("DELETE FROM coa WHERE kode_akun = ?")->execute([$kode]);
            ok("Akun $kode berhasil dihapus!");

        // ================= JURNAL & LAPORAN KEUANGAN =================
        case 'get_journals':
            if (!journal_ok()) fail('Tabel jurnal belum tersedia (hak akses database). Jalankan migration.sql.');
            $from = valid_date(g('from')) ? g('from') : '1900-01-01';
            $to   = valid_date(g('to')) ? g('to') : '2999-12-31';
            $s = $pdo->prepare("SELECT id, journal_date, description, ref_type, ref_id FROM journals WHERE journal_date >= ? AND journal_date <= ? ORDER BY journal_date DESC, id DESC LIMIT 1000");
            $s->execute([$from, $to]);
            $js = $s->fetchAll(PDO::FETCH_ASSOC);
            $lines = [];
            if ($js) {
                $ids = ids_in(array_column($js, 'id'));
                $ls = $pdo->query("SELECT l.journal_id, l.kode_akun, l.debit, l.credit, c.nama_akun FROM journal_lines l LEFT JOIN coa c ON c.kode_akun = l.kode_akun WHERE l.journal_id IN ($ids) ORDER BY l.id ASC");
                foreach ($ls->fetchAll(PDO::FETCH_ASSOC) as $l) $lines[$l['journal_id']][] = $l;
            }
            foreach ($js as &$j) $j['lines'] = $lines[$j['id']] ?? [];
            unset($j);
            ok('', ['journals' => $js]);

        case 'add_journal':
            must_post();
            if (!journal_ok()) fail('Tabel jurnal belum tersedia.');
            $date = p('date', date('Y-m-d'));
            $desc = p('description');
            $lines = json_decode($_POST['lines'] ?? '[]', true);
            if (!valid_date($date)) fail('Tanggal tidak valid');
            if ($desc === '') fail('Keterangan wajib diisi');
            if (!is_array($lines) || count($lines) < 2) fail('Minimal dua baris akun');
            $dSum = 0.0; $kSum = 0.0; $clean = [];
            $chk = $pdo->prepare("SELECT COUNT(*) FROM coa WHERE kode_akun = ?");
            foreach ($lines as $l) {
                $kode = trim((string)($l['kode_akun'] ?? ''));
                $d = round((float)($l['debit'] ?? 0), 2);
                $k = round((float)($l['credit'] ?? 0), 2);
                if ($kode === '') fail('Semua baris harus memilih akun');
                if ($d < 0 || $k < 0 || ($d > 0 && $k > 0) || ($d == 0 && $k == 0)) fail('Tiap baris harus berisi debit ATAU kredit (lebih dari 0)');
                $chk->execute([$kode]);
                if (!$chk->fetchColumn()) fail("Akun $kode tidak ditemukan");
                $dSum += $d; $kSum += $k;
                $clean[] = [$kode, $d, $k];
            }
            if (abs($dSum - $kSum) > 0.005) fail('Jurnal tidak seimbang: debit ' . rp($dSum) . ' ≠ kredit ' . rp($kSum));
            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO journals (journal_date, description) VALUES (?,?)")->execute([$date, $desc]);
            $jid = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare("INSERT INTO journal_lines (journal_id, kode_akun, debit, credit) VALUES (?,?,?,?)");
            foreach ($clean as $c) $ins->execute([$jid, $c[0], $c[1], $c[2]]);
            $pdo->commit();
            ok('Jurnal disimpan.');

        case 'delete_journal':
            must_post();
            if (!journal_ok()) fail('Tabel jurnal belum tersedia.');
            $id = (int)p('id');
            $s = $pdo->prepare("SELECT ref_type FROM journals WHERE id = ?");
            $s->execute([$id]);
            $r = $s->fetch(PDO::FETCH_ASSOC);
            if (!$r) fail('Jurnal tidak ditemukan');
            if (!empty($r['ref_type'])) fail('Jurnal otomatis dari pembayaran tidak bisa dihapus manual. Hapus pembayarannya di Kelola Pesanan.');
            $pdo->beginTransaction();
            $pdo->prepare("DELETE FROM journal_lines WHERE journal_id = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM journals WHERE id = ?")->execute([$id]);
            $pdo->commit();
            ok('Jurnal dihapus.');

        case 'sync_payment_journals':
            must_post();
            if (!journal_ok()) fail('Tabel jurnal belum tersedia.');
            $pdo->beginTransaction();
            $rows = $pdo->query("SELECT p.id, p.amount_paid, p.payment_date, p.payment_method, p.payment_status, o.order_code, o.total_price, o.order_date
                                 FROM payments p JOIN orders o ON o.id = p.order_id
                                 WHERE p.id NOT IN (SELECT ref_id FROM journals WHERE ref_type = 'payment' AND ref_id IS NOT NULL)")->fetchAll(PDO::FETCH_ASSOC);
            $n = 0;
            foreach ($rows as $r) {
                $amt = (float)$r['amount_paid'];
                if ($amt <= 0 && $r['payment_status'] === 'Lunas') $amt = (float)$r['total_price'];
                if ($amt <= 0) continue;
                $method = in_array($r['payment_method'], METHODS, true) ? $r['payment_method'] : 'Tunai';
                $dt = substr((string)($r['payment_date'] ?: $r['order_date']), 0, 10);
                if (!valid_date($dt)) $dt = date('Y-m-d');
                post_payment_journal($pdo, (int)$r['id'], $r['order_code'], $amt, $method, $dt);
                $n++;
            }
            $pdo->commit();
            ok("$n pembayaran lama dimasukkan ke jurnal.");

        case 'get_trial_balance':
            if (!journal_ok()) fail('Tabel jurnal belum tersedia.');
            $from = valid_date(g('from')) ? g('from') : '1900-01-01';
            $to   = valid_date(g('to')) ? g('to') : '2999-12-31';
            $s = $pdo->prepare("
                SELECT c.kode_akun, c.nama_akun, c.kategori, c.saldo_normal,
                       COALESCE(t.d, 0) AS debit, COALESCE(t.k, 0) AS credit
                FROM coa c
                LEFT JOIN (
                    SELECT l.kode_akun, SUM(l.debit) AS d, SUM(l.credit) AS k
                    FROM journal_lines l JOIN journals j ON j.id = l.journal_id
                    WHERE j.journal_date >= ? AND j.journal_date <= ?
                    GROUP BY l.kode_akun
                ) t ON t.kode_akun = c.kode_akun
                ORDER BY c.kode_akun ASC");
            $s->execute([$from, $to]);
            ok('', ['rows' => $s->fetchAll(PDO::FETCH_ASSOC)]);

        case 'get_ledger':
            if (!journal_ok()) fail('Tabel jurnal belum tersedia.');
            $q = $pdo->prepare("SELECT kode_akun, nama_akun, kategori, saldo_normal FROM coa WHERE kode_akun = ?");
            $q->execute([g('kode')]);
            $acc = $q->fetch(PDO::FETCH_ASSOC);
            if (!$acc) fail('Akun tidak ditemukan');
            ok('', ledger_data($pdo, $acc, g('from'), g('to')));

        case 'get_ledger_all':
            if (!journal_ok()) fail('Tabel jurnal belum tersedia.');
            $list = [];
            foreach ($pdo->query("SELECT kode_akun, nama_akun, kategori, saldo_normal FROM coa ORDER BY kode_akun ASC")->fetchAll(PDO::FETCH_ASSOC) as $acc) {
                $L = ledger_data($pdo, $acc, g('from'), g('to'));
                if ($L['rows'] || abs($L['opening']) > 0.004) $list[] = $L;
            }
            ok('', ['ledgers' => $list]);

        default:
            fail('Aksi tidak dikenal');
    }
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    fail('Terjadi kesalahan: ' . $e->getMessage());
}
