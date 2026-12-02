# Scanlink

Scanlink logs a code you scanned, what it pointed at, and whether you trusted it.

![List of QR Code Scanner records in Scanlink](docs/screenshots/list.svg)

![New Scans form in Scanlink](docs/screenshots/form.svg)

![Pocket view of Scanlink](docs/screenshots/pocket.svg)

Scanlink is the QR Code Scanner for a person in Kampala. The only working list in the admin is **Scans**. Records live in `qr_scans`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Scanlink when they need label written down before the day moves on. Scanlink logs a code you scanned, what it pointed at, and whether you trusted it. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Scans, and add a row. Each row is one qr code scanner entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Scanlink screens, not a shared mock. The list shows saved rows. The form shows a new scans entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, Points to, Scanned, Trusted.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| Points to | `points_to` | string | free value |
| Scanned | `scanned_at` | datetime | free value |
| Trusted | `trusted` | bool | free value |

- **Label** (`label`) is the string a person fills when they are working in Scanlink. On the Scans screen it is not optional decoration. Example: Label 1.
- **Points to** (`points_to`) is the string a person fills when they are working in Scanlink. On the Scans screen it is not optional decoration. Example: Points to 1.
- **Scanned** (`scanned_at`) is the datetime a person fills when they are working in Scanlink. On the Scans screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Trusted** (`trusted`) is the bool a person fills when they are working in Scanlink. On the Scans screen it is not optional decoration. Example: yes.

## A worked week

| Label | Points to | Scanned | Trusted |
| --- | --- | --- | --- |
| Label 1 | Points to 1 | 2026-12-02 07:30 | yes |
| Label 2 | Points to 2 | 2026-12-03 08:30 | no |
| Label 3 | Points to 3 | 2026-12-04 09:30 | yes |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many scans rows exist.
3. Open **Scans**.
4. Create a row. Start with **Label**.
5. Fill Points to, Scanned, Trusted.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Scanlink does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on qr code scanner.

## Road ahead

- Export the `qr_scans` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Points to** falls due.
- Let two people share one Scanlink login without overwriting each other's last edit.
- Add a quiet weekly email that lists open scans rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

