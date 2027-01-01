<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ChangelogsTableSeeder extends Seeder
{
    /**
     * Product release notes shown on the /changelog page. These are the
     * canonical sos-vault entries (not the Wave boilerplate) and are seeded on
     * both SaaS (DatabaseSeeder) and the appliance (ApplianceAdminSeeder), which
     * boots from a clean DB. No PII — pure product content.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('changelogs')->delete();

        \DB::table('changelogs')->insert([
            [
                'id' => 1,
                'title' => 'sos-vault 1.0.0 Released',
                'description' => 'We have just released the first official version of sos-vault. Click here to learn more!',
                'body' => '<p>sos-vault is a secure sos-report management system and analysis tool for uploading, storing, unpacking, browsing, and analysing Linux sos reports. It is designed for Linux administrators, support engineers, SREs, and DevOps teams. </p>
<p>Make sure to stay up-to-date on our latest releases as we will be releasing many more features down the road :)</p>
<p>Thanks!.</p>',
                'created_at' => '2025-04-05 23:19:00',
                'updated_at' => '2025-04-05 00:38:02',
            ],
            [
                'id' => 2,
                'title' => 'sos-vault 2.0.0 Released',
                'description' => "sos-vault V2 has been released.\nwith a more robust, responsive and powerful interface. Be sure to read up on what's new!",
                'body' => '<p>This new version of sos-vault includes new powerful analysis tools:</p><ul><li>Complete user interface re-design for a more robust, responsive and powerful interaction</li><li>New file viewer with more functionality</li><li>New sos-report Compare tool</li><li>New file Compare tool</li><li>New file-lists functionality</li><li>A new issue report writer engine</li><li>Much more fetures for you to discover</li></ul><p>Also be sure to check some new atricles we wrote for you so you can take full advantage of all the sos-report and sos-vault features and tools <a target="_blank" class="fi-color-secondary" href="/blog">here</a></p>',
                'created_at' => '2026-04-15 23:19:00',
                'updated_at' => '2026-04-15 00:38:02',
            ],
            [
                'id' => 3,
                'title' => 'sos-vault 2.1.0 — Self-Hosted Edition',
                'description' => "Run sos-vault entirely on your own hardware.\nThe new Self-Hosted appliance is open core, air-gap friendly, and licensed per machine.",
                'body' => '<p>sos-vault is now available as a fully self-hosted appliance you install on your own infrastructure — nothing leaves your network.</p><ul><li><strong>Open core</strong> — the complete source tree is published under AGPLv3; a free single-admin baseline works forever, with multi-user, groups, modules, ITSM, encrypted vaults, and the event log unlocked by a per-machine license</li><li><strong>Air-gap ready</strong> — the full sosreport import, decrypt, browse, and analysis pipeline runs offline; licensing is verified locally with no phone-home</li><li><strong>Local AI Assistant</strong> — a bundled on-appliance model answers product, <code>sos</code>, and Linux questions without sending data to any third party</li><li><strong>Customer Portal</strong> — request and purchase per-machine licenses, then download and install the signed <code>.lic</code> on your appliance</li></ul><p>Read the setup, administration, and architecture guides <a target="_blank" class="fi-color-secondary" href="/blog">here</a>.</p>',
                'created_at' => '2026-07-15 12:00:00',
                'updated_at' => '2026-07-15 12:00:00',
            ],
            [
                'id' => 4,
                'title' => 'sos-vault 2.1.1 Released',
                'description' => "New: View Fleet lets you track every host across your uploaded sosreports.\nPlus a handful of security and reliability fixes.",
                'body' => '<p><strong>New feature</strong></p><ul><li><strong>View Fleet</strong> — a new fleet-wide view that groups your sosreports by host, so you can see each machine\'s upload history at a glance and drill into any host\'s timeline</li></ul><p><strong>Bug fixes</strong></p><ul><li>AI provider, ServiceNow (ITSM), and AWS credentials configured in Manage Settings are now encrypted at rest</li><li>Updated dependencies flagged by our Composer security audit</li><li>sosreport uploads whose filename can\'t be reliably parsed are now rejected with a clear error instead of being silently accepted</li><li>Documentation updates</li></ul>',
                'created_at' => '2026-08-19 12:00:00',
                'updated_at' => '2026-08-19 12:00:00',
            ],
            [
                'id' => 5,
                'title' => 'sos-vault 2.1.2 Released',
                'description' => 'A small reliability release: the self-hosted appliance now carries the sosreport filename-validation fix already shipped to SaaS in 2.1.1.',
                'body' => '<p><strong>Bug fix</strong></p><ul><li>sosreport uploads whose filename can\'t be reliably parsed are now rejected with a clear error instead of being silently accepted — this fix shipped to sos-vault SaaS in 2.1.1 and is now fully in sync on the self-hosted appliance. No other functional changes.</li></ul>',
                'created_at' => '2026-08-30 12:00:00',
                'updated_at' => '2026-08-30 12:00:00',
            ],
            [
                'id' => 6,
                'title' => 'sos-vault 2.2.0 Released',
                'description' => "New: Alerts and a Compliance & Exposure Engine.\nPlus nginx and dependency security updates.",
                'body' => '<p><strong>New features</strong></p><ul><li><strong>Alerts</strong> — vault-wide alert rules (file-pattern match, metric threshold, or reference-case diff) evaluated automatically on every new sosreport upload, with in-app, email, and event-log/SIEM delivery on every install (Slack delivery requires a license)</li><li><strong>Compliance & Exposure Engine</strong> — every uploaded sosreport is automatically assessed against CIS, STIG, and Docker Bench benchmarks, plus a network/software/identity/systemd exposure check, no configuration required. Free on every plan and appliance install</li></ul><p><strong>Security</strong></p><ul><li>Hardened nginx TLS and security headers: HSTS, a staged Content-Security-Policy, and a www → bare-domain redirect</li><li>Updated dependencies flagged by our Composer security audit</li></ul>',
                'created_at' => '2026-09-16 12:00:00',
                'updated_at' => '2026-09-16 12:00:00',
            ],
            [
                'id' => 7,
                'title' => 'sos-vault 2.2.1 Released',
                'description' => 'A dependency security release: 9 advisories flagged by GitHub Dependabot (7 npm, 2 Composer) are now patched.',
                'body' => '<p><strong>Security</strong></p><ul><li>Patched <code>league/commonmark</code> (DisallowedRawHtml bypass; GitHub-flavored-markdown table quadratic-time denial of service) and <code>phpseclib/phpseclib</code> (CVE-2026-84308, non-constant-time X25519 key exchange)</li><li>Removed a stray, unused <code>npm</code> package-manager dependency that pulled in several vulnerable transitive packages</li><li>Updated <code>postcss-selector-parser</code> and other front-end build dependencies flagged by our npm security audit</li></ul>',
                'created_at' => '2026-10-06 12:00:00',
                'updated_at' => '2026-10-06 12:00:00',
            ],
            [
                'id' => 8,
                'title' => 'sos-vault 2.2.2 Released',
                'description' => "A security release: PHP 8.4.27 fixes two critical remote code execution vulnerabilities (CVE-2026-109618, CVE-2026-109619).\nPlus Filament (CVE-2026-104181) and symfony/yaml (CVE-2026-109413) fixes and two-factor authentication hardening.",
                'body' => '<p><strong>Security</strong></p><ul><li>The app image is rebuilt on PHP 8.4.27 (from 8.4.26), fixing two critical, unauthenticated remote code execution vulnerabilities in PHP\'s request handling: <a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-w8hw-w9fx-j79w">CVE-2026-109618</a> (out-of-memory state corruption) and <a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-6wmf-4rv5-p3rp">CVE-2026-109619</a> (stale global state). Update promptly</li><li>Updated Filament to 4.13.3, fixing <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-7m6h-rg42-m449">CVE-2026-104181</a>: multi-factor authentication management actions did not require password re-authentication</li><li>Updated <code>symfony/yaml</code> to 8.1.9, fixing <a target="_blank" class="fi-color-secondary" href="https://symfony.com/cve-2026-109413">CVE-2026-109413</a>: a deeply nested YAML document could crash the PHP process (a development dependency, not included in the self-hosted appliance image)</li><li>Turning off two-factor authentication now requires a current authenticator code or an unused recovery code, so a hijacked session alone can no longer remove it</li><li>The two-factor sign-in challenge and the disable form now allow 5 wrong codes per minute per user, blocking code guessing</li></ul>',
                'created_at' => '2026-10-22 12:00:00',
                'updated_at' => '2026-10-22 12:00:00',
            ],
            [
                'id' => 9,
                'title' => 'sos-vault 2.2.3 Released',
                'description' => "Fixes the local AI assistant not starting on new self-hosted installs.\nPlus build-tool security updates and an installer-download fix.",
                'body' => '<p><strong>Bug fixes</strong></p><ul><li>Self-hosted appliance: the local AI assistant no longer fails to start on new installs. An upstream llama.cpp update renamed a startup option; the appliance now pins a tested llama.cpp build (b11783) so upstream changes can\'t break it again</li><li>sos-vault.com: the installer download pages now always offer the newest <code>.rpm</code> package, even if an older one is still published (website fix; no change to the appliance itself)</li></ul><p><strong>Security</strong></p><ul><li>Updated the front-end build tooling: <code>vite</code> to 6.4.5, fixing <code>launch-editor</code> issues <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-587h-7wmj-h5pm">CVE-2026-112942</a>, <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-698v-4r3x-3vcv">CVE-2026-112943</a> and <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-r825-w8mm-5pxw">CVE-2026-112944</a>; and <code>follow-redirects</code> to 1.16.1, fixing credential-header leaks on redirects <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-8r9p-f939-6h3c">CVE-2026-111755</a> and <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-q3jh-wrc6-jgq8">CVE-2026-111756</a>. These are build-time tools only and were never included in the application images</li></ul>',
                'created_at' => '2026-10-22 18:00:00',
                'updated_at' => '2026-10-22 18:00:00',
            ],
            [
                'id' => 10,
                'title' => 'sos-vault 2.2.4 Released',
                'description' => "Self-hosted: upgrade before installing any license issued from 14 November 2026, now signed by a dedicated key.\nPlus GPG-signed installer packages and a Laravel security update.",
                'body' => '<p><strong>Important for self-hosted appliances</strong></p><ul><li>Licenses issued or renewed from 14 November 2026 are signed by a new, dedicated license-signing key. Appliances running 2.2.3 or earlier cannot verify them: upgrade to 2.2.4 before installing a new or renewed license. Licenses that are already installed keep working</li></ul><p><strong>Security</strong></p><ul><li>The sos-vault master signing key no longer lives on the sos-vault.com servers. Licenses are signed by a separate license-signing key, so a compromised server could not be used to sign modules or installer packages</li><li>The installer packages can now be verified: <code>SHA256SUMS</code> is GPG-signed with the sos-vault release key, and the public key is published in the <a target="_blank" class="fi-color-secondary" href="https://github.com/sos-vault/sos-vault-appliance/blob/main/sos-vault-signing-key.asc">source repository</a>, not on the download server. The Installation Guide lists the verification steps</li><li>Updated Laravel to 12.72.0, fixing <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-63hm-g96r-2m2q">CVE-2026-128083</a>: output from a concurrency task could forge the framework\'s internal result message. sos-vault does not use this feature, so it was not exploitable; updated as a precaution</li><li>Updated <code>follow-redirects</code> to 1.16.3, fixing <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-mrwp-f3q8-3g9p">CVE-2026-116689</a>: custom credential headers could follow a cross-origin redirect. A build-time tool only, never included in the application images</li></ul><p><strong>Changes</strong></p><ul><li>Removed the <code>sos-vault:capture-server-report</code> command, a leftover from an earlier licensing flow that could not run on the appliance</li><li>sos-vault.com: the download pages now link the <code>SHA256SUMS</code> signature and the signing key, and show the key fingerprint (website change; no change to the appliance itself)</li></ul>',
                'created_at' => '2026-11-14 12:00:00',
                'updated_at' => '2026-11-14 12:00:00',
            ],
            [
                'id' => 11,
                'title' => 'sos-vault 2.2.5 Released',
                'description' => "Security release: nginx 1.30.8 fixes critical HTTP/2 remote code execution flaws, and PHP 8.4.28 fixes 14 vulnerabilities. Update promptly.\nPlus Laravel, Symfony and Filament security updates, and a fix for the local AI assistant always showing as unhealthy.",
                'body' => '<p><strong>Security</strong></p><ul><li>The appliance web server image moves to nginx 1.30.8 (from 1.31.2), fixing the ten vulnerabilities disclosed on 18 November 2026, including two critical, unauthenticated remote code execution flaws in HTTP/2: CVE-2026-123633 (use-after-free) and CVE-2026-123007 (memory corruption in flow control). It also fixes CVE-2026-132779 (excessive CPU use with TLS 1.3 early data). See the <a target="_blank" class="fi-color-secondary" href="https://nginx.org/en/security_advisories.html">nginx security advisories</a>. Update promptly</li><li>The app image is rebuilt on PHP 8.4.28 (from 8.4.27), fixing 14 vulnerabilities, including possible remote code execution through the timezone cache (<a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-gr4f-wgx5-jpfv">CVE-2026-129496</a>) and PHP sessions (<a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-fm2m-fjf5-v3cp">CVE-2026-126714</a>, <a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-658j-r8rw-q6mx">CVE-2026-115560</a>), and PHP-FPM request smuggling (<a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-qc49-hpvq-g2w6">CVE-2026-129289</a>) and local privilege escalation (<a target="_blank" class="fi-color-secondary" href="https://github.com/php/php-src/security/advisories/GHSA-jm4m-qfqx-967m">CVE-2026-129291</a>)</li><li>Updated Laravel to 12.75.0, fixing 14 advisories, including two high-severity denial-of-service issues: a crafted JSON request body (<a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-8h64-cpq2-9h2g">CVE-2026-142612</a>) and extreme exponents in numeric validation (<a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-c25c-x5r7-2v5m">CVE-2026-142610</a>). Also fixed: validation bypasses (<a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-cq3g-fj94-c8p3">CVE-2026-142611</a>, <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-hxc4-wvjf-r59p">CVE-2026-142641</a>), cross-site scripting through Blade component attributes (<a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-hv67-wfqj-w9xv">CVE-2026-142642</a>, <a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-9966-43cq-4mpr">CVE-2026-142638</a>), a mass-assignment guard bypass (<a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-6pxv-c29g-cc5h">CVE-2026-142634</a>) and client IP spoofing through the Host header (<a target="_blank" class="fi-color-secondary" href="https://github.com/advisories/GHSA-559m-v249-7qw2">CVE-2026-142635</a>)</li><li>Updated the Symfony components, fixing 17 advisories, including a bypass of path-based access control (<a target="_blank" class="fi-color-secondary" href="https://symfony.com/cve-2026-118516">CVE-2026-118516</a>), generated URLs pointing to a host chosen by the client (<a target="_blank" class="fi-color-secondary" href="https://symfony.com/cve-2026-135802">CVE-2026-135802</a>), a bypass of path rules enforced in front of PHP (<a target="_blank" class="fi-color-secondary" href="https://symfony.com/cve-2026-135801">CVE-2026-135801</a>), and two ways a man in the middle could defeat the mailer\'s TLS protection (<a target="_blank" class="fi-color-secondary" href="https://symfony.com/cve-2026-133751">CVE-2026-133751</a>, <a target="_blank" class="fi-color-secondary" href="https://symfony.com/cve-2026-133755">CVE-2026-133755</a>), plus four HTML sanitizer bypasses</li><li>Updated Filament to 4.17.4, fixing 19 advisories, including an action authorization bypass (<a target="_blank" class="fi-color-secondary" href="https://github.com/filamentphp/filament/security/advisories/GHSA-qvqf-qc49-v7f8">GHSA-qvqf-qc49-v7f8</a>), a multi-factor authentication bypass (<a target="_blank" class="fi-color-secondary" href="https://github.com/filamentphp/filament/security/advisories/GHSA-jpwg-8rw9-v3jj">GHSA-jpwg-8rw9-v3jj</a>), email address disclosure through malformed login input (<a target="_blank" class="fi-color-secondary" href="https://github.com/filamentphp/filament/security/advisories/GHSA-55rq-957v-cqc2">GHSA-55rq-957v-cqc2</a>), and several cross-site scripting issues in the rich text editor and file uploads</li><li>Updated <code>phpseclib</code> to 3.0.59 and <code>league/csv</code> to 9.30.1, fixing denial-of-service issues, and the gRPC client to 1.86.0, which no longer trusts compromised eMudhra intermediate certificate authorities</li><li>Updated <code>symfony/yaml</code> to 8.1.13, fixing <a target="_blank" class="fi-color-secondary" href="https://github.com/symfony/symfony/security/advisories/GHSA-hwfg-qwvh-2wfx">CVE-2026-123792</a>: a single YAML document could stall the parser (a development dependency, not included in the self-hosted appliance image)</li><li>Release images are now always built on the newest upstream PHP and nginx base images, so upstream security fixes can\'t be missed because of a stale build cache</li></ul><p><strong>Bug fixes</strong></p><ul><li>Self-hosted appliance: the local AI assistant container no longer shows as permanently unhealthy. Its health check now queries the assistant\'s own health endpoint</li></ul>',
                'created_at' => '2026-12-05 12:00:00',
                'updated_at' => '2026-12-05 12:00:00',
            ],
            [
                'id' => 12,
                'title' => 'sos-vault 2.2.6 Released',
                'description' => "Fixes sos Browser not opening sosreports after 2.2.5.\nPlus the Summary tool now handles sosreports from less common Linux distributions such as ALT Linux.",
                'body' => '<p><strong>Bug fixes</strong></p><ul><li>sos Browser: opening a sosreport no longer gets stuck loading. Since 2.2.5, the response that loads the report could be sent with a mismatched compression header, which browsers rejected without showing an error. If you run 2.2.5, upgrade to 2.2.6</li><li>Summary tool: sosreports whose command output is not in the expected format no longer break the Summary page. For example, on ALT Linux the open-files command used by sos fails and records only an error message; the Summary now skips that data instead of failing</li><li>Summary tool: each Summary section now loads independently. If the data for one section cannot be read, that section is left out and the rest of the Summary still appears</li></ul>',
                'created_at' => '2026-12-05 18:00:00',
                'updated_at' => '2026-12-05 18:00:00',
            ],
            [
                'id' => 13,
                'title' => 'sos-vault 2.2.7 Released',
                'description' => "The Summary tool's Errors section is back for most sosreports.\nPlus dependency updates, including Laravel Folio, Livewire Volt and the AI assistant's model client.",
                'body' => '<p><strong>Bug fixes</strong></p><ul><li>Summary tool: the Errors section now appears for sosreports that have no <code>sos_strings</code> directory, which is most of them. Previously the section was silently left out for these reports</li><li>Summary tool: when only one log file contains errors, its entries are now listed under the correct file name</li></ul><p><strong>Changes</strong></p><ul><li>Updated Laravel Folio to 1.4, Livewire Volt to 1.11 and the AI assistant\'s model client (Prism) to 0.103, plus routine updates to Spatie Laravel Permission, Predis, the GeoIP, icon and image libraries, and the Google API libraries. Livewire Volt now only loads in-page components from the application\'s own page directories</li><li>If the AI model declines to answer a question, Mil now shows the model\'s reply instead of a generic error</li></ul>',
                'created_at' => '2026-12-05 20:00:00',
                'updated_at' => '2026-12-05 20:00:00',
            ],
            [
                'id' => 14,
                'title' => 'sos-vault 2.2.8 Released',
                'description' => 'Security update: dependency updates that clear every known security advisory.',
                'body' => '<p><strong>Security</strong></p><ul><li>Updated the application\'s dependencies to clear every known security advisory, including Laravel 12.78, Symfony 7.4.27, Guzzle 7.19, Filament 4.17.7, Livewire 3.8.15, phpseclib 4.0.5 and the JWT library, plus the Vite, Axios and PostCSS build tools</li></ul><p><strong>Changes</strong></p><ul><li>The frontend package is now named <code>sos-vault</code>, so rebuilding its lock file no longer changes the name</li></ul>',
                'created_at' => '2026-12-28 20:00:00',
                'updated_at' => '2026-12-28 20:00:00',
            ],
            [
                'id' => 15,
                'title' => 'sos-vault 2.2.9 Released',
                'description' => "Fixes the self-hosted appliance returning a 500 error on every page in versions 2.2.4 to 2.2.8. If you run any of these versions, upgrade to 2.2.9.\nPlus security updates for six PHP libraries.",
                'body' => '<p><strong>Bug fixes</strong></p><ul><li>Self-hosted appliance: every page returned a "500 Server Error" on versions 2.2.4 to 2.2.8. The app image for those versions was published with a leftover cache file that referred to a component the appliance doesn\'t include. The installer completed normally, so the problem only showed in the browser. If you run any of these versions, upgrade to 2.2.9. Release images are now checked by loading pages from them before they are published</li></ul><p><strong>Security</strong></p><ul><li>Updated six PHP libraries to clear 11 security advisories published after 2.2.8: <code>egulias/email-validator</code> 4.0.7, <code>league/commonmark</code> 2.13.1, <code>masterminds/html5</code> 2.15.1, <code>nette/php-generator</code> 4.2.7, <code>openspout/openspout</code> 4.33.3 and <code>predis/predis</code> 3.9.0</li></ul><p><strong>Changes</strong></p><ul><li>Documentation: corrected the commands for retrieving the application logs</li><li>Documentation: removed the Docker quickstart, which did not work. Use the <code>.deb</code> or <code>.rpm</code> package as described in the installation guide</li></ul>',
                'created_at' => '2027-01-01 12:00:00',
                'updated_at' => '2027-01-01 12:00:00',
            ],
        ]);
    }
}
