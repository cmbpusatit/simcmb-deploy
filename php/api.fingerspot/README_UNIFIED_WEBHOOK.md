# Unified Webhook Endpoint - Documentation

## Overview
Satu endpoint webhook (`store.php`) untuk handle SEMUA tipe callback dari Fingerspot.

## Webhook URL (Single)
```
https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php
```

## Supported Event Types

### 1. Realtime Attendance Log
**Event Type:** `realtime`

**Callback Format:**
```json
{
  "type": "realtime",
  "cloud_id": "DEVICE123",
  "data": {
    "sn": "ABC123456",
    "pin": "001",
    "name": "John Doe",
    "time": "2024-01-01 10:00:00",
    "status": "0",
    "state": "1"
  }
}
```

**Processing:**
- Insert ke `t_attendance` table
- Duplikat handling via UNIQUE KEY (cloud_id, pin, datetime)
- View realtime di `attendance.php`

**Status Codes:**
- `0` = Check In
- `1` = Check Out
- `2` = Break Out
- `3` = Break In
- `4` = Overtime In
- `5` = Overtime Out

**State Codes (Verification Method):**
- `0` = Password
- `1` = Fingerprint
- `2` = RFID/Card
- `3` = Face Recognition
- `4` = Vein

---

### 2. Set Userinfo Callback
**Event Type:** `set_userinfo`

**Callback Format:**
```json
{
  "type": "set_userinfo",
  "cloud_id": "DEVICE123",
  "trans_id": "USER_123456789",
  "data": {
    "status": "1"
  }
}
```

**Processing:**
- Update `t_user_upload` table
- Match by `trans_id`
- Update status: success/failed
- View status di `status_upload.php`

**Status Codes:**
- `1` = Success (user ditambahkan ke mesin)
- `2` = Failed (user gagal ditambahkan)

---

### 3. Get Userinfo Callback
**Event Type:** `get_userinfo`

**Callback Format:**
```json
{
  "type": "get_userinfo",
  "cloud_id": "DEVICE123",
  "data": {
    "pin": "001",
    "name": "John Doe",
    "privilege": "1",
    "password": "1234",
    "rfid": "ABC123",
    "template": "..."
  }
}
```

**Processing:**
- Currently logged only
- Can be extended to sync user data

---

### 4. Delete Userinfo Callback
**Event Type:** `delete_userinfo`

**Callback Format:**
```json
{
  "type": "delete_userinfo",
  "cloud_id": "DEVICE123",
  "trans_id": "DEL_123456",
  "data": {
    "status": "1"
  }
}
```

**Processing:**
- Currently logged only
- Can be extended to track deletion status

---

## Architecture

```
Fingerspot Device
      ↓
   (Event occurs)
      ↓
Fingerspot Cloud
      ↓
   (Webhook POST)
      ↓
store.php (Unified Handler)
      ├─→ Log to t_log (all events)
      ├─→ if type=realtime → t_attendance
      ├─→ if type=set_userinfo → t_user_upload
      ├─→ if type=get_userinfo → (log only)
      └─→ if type=delete_userinfo → (log only)
```

## Configuration

### Fingerspot Developer Portal
1. Login: https://developer.fingerspot.io
2. Select Device/Cloud ID
3. Set **ONE** Webhook URL:
   ```
   https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php
   ```
4. Enable ALL event types:
   - ✓ Realtime Attendance
   - ✓ Set Userinfo
   - ✓ Get Userinfo
   - ✓ Delete Userinfo

## Database Tables

### t_log (All Events)
```sql
CREATE TABLE t_log (
    cloud_id VARCHAR(32),
    type VARCHAR(32),
    created_at TIMESTAMP,
    original_data LONGTEXT,
    PRIMARY KEY (cloud_id, type, created_at)
);
```

### t_attendance (Attendance Events)
```sql
CREATE TABLE t_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cloud_id VARCHAR(100),
    sn VARCHAR(50),
    pin VARCHAR(20),
    name VARCHAR(100),
    datetime DATETIME,
    status VARCHAR(10),
    state VARCHAR(10),
    created_at DATETIME,
    UNIQUE KEY (cloud_id, pin, datetime)
);
```

### t_user_upload (Set Userinfo Events)
```sql
CREATE TABLE t_user_upload (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trans_id VARCHAR(50) UNIQUE,
    cloud_id VARCHAR(100),
    pin VARCHAR(20),
    name VARCHAR(100),
    status VARCHAR(20) DEFAULT 'pending',
    sent_at DATETIME,
    callback_at DATETIME
);
```

## Pages & URLs

### 1. Upload Users
**URL:** `upload_users.php`
**Purpose:** Batch upload user dari Excel ke mesin

### 2. Upload Status Monitor
**URL:** `status_upload.php`
**Purpose:** Monitor status upload user (pending/success/failed)

### 3. Attendance Log
**URL:** `attendance.php`
**Purpose:** View realtime attendance log

### 4. All Webhook Logs
**URL:** `log.php`
**Purpose:** View semua webhook events (raw log)

### 5. Webhook Endpoint
**URL:** `store.php`
**Purpose:** Receive callbacks dari Fingerspot

## Testing

### Test Attendance Webhook
```bash
curl -X POST https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php \
  -H "Content-Type: application/json" \
  -d '{
    "type":"realtime",
    "cloud_id":"TEST123",
    "data":{
      "sn":"ABC123",
      "pin":"001",
      "name":"John Doe",
      "time":"2024-01-01 10:00:00",
      "status":"0",
      "state":"1"
    }
  }'
```

### Test Set Userinfo Webhook
```bash
curl -X POST https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php \
  -H "Content-Type: application/json" \
  -d '{
    "type":"set_userinfo",
    "cloud_id":"TEST123",
    "trans_id":"USER_123",
    "data":{"status":"1"}
  }'
```

## Troubleshooting

### Issue: Webhook tidak terima data
**Check:**
1. Verify webhook URL di Fingerspot portal
2. Check server firewall allow port 80/443
3. Check PHP error log: `/var/log/php-fpm/error.log`
4. Test dengan curl manual

### Issue: Data attendance tidak masuk
**Check:**
1. Query: `SELECT * FROM t_log WHERE type='realtime' ORDER BY created_at DESC LIMIT 10`
2. Check duplikat: UNIQUE KEY violation di t_attendance
3. Verify datetime format valid

### Issue: Set userinfo status tidak update
**Check:**
1. Verify trans_id match
2. Query: `SELECT * FROM t_user_upload WHERE trans_id='USER_xxx'`
3. Query: `SELECT * FROM t_log WHERE type='set_userinfo' AND original_data LIKE '%USER_xxx%'`

## Monitoring Queries

### Check Webhook Activity (Last 1 Hour)
```sql
SELECT 
    type, 
    COUNT(*) as count,
    MAX(created_at) as last_received
FROM t_log
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
GROUP BY type;
```

### Check Attendance Today
```sql
SELECT 
    COUNT(*) as total,
    COUNT(DISTINCT pin) as unique_users
FROM t_attendance
WHERE DATE(datetime) = CURDATE();
```

### Check Upload Status
```sql
SELECT 
    status,
    COUNT(*) as count
FROM t_user_upload
WHERE sent_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
GROUP BY status;
```

## Benefits of Unified Endpoint

✅ **Single Configuration**
- Hanya 1 webhook URL di Fingerspot portal
- Mudah manage & maintain

✅ **Centralized Logging**
- Semua events logged di t_log
- Easy debugging & audit trail

✅ **Scalable**
- Mudah tambah handler untuk event type baru
- Consistent error handling

✅ **Efficient**
- Shared database connection
- Single entry point untuk monitoring

## Next Steps

1. ✅ Realtime attendance working
2. ✅ Set userinfo callback working
3. ⏳ Implement get_userinfo handler
4. ⏳ Implement delete_userinfo handler
5. ⏳ Add webhook authentication/signature validation
6. ⏳ Add rate limiting
7. ⏳ Add email notification for critical events

---
Created: 2025-06-26
Version: 3.0 - Unified Webhook
