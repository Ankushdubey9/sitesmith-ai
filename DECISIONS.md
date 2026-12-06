# Technical Decisions

## Framework
Laravel was selected for routing, controllers, validation,
database operations and server-rendered views.

## Database
MySQL stores businesses, sources, facts, websites and website sections.

## AI
Google Gemini is used for website content generation and
individual section regeneration.

## Evidence and Accuracy
The application is designed to use owner-provided information
and collected source evidence. Unknown information should be
presented as questions rather than invented facts.

## Editing
Website sections can be edited and saved independently.

## Publishing
A public website route is generated using a unique slug.
Pending owner questions and conflicts block publishing.

## Limitations
- Gemini API generation currently depends on available API quota.
- Some social platforms restrict automated access.
- Source information requires owner verification.
- Duplicate review questions and empty conflict records were
  observed during testing and require further cleanup/prevention.
