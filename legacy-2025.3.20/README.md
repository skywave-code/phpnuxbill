# Data Usage — PHPNuxBill 2025.3.20 compatibility package

This package adapts the upstream Data Usage plugin (v1.1.3) to the **legacy single-file plugin loader** used by PHPNuxBill 2025.3.20.

## Why this layout

PHPNuxBill 2025.3.20 loads PHP files directly from `system/plugin/*.php`. It does not load the later folder-plugin manifest layout. This package therefore places the entry point at `system/plugin/dataUsage.php` and templates under `system/plugin/ui/data_usage/`.

The PHP entry point has one compatibility adjustment: template fetches use Smarty's `plugin:` namespace, which PHPNuxBill registers for `system/plugin/ui/`.

## Install paths

Copy the contents of this package into the matching locations in your PHPNuxBill installation:

- `system/plugin/dataUsage.php` → `<PHPNuxBill>/system/plugin/dataUsage.php`
- `system/plugin/ui/data_usage/*.tpl` → `<PHPNuxBill>/system/plugin/ui/data_usage/`
- `system/cron/data_usage_sync.php` → `<PHPNuxBill>/system/cron/data_usage_sync.php`

Do not copy the `cron/data_usage_sync.php` file into `system/plugin/`; it is a CLI script, not an auto-loaded plugin.

## Before enabling on a live ISP

1. Back up your PHPNuxBill files and database.
2. Confirm PHP 8.2+ and the PEAR2 RouterOS library are available.
3. Install first on a staging copy and check PHP syntax.
4. Open the Data Usage menu and verify router API credentials and permissions.
5. Test on one MikroTik router before deploying scripts/pollers to other routers.
6. Review webhook access and set a strong `data_usage_webhook_token` before enabling external webhook collection.
7. Check your database engine/version. The plugin catches optional `ALTER TABLE ... IF NOT EXISTS` failures, but index upgrades may be skipped on engines that do not support that syntax.

## Important limitations

- This is a compatibility packaging change, **not a completed runtime certification**.
- It has not been exercised against your production database or MikroTik routers.
- The plugin's router setup can write profile scripts and schedulers to MikroTik. Review the generated commands before applying them.
- The upstream plugin's PHP 8.2 requirement still applies.
- The upstream source and MIT licence are retained in `plugins/dataUsage/`.

Upstream: https://github.com/mhmd3010/datausage
