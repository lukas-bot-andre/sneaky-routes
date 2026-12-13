# Security Policy

## Supported versions

Only the latest release on the `main` branch receives security fixes.

## Reporting a vulnerability

Please do not open public issues for security problems. Use
[GitHub private vulnerability reporting](https://github.com/lukas-bot-andre/sneaky-routes/security/advisories/new)
instead and give us a few days to respond.

## Scope notes

- The MOTIS base URL set on the settings page is user-controlled input that
  is used for outbound requests. Private and loopback addresses are rejected
  by default; `MOTIS_ALLOW_PRIVATE_BASE_URLS=true` re-enables them for local
  setups.
- The check works on the literal host name/address. Host names resolving to
  private addresses (DNS rebinding) are out of scope — do not expose the
  settings page to untrusted users without additional network-level controls.
- The app stores no personal data beyond the session cookie.
