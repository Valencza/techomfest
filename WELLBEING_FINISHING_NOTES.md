# Wellbeing modules — finishing notes

## Database additions
Three tables are added:
- `organization_invitations`: data undangan organisasi (token disimpan sebagai hash). Schema is ready; email dispatch and accept-invitation flow still need mail credentials and dedicated UI/controller before production use.
- `wellbeing_program_participants`: pendaftaran/kehadiran peserta program.
- `wellbeing_program_evaluations`: rating dan feedback evaluasi; unique per participant/program.

PostgreSQL/Supabase SQL is available at `database/sql/wellbeing_additional_tables_postgresql.sql`.
Laravel migrations are in `database/migrations/wellbeing/2026_12_18_090001...` through `090003...`.

## Apply migrations
Run the wellbeing migration folder explicitly (the folder is nested):

```bash
php artisan migrate --path=database/migrations/wellbeing
```

If the original wellbeing migrations were already applied using that path, Laravel runs only the three new migration files. Back up the database first. Do not execute both the SQL script and Laravel migrations for the same tables; choose one method.

## Implemented in this finishing pass
- Added Eloquent models for invitations, program participants, and program evaluations.
- Added program relationships to the `WellbeingProgram` model and invitations relation to `Organization`.
- Added HR program detail route and view with participant/evaluation aggregate cards.
- Added minimum 10-response threshold before HR sees average evaluation rating.
- Added automatic program status synchronization when the HR program list is opened.

## Still requires configuration / implementation before production
- Invitation email dispatch and secure accept-invitation endpoint (the invitation table is prepared but the flow is not wired to UI yet).
- Employee-facing program registration and evaluation submission pages/controllers.
- Participant attendance management UI for HR.
- Automated tests against the configured PostgreSQL database and browser-level role tests.
- Review whether HR should see program participant identities under the organization's privacy policy; current detail page only shows aggregates.

## PostgreSQL SQL
Use the SQL script in Supabase SQL Editor only if you are not applying the Laravel migrations. The script uses `IF NOT EXISTS` and includes constraints and indexes.
