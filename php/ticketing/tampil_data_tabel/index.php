<?php
require_once 'notification_helper.php';

// Role ID untuk IT (sesuaikan dengan sistem Anda)
$it_role_ids = array('1000'); // Ganti dengan role ID IT yang sebenarnya
$is_it_user = in_array($_SESSION['role_id'], $it_role_ids) || in_array($_SESSION['login'], array('RachmanS', 'developer', 'admin_it'));
$restricted_users = array('developer', 'admin_it'); // Users yang tidak bisa buat ticket
$can_take_tickets = array('developer', 'admin_it'); // Users yang bisa ambil ticket

$message = "";
$error = "";

// Proses aksi IT
if ($_POST && $is_it_user) {
    if (isset($_POST['set_priority']) && $_SESSION['login'] == 'RachmanS') {
        $ticket_id = $_POST['ticket_id'];
        $priority = $_POST['priority'];
        $username = $_SESSION['login'];
        
        $update_query = "UPDATE invenIT.log_ticket_it 
                        SET level_prioritas = '$priority', 
                            status_tiket = 'WAITING_PRIORITY',
                            updated_by = '$username',
                            updated_at = NOW()
                        WHERE id_ticket = '$ticket_id' AND status_tiket = 'OPEN'";
        
        if (mysqli_query($koneksi, $update_query)) {
            $message = "Prioritas tiket #$ticket_id berhasil diset ke $priority";
            
            // Trigger notification
            notifyPrioritySet($ticket_id, $priority, $username);
        } else {
            $error = "Gagal mengupdate prioritas: " . mysqli_error($koneksi);
        }
    }
    
    if (isset($_POST['take_ticket']) && in_array($_SESSION['login'], $can_take_tickets)) {
        $ticket_id = $_POST['ticket_id'];
        $username = $_SESSION['login'];
        $nama_it = $_SESSION['panggilan'];
        
        // Cek apakah waktu_mulai_pengerjaan sudah ada (untuk kasus reopen)
        $check_query = "SELECT waktu_mulai_pengerjaan FROM invenIT.log_ticket_it WHERE id_ticket = '$ticket_id'";
        $check_result = mysqli_query($koneksi, $check_query);
        $check_row = mysqli_fetch_assoc($check_result);
        
        if ($check_row['waktu_mulai_pengerjaan']) {
            // Jika sudah ada waktu_mulai_pengerjaan, jangan update lagi
            $update_query = "UPDATE invenIT.log_ticket_it 
                            SET status_tiket = 'IN_PROGRESS',
                                nama_it = '$nama_it',
                                updated_by = '$username',
                                updated_at = NOW()
                            WHERE id_ticket = '$ticket_id' AND status_tiket IN ('WAITING_PRIORITY', 'OPEN')";
        } else {
            // Jika belum ada, set waktu_mulai_pengerjaan
            $update_query = "UPDATE invenIT.log_ticket_it 
                            SET status_tiket = 'IN_PROGRESS',
                                nama_it = '$nama_it',
                                waktu_mulai_pengerjaan = NOW(),
                                updated_by = '$username',
                                updated_at = NOW()
                            WHERE id_ticket = '$ticket_id' AND status_tiket IN ('WAITING_PRIORITY', 'OPEN')";
        }
        
        if (mysqli_query($koneksi, $update_query)) {
            $message = "Tiket #$ticket_id berhasil diambil untuk dikerjakan";
            
            // Trigger WebSocket notification
            notifyTicketTaken($ticket_id, $nama_it);
        } else {
            $error = "Gagal mengambil tiket: " . mysqli_error($koneksi);
        }
    }
    
    if (isset($_POST['resolve_ticket'])) {
        $ticket_id = $_POST['ticket_id'];
        $username = $_SESSION['login'];
        
        $update_query = "UPDATE invenIT.log_ticket_it 
                        SET status_tiket = 'RESOLVED',
                            waktu_resolved = NOW(),
                            updated_by = '$username',
                            updated_at = NOW()
                        WHERE id_ticket = '$ticket_id' AND status_tiket = 'IN_PROGRESS'";
        
        if (mysqli_query($koneksi, $update_query)) {
            $message = "Tiket #$ticket_id telah diselesaikan dan menunggu konfirmasi user";
            
            // Get ticket creator
            $creator_query = "SELECT id_user FROM invenIT.log_ticket_it WHERE id_ticket = '$ticket_id'";
            $creator_result = mysqli_query($koneksi, $creator_query);
            $creator_row = mysqli_fetch_assoc($creator_result);
            $user_creator = $creator_row ? $creator_row['id_user'] : '';
            
            // Trigger notification
            notifyTicketResolved($ticket_id, $_SESSION['panggilan'], $user_creator);
        } else {
            $error = "Gagal menyelesaikan tiket: " . mysqli_error($koneksi);
        }
    }
}

// Proses tutup tiket oleh user (semua role kecuali IT)
if ($_POST && isset($_POST['close_ticket_final']) && !$is_it_user) {
    $ticket_id = $_POST['ticket_id'];
    $nama_it = $_POST['nama_it'];
    $username = $_SESSION['login'];
    
    $update_query = "UPDATE invenIT.log_ticket_it 
                    SET status_tiket = 'CLOSED',
                        waktu_tutup = NOW(),
                        nama_it = '$nama_it',
                        updated_by = '$username',
                        updated_at = NOW()
                    WHERE id_ticket = '$ticket_id'";
    
    if (mysqli_query($koneksi, $update_query)) {
        $message = "Tiket #$ticket_id berhasil ditutup";
        
        // Trigger notification
        notifyTicketClosed($ticket_id, $username, $nama_it);
    } else {
        $error = "Gagal menutup tiket: " . mysqli_error($koneksi);
    }
}

// Proses buka lagi tiket oleh user
if ($_POST && isset($_POST['reopen_ticket']) && !$is_it_user) {
    $ticket_id = $_POST['ticket_id'];
    $username = $_SESSION['login'];
    
    // Reset waktu_resolved saja, waktu_mulai_pengerjaan tetap sama
    $update_query = "UPDATE invenIT.log_ticket_it 
                    SET status_tiket = 'IN_PROGRESS',
                        waktu_resolved = NULL,
                        updated_by = '$username',
                        updated_at = NOW()
                    WHERE id_ticket = '$ticket_id' AND status_tiket = 'RESOLVED'";
    
    if (mysqli_query($koneksi, $update_query)) {
        $message = "Tiket #$ticket_id dibuka kembali untuk perbaikan";
        
        // Get IT handler name
        $it_query = "SELECT nama_it FROM invenIT.log_ticket_it WHERE id_ticket = '$ticket_id'";
        $it_result = mysqli_query($koneksi, $it_query);
        $it_row = mysqli_fetch_assoc($it_result);
        $it_name = $it_row ? $it_row['nama_it'] : '';
        
        // Trigger notification
        notifyTicketReopened($ticket_id, $username, $it_name);
    } else {
        $error = "Gagal membuka kembali tiket: " . mysqli_error($koneksi);
    }
}

// Filter dan sorting
$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';
$filter_it_handler = isset($_GET['filter_it_handler']) ? $_GET['filter_it_handler'] : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'waktu_buka';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'DESC';

// Build query dengan filter
$where_conditions = array();

// Filter conditions akan ditangani di masing-masing logika user role

// Base query berdasarkan user role
if ($is_it_user) {
    if ($_SESSION['login'] == 'RachmanS') {
        // RachmanS melihat semua data
        $base_query = "SELECT *, waktu_mulai_pengerjaan, waktu_resolved FROM invenIT.log_ticket_it";
        $rachman_conditions = array();
        
        // Tambahkan filter untuk RachmanS
        if ($filter_date == 'today') {
            $rachman_conditions[] = "DATE(waktu_buka) = CURDATE()";
        } elseif ($filter_date == 'pending') {
            $rachman_conditions[] = "status_tiket IN ('OPEN', 'WAITING_PRIORITY', 'IN_PROGRESS')";
        }
        
        if ($filter_status && $filter_status != 'all') {
            $rachman_conditions[] = "status_tiket = '$filter_status'";
        }
        
        if ($filter_it_handler && $filter_it_handler != 'all') {
            $rachman_conditions[] = "nama_it = '$filter_it_handler'";
        }
        
        if (!empty($rachman_conditions)) {
            $base_query .= " WHERE " . implode(' AND ', $rachman_conditions);
        }
        
        $where_conditions = array(); // Reset karena sudah ada di base query
    } elseif (in_array($_SESSION['login'], array('developer', 'admin_it'))) {
        // developer dan admin_it: semua tiket (seperti RachmanS) untuk bisa melihat IT Handler
        $base_query = "SELECT *, waktu_mulai_pengerjaan, waktu_resolved FROM invenIT.log_ticket_it";
        $dev_conditions = array();
        
        // Tambahkan filter untuk developer dan admin_it
        if ($filter_date == 'today') {
            $dev_conditions[] = "DATE(waktu_buka) = CURDATE()";
        } elseif ($filter_date == 'pending') {
            $dev_conditions[] = "status_tiket IN ('OPEN', 'WAITING_PRIORITY', 'IN_PROGRESS')";
        }
        
        if ($filter_status && $filter_status != 'all') {
            $dev_conditions[] = "status_tiket = '$filter_status'";
        }
        
        if ($filter_it_handler && $filter_it_handler != 'all') {
            $dev_conditions[] = "nama_it = '$filter_it_handler'";
        }
        
        if (!empty($dev_conditions)) {
            $base_query .= " WHERE " . implode(' AND ', $dev_conditions);
        }
        
        $where_conditions = array(); // Reset karena sudah ada di base query
    } else {
        // IT user lain hanya melihat tiket yang ditangani mereka
        $nama_it = $_SESSION['panggilan'];
        $where_conditions[] = "nama_it = '$nama_it'";
        $base_query = "SELECT *, waktu_mulai_pengerjaan, waktu_resolved FROM invenIT.log_ticket_it";
    }
} else {
    // User biasa melihat semua tiket mereka sendiri
    $username = $_SESSION['login'];
    $base_query = "SELECT *, waktu_mulai_pengerjaan, waktu_resolved FROM invenIT.log_ticket_it WHERE id_user = '$username'";
    
    // Tambahkan filter untuk user biasa
    if ($filter_date == 'today') {
        $base_query .= " AND DATE(waktu_buka) = CURDATE()";
    } elseif ($filter_date == 'pending') {
        $base_query .= " AND status_tiket IN ('OPEN', 'WAITING_PRIORITY', 'IN_PROGRESS')";
    }
    
    if ($filter_status && $filter_status != 'all') {
        $base_query .= " AND status_tiket = '$filter_status'";
    }
    
    $where_conditions = array(); // Reset karena sudah ada di base query
}

// Gabungkan kondisi WHERE (hanya untuk non-developer/admin_it)
if (!empty($where_conditions)) {
    $base_query .= " WHERE " . implode(' AND ', $where_conditions);
    
    // Tambahkan filter tambahan untuk non-developer/admin_it (hanya jika bukan user biasa)
    if ($is_it_user) {
        if ($filter_date == 'today') {
            $base_query .= " AND DATE(waktu_buka) = CURDATE()";
        } elseif ($filter_date == 'pending') {
            $base_query .= " AND status_tiket IN ('OPEN', 'WAITING_PRIORITY', 'IN_PROGRESS')";
        }
        
        if ($filter_status && $filter_status != 'all') {
            $base_query .= " AND status_tiket = '$filter_status'";
        }
        
        if ($filter_it_handler && $filter_it_handler != 'all') {
            $base_query .= " AND nama_it = '$filter_it_handler'";
        }
    }
}

// Tambahkan ORDER BY
$allowed_sort = array('waktu_buka', 'status_tiket', 'level_prioritas', 'cabang');
if (in_array($sort_by, $allowed_sort)) {
    $base_query .= " ORDER BY $sort_by $sort_order";
} else {
    $base_query .= " ORDER BY waktu_buka DESC";
}

// Debug query (hapus setelah testing)
// echo "<pre>Query: " . $base_query . "</pre>";
// echo "<pre>User: " . $_SESSION['login'] . ", Role: " . $_SESSION['role_id'] . ", IT User: " . ($is_it_user ? 'Yes' : 'No') . "</pre>";

$result = mysqli_query($koneksi, $base_query);

if (!$result) {
    echo "Query Error: " . mysqli_error($koneksi);
}

// Function untuk menghitung durasi berdasarkan role
function hitungDurasi($waktu_buka, $waktu_tutup, $waktu_mulai_pengerjaan, $waktu_resolved, $is_it_user) {
    if ($is_it_user) {
        // Untuk IT: durasi pengerjaan (mulai kerja sampai resolved)
        if ($waktu_mulai_pengerjaan && $waktu_resolved) {
            $start = new DateTime($waktu_mulai_pengerjaan);
            $end = new DateTime($waktu_resolved);
        } else {
            return '-';
        }
    } else {
        // Untuk User: durasi buka ticket (buka sampai tutup)
        if ($waktu_tutup) {
            $start = new DateTime($waktu_buka);
            $end = new DateTime($waktu_tutup);
        } else {
            return '-';
        }
    }
    
    $diff = $start->diff($end);
    
    if ($diff->days > 0) {
        return $diff->days . ' hari ' . $diff->h . ' jam';
    } elseif ($diff->h > 0) {
        return $diff->h . ' jam ' . $diff->i . ' menit';
    } else {
        return $diff->i . ' menit';
    }
}

// Function untuk format cabang camelCase
function formatCabang($cabang) {
    if (strtolower($cabang) == 'pusat') {
        return 'Pusat';
    }
    return ucwords(strtolower($cabang));
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Ticketing IT <?php echo $is_it_user ? '(IT)' : '(User)'; ?></h2>
</div>

<!-- Filter dan Sort -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card filter-card">
            <div class="card-body">
                <form method="GET" action="main.php" class="row g-3">
                    <input type="hidden" name="page" value="tampil_data_tabel">
                    <div class="col-md-3">
                        <label class="form-label">Filter Tanggal</label>
                        <select name="filter_date" class="form-select" onchange="this.form.submit()">
                            <option value="" <?php echo $filter_date == '' ? 'selected' : ''; ?>>Semua</option>
                            <option value="today" <?php echo $filter_date == 'today' ? 'selected' : ''; ?>>Hari Ini</option>
                            <option value="pending" <?php echo $filter_date == 'pending' ? 'selected' : ''; ?>>Yang Masih Pending</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filter Status</label>
                        <select name="filter_status" class="form-select" onchange="this.form.submit()">
                            <option value="all" <?php echo $filter_status == 'all' ? 'selected' : ''; ?>>Semua Status</option>
                            <option value="OPEN" <?php echo $filter_status == 'OPEN' ? 'selected' : ''; ?>>Open</option>
                            <option value="WAITING_PRIORITY" <?php echo $filter_status == 'WAITING_PRIORITY' ? 'selected' : ''; ?>>Waiting Priority</option>
                            <option value="IN_PROGRESS" <?php echo $filter_status == 'IN_PROGRESS' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="RESOLVED" <?php echo $filter_status == 'RESOLVED' ? 'selected' : ''; ?>>Resolved</option>
                            <option value="CLOSED" <?php echo $filter_status == 'CLOSED' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>
                    <?php if (in_array($_SESSION['login'], array('RachmanS', 'developer', 'admin_it'))): ?>
                    <div class="col-md-2">
                        <label class="form-label">IT Handler</label>
                        <select name="filter_it_handler" class="form-select" onchange="this.form.submit()">
                            <option value="all" <?php echo $filter_it_handler == 'all' ? 'selected' : ''; ?>>Semua IT</option>
                            <option value="Eko" <?php echo $filter_it_handler == 'Eko' ? 'selected' : ''; ?>>Eko</option>
                            <option value="Usamah" <?php echo $filter_it_handler == 'Usamah' ? 'selected' : ''; ?>>Usamah</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                    <?php else: ?>
                    <div class="col-md-4">
                    <?php endif; ?>
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <a href="main.php?page=tampil_data_tabel" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No.</th>
                <th>ID</th>
                <th>Pelapor</th>
                <th class="sortable" onclick="sortTable('cabang')">
                    Cabang 
                    <?php if($sort_by == 'cabang') echo $sort_order == 'ASC' ? '▲' : '▼'; else echo '↕'; ?>
                </th>
                <th>Problem</th>
                <th class="sortable" onclick="sortTable('status_tiket')">
                    Status 
                    <?php if($sort_by == 'status_tiket') echo $sort_order == 'ASC' ? '▲' : '▼'; else echo '↕'; ?>
                </th>
                <th class="sortable" onclick="sortTable('level_prioritas')">
                    Prioritas 
                    <?php if($sort_by == 'level_prioritas') echo $sort_order == 'ASC' ? '▲' : '▼'; else echo '↕'; ?>
                </th>
                <th>IT Handler</th>
                <th class="sortable" onclick="sortTable('waktu_buka')">
                    Waktu Buka 
                    <?php if($sort_by == 'waktu_buka') echo $sort_order == 'ASC' ? '▲' : '▼'; else echo '↕'; ?>
                </th>
                <th>Mulai Kerja</th>
                <th>Waktu Resolved</th>
                <th>Waktu Tutup</th>
                <th>Durasi</th>
                <?php if ($is_it_user): ?>
                    <th>Aksi IT</th>
                <?php else: ?>
                    <th>Aksi User</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no_data = true;
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): 
                $no_data = false;
                $status_class = strtolower(str_replace('_', '', $row['status_tiket']));
            ?>
                <tr class="status-<?php echo $status_class; ?>">
                    <td><?php echo $no++; ?></td>
                    <td><span class="badge bg-secondary">#<?php echo $row['id_ticket']; ?></span></td>
                    <td><?php echo $row['nama_lengkap']; ?></td>
                    <td><?php echo formatCabang($row['cabang']); ?></td>
                    <td>
                        <?php echo substr($row['problem_masalah'], 0, 50) . '...'; ?>
                        <br><button type="button" class="btn btn-link btn-sm p-0 text-muted text-decoration-none" data-problem="<?php echo htmlspecialchars($row['problem_masalah'], ENT_QUOTES); ?>" onclick="showProblemDetail(this)">Read More</button>
                    </td>
                    <td><span class="badge bg-info"><?php echo $row['status_tiket']; ?></span></td>
                    <td>
                        <?php 
                        if ($row['level_prioritas']) {
                            $priority_class = '';
                            switch($row['level_prioritas']) {
                                case 'HIGH':
                                case 'URGENT':
                                    $priority_class = 'bg-danger text-white';
                                    break;
                                case 'MEDIUM':
                                    $priority_class = 'bg-warning text-dark';
                                    break;
                                case 'LOW':
                                    $priority_class = 'bg-success text-white';
                                    break;
                                default:
                                    $priority_class = 'bg-secondary text-white';
                            }
                            echo '<span class="badge ' . $priority_class . '">' . $row['level_prioritas'] . '</span>';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <?php 
                        // Tampilkan IT Handler untuk semua user, terutama developer dan admin_it
                        if ($row['nama_it']) {
                            echo $row['nama_it'];
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td><?php echo date('d/m/y H:i', strtotime($row['waktu_buka'])); ?></td>
                    <td><?php echo $row['waktu_mulai_pengerjaan'] ? date('d/m/y H:i', strtotime($row['waktu_mulai_pengerjaan'])) : '-'; ?></td>
                    <td><?php echo $row['waktu_resolved'] ? date('d/m/y H:i', strtotime($row['waktu_resolved'])) : '-'; ?></td>
                    <td><?php echo $row['waktu_tutup'] ? date('d/m/y H:i', strtotime($row['waktu_tutup'])) : '-'; ?></td>
                    <td><?php echo hitungDurasi($row['waktu_buka'], $row['waktu_tutup'], $row['waktu_mulai_pengerjaan'], $row['waktu_resolved'], $is_it_user); ?></td>
                    <td>
                        <?php if ($is_it_user): ?>
                            <!-- Aksi untuk IT -->
                            <?php if ($row['status_tiket'] == 'OPEN' && $_SESSION['login'] == 'RachmanS'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="ticket_id" value="<?php echo $row['id_ticket']; ?>">
                                    <select name="priority" class="form-select form-select-sm d-inline w-auto" required>
                                        <option value="">Pilih Prioritas</option>
                                        <option value="LOW">Low</option>
                                        <option value="MEDIUM">Medium</option>
                                        <option value="HIGH">High</option>
                                    </select>
                                    <button type="submit" name="set_priority" class="btn btn-warning btn-sm">Set</button>
                                </form>
                            <?php endif; ?>
                            
                            <?php if (in_array($row['status_tiket'], ['WAITING_PRIORITY']) && in_array($_SESSION['login'], $can_take_tickets)): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="ticket_id" value="<?php echo $row['id_ticket']; ?>">
                                    <button type="submit" name="take_ticket" class="btn btn-success btn-sm">Ambil</button>
                                </form>
                            <?php endif; ?>
                            
                            <?php if ($row['status_tiket'] == 'IN_PROGRESS' && $row['nama_it'] == $_SESSION['panggilan']): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="ticket_id" value="<?php echo $row['id_ticket']; ?>">
                                    <button type="submit" name="resolve_ticket" class="btn btn-primary btn-sm">Selesai</button>
                                </form>
                            <?php endif; ?>
                            
                        <?php else: ?>
                            <!-- Aksi untuk User -->
                            <?php if ($row['status_tiket'] == 'RESOLVED'): ?>
                                <button type="button" class="btn btn-success btn-sm" 
                                        onclick="openCloseModal(<?php echo $row['id_ticket']; ?>)">Tutup Tiket</button>
                                <form method="POST" class="d-inline ms-1">
                                    <input type="hidden" name="ticket_id" value="<?php echo $row['id_ticket']; ?>">
                                    <button type="submit" name="reopen_ticket" class="btn btn-warning btn-sm" 
                                            onclick="return confirm('Apakah masalah belum selesai? Tiket akan dibuka kembali.')">Buka Lagi</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">Status: <?php echo $row['status_tiket']; ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            
            <?php if ($no_data): ?>
                <tr>
                    <td colspan="14" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i><br>
                        Tidak ada data tiket yang ditemukan
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal untuk Read More Problem -->
<div class="modal fade" id="problemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Problem</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="problemText" style="white-space: pre-wrap;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk pilih IT Handler -->
<div class="modal fade" id="closeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tutup Tiket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="closeForm">
                <div class="modal-body">
                    <input type="hidden" name="ticket_id" id="modalTicketId" value="">
                    <div class="mb-3">
                        <label for="nama_it" class="form-label">IT Handler yang menangani:</label>
                        <select name="nama_it" id="nama_it" class="form-select" required>
                            <option value="">Pilih IT Handler</option>
                            <option value="Eko">Eko</option>
                            <option value="Usamah">Usamah</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="close_ticket_final" class="btn btn-success">Tutup Tiket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function sortTable(column) {
    var currentSort = '<?php echo $sort_by; ?>';
    var currentOrder = '<?php echo $sort_order; ?>';
    var newOrder = 'DESC';
    
    if (currentSort === column && currentOrder === 'DESC') {
        newOrder = 'ASC';
    }
    
    var url = 'main.php?page=tampil_data_tabel&sort_by=' + column + '&sort_order=' + newOrder;
    
    var filterDate = '<?php echo $filter_date; ?>';
    var filterStatus = '<?php echo $filter_status; ?>';
    var filterItHandler = '<?php echo $filter_it_handler; ?>';
    
    if (filterDate) {
        url += '&filter_date=' + filterDate;
    }
    if (filterStatus && filterStatus !== 'all') {
        url += '&filter_status=' + filterStatus;
    }
    if (filterItHandler && filterItHandler !== 'all') {
        url += '&filter_it_handler=' + filterItHandler;
    }
    
    window.location.href = url;
}

function closeTicketingTab() {
    if (window.parent && window.parent !== window) {
        window.parent.postMessage('closeTicketing', '*');
    } else if (window.opener) {
        window.close();
    } else {
        window.location.href = '/erp/';
    }
}

function showProblemDetail(button) {
    var problemText = button.getAttribute('data-problem');
    document.getElementById('problemText').textContent = problemText;
    var modal = new bootstrap.Modal(document.getElementById('problemModal'));
    modal.show();
}

function openCloseModal(ticketId) {
    document.getElementById('modalTicketId').value = ticketId;
    var modal = new bootstrap.Modal(document.getElementById('closeModal'));
    modal.show();
}

setInterval(function() {
    if (!document.hidden) {
        location.reload();
    }
}, 30000);
</script>

<style>
.badge {
    font-size: 0.75em;
}
.table th {
    white-space: nowrap;
}
.table td {
    vertical-align: middle;
}
.sortable {
    cursor: pointer;
    user-select: none;
}
.sortable:hover {
    background-color: rgba(255,255,255,0.1);
}
</style>