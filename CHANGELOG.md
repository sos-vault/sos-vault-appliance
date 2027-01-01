# Changelog

All notable changes to the sos-vault open-core appliance are recorded here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.2.9] - 2027-01-01

### Fixed
- **Self-hosted appliance: every page returned a "500 Server Error" on versions 2.2.4 to 2.2.8.** The app image for those versions was published with a leftover cache file that referred to a component the appliance doesn't include. The installer completed normally, so the problem only showed in the browser. **If you run any of these versions, upgrade to 2.2.9.** Release images are now checked by loading pages from them before they are published.

### Security
- Updated six PHP libraries to clear 11 security advisories published after 2.2.8: `egulias/email-validator` 4.0.7, `league/commonmark` 2.13.1, `masterminds/html5` 2.15.1, `nette/php-generator` 4.2.7, `openspout/openspout` 4.33.3 and `predis/predis` 3.9.0.

### Changed
- Documentation: corrected the commands for retrieving the application logs.
- Documentation: removed the Docker quickstart, which did not work. Use the `.deb` or `.rpm` package as described in the installation guide.

## [2.2.8] - 2026-12-28

### Security
- Updated the application's dependencies to clear every known security advisory, including Laravel 12.78, Symfony 7.4.27, Guzzle 7.19, Filament 4.17.7, Livewire 3.8.15, phpseclib 4.0.5 and the JWT library, plus the Vite, Axios and PostCSS build tools.

### Changed
- The frontend package is now named `sos-vault`, so rebuilding its lock file no longer changes the name.

## [2.2.7] - 2026-12-05

### Fixed
- Summary tool: the Errors section now appears for sosreports that have no `sos_strings` directory, which is most of them. Previously the section was silently left out for these reports.
- Summary tool: when only one log file contains errors, its entries are now listed under the correct file name.

### Changed
- Updated Laravel Folio to 1.4, Livewire Volt to 1.11 and the AI assistant's model client (Prism) to 0.103, plus routine updates to Spatie Laravel Permission, Predis, the GeoIP, icon and image libraries, and the Google API libraries. Livewire Volt now only loads in-page components from the application's own page directories.
- If the AI model declines to answer a question, Mil now shows the model's reply instead of a generic error.

## [2.2.6] - 2026-12-05

### Fixed
- sos Browser: opening a sosreport no longer gets stuck loading. Since 2.2.5, the response that loads the report could be sent with a mismatched compression header, which browsers rejected without showing an error. **If you run 2.2.5, upgrade to 2.2.6.**
- Summary tool: sosreports whose command output is not in the expected format no longer break the Summary page. For example, on ALT Linux the open-files command used by sos fails and records only an error message; the Summary now skips that data instead of failing.
- Summary tool: each Summary section now loads independently. If the data for one section cannot be read, that section is left out and the rest of the Summary still appears.

## [2.2.5] - 2026-12-05

### Security
- **Update promptly.** The appliance web server image moves to nginx 1.30.8 (from 1.31.2), fixing the ten vulnerabilities disclosed on 18 November 2026, including two critical, unauthenticated remote code execution flaws in HTTP/2: CVE-2026-123633 (use-after-free) and CVE-2026-123007 (memory corruption in flow control). It also fixes CVE-2026-132779 (excessive CPU use with TLS 1.3 early data). See the [nginx security advisories](https://nginx.org/en/security_advisories.html).
- The app image is rebuilt on PHP 8.4.28 (from 8.4.27), fixing 14 vulnerabilities, including possible remote code execution through the timezone cache ([CVE-2026-129496](https://github.com/php/php-src/security/advisories/GHSA-gr4f-wgx5-jpfv)) and PHP sessions ([CVE-2026-126714](https://github.com/php/php-src/security/advisories/GHSA-fm2m-fjf5-v3cp), [CVE-2026-115560](https://github.com/php/php-src/security/advisories/GHSA-658j-r8rw-q6mx)), and PHP-FPM request smuggling ([CVE-2026-129289](https://github.com/php/php-src/security/advisories/GHSA-qc49-hpvq-g2w6)) and local privilege escalation ([CVE-2026-129291](https://github.com/php/php-src/security/advisories/GHSA-jm4m-qfqx-967m)).
- Updated Laravel to 12.75.0, fixing 14 advisories, including two high-severity denial-of-service issues: a crafted JSON request body ([CVE-2026-142612](https://github.com/advisories/GHSA-8h64-cpq2-9h2g)) and extreme exponents in numeric validation ([CVE-2026-142610](https://github.com/advisories/GHSA-c25c-x5r7-2v5m)). Also fixed: validation bypasses ([CVE-2026-142611](https://github.com/advisories/GHSA-cq3g-fj94-c8p3), [CVE-2026-142641](https://github.com/advisories/GHSA-hxc4-wvjf-r59p)), cross-site scripting through Blade component attributes ([CVE-2026-142642](https://github.com/advisories/GHSA-hv67-wfqj-w9xv), [CVE-2026-142638](https://github.com/advisories/GHSA-9966-43cq-4mpr)), a mass-assignment guard bypass ([CVE-2026-142634](https://github.com/advisories/GHSA-6pxv-c29g-cc5h)) and client IP spoofing through the Host header ([CVE-2026-142635](https://github.com/advisories/GHSA-559m-v249-7qw2)).
- Updated the Symfony components, fixing 17 advisories, including a bypass of path-based access control ([CVE-2026-118516](https://symfony.com/cve-2026-118516)), generated URLs pointing to a host chosen by the client ([CVE-2026-135802](https://symfony.com/cve-2026-135802)), a bypass of path rules enforced in front of PHP ([CVE-2026-135801](https://symfony.com/cve-2026-135801)), and two ways a man in the middle could defeat the mailer's TLS protection ([CVE-2026-133751](https://symfony.com/cve-2026-133751), [CVE-2026-133755](https://symfony.com/cve-2026-133755)), plus four HTML sanitizer bypasses.
- Updated Filament to 4.17.4, fixing 19 advisories, including an action authorization bypass ([GHSA-qvqf-qc49-v7f8](https://github.com/filamentphp/filament/security/advisories/GHSA-qvqf-qc49-v7f8)), a multi-factor authentication bypass ([GHSA-jpwg-8rw9-v3jj](https://github.com/filamentphp/filament/security/advisories/GHSA-jpwg-8rw9-v3jj)), email address disclosure through malformed login input ([GHSA-55rq-957v-cqc2](https://github.com/filamentphp/filament/security/advisories/GHSA-55rq-957v-cqc2)), and several cross-site scripting issues in the rich text editor and file uploads.
- Updated `phpseclib` to 3.0.59 and `league/csv` to 9.30.1, fixing denial-of-service issues, and the gRPC client to 1.86.0, which no longer trusts compromised eMudhra intermediate certificate authorities.
- Updated `symfony/yaml` to 8.1.13, fixing [CVE-2026-123792](https://github.com/symfony/symfony/security/advisories/GHSA-hwfg-qwvh-2wfx): a single YAML document could stall the parser (a development dependency, not included in the self-hosted appliance image).

### Changed
- Release images are now always built on the newest upstream PHP and nginx base images, so upstream security fixes can't be missed because of a stale build cache.

### Fixed
- Self-hosted appliance: the local AI assistant container no longer shows as permanently unhealthy. Its health check now queries the assistant's own health endpoint.

## [2.2.4] - 2026-11-14

### Security
- **Self-hosted appliances: upgrade to 2.2.4 before installing a new or renewed license.** Licenses issued or renewed from 14 November 2026 are signed by a new, dedicated license-signing key, which appliances running 2.2.3 or earlier cannot verify. Licenses that are already installed keep working.
- The sos-vault master signing key no longer lives on the sos-vault.com servers. Licenses are signed by a separate license-signing key, so a compromised server could not be used to sign modules or installer packages.
- The installer packages can now be verified: `SHA256SUMS` is GPG-signed with the sos-vault release key, and the public key is published in this repository ([`sos-vault-signing-key.asc`](sos-vault-signing-key.asc)), not on the download server. See [`INSTALL.md`](docs/INSTALL.md) for the verification steps.
- Updated Laravel to 12.72.0, fixing [CVE-2026-128083](https://github.com/advisories/GHSA-63hm-g96r-2m2q): output from a concurrency task could forge the framework's internal result message. sos-vault does not use this feature, so it was not exploitable; updated as a precaution.
- Updated `follow-redirects` to 1.16.3, fixing [CVE-2026-116689](https://github.com/advisories/GHSA-mrwp-f3q8-3g9p): custom credential headers could follow a cross-origin redirect. A build-time tool only, never included in the application images.

### Removed
- The `sos-vault:capture-server-report` command, a leftover from an earlier licensing flow that could not run on the appliance.

### Changed
- sos-vault.com: the download pages now link the `SHA256SUMS` signature and the signing key, and show the key fingerprint (website change; no change to the appliance itself).

## [2.2.3] - 2026-10-22

### Fixed
- Self-hosted appliance: the local AI assistant no longer fails to start on new installs. An upstream llama.cpp update renamed a startup option; the appliance now pins a tested llama.cpp build (b11783) so upstream changes can't break it again.
- sos-vault.com: the installer download pages now always offer the newest `.rpm` package, even if an older one is still published (website fix; no change to the appliance itself).

### Security
- Updated the front-end build tooling: `vite` to 6.4.5, fixing `launch-editor` issues [CVE-2026-112942](https://github.com/advisories/GHSA-587h-7wmj-h5pm), [CVE-2026-112943](https://github.com/advisories/GHSA-698v-4r3x-3vcv) and [CVE-2026-112944](https://github.com/advisories/GHSA-r825-w8mm-5pxw); and `follow-redirects` to 1.16.1, fixing credential-header leaks on redirects [CVE-2026-111755](https://github.com/advisories/GHSA-8r9p-f939-6h3c) and [CVE-2026-111756](https://github.com/advisories/GHSA-q3jh-wrc6-jgq8). These are build-time tools only and were never included in the application images.

## [2.2.2] - 2026-10-22

### Security
- The app image is rebuilt on PHP 8.4.27 (from 8.4.26), fixing two critical, unauthenticated remote code execution vulnerabilities in PHP's request handling: [CVE-2026-109618](https://github.com/php/php-src/security/advisories/GHSA-w8hw-w9fx-j79w) (out-of-memory state corruption) and [CVE-2026-109619](https://github.com/php/php-src/security/advisories/GHSA-6wmf-4rv5-p3rp) (stale global state). Update promptly.
- Updated Filament to 4.13.3, fixing [CVE-2026-104181](https://github.com/advisories/GHSA-7m6h-rg42-m449): multi-factor authentication management actions did not require password re-authentication.
- Updated `symfony/yaml` to 8.1.9, fixing [CVE-2026-109413](https://symfony.com/cve-2026-109413): a deeply nested YAML document could crash the PHP process (a development dependency, not included in the self-hosted appliance image).
- Turning off two-factor authentication now requires a current authenticator code or an unused recovery code, so a hijacked session alone can no longer remove it.
- The two-factor sign-in challenge and the disable form now allow 5 wrong codes per minute per user, blocking code guessing.

## [2.2.1] - 2026-10-06

### Security
- Patched `league/commonmark` (DisallowedRawHtml bypass; GitHub-flavored-markdown table quadratic-time denial of service) and `phpseclib/phpseclib` (CVE-2026-84308, non-constant-time X25519 key exchange).
- Removed a stray, unused `npm` package-manager dependency that pulled in several vulnerable transitive packages.
- Updated `postcss-selector-parser` and other front-end build dependencies flagged by our npm security audit.

## [2.2.0] - 2026-09-16

### Added
- **Alerts** — vault-wide alert rules (file-pattern match, metric threshold, or reference-case diff) evaluated automatically on every new sosreport upload, with in-app, email, and event-log/SIEM delivery on every install (Slack delivery requires a license).
- **Compliance & Exposure Engine** — every uploaded sosreport is automatically assessed against CIS, STIG, and Docker Bench benchmarks, plus a network/software/identity/systemd exposure check, no configuration required. Free on every plan and appliance install.

### Security
- Hardened nginx TLS and security headers: HSTS, a staged Content-Security-Policy, and a www → bare-domain redirect.
- Updated dependencies flagged by our Composer security audit.

## [2.1.2] - 2026-08-30

### Fixed
- sosreport uploads whose filename can't be reliably parsed are now rejected with a clear error instead of being silently accepted — this fix shipped to sos-vault SaaS in 2.1.1 and is now fully in sync on the self-hosted appliance. No other functional changes.

## [2.1.1] - 2026-08-19

### Added
- **View Fleet** — a fleet-wide view that groups your sosreports by host, so you can see each machine's upload history at a glance and drill into any host's timeline.

### Fixed
- AI provider, ServiceNow (ITSM), and AWS credentials configured in Manage Settings are now encrypted at rest.
- Updated dependencies flagged by our Composer security audit.
- sosreport uploads whose filename can't be reliably parsed are now rejected with a clear error instead of being silently accepted.

## [2.1.0] - 2026-07-15

### Added
- Initial open-core release of the sos-vault self-hosted appliance under AGPLv3.
- Open-core baseline: single admin user, plain vault directory (default `/vault`), free forever, no telemetry.
- Hardware-bound licensing for the paid tier. Licenses are GPG-signed by the SaaS license-issuer key and validated against the live host's machine tokens (machine-id, baseboard serial, CPU id) so a `.lic` file cannot be transferred between machines.
- Filament admin gates: Groups CRUD, Modules install page, Event Log, Create User action, and several Manage Settings sections (Authentication, AI Assistant, Appliance Vaults, ServiceNow / ITSM) hide when no license is installed.
- Disk Manager: a single vault-directory input (default `/vault`) on every install. sos-vault stores its vaults in a plain directory (default `/vault`).
- "Generate License Request" action on the Manage License page produces a small encrypted sosreport bound to the host's machine tokens, ready for upload to sos-vault.com for license purchase.
- Time-based one-time-password (TOTP) two-factor authentication, enrolled at first sign-in and mandatory for admin accounts. Offline — no external service required.
- File Viewer renders the sosreport's own `sos_reports/sos.html` index as a live, navigable page: every collected file becomes a working in-app link instead of dead on-disk text.
- Mil AI assistant: a bundled local model for general help, with optional OpenAI or Anthropic cloud providers (configured in Manage Settings) for full sosreport analysis. See [`docs/AI_ASSISTANT.md`](docs/AI_ASSISTANT.md).
- Translations for the licensing surfaces in English, Spanish, Japanese, and German.
- Daily `sos-vault:check-license-expiry` scheduled command that emits a single `LICENSE_EXPIRED` event per newly expired license.
- `BlockUnlicensedNonAdmin` middleware logs out non-admin users and redirects them to the login screen when the license expires; the admin can still sign in to renew.
- `publish-opencore` GitHub Actions workflow that mirrors the appliance branch to the public open-core repository minus the SaaS-only paths listed in `scripts/opencore-deny-list.txt`.

### Notes

This is the first publicly-released version. Earlier development happened in a private monorepo; the in-monorepo history is not reproduced here.

[Unreleased]: https://github.com/sos-vault/sos-vault-appliance/compare/v2.2.0...main
[2.2.0]: https://github.com/sos-vault/sos-vault-appliance/compare/v2.1.2...v2.2.0
[2.1.2]: https://github.com/sos-vault/sos-vault-appliance/compare/v2.1.1...v2.1.2
[2.1.1]: https://github.com/sos-vault/sos-vault-appliance/compare/v2.1.0...v2.1.1
[2.1.0]: https://github.com/sos-vault/sos-vault-appliance/releases/tag/v2.1.0
