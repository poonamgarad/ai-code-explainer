# AI Code Explainer

## Overview

This project is a simple AI-powered Code Explainer built using Core PHP
and JavaScript. Users can paste Python or JavaScript code, and the
system generates a clear explanation using an AI model through
OpenRouter.

## System Architecture

Frontend (HTML + JavaScript) → Sends code to backend using Fetch API →
PHP backend processes request → Calls OpenRouter API (Mistral model) →
Receives explanation → Sends response back to frontend

## Technical Decisions

-   Core PHP used for backend simplicity
-   Fetch API used for asynchronous requests
-   cURL used to call OpenRouter API
-   Environment variables (.env file) used to securely store API key
-   JSON used for request and response handling

## AI Tool Used

Model: Mistral (via OpenRouter)

Reason: - Good performance for code understanding - OpenAI-compatible
API - Cost-effective and reliable

## Hallucination Reduction Strategy

-   Structured prompt instructions
-   Clear instruction to only explain given code
-   Low temperature setting to reduce randomness

## Future Improvements

-   Add caching system
-   Improve UI design
-   Add support for more programming languages
-   Add rate limiting

This project demonstrates AI integration, prompt design, and backend API
handling using PHP.
