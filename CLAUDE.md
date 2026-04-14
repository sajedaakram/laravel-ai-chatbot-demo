# Laravel AI Chatbot Demo

## Project Context
This is a **demo project** to showcase AI chatbot integration into Laravel apps.
It serves as a proof of concept for my Upwork Project Catalog service:
"Add AI Chatbot / GPT-4 Features to Your Existing Laravel App"

## Goals
1. Build a working AI chatbot widget embeddable in any Laravel app
2. Use it as a portfolio piece / demo for Upwork clients
3. Architecture should support upgrading to a full AI Agent later (function calling, booking, etc.)

## Tech Stack
- **Backend:** Laravel 13, PHP 8.3+
- **AI SDK:** Laravel AI SDK (stable as of March 2026) — use if beneficial
- **Frontend:** Vue.js 3 (chat widget component)
- **AI Provider:** OpenAI GPT-4o-mini (primary), architecture should allow swapping to Claude API
- **Database:** MySQL/SQLite (for conversations history)
- **Styling:** Tailwind CSS

## Architecture Decisions
- Build as a **standalone Laravel project** (not tied to any client codebase)
- Chat widget should be a **reusable Vue.js component** that can be dropped into any Laravel/Vue app
- Support **bilingual** (Arabic RTL + English LTR) — auto-detect or user toggle
- **Streaming responses** (SSE) for real-time typing effect
- Store conversation history in DB with session management
- Build a simple **admin panel** to view conversations and usage stats

## Feature Phases

### Phase 1 — Simple Chatbot (Current Priority)
- Chat widget UI (floating button → chat window)
- OpenAI API integration via Laravel backend
- Streaming responses (Server-Sent Events)
- Conversation history (per session)
- Bilingual support (AR/EN)
- Basic system prompt customization
- Simple admin page to view conversations

### Phase 2 — Healthcare Specialization (Next)
- Medical system prompt with safety guardrails
- RAG: upload medical docs/FAQs and chatbot answers from them
- Healthcare-specific UI (appointment quick actions, symptom checker flow)
- Connect to health-licensing system as a real demo

### Phase 3 — AI Agent Upgrade (Future)
- Function calling / tool use (book appointments, check schedules)
- Multi-step workflows (triage → book → notify)
- Integration with external systems via Laravel API endpoints
- WhatsApp Business API integration

## Developer Background
- 8+ years Laravel/Vue.js full-stack experience
- Healthcare IT background (Ministry of Health, QHealth digital health ecosystem)
- Strong Oracle/MySQL database skills
- Upwork: 100% JSS, 70+ projects, 5.0 rating

## Code Style
- Follow Laravel conventions and PSR-12
- Use Laravel service classes for AI logic (AIService, ChatService)
- Vue.js Composition API with `<script setup>`
- Arabic comments are OK where helpful
- Keep the codebase clean — this will be shown to potential clients
