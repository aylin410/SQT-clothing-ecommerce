# AI usage log

Record each substantial AI-assisted design or coding session. Do not invent reviews, implementations, or test results. Copy the template for every entry.

---

## Entry template

**Date:**  
**Tool / model:**  
**People present:**  
**Phase:** (0 foundation / 1 catalog / 2 shopping / 3 orders / 4 extras / 5 polish)  
**Task asked:**  

**What the AI produced:** (files, plans, code)  

**What the team kept:**  

**What the team changed or rejected:**  

**Quality check:** (tests run? review? manual demo?)  

**Risks / follow-up:**  

---

## Entries

### 2026-11-22 — Project initialization and planning

**Date:** 2026-11-22  
**Tool / model:** Cursor agent (Composer)  
**People present:** Aylin (and team as applicable)  
**Phase:** 0 foundation  

**Task asked:** Inspect environment and repository; install Laravel if possible; create architecture, database, roadmap, demo, workflow, and QA documentation; do not implement Phase 1 catalog.

**What the AI produced:**

- Laravel 13 project via `composer create-project`
- MySQL-oriented `.env.example` and `phpunit.xml`
- Documentation under `docs/`
- Updated `README.md`

**What the team kept:** (fill after human review)  

**What the team changed or rejected:** (fill after human review)  

**Quality check:** Laravel artisan version verified. MySQL `root` without password failed (`ERROR 1045`). Phase 1 not implemented. No commit/push.

**Risks / follow-up:** Supply MySQL credentials; create databases; attach GitHub remote `aylin410/SQT-clothing-ecommerce` if this folder is not a clone; start Phase 1 only after that.

---
