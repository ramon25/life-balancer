# LifeBalancer

Persoenliche Life-Balance-App fuer Ramon. Symfony 7 PWA mit Dark Theme, mobile-first.
Laeuft unter `https://lifebalancer.ddev.site`.

## Tech Stack

- Symfony 7.2, PHP 8.3, DDEV
- Doctrine ORM, SQLite (dev)
- Tailwind CSS v4, Flowbite
- Hotwire (Turbo + Stimulus)
- Symfony AssetMapper (importmap, kein Webpack)
- Chart.js (Radar Chart via Symfony UX)
- PWA (spomky-labs/pwa-bundle)

## Architektur

- **5 Lebensbereiche** (LifeArea Enum): Job, Sandra (Partner), Nora (Kind), Haushalt, Nebenprojekte
- **Balance-Score**: Gewichteter Algorithmus (40% Aktivitaet, 40% Reflexion, 20% Aktualitaet)
- **Entities**: Entry, SandraMemory, ImportantDate, DailyReflection, Nudge, NoraMilestone, WeeklyReport, User
- **Enums**: LifeArea, EntryType, EntrySource, Priority, NudgeType, SandraMemoryCategory, NoraMilestoneCategory
- **Services**: BalanceScoreService, DashboardService
- Dark-Only Theme, iOS-optimierte PWA

## Kritische Dateien

- `src/Enum/LifeArea.php` - Zentrales Enum, referenziert von allen Entities
- `src/Entity/Entry.php` - Haupt-Entity, setzt Pattern fuer alle anderen
- `src/Service/BalanceScoreService.php` - Kern-Algorithmus fuer Balance-Berechnung
- `assets/styles/app.css` - Tailwind v4 + Design Tokens
- `templates/layouts/app.html.twig` - App Shell mit Bottom Nav
- `config/packages/security.yaml` - Auth-Architektur

## Konventionen

- Deutsche UI-Texte, Code auf Englisch
- Alle Entities nutzen TimestampableTrait (createdAt, updatedAt)
- CSRF-Schutz auf allen POST-Aktionen
- Controller: manuelle Request-Verarbeitung (keine Symfony Forms)
- Stimulus Controller: `assets/controllers/{feature}/{name}_controller.js`
- Templates: `templates/{feature}/{action}.html.twig`

---

## Roadmap

### Phase 1: Foundation - ERLEDIGT

- DDEV Setup, Symfony Skeleton, Entities + Migrationen
- Login/Auth (Email + Passwort)
- Dashboard mit Balance Wheel (Radar Chart), Feed, Quick Actions
- Entry CRUD mit Area/Type-Filtern, Quick-Entry Bottom Sheet
- Grundlegende Sandra/Reflexion/Nora-Seiten
- API-Endpoints (Entries, Dashboard, Nudges, Reflections, Sandra)
- PWA Manifest, Dark Theme, Bottom Navigation

### Phase 2: Sandra & Reflexion - ERLEDIGT

- Sandra Memory Bank: vollstaendiges CRUD (show/edit/delete)
- Sandra: Kategorie-Filter (horizontale Tabs), Suchfeld mit Debounce
- SandraMemoryCategory: deutsche Labels, icon(), color()
- Wichtige Daten: eigener Controller `/sandra/dates` mit CRUD
- Reminder-Command: `app:check-date-reminders` (Cron: `0 8 * * *`)
- Reflexion: Multi-Step Wizard (4 Steps: Energie, Areas, Texte, Summary)
- Reflexion: History-Seite mit Monatsnavigation, Einzel-Ansicht
- Balance Wheel: Fix (array_values, fill:true), klickbare Area-Labels

### Phase 3: Integrationen

- Jira REST API v3 (Issues, Worklog) -> automatische Job-Entries
- Google Calendar OAuth 2.0 (readonly) -> Events als Entries
- Bring API (Einkaufsliste) -> Haushalt-Entries
- Open-Meteo Weather API (Steinhausen CH) -> Wetter-basierte Vorschlaege
- Home Tasker Import -> Haushalt-Entries

### Phase 4: AI & Nudges

- Claude API Entry-Klassifikation (Haiku-Modell)
- Nudge-Engine mit Cron-Jobs (Morgen 07:00, Abend 20:30)
- Woechentliche AI-Analyse (Sonntag 20:00) -> WeeklyReport
- Sandra-spezifische Nudge-Logik (Balance-Schwellenwert, Tage-seit-letztem-Eintrag)
- Wochenplan-Awareness (Mo-Mi Buero, Do HomeOffice, Fr Papatag)
- AI-Summary fuer DailyReflection (aiSummary Feld existiert)
- `src/Service/AI/ClaudeService.php` existiert als Wrapper

### Phase 5: Polish

- Push Notifications (Web Push API)
- ~~Nora-Modul CRUD + Timeline + Kategorie-Enum~~ ERLEDIGT
- Nora Foto-Upload, Wetter-Aktivitaetsvorschlaege
- Streak & Achievement System
- Onboarding-Wizard
- Performance-Optimierung
- Fortrabbit Deployment

## Offene Punkte

- PWA Service Worker ist noch deaktiviert
- Cron fuer `app:check-date-reminders` muss in DDEV/Prod eingerichtet werden
- WeeklyReport hat noch keinen Generator-Command
- NoraMilestone: Foto-Upload noch nicht implementiert (media-Feld ungenutzt)
