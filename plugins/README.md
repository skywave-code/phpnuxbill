# Skywave PHPNuxBill Extensions

This directory keeps optional extensions separate from the PHPNuxBill core. These are not automatically installed or enabled.

## Data Usage — MikroTik PPPoE and Hotspot

- Upstream project: https://github.com/mhmd3010/datausage
- Upstream version: 1.1.3
- License: MIT
- Declared PHP requirement: PHP 8.2+
- Features: live router/session status, traffic monitoring, session history and usage reports.

### Installation notes

The upstream project is maintained in its own repository. Review its README and LICENSE before installation. Back up the billing application and database, then test the plugin on a staging copy before deploying it to production. Confirm the PHP version and RouterOS API connectivity first.

The plugin has not yet been tested against this repository's PHPNuxBill version or Skywave's live router configuration, so it is listed here as an optional upstream dependency rather than bundled into the application.

## Other free extensions

Additional Marketplace extensions will be listed here only after their redistribution licenses, dependencies and compatibility have been checked.

## Security

Never commit MikroTik passwords, API credentials, webhook tokens, customer information, payment secrets or production configuration files to this repository.
