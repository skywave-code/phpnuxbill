# Skywave PHPNuxBill Extensions

Optional third-party extensions are kept separate from the PHPNuxBill core.

## Data Usage — MikroTik PPPoE and Hotspot

The complete upstream source for Data Usage v1.1.3 is stored in `plugins/dataUsage/`.

- Upstream: https://github.com/mhmd3010/datausage
- License: MIT (the upstream LICENSE file is included)
- Declared PHP requirement: PHP 8.2+
- Features: live PPPoE/Hotspot session and traffic monitoring, session history, daily usage reports and router tools.

### Important compatibility and installation notes

This copy is a source archive only. It has not been installed, activated, PHP-linted or tested against Skywave's PHPNuxBill checkout, PHP runtime, database or MikroTik routers. The upstream manifest declares PHP 8.2 or newer. Check your server's PHP version before installation.

For a production install, back up the billing application and database, review the upstream README, and test on a staging copy first. The plugin's own README describes copying its plugin folder into `system/plugin/`; follow the current PHPNuxBill plugin loader's packaging/layout requirements when installing. Do not simply copy this archive folder into the live application without checking the path.

## Security

Never commit MikroTik passwords, API credentials, webhook tokens, customer data, payment secrets or production configuration to this repository.
