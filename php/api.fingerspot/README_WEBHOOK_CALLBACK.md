# Webhook Callback System - Documentation

## Overview
Sistem tracking real-time status upload user ke mesin Fingerspot dengan webhook callback.

## Architecture Flow

```
1. Upload Excel → upload_users.php
2. Generate unique trans_id
3. Save to t_user_upload (status: pending)
4. Send API request to Fingerspot
5. Fingerspot mesin proses → kirim callback ke store.php
6. store.php update status di t_user_upload
7. Monitor di status_upload.php (auto-refresh)
```

## Files Updated/Created

### 1. Database Schema
**File:** `database/t_user_upload.sql`

```sql
CREATE TABLE t_user_upload (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trans_id VARCHAR(50) UNIQUE,
    cloud_id VARCHAR(100),
    pin VARCHAR(20),
    name VARCHAR(100),
    status VARCHAR(20) DEFAULT 'pending',
    status_code VARCHAR(2),
    error_message TEXT,
    sent_at DATETIME,
    callback_at DATETIME,
    ...
);
```

**Status Values:**
- `pending` - Menunggu callback dari mesin
- `success` - Berhasil ditambahkan (status_code=1)
- `failed` - Gagal ditambahkan (status_code=2)
- `timeout` - Tidak ada callback > 5 menit

### 2. upload_users.php (Updated)
**Changes:**
- Generate unique trans_id: `uniqid('USER_', true)`
- Save to tracking table sebelum kirim API
- Include trans_id in API request

### 3. store.php (Updated)
**Changes:**
- Detect `set_userinfo` callback type
- Parse `trans_id` dan `status` dari callback
- Update t_user_upload table:
  - Set status: success/failed
  - Set status_code: 1/2
  - Set callback_at: NOW()
  - Set error_message if failed

**Webhook Callback Format:**
```json
{
  "type": "set_userinfo",
  "cloud_id": "XXXXXX",
  "trans_id": "USER_123456",
  "data": {
    "status": "1"
  }
}
```

**Status Codes:**
- `1` = Success (user info berhasil ditambahkan)
- `2` = Failed (user info gagal ditambahkan)

### 4. status_upload.php (New)
**Features:**
- Dashboard summary (24h stats)
- Real-time status monitoring
- Auto-refresh every 10 seconds
- Filter by status & cloud_id
- Color-coded status badges
- Auto-mark timeout (>5 min)

**URL:**
```
https://drc.simcmbonline.com/erp/php/api.fingerspot/status_upload.php
```

## Usage Flow

### Step 1: Upload Users
1. Buka `upload_users.php`
2. Upload Excel file
3. Sistem generate trans_id per user
4. Sistem save ke tracking table
5. Sistem kirim ke Fingerspot API

### Step 2: Monitor Status
1. Buka `status_upload.php`
2. Lihat dashboard summary
3. Monitor status real-time:
   - 🟠 PENDING - Menunggu callback
   - 🟢 SUCCESS - Berhasil
   - 🔴 FAILED - Gagal
   - ⚪ TIMEOUT - Tidak ada respon

### Step 3: Check Details
- Lihat callback_at untuk timestamp konfirmasi
- Lihat error_message jika failed
- Filter by status/cloud_id untuk review spesifik

## Webhook Configuration

### Fingerspot Developer Portal
1. Login ke https://developer.fingerspot.io
2. Pilih mesin absensi
3. Set Webhook URL:
   ```
   https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php
   ```
4. Enable webhook untuk event: `set_userinfo`

### Testing Webhook
```bash
# Test webhook manually
curl -X POST https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php \
  -H "Content-Type: application/json" \
  -d '{
    "type":"set_userinfo",
    "cloud_id":"TEST123",
    "trans_id":"USER_123456",
    "data":{"status":"1"}
  }'
```

## Status Tracking Logic

### Auto-Timeout Detection
File: `status_upload.php` (line ~30)
```php
// Mark as timeout if no callback after 5 minutes
UPDATE t_user_upload 
SET status='timeout', error_message='No callback from device after 5 minutes'
WHERE status='pending' AND sent_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)
```

### Callback Processing
File: `store.php` (line ~20)
```php
if($type == 'set_userinfo' && isset($decoded_data['trans_id'])){
    $trans_id = $decoded_data['trans_id'];
    $status_code = $decoded_data['data']['status'];
    
    if($status_code == '1'){
        $status = 'success';
    } else {
        $status = 'failed';
        $error = 'Mesin gagal menambahkan user';
    }
    
    UPDATE t_user_upload SET status, status_code, callback_at, error_message
    WHERE trans_id = $trans_id;
}
```

## Troubleshooting

### Issue: Status tetap PENDING
**Causes:**
1. Webhook URL tidak di-set di Fingerspot portal
2. Webhook URL salah
3. Mesin offline/tidak terhubung internet
4. Firewall block incoming webhook

**Solution:**
1. Verify webhook URL di Fingerspot portal
2. Test webhook dengan curl
3. Check mesin status online
4. Check server firewall allow port 80/443

### Issue: Semua status TIMEOUT
**Causes:**
1. Mesin tidak kirim callback
2. Trans_id tidak match
3. Webhook tidak terima request

**Solution:**
1. Check `t_log` table untuk webhook log
2. Verify trans_id format consistent
3. Enable PHP error log di store.php

### Issue: Status FAILED
**Causes:**
1. PIN sudah ada di mesin (duplicate)
2. Invalid privilege value
3. Mesin memory penuh
4. Invalid RFID format

**Solution:**
1. Check error_message column
2. Review original_data di t_log
3. Verify data sebelum upload

## Database Queries

### Check Upload Statistics
```sql
SELECT 
    status, 
    COUNT(*) as count,
    DATE(sent_at) as date
FROM t_user_upload
WHERE sent_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY status, DATE(sent_at)
ORDER BY date DESC;
```

### Find Timeout Records
```sql
SELECT * FROM t_user_upload
WHERE status = 'timeout'
ORDER BY sent_at DESC
LIMIT 50;
```

### Match Upload with Callback
```sql
SELECT 
    u.*,
    l.created_at as webhook_received_at,
    l.original_data as webhook_data
FROM t_user_upload u
LEFT JOIN t_log l ON l.original_data LIKE CONCAT('%', u.trans_id, '%')
WHERE u.sent_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
ORDER BY u.sent_at DESC;
```

## Performance Notes

### Auto-Refresh
- Page auto-refresh: 10 seconds
- Dapat diubah di `<meta http-equiv="refresh" content="10">`
- Untuk production besar, pertimbangkan AJAX refresh

### Query Optimization
- Index on: trans_id, cloud_id, status
- LIMIT 100 records default
- Filter by date (24h default)

### Scalability
- Current: Handle ~1000 uploads/day
- For higher volume: Consider queue system
- Implement batch callback processing

## Security Considerations

1. **Webhook Validation**
   - TODO: Add signature verification
   - TODO: Validate source IP

2. **SQL Injection**
   - ✓ Using mysqli_real_escape_string
   - ✓ Prepared statements where possible

3. **Access Control**
   - TODO: Add authentication to status_upload.php
   - TODO: Role-based access

## Next Steps

1. Add email notification for failed uploads
2. Add retry mechanism for timeout
3. Add webhook signature validation
4. Add export to Excel for status report
5. Add delete/cleanup old records (>30 days)

---
Updated: 2025-06-26
Version: 2.0
