# Changelog

## 1.0.6 - 2026-12-06

### Changed
- Packaging only: removed the old duplicate CHANGES.md (its history is already in this file) so the LMS Labs store accepts the release. Same code as 1.0.5.

## 1.0.5 - 2026-12-06

### Changed
- **Licence check.** SCORM Compress now needs a one-time unlock for your site (50 LMS Labs credits), like the other LMS Labs paid plugins. Sites that already bought it unlock automatically once the LMS Labs Site ID and API key are entered (in LMS Labs Central Config or in the plugin's settings). Until then SCORM packages are not compressed, and the plugin's settings page explains how to unlock it.
- New settings for the LMS Labs Site ID and API key, used when LMS Labs Central Config is not installed.

All notable changes to local_scormcompress are documented in this file.

## 1.0.4 - 2026-12-05

- Now supported on Moodle 4.1 to 5.3 (was 4.1 to 5.0). Moodle Plugin CI on GitHub runs on Moodle 4.5, 5.2 and 5.3 with PostgreSQL and MariaDB.
- Moodle's code checker now passes with no errors or warnings: formatting tidied and language strings sorted into the order Moodle expects (no text changed). No change to what admins see.
- Fixed: a fresh install printed an XMLDB warning about the file name column's empty default, which also stopped Moodle Plugin CI. Existing sites are not affected.
- Nothing to do after upgrading.

## 1.0.3 (2026-11-02)

- Defer external-tool detection and version probes until the SCORM Compress settings page is opened.

## 1.0.2 (2026-10-15)

- Restore exact-artifact release evidence with a new immutable release identity.
- Align packaged release metadata and documentation.
- Preserve runtime code byte-for-byte from the distributed 1.0.0 archive.
- No runtime features, behaviour, requirements or pricing changes.

## 1.0.0 (2026-08-11)

- Initial release.
- Background compression of SCORM package media on upload and update.
- Image compression (JPEG, PNG, WebP) via ImageMagick with a PHP GD fallback.
- Video compression (H.264/AAC, and VP9/Opus for WebM) via ffmpeg.
- Audio compression (MP3, AAC/M4A, OGG, Opus) via ffmpeg.
- Balanced default quality settings, all configurable in admin.
- Master enable/disable switch, per-media-type toggles, size and dimension caps.
- Auto-detection of ffmpeg/ffprobe/ImageMagick with a status readout, plus
  explicit path overrides.
- Idempotent processing (never recompresses its own output).
- Optional retention of the original package.
- Admin compression report with per-package and total storage savings.
- Null privacy provider (no personal data stored).
- Support for Moodle 4.1 LTS through 5.0.
