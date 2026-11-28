# Student Results Portal: Architecture (Laravel)

Merge these folders into a fresh project created with:
composer create-project laravel/laravel results-portal

## Request flow
Route -> Middleware -> FormRequest (validate) -> Controller (thin) -> Service (business rules)
-> Repository (database queries) -> Model -> Resource/View (output)

## app/
- Console/Commands: artisan commands, e.g. GenerateScratchCards, BackupDatabase
- Enums: Section (primary, secondary), RoleName, CardStatus, TermName, ResultStatus
- Events / Listeners: ResultsPublished, ScratchCardUsed, ResultsImported, with their listeners (logging, notifications)
- Exceptions: custom errors, e.g. InvalidScratchCardException, CardLimitReachedException
- Exports: Laravel Excel exports (scratch card CSV, result sheets)
- Imports: Laravel Excel imports (students CSV, primary all-subjects sheet, secondary single-subject sheet)
- Http/Controllers: Admin, Teacher, Public (check result page), Auth
- Http/Middleware: role checks, section checks, scratch card throttle
- Http/Requests: form validation, grouped by Admin, Teacher, Public
- Http/Resources: API-style output shaping (result slips)
- Jobs: queued work, e.g. ProcessResultImport, GenerateCardBatch
- Models: User, Student, SchoolClass, Subject, TeacherAssignment, SessionTerm, Result, ScratchCard, CheckLog, UploadLog
- Notifications: optional email or in-app notices
- Observers: model hooks, e.g. compute total and grade when a Result is saved
- Policies: who may enter or edit which results (primary class teacher vs secondary subject teacher)
- Providers: service bindings, including repository interfaces to implementations
- Repositories (+ Contracts): all database queries live here, behind interfaces
- Rules: custom validation, e.g. ScoreWithinSectionMax, MatricNumberExists
- Services: business logic: ResultService, ScratchCardService, ImportService, GradingService, PublishService
- Support: small helpers (matric number formatter, PIN generator)
- Traits: reusable bits, e.g. LogsActivity, BelongsToSection

## Back end beyond app/
- database/migrations, seeders, factories: tables, sample data, test data
- routes: web.php, admin.php, teacher.php (split by role)
- config: grading scales, section limits, scratch card limits
- tests/Feature and tests/Unit: policy, scratch card and import tests
- storage/app/imports and exports: temporary upload and export files
- lang: text strings

## Front end (resources/)
- views/layouts: app layout, public layout, print layout
- views/components: Blade components (buttons, tables, alerts, score grid)
- views/partials: header, footer, flash messages
- views/public: home, check result page
- views/auth: staff login
- views/admin/*: teachers, students, classes, subjects, scratch-cards, results
- views/teacher/primary: all-subjects entry grid
- views/teacher/secondary: single-subject entry grid
- views/results: result slip for primary and secondary, print-ready
- css: Tailwind plus print.css for A4 result slips
- js: Alpine.js and the score grid scripts
- Built with Vite (Laravel's default), Blade templates, Tailwind CSS, Alpine.js
