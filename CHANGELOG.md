# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned
- Pagination for guides list
- Booking cancellation endpoint
- Guide dashboard
- Email notifications

## [1.0.0] - 2025-10-25

### Added
- Initial release
- Guide model with experience and active status
- HuntingBooking model with tour details
- GET /api/v1/guides endpoint
- POST /api/v1/bookings endpoint
- Guide availability validation
- Participant count validation (max 10)
- Filter guides by minimum experience
- Eloquent scopes (active, minExperience)
- API Resources for consistent responses
- Form Request validation
- Database migrations with indexes
- Database seeders for demo data
- Model factories for testing
- 17 tests (11 Feature + 6 Unit)
- Comprehensive documentation (6 MD files)
- API examples (cURL, JavaScript, PHP)
- Architecture documentation
- Quick start guide

### Features
- ✅ Guide management
- ✅ Booking creation
- ✅ Date conflict detection
- ✅ Business rules validation
- ✅ RESTful API
- ✅ Full test coverage

### Documentation
- README with integration guide
- QUICKSTART for fast setup
- API_EXAMPLES with code samples
- ARCHITECTURE with design decisions
- PROJECT_OVERVIEW with statistics
- CHECKLIST with requirements
- SUMMARY with visual overview

### Technical
- Laravel 10/11 support
- PHP 8.1+ compatibility
- MySQL/PostgreSQL/SQLite support
- PSR-12 code style
- SOLID principles
- Clean architecture
- Type-safe code

## [0.1.0] - 2025-10-20

### Added
- Initial project structure
- Basic models
- Database migrations

---

## Types of Changes

- `Added` - new features
- `Changed` - changes in existing functionality
- `Deprecated` - soon-to-be removed features
- `Removed` - removed features
- `Fixed` - bug fixes
- `Security` - vulnerability fixes

## Links

- [GitHub Repository](https://github.com/shuldeshoff/huntpro)
- [Issue Tracker](https://github.com/shuldeshoff/huntpro/issues)
- [Pull Requests](https://github.com/shuldeshoff/huntpro/pulls)

