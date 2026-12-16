# Changelog

All notable changes to this project are documented here.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow [Semantic Versioning](https://semver.org/).

## [0.2.0] - Unreleased

### Added
- Findings carry the advisory `title` and `cve_id` (both nullable), taken from `composer audit` (`title`, `cve`) and `npm audit` (`title`; npm reports no CVE). Kistn server 0.2.2+ shows them; older servers ignore them.

### Changed
- `title` and `cve_id` are part of the findings hash: every installation pushes once after upgrading, which fills in titles for findings already on the server.

### Fixed
- An unchanged inventory is no longer pushed (and its files no longer uploaded) on every run: the content hash now covers the same package fields the server hashes, including `available_version`.
- Composer findings carry the installed package version instead of a version taken from the advisory's affected range, so the server matches them to the project's packages.

## [0.1.0] - 2026-10-03

### Added
- `available_version` per package, collected via `composer outdated` / `npm outdated`; a change triggers a push.
- Findings-only pushes when the audit reports new advisories while packages are unchanged.

### Changed
- Uses the project-level API: one `GET /hashes` call, one bundled inventory push, one bundled file upload.
- `TransmitMode` defaults to `Never`; uploading lock files is opt-in.
- Finding severity is normalized to `low|medium|high|critical` (`moderate` → `medium`, unknown → `low`).
- npm audit findings use the installed version from `package-lock.json`.
- Renamed to `kistn` (package, namespace, config file).

### Fixed
- npm entries that only depend on a vulnerable package are no longer reported as findings of their own.
- `ApiException` no longer includes the response body in its message.
- `Config` accepts boolean transmit flags and throws on invalid values.
- JSON encoding errors throw instead of sending an empty body.
- `NpmLockParser` prefers the shallowest copy of a hoisted package.

## [0.0.1] - 2026-06-28

- Initial release.
