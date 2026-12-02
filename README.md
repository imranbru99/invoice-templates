# Invoicestencil

Invoicestencil is a reusable invoice shape: the name, the default note, and the tax mark.

![List of Invoice Templates records in Invoicestencil](docs/screenshots/list.svg)

![New Templates form in Invoicestencil](docs/screenshots/form.svg)

![Pocket view of Invoicestencil](docs/screenshots/pocket.svg)

Invoicestencil is the Invoice Templates for a person in Lagos. The only working list in the admin is **Templates**. Records live in `invoice_stencils`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Invoicestencil when they need template written down before the day moves on. Invoicestencil is a reusable invoice shape: the name, the default note, and the tax mark. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Templates, and add a row. Each row is one invoice templates entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Invoicestencil screens, not a shared mock. The list shows saved rows. The form shows a new templates entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Template, Default note, Tax line, Currency.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Template | `name` | string | free value |
| Default note | `default_note` | text | free value |
| Tax line | `taxed` | bool | free value |
| Currency | `currency` | string | free value |

- **Template** (`name`) is the string a person fills when they are working in Invoicestencil. On the Templates screen it is not optional decoration. Example: Template 1.
- **Default note** (`default_note`) is the text a person fills when they are working in Invoicestencil. On the Templates screen it is not optional decoration. Example: Notes for default note on record 1..
- **Tax line** (`taxed`) is the bool a person fills when they are working in Invoicestencil. On the Templates screen it is not optional decoration. Example: yes.
- **Currency** (`currency`) is the string a person fills when they are working in Invoicestencil. On the Templates screen it is not optional decoration. Example: Currency 1.

## Sample entries

| Template | Default note | Tax line | Currency |
| --- | --- | --- | --- |
| Template 1 | Notes for default note on record 1. | yes | Currency 1 |
| Template 2 | Notes for default note on record 2. | no | Currency 2 |
| Template 3 | Notes for default note on record 3. | yes | Currency 3 |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many templates rows exist.
3. Open **Templates**.
4. Create a row. Start with **Template**.
5. Fill Default note, Tax line, Currency.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Invoicestencil does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on invoice templates.

## Later

- Export the `invoice_stencils` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Default note** falls due.
- Let two people share one Invoicestencil login without overwriting each other's last edit.
- Add a quiet weekly email that lists open templates rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

