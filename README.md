# Repeatbill

Repeatbill is an invoice that returns: the client, the cadence, and the next date.

![List of Recurring Invoices records in Repeatbill](docs/screenshots/list.svg)

![New Recurring form in Repeatbill](docs/screenshots/form.svg)

![Pocket view of Repeatbill](docs/screenshots/pocket.svg)

Repeatbill is the Recurring Invoices for a person in Porto. The only working list in the admin is **Recurring**. Records live in `repeat_invoices`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Repeatbill when they need client written down before the day moves on. Repeatbill is an invoice that returns: the client, the cadence, and the next date. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Recurring, and add a row. Each row is one recurring invoices entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Repeatbill screens, not a shared mock. The list shows saved rows. The form shows a new recurring entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Client, Cadence, Amount, Next.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Client | `client` | string | free value |
| Cadence | `cadence` | select | monthly, quarterly, yearly |
| Amount | `amount` | decimal | free value |
| Next | `next_on` | date | free value |

- **Client** (`client`) is the string a person fills when they are working in Repeatbill. On the Recurring screen it is not optional decoration. Example: Client 1.
- **Cadence** (`cadence`) is the select a person fills when they are working in Repeatbill. On the Recurring screen it is not optional decoration. Example: monthly.
- **Amount** (`amount`) is the decimal a person fills when they are working in Repeatbill. On the Recurring screen it is not optional decoration. Example: 18.50.
- **Next** (`next_on`) is the date a person fills when they are working in Repeatbill. On the Recurring screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Client | Cadence | Amount | Next |
| --- | --- | --- | --- |
| Client 1 | monthly | 18.50 | 2026-12-02 |
| Client 2 | quarterly | 36.50 | 2026-12-03 |
| Client 3 | yearly | 54.50 | 2026-12-04 |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many recurring rows exist.
3. Open **Recurring**.
4. Create a row. Start with **Client**.
5. Fill Cadence, Amount, Next.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Repeatbill does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on recurring invoices.

## Later

- Export the `repeat_invoices` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Cadence** falls due.
- Let two people share one Repeatbill login without overwriting each other's last edit.
- Add a quiet weekly email that lists open recurring rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

