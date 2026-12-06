# SiteSmith AI — AI Builds My Website

A Laravel and MySQL application that helps small businesses create,
edit and publish websites using Gemini AI.

## Features
- Business profile creation
- Source uploads (PDF, JPG, PNG, WEBP)
- Website source collection
- Gemini AI website content generation
- Section-wise editing and regeneration
- MySQL persistence
- Owner review questions and conflict checks
- Public website publishing

## Tech Stack
- Laravel / PHP
- MySQL
- Blade
- Tailwind CSS
- Google Gemini API
- PDF text extraction

## Requirements
- PHP
- Composer
- MySQL
- Google Gemini API key

## Installation
1. Clone the repository.
2. Run composer install.
3. Copy .env.example to .env.
4. Configure database credentials and Gemini API key.
5. Run php artisan key:generate.
6. Run php artisan migrate.
7. Run php artisan storage:link.
8. Run php artisan serve.

## Environment
Set GEMINI_API_KEY and GEMINI_MODEL in .env.
Never commit actual API keys or credentials.

## Usage
Create a business profile, upload available sources,
generate website content, review the facts, edit sections,
and publish the website.

## Important
Gemini generation depends on Google AI API quota and billing.
If quota is exhausted, AI generation may be temporarily unavailable.
Manual section editing and saving remain available.

Business information must be verified by the owner before publication.
