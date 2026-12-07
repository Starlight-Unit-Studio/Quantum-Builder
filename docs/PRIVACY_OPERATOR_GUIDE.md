# Quantum Builder privacy guide

The builder is a self-hosted application, distinct from the generated app and target website. The operator must identify the actual controller, not assume the software distributor is responsible for a third-party installation.

## Publish the notice

The public page /privacy.php?lang=de or ?lang=en reads the respective plain-text de.txt/en.txt in the privacy subdirectory of QB_DATA_DIR (default container path /var/lib/quantum-builder, host ./var). Store only reviewed public policy text there, in regular files readable by PHP, at most 128 KiB per language. Do not copy secret configuration or private data into this directory. The notice is escaped and is independent of database and sessions. A missing notice is shown explicitly. Before external access, fill both applicable texts with verified deployment facts. The application does not automatically make a deployment compliant.

## Processing inventory

- Hosting and authentication: server/proxy logs, IP address and connection metadata, users.email, password hash, creation/last login timestamps; quantum_builder_session cookie, CSRF token and server session. Verify actual session lifetime, security logs and account removal.
- Profiles: application name, package ID, target URL, description, versions, JSON configuration, uploaded icon/splash data, custom scripts/headers, configuration and timestamps. Do not put secret keys in generated client configuration. Current database apps rows do not have a per-owner foreign key; verify the actual authenticated access model and do not claim independent private user workspaces.
- Preview: the browser iframe loads the configured target site; that site may receive device/network data and process user interactions. Document actual target and storage policies.
- Builds: worker queue, timestamps, status/message, wrapper reference, artifacts and source archives, signing material where actually used, worker logs and downloads. Source dependencies and build processes may make outbound network requests. Document recipients and verify retention, deletion and access of profiles, SQLite/WAL, files, downloads and backups. Current download endpoint requires authentication and validates paths; this is not a full lifecycle guarantee.
- AI API connectivity is planned, not a current Builder processing path. When implemented, review provider, transmitted content, credentials, data location, training policy, transfer safeguards and retention separately.
- Generated apps: require a target-specific user notice, actual APK permission/SDK and data flow inventory, cookie settings, custom scripts, header scope, store disclosures and applicable deletion paths. Do not reuse the Builder notice for generated apps. See Quantum Mobile Wrapper issue #29.

## Operator acceptance

Complete Art. 13/14 disclosures: controller/contact, purposes and actual lawful bases, interests, recipients, retention or concrete criteria, transfers and safeguards, rights including Art. 21 and consent withdrawal, complaint route, required/optional data, and relevant automated decision details. Verify Art. 9/10, DPIA, processor contracts, records, data rights and actual deletion/backups where applicable. Evaluate cookies/device storage separately under section 25 TDDDG; no blanket consent. Test public access, mobile view, no login session, correct operator separation, and the actual deployment before external users provide personal data.

References: https://eur-lex.europa.eu/eli/reg/2016/679/oj ; https://www.gesetze-im-internet.de/ttdsg/__25.html
