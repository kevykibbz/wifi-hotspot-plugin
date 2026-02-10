# Advanced Hotspot System for PHPNuxBill

A comprehensive WiFi hotspot management plugin for [PHPNuxBill](https://github.com/hotspotbilling/phpnuxbill/) — the open-source Mikrotik billing system. Manage hotspot payments, voucher codes, token access, and customer billing all from one dashboard.

---

## Features

- **Hotspot Dashboard** — Real-time overview of payments, active users, and revenue stats
- **Voucher Code Generator** — Create, print, and manage WiFi voucher codes per router
- **Token-Based Access** — Issue and track hotspot tokens with activity logging
- **Payment Gateway Integration** — Supports multiple payment gateways for customer self-service purchases
- **Mikrotik Integration** — Direct API communication with Mikrotik routers via RouterOS API
- **Auto Login** — Optional automatic login after successful payment
- **SMS/Messaging** — Send voucher codes and login details via SMS or messaging platforms
- **Custom Voucher Templates** — Fully customizable voucher print layouts with QR codes
- **Multi-Router Support** — Manage vouchers and payments across multiple Mikrotik routers
- **Cron Job Support** — Automated background tasks for payment cleanup and maintenance
- **Role-Based Access** — SuperAdmin, Admin, and Sales roles with appropriate permissions

---

## Requirements

- **PHPNuxBill** — Latest version installed and running
- **PHP** >= 8.2
- **MySQL** / MariaDB
- **Mikrotik RouterOS** with API enabled (default port 8728)
- **CURL** PHP extension enabled
- **OpenSSL** PHP extension enabled

---

## Installation

### Step 1: Upload Plugin Files

Copy the plugin files to your PHPNuxBill installation:

```
your-phpnuxbill/
└── system/
    └── plugin/
        ├── hotspot_voucher.php              ← Main plugin file
        └── hotspot_voucher/                 ← Plugin resources folder
            ├── hotspot_token.php
            ├── minimal_host.php
            └── ui/
                ├── hotspot_config.tpl
                ├── hotspot_overview.tpl
                ├── hotspot_pay.tpl
                ├── hotspot_tokens.tpl
                ├── hotspot_tokens_details.tpl
                ├── hotspot_verify.tpl
                └── hotspot_voucher.tpl
```

**Important:** `hotspot_voucher.php` must be placed directly inside `system/plugin/` (not inside a subfolder). The `hotspot_voucher/` directory goes alongside it at the same level.

### Step 2: Set Permissions

Ensure the following directory is writable by the web server:

```bash
chmod 755 system/uploads
```

### Step 3: Run Installation Wizard

1. Log in to your PHPNuxBill admin panel
2. Click **Hotspot** in the side menu
3. The Installation Wizard will appear automatically
4. Verify system requirements are met (green checkmarks)
5. Accept the Terms & Conditions
6. Click **Install Now**
7. Done! The plugin will create all necessary database tables and redirect you to the dashboard

---

## Plugin Structure

| File | Description |
|---|---|
| `hotspot_voucher.php` | Main plugin — dashboard, payments, config, voucher management, installation |
| `hotspot_voucher/hotspot_token.php` | Token-based access management module |
| `hotspot_voucher/minimal_host.php` | Minimal host utilities |
| `hotspot_voucher/ui/*.tpl` | Smarty template files for all UI pages |

---

## Database Tables

The plugin automatically creates these tables during installation:

| Table | Purpose |
|---|---|
| `tbl_hotspot_payments` | Payment transaction records |
| `tbl_hotspot_vouchers` | Generated voucher codes and their status |
| `tbl_hotspot_tokens` | Token-based access records |
| `tbl_hotspot_token_activity_logs` | Token usage and activity tracking |

---

## Configuration

After installation, go to **Hotspot System Settings** to configure:

- **Voucher Mode** — Enable/disable voucher-based access
- **Payment Type** — Select active payment gateways
- **SMS/Messaging** — Configure notification delivery for voucher codes
- **Auto Login** — Enable automatic login after payment
- **Redirect URL** — Set post-login redirect destination
- **Custom Templates** — Design your voucher print layout
- **Pending Cleanup** — Auto-clear stale pending transactions

---

## Mikrotik Setup

Ensure your Mikrotik router is configured for API access:

1. Enable the API service: `/ip service enable api`
2. Default API port: **8728**
3. Create an API user with appropriate permissions
4. Add the router in PHPNuxBill's router settings
5. Ensure the PHPNuxBill server can reach the router's API port

---

## Uninstallation

To completely remove the plugin:

1. Delete `system/plugin/hotspot_voucher.php`
2. Delete the `system/plugin/hotspot_voucher/` directory
3. Delete `system/uploads/hotspot/` directory
4. Optionally drop the database tables:
   ```sql
   DROP TABLE IF EXISTS tbl_hotspot_payments, tbl_hotspot_vouchers, tbl_hotspot_tokens, tbl_hotspot_token_activity_logs;
   DELETE FROM tbl_appconfig WHERE setting LIKE 'hotspot_%';
   ```

---

## Troubleshooting

| Issue | Solution |
|---|---|
| **Hotspot menu not showing** | Ensure `hotspot_voucher.php` is in `system/plugin/` (root level, not a subfolder) |
| **Template not found error** | Verify `hotspot_voucher/ui/` folder exists with all `.tpl` files |
| **Mikrotik connection failed** | Check API port (8728), credentials, and network connectivity |
| **Permission denied** | Set `chmod 755` on `system/uploads` directory |
| **Blank page after install** | Check PHP error logs; ensure PHP >= 8.2 and required extensions are enabled |

---

## Version

- **Plugin Version:** 3.7
- **Compatible With:** PHPNuxBill (latest)
- **PHP Required:** >= 8.2

---

## Credits

Built for PHPNuxBill — the open-source PHP Mikrotik Billing system.

---

## License

This plugin is provided as-is for use with PHPNuxBill installations.
