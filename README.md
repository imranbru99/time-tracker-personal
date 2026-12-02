# Hourmine

Hourmine logs personal time against a label, the minutes, and whether it was planned.

![List of Time Tracker Personal records in Hourmine](docs/screenshots/list.svg)

![New Hours form in Hourmine](docs/screenshots/form.svg)

![Pocket view of Hourmine](docs/screenshots/pocket.svg)

Hourmine is the Time Tracker Personal for a person in Chattogram. The only working list in the admin is **Hours**. Records live in `personal_hours`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Hourmine when they need label written down before the day moves on. Hourmine logs personal time against a label, the minutes, and whether it was planned. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Hours, and add a row. Each row is one time tracker personal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Hourmine screens, not a shared mock. The list shows saved rows. The form shows a new hours entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, Minutes, Date, Planned.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| Minutes | `minutes` | int | free value |
| Date | `on_date` | date | free value |
| Planned | `planned` | bool | free value |

- **Label** (`label`) is the string a person fills when they are working in Hourmine. On the Hours screen it is not optional decoration. Example: Label 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Hourmine. On the Hours screen it is not optional decoration. Example: 3.
- **Date** (`on_date`) is the date a person fills when they are working in Hourmine. On the Hours screen it is not optional decoration. Example: 2026-12-02.
- **Planned** (`planned`) is the bool a person fills when they are working in Hourmine. On the Hours screen it is not optional decoration. Example: yes.

## A worked week

| Label | Minutes | Date | Planned |
| --- | --- | --- | --- |
| Label 1 | 3 | 2026-12-02 | yes |
| Label 2 | 7 | 2026-12-03 | no |
| Label 3 | 11 | 2026-12-04 | yes |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many hours rows exist.
3. Open **Hours**.
4. Create a row. Start with **Label**.
5. Fill Minutes, Date, Planned.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Hourmine does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on time tracker personal.

## Road ahead

- Export the `personal_hours` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Minutes** falls due.
- Let two people share one Hourmine login without overwriting each other's last edit.
- Add a quiet weekly email that lists open hours rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

