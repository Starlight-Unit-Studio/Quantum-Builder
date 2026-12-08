# Changelog

## Unreleased

- Fix Android worker SDK installation for the minor-qualified API 37.0 platform ID and assert both platform jars exist; retain API 37 compile/target checks and API 23 support (#31).

- Add a public, operator-specific privacy notice and login/workspace links; document separate Builder, app and website data paths and add regression checks (#29).

- Records the API-only AI connection decision: endpoint, server-side API key,
  model identifier and a connection check, with provider-neutral product copy.
- Documents the reusable CoreUI groundwork and the reserved external-adapter
  boundary. Local inference/model management remains outside Quantum Builder.
- Documentation only; AI connectivity and generation remain planned.

## 0.1.0-alpha16

Android 17 / API 37 profile and build support.

- Extends minimum/target SDK validation and app editor to API 37.
- Defaults new app profiles to target API 37 while preserving saved profiles.
- Installs API 37 platform and Build Tools 37.0.0 in the Android worker.
- Promotes wrapper compileSdk only when required by the profile target SDK.
- Adds API 37 validation, compiler tests, an integration probe and runtime QA guidance.
- Physical-device and Android 17 emulator acceptance remains pending.

## 0.1.0-alpha15

Independent navigation menus and ordered URL presentation rules.

- Keeps the Standard menu and adds up to three named menus with stable IDs,
  independent Sidebar/Bottom Tabs defaults and persistent per-menu editing drafts.
- Adds visual exact/prefix URL rules, optional trusted host filters, ordered
  precedence and Default/Show/Hide choices for all four navigation surfaces.
- Blocks removal of referenced menus and identifies their default/rule references.
- Preserves incomplete hidden-menu drafts and PNG uploads across menu switches;
  invalid profiles block saving/builds and cannot inherit another app's editor state.
- Applies first-match rules in preview and the companion Android runtime without
  resetting the current page. Hidden bars release space; Sidebar stays reachable
  without Top Bar, and group expansion remains scoped to each menu.
- Extends object-aware API decoding and atomic validation to catalogs, references,
  rules and visibility. Retains per-menu limits and a 24-node combined icon budget.
- Compiles the Standard tree and extension into separate bounded Java constants,
  deduplicating PNGs across all menus. Extended profiles require beta12; legacy
  Standard-only profiles retain previous wrapper compatibility.
- Matches raw case-sensitive paths with segment boundaries, ignores query/fragment
  for matching, and shares current-URL character validation with Android.
- Adds local model, actual-frontend browser, PHP/SQLite and compiler regression
  coverage, plus a cross-runtime saved-profile check. Device acceptance stays open
  in docs/NAVIGATION_MENUS.md. Validation uses no GitHub Actions.

## 0.1.0-alpha14

Nested sidebar groups from mobile editing to native navigation.

- Adds named groups with an initial collapsed state, up to three group levels,
  12 destinations and 12 groups across the complete menu.
- Adds touch-friendly parent selection, subtree ordering and group dissolution
  that preserves child entries, icons and order. Group IDs stay stable while editing.
- Preserves the nested tree in advanced JSON, autosave, PHP/SQLite and compiled
  profiles. Existing flat label/URL and icon menus retain their schema.
- Preserves array/object distinctions in incoming menu JSON, rejecting object
  containers that PHP's associative decoder would otherwise treat as lists.
- Previews group headers, indentation and expansion, including active ancestor
  highlighting. Manual collapse survives same-route refreshes and cosmetic edits;
  opening a new route reveals its active ancestors.
- Retains manual group state by ID during reordering and unrelated edits, and
  keeps repeated JSON input/change events from cancelling row actions or uploads.
- Keeps Bottom Tabs tied to the first five link destinations in depth-first order;
  groups do not consume tab slots. Empty groups remain visible, with a Home fallback
  when the menu has no destinations.
- Requires the beta11 wrapper group module before building nested profiles and
  validates both group and icon capabilities before writing generated assets.
- Supports up to 48 normal/active icon fields across links and groups. Raises PHP's
  request limit to 12 MiB, matching nginx and covering the combined maximum profile.
- Fixes Java configuration replacement so escaped labels, quotes and backslashes
  reach generated AppConfig strings intact.
- Adds recursive model, browser, PHP/SQLite and compiler regressions. Companion
  Android code compiles against API 23 and has navigation unit coverage; APK/device
  acceptance remains separate in docs/NAVIGATION_GROUPS.md.
- Bumps frontend asset versioning. Validation runs locally without GitHub Actions.

## 0.1.0-alpha13

Native navigation icons from editor to bundled Android assets.

- Adds 20 original built-in symbols and custom static PNG uploads for both normal
  and active menu states, with fallback to the normal icon when no active icon is set.
- Adds mobile-friendly icon selection, previews, reset actions and guarded uploads
  that cannot overwrite a later choice or another profile.
- Preserves both icon fields through JSON editing, autosave and PHP/SQLite storage;
  existing label/URL-only profiles retain their behavior.
- Previews active icons and configured colors in both sidebar and bottom tabs,
  including aligned slots for mixed icon/text menus.
- Validates PNG structure, checksums, dimensions and bounded image data. Each PNG
  is limited to 64 KiB and 256 pixels per side.
- Compiles custom icons to deduplicated APK assets with short JSON references;
  no image data is embedded in Java string constants.
- Requires the beta10 wrapper icon module for icon-bearing builds, with an explicit
  error for older wrapper refs. Iconless profiles still compile against older refs.
- Records local browser, model, PHP/SQLite and compiler regressions. Android runtime
  code is implemented in the companion wrapper change; device acceptance remains
  open and is tracked separately in docs/NAVIGATION_ICONS.md.
- Keeps the API-only AI decision in this branch; AI implementation remains planned.
- Bumps frontend asset versioning. GitHub Actions is not used for this tranche.

## 0.1.0-alpha12

Visual native-navigation editing and live navigation preview.

- Adds label/URL menu rows with add, remove, touch-friendly move buttons,
  keyboard ordering and desktop drag handles over the existing profile schema.
- Keeps advanced JSON editing and preserves malformed or incomplete drafts
  without silently replacing the saved menu.
- Shows inline destination/label validation and the shared 12-entry/five-tab limits.
- Feeds visual edits through the existing autosave and build validation paths.
- Previews native Top Bar, Sidebar, Bottom Tabs and Contextual Toolbar with
  configured colors and reserved page space, plus the empty-menu Home fallback.
- Adds simulator-owned route history and current-page reload; editing navigation
  settings no longer resets the preview to the app start URL.
- Clears preview state between profiles and validates every preview destination.
- Records the complete dated Median expansion roadmap and the agreed brighter
  Quantum Enterprise design direction for the later redesign phase.
- Extends planned reference coverage to MobiLoud, Twinr and CatDoes, including
  website/commerce continuity, native screens and engagement, and a separate
  generated-application workflow; no new runtime capability is implied.
- Includes local URL-contract and integrated browser regressions for mobile and
  desktop. This tranche changes Builder editing/preview, not the Android runtime.
- Bumps the Builder version to refresh browser assets on installer updates.

## 0.1.0-alpha11

Custom splash replacement with post-load STU attribution.

- Adds per-app PNG/JPEG/WebP custom splash uploads up to 3 MiB.
- A valid custom splash fully replaces the visible STU factory splash instead of playing after it.
- The STU production splash remains packaged as a safe fallback resource when no valid custom splash is configured.
- When a custom splash is used, the canonical STU footer attribution banner appears once only after both the splash has finished and the first main page has loaded successfully.
- Attribution duration is configurable from 2 through 4 seconds, defaulting to 3 seconds.
- The floating attribution banner automatically clears native Bottom Tabs and the Contextual Toolbar.
- Banner display is suppressed for factory-splash builds and failed first-page loads.
- Builder and worker validate real decoded image size and PNG/JPEG/WebP signatures before producing Android resources.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha10

Native link handling runtime.

- New-window policy now controls target-blank/window.open behavior as Blocked, Internal or External.
- Internal new windows are folded into the current trusted WebView rather than creating permanent secondary WebViews.
- External new windows are delegated to Android only when Quantum's link-routing policy permits the target.
- Custom deep-link schemes now generate a browsable Android intent filter and resolve only to trusted app URLs.
- Adds an ordered link-rule engine with first-match-wins semantics for scheme, host and path-prefix matching.
- Rules support internal, external and block actions while preserving the existing trusted-domain boundary.
- Builder validates reserved deep-link schemes and rejects unsafe internal routing rules before queueing a build.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha9

Native Navigation runtime foundation.

- Top Navigation Bar now renders natively with the configured app title, Home action and Sidebar launcher when enabled.
- Sidebar Navigation now renders trusted configured menu items in a native drawer overlay.
- Bottom Tab Bar now renders the first five configured menu items and highlights the active destination.
- Contextual Toolbar now provides native Back, Home, Reload and Forward controls tied to WebView history.
- Sidebar and Bottom Tabs share one ordered menu definition with up to 12 trusted destinations.
- Navigation targets may be relative paths or trusted HTTPS URLs; external and non-web schemes are rejected by Builder validation and still pass through the wrapper trusted-domain boundary.
- Navigation background, foreground and accent colors compile into the generated app.
- Native bars reserve WebView layout space rather than covering page content.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha8

Runtime theme controls and page transitions.

- Dark / Light / Auto now compile into the Android WebView runtime.
- Trusted pages receive a Quantum theme contract through `data-quantum-theme` and CSS `color-scheme`.
- WebView algorithmic/force-dark support is used when the installed Android System WebView exposes it.
- Status bar and Android navigation bar colors now compile into the generated app.
- System-bar icon appearance automatically switches for bright and dark configured colors.
- Splash background color now applies behind the mandatory STU production splash without replacing the splash image.
- Page Transitions now drive a lightweight native WebView fade on page navigation.
- Theme fields receive Builder-side validation before a build can be queued.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha7

Wrapper-aware public artifact downloads.

- Public Downloads is now compiled into the Android runtime instead of remaining profile-only.
- Android 10+ writes enabled downloads into the public Downloads directory.
- Android 6 through 9 request legacy storage permission when public downloads are enabled and fall back safely to app-specific storage if permission is unavailable.
- Disabled Public Downloads deliberately keeps files in app-specific external storage.
- Build artifact links now carry explicit browser/WebView download semantics.
- Documents Quantum Builder as a supported first-party Quantum Wrapper workload.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha6

Native interface controls.

- Immersive Fullscreen is now compiled into the generated Android runtime.
- Pull-to-Refresh is now a real native SwipeRefreshLayout gesture and reloads through Quantum's trusted navigation/header path.
- Pinch-to-Zoom now controls Android WebView zoom support without legacy on-screen zoom buttons.
- Font Scale now compiles to Android WebView text scaling from 50% through 200%.
- Interface values receive Builder-side validation and worker-side bounds.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha5

Runtime Web Overrides.

- Custom CSS is now compiled into generated apps and injected only into trusted app pages.
- Custom JavaScript is now compiled into generated apps and executed only on trusted app pages.
- Cookie Persistence now offers encrypted persistent sessions, website/server defaults and session-only starts.
- Legacy `default` cookie profiles migrate to persistent mode to preserve existing Quantum session behavior.
- Custom CSS and JavaScript are capped at 48 KiB each to stay safely below Android/Java constant limits.
- Builder version bump refreshes cached frontend assets after update.

## 0.1.0-alpha4

Native loading indicator controls.

- exposes per-app loading indicator mode, color, bar thickness, spinner size and overlay dimming under Interface
- compiles the selected values into the Android wrapper runtime
- preserves the existing top loading bar as the default for older profiles
- bumps the Builder version so browser assets receive a fresh cache-busting version after update

## Unreleased

Per-app native loading indicator controls.

- Adds native loading UI choices for none, top bar, bottom bar, centered spinner and fullscreen spinner.
- Adds per-profile color, bar thickness, spinner size and fullscreen overlay dimming.
- Persists the settings in the app profile and compiles them into the Android wrapper during every build.
- Keeps the existing top loading bar as the default so older profiles retain current behavior.
- Keeps loading UI independent from the mandatory STU production splash.

## 0.1.0-alpha3

Custom-header object contract hotfix.

- fixes profiles whose empty `web.custom_headers` value was hydrated as JSON `[]` even though the Builder UI requires a JSON object
- API responses now always expose `web.custom_headers` as a JSON object, including the empty `{}` case
- legacy stored empty arrays and malformed scalar header values are normalized safely instead of blocking every profile save
- new/updated profiles persist custom headers with object semantics so the Android worker receives a stable dictionary shape
- `REBUILD ALL` is no longer blocked by the unrelated Custom Headers validator on otherwise valid profiles
- regression coverage now verifies both the stored JSON shape and legacy-profile hydration

## 0.1.0-alpha2

Profile persistence and Android versioning hardening.

- app profile fields now autosave instead of depending on a manual save before navigation
- unsaved profile changes are flushed when leaving an app, logging out or closing the page when possible
- autosave avoids overwriting newer in-progress edits with an older server response
- Android version codes are now Builder-managed and cannot be overwritten by profile saves
- every queued build automatically advances the Android version code
- new profiles start at code 0 so their first queued build receives code 1
- queue responses return the newly versioned app profile to the UI immediately
- installer updates `QB_VERSION` inside an existing `.env` so browser asset cache-busting follows Builder updates

The profile UI still distinguishes runtime-connected features from stored profile features. Runtime wiring for the remaining Median-parity controls continues separately.

## 0.1.0-alpha1

Initial Quantum Builder bootstrap.

- self-hosted authenticated web control plane
- canonical Terran terminal UI foundation
- app profile persistence
- Android build queue and worker
- stable per-app signing identity
- generated signed APK and AAB from one build
- Source ZIP and SHA256SUMS output
- build history and authenticated downloads
- SSH quick installer with update-safe persistent state
- curl-pipe installer bootstrap works without requiring a TTY for Docker Compose
- interrupted first installs resume administrator bootstrap safely on the next installer run
- installer normalizes repository source permissions so unprivileged PHP/Nginx containers can read bind-mounted application files even under the secure setup umask
- preflight and stack management helpers
- PHP/Python/shell/Compose/web smoke CI
- real generated Android release integration workflow

Advanced builder controls are intentionally staged. See `docs/FEATURE_MATRIX.md` for the distinction between runtime-connected, profile-only and planned features.
