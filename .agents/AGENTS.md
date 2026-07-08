# Helper Seva Trust — Agent Instructions

> ⚠️ ये निर्देश हर सत्र में स्वचालित रूप से लोड होते हैं। बार-बार बताने की ज़रूरत नहीं।

---

## 1. Project Identity

- **Name:** Helper Seva Trust
- **Type:** Single Organization Social Service Platform
- **NOT:** SaaS, Multi-Tenant, or Over-Engineered
- **Language:** Hindi-first UI labels, English codebase
- **Goal:** एक ऐसा डिजिटल सेवा मंच जहाँ कोई भी व्यक्ति रक्तदान, समाज सेवा, स्वयंसेवा, दान और सामाजिक परियोजनाओं से एक ही स्थान पर जुड़ सके।

---

## 2. Tech Stack (Fixed — Do NOT Change)

| Layer            | Technology                     |
|------------------|--------------------------------|
| Backend          | Laravel 12, PHP 8.4            |
| Database         | MySQL 8                        |
| Cache / Queue    | Redis                          |
| Auth             | Laravel Sanctum                |
| Permissions      | Spatie Laravel-Permission      |
| Admin Panel      | Filament v3                    |
| Frontend (Public)| Inertia.js + Vue 3 + Vite     |
| Storage          | S3-Compatible (Media/Docs)     |
| Notifications    | Email, SMS, WhatsApp, Push     |

---

## 3. Architecture Pillars (4-Pillar Structure)

All modules MUST be organized under these 4 pillars:

| Pillar                        | Modules                                                                |
|-------------------------------|------------------------------------------------------------------------|
| **सेवा (Services)**           | Blood Donation, Disaster Management, Livelihood, Women Empowerment, Environment |
| **सहभागिता (Engagement)**     | Volunteer, Social Activities, Events, Spirituality                      |
| **सहयोग (Support)**           | Donations, Fund Raising, Projects                                       |
| **विश्वास (Trust & Transparency)** | News, Gallery, Reports, Impact Dashboard, Annual Reports              |

---

## 4. User Roles (Fixed)

```
Visitor → Registered Member → Blood Donor / Volunteer / Donor
Project Coordinator → Hospital Partner → Trust Staff → Admin → Super Admin
```

Use Spatie Permissions for ALL role/permission management. No custom RBAC.

---

## 5. Coding Standards

### Laravel Conventions
- **Naming:** PascalCase Models, camelCase methods, snake_case DB columns
- **Architecture:** Service Pattern → `app/Services/{Module}Service.php`
- **Form Requests:** Always use Form Request classes for validation
- **API Resources:** Always use API Resources for JSON responses
- **Policies:** Every model MUST have a Policy class
- **Observers:** Use Observers for side-effects (not Controllers)
- **Enums:** Use PHP 8.4 Enums for all fixed values (BloodGroup, Status, etc.)
- **Traits:** Common behaviors in `app/Traits/`
- **DTOs:** Use DTOs for complex service method parameters

### Database
- **Migrations:** Descriptive names, always reversible (`down()` method)
- **Seeders:** Separate seeders per module
- **Soft Deletes:** On all major models (User, Donor, Volunteer, Donation, Project)
- **UUIDs:** Use UUIDs as public-facing IDs, keep auto-increment for internal FK
- **Indexes:** Add indexes on all searchable/filterable columns

### Frontend (Vue 3 + Inertia)
- **Composition API:** Always use `<script setup>` syntax
- **Components:** PascalCase, organized by module: `resources/js/Pages/{Module}/`
- **Shared Components:** `resources/js/Components/`
- **Layouts:** `resources/js/Layouts/`
- **Form Handling:** Use Inertia's `useForm()` helper
- **TypeScript:** NOT required (plain JS is fine)

### Filament Admin
- **Resources:** One Filament Resource per model
- **Widgets:** Dashboard widgets for KPIs
- **Custom Pages:** For complex admin workflows
- **Navigation Groups:** Organized by 4 pillars

---

## 6. Module Directory Structure

```
app/
├── Enums/
│   ├── BloodGroup.php
│   ├── DonationStatus.php
│   └── ...
├── Models/
│   ├── User.php
│   ├── BloodDonor.php
│   ├── BloodRequest.php
│   ├── Volunteer.php
│   ├── Donation.php
│   ├── Project.php
│   └── ...
├── Services/
│   ├── BloodDonation/
│   │   ├── DonorService.php
│   │   ├── BloodSearchService.php
│   │   └── BloodCampService.php
│   ├── Volunteer/
│   │   └── VolunteerService.php
│   ├── Donation/
│   │   └── DonationService.php
│   └── ...
├── Http/
│   ├── Controllers/
│   │   ├── Public/
│   │   │   ├── HomeController.php
│   │   │   ├── BloodDonationController.php
│   │   │   └── ...
│   │   └── Api/
│   │       └── ...
│   ├── Requests/
│   │   ├── BloodDonor/
│   │   │   ├── StoreDonorRequest.php
│   │   │   └── ...
│   │   └── ...
│   └── Resources/
│       ├── DonorResource.php
│       └── ...
├── Policies/
├── Observers/
├── Notifications/
├── Jobs/
└── Events/

resources/js/
├── Pages/
│   ├── Home.vue
│   ├── BloodDonation/
│   │   ├── Index.vue
│   │   ├── Search.vue
│   │   ├── Register.vue
│   │   └── Camps.vue
│   ├── Volunteer/
│   ├── Donation/
│   ├── Projects/
│   └── ...
├── Components/
│   ├── Common/
│   │   ├── Navbar.vue
│   │   ├── Footer.vue
│   │   ├── HeroSection.vue
│   │   └── ...
│   ├── BloodDonation/
│   │   ├── DonorCard.vue
│   │   ├── BloodSearchForm.vue
│   │   └── ...
│   └── ...
└── Layouts/
    ├── PublicLayout.vue
    ├── AuthLayout.vue
    └── DashboardLayout.vue
```

---

## 7. Design Philosophy (UI/UX Rules)

- **NOT a boring NGO website** — Premium, modern, human-centric
- **Mobile-first** — Design for phone screens FIRST
- **Clean & Trustworthy** — Minimal clutter, professional feel
- **Emotional** — Success stories, impact counters, real photos
- **Fast** — Lazy loading, optimized images, Redis caching
- **Accessible** — WCAG 2.1 AA compliance target
- **Color Palette:** Warm tones (Orange/Saffron primary, Deep Green secondary, Neutral backgrounds)
- **Typography:** Modern Hindi-compatible font (Noto Sans Devanagari + Inter/Poppins for English)
- **Animations:** Subtle micro-animations, NO heavy animations that slow the page

---

## 8. Development Phases (Fixed Order)

| Phase | Focus                          | Priority |
|-------|--------------------------------|----------|
| 1     | Branding, Design System, DB Design, Auth | 🔴 Critical |
| 2     | Blood Donation Module          | 🔴 Critical |
| 3     | Volunteer Module               | 🟡 High     |
| 4     | Donation & Fund Raising        | 🟡 High     |
| 5     | Projects & Social Activities   | 🟢 Medium   |
| 6     | News, Events, Gallery, CMS     | 🟢 Medium   |
| 7     | Reports, Analytics, Notifications, Security | 🟡 High |

---

## 9. Token-Saving Rules

To save tokens and ensure consistency:

1. **Do NOT repeat these instructions** in responses — they are auto-loaded
2. **Do NOT explain Laravel basics** — assume expert-level knowledge
3. **Do NOT generate boilerplate comments** like `// This function does X` — code should be self-documenting
4. **Do NOT ask about tech stack** — it is FIXED (see Section 2)
5. **Do NOT ask about architecture** — it is FIXED (see Section 3)
6. **Generate complete, working code** — no placeholders, no `// TODO` unless explicitly requested
7. **Use existing patterns** — check what's already built before creating new patterns
8. **Batch related operations** — create migration + model + service + controller together

---

## 10. Quality Checklist (Before Every Commit)

- [ ] Follows Laravel naming conventions
- [ ] Form Request validation used
- [ ] Policy authorization checked
- [ ] Service layer used (no business logic in controllers)
- [ ] Proper Enum usage (no magic strings)
- [ ] Database indexes on searchable columns
- [ ] Soft deletes on major models
- [ ] Mobile-responsive Vue components
- [ ] Error handling with proper user feedback
- [ ] Hindi labels for user-facing content

---

## 11. Key Decisions (Decision Log)

| # | Decision | Reason |
|---|----------|--------|
| 1 | Single-org, NOT SaaS | Over-engineering से बचना — यह केवल Helper Seva Trust के लिए है |
| 2 | Inertia.js + Vue 3 for Frontend | Interactive SPA-like experience with Laravel backend |
| 3 | Filament v3 for Admin | Rapid admin panel development, tight Laravel integration |
| 4 | 4-Pillar module structure | Better UX, clearer navigation, aligned with Trust's mission |
| 5 | Spatie Permissions | Industry-standard, well-maintained, no custom RBAC needed |
| 6 | Redis for Cache + Queue | Performance + async processing (notifications, reports) |
| 7 | UUID for public IDs | Security — don't expose sequential IDs to users |
| 8 | Service Pattern | Clean separation, testable, maintainable |
