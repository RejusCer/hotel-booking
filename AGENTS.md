# Hotel Booking

## Project Overview

A hotel reservation application built with Laravel 13.

The application manages a single hotel with multiple rooms,
room types, customers and reservations.

The goal is to maintain a clean, secure, maintainable and
well-tested Laravel application.

## Technology Stack

- Laravel 13
- Laravel Sail
- WSL2
- MySQL
- Blade
- Tailwind CSS
- SCSS
- Alpine.js
- Vite

## Development Environment

The application runs inside Laravel Sail.

Execute all project PHP, Composer, Artisan and Node commands
through Sail.

### Commands

- Start: ./vendor/bin/sail up -d
- Artisan: ./vendor/bin/sail artisan
- Composer: ./vendor/bin/sail composer
- NPM: ./vendor/bin/sail npm
- Tests: ./vendor/bin/sail test
- Formatting: ./vendor/bin/sail pint
- Build: ./vendor/bin/sail npm run build

## Architecture

- Follow Laravel 13 conventions.
- Follow existing project structure.
- Keep controllers focused on HTTP concerns.
- Use Form Requests for complex validation.
- Use Policies for authorization.
- Use PHP enums for finite business statuses.
- Use Eloquent relationships.
- Avoid N+1 queries.
- Extract complex business logic into focused action
  or service classes.
- Avoid unnecessary abstractions.
- Do not introduce repository patterns without justification.
- Prefer Laravel built-in functionality.

## Frontend

- Use Blade templates and reusable Blade components.
- Use Tailwind CSS for primary styling.
- Use SCSS for custom styles where appropriate.
- Use Alpine.js for lightweight interactivity.
- Follow a mobile-first approach.
- Ensure accessibility and keyboard navigation.
- Maintain consistent spacing, typography and colors.
- Do not introduce additional frontend frameworks
  without approval.

## Booking Business Rules

- Check-out must occur after check-in.
- Check-in cannot be in the past.
- Guest count cannot exceed room capacity.
- A room cannot have overlapping active bookings.
- Same-day checkout and subsequent check-in are allowed.
- Cancelled bookings must not block availability.
- Rooms under maintenance cannot be booked.
- Calculate all final prices on the server.
- Store monetary values as integer cents.
- Preserve confirmed booking prices.
- Prevent double bookings under concurrent requests.
- Use transactions and appropriate database locking.

## Security

- Validate all user input.
- Enforce authorization on the server.
- Customers can only access their own bookings.
- Protect administrative routes.
- Never expose credentials.
- Never modify .env without explicit permission.
- Never trust frontend price calculations.

## Testing

- Follow the existing testing framework.
- Write automated tests for new functionality.
- Test successful and unsuccessful scenarios.
- Test authorization and validation.
- Test booking date overlap edge cases.
- Verify testing database isolation before running tests.
- Run relevant tests after changes.
- Run formatting on modified PHP files.
- Verify frontend builds after frontend changes.

## Working Agreement

- Inspect existing code before implementing changes.
- Explain the plan before significant changes.
- Keep changes focused on the requested task.
- Avoid unrelated refactoring.
- Ask before installing new dependencies.
- Ask before destructive database operations.
- Never run migrate:fresh or db:wipe without approval.
- Do not commit or push unless explicitly requested.
- Report changed files and test results after each task.
- Clearly communicate incomplete work and known issues.
