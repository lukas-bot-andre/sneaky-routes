# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Trip search against a MOTIS server (default: Transitous) with departure time,
  arrive-by mode and interactive Leaflet map of the route.
- Place autocomplete for stops, addresses and points of interest.
- Departure boards with real-time delays, cancellations and tracks.
- Nearby-stop search via browser geolocation or manual coordinates.
- Settings page with a configurable MOTIS server URL, health check and
  session-based override of `.env` configuration.
- UI translations for English, German, French and Spanish.
- PHPUnit test suite with recorded API fixtures and GitHub Actions CI.
