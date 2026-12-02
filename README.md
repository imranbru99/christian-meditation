# Quietnave

Quietnave logs a contemplative sit, the verse you repeated, and the minutes the nave stayed quiet around you.

![List in Quietnave](docs/screenshots/list.svg)

![Form in Quietnave](docs/screenshots/form.svg)

![Pocket view of Quietnave](docs/screenshots/pocket.svg)

Quietnave is a Christianity desk for **Christian Meditation**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Stillness** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Quietnave, that week is not a banner. You open **Stillness** and write **Sit** while the date is still true. Quietnave logs a contemplative sit, the verse you repeated, and the minutes the nave stayed quiet around you.

## Screens

The three pictures are this product. The list shows saved stillness rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sit | `sit_name` | string | written by the steward |
| Date | `sat_on` | date | written by the steward |
| Repeated verse | `verse_line` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Alone in the nave | `alone` | bool | written by the steward |
| Method | `method` | select | jesus_prayer, lectio, silence, examen |
| Afterword | `afterword` | text | written by the steward |

**Sit.** On the Stillness form this is the string a steward fills for Quietnave. A saved example from the seeder looks like: Sit 1.

**Date.** On the Stillness form this is the date a steward fills for Quietnave. A saved example from the seeder looks like: 2026-12-02.

**Repeated verse.** On the Stillness form this is the string a steward fills for Quietnave. A saved example from the seeder looks like: Repeated verse 1.

**Minutes.** On the Stillness form this is the int a steward fills for Quietnave. A saved example from the seeder looks like: 3.

**Alone in the nave.** On the Stillness form this is the bool a steward fills for Quietnave. A saved example from the seeder looks like: yes.

**Method.** On the Stillness form this is the select a steward fills for Quietnave. A saved example from the seeder looks like: jesus prayer.

**Afterword.** On the Stillness form this is the text a steward fills for Quietnave. A saved example from the seeder looks like: Notes for afterword on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Sit | Date | Repeated verse | Minutes | Alone in the nave | Method | Afterword |
| --- | --- | --- | --- | --- | --- | --- |
| Sit 1 | 2026-12-02 | Repeated verse 1 | 3 | yes | jesus prayer | Notes for afterword on record 1. |
| Sit 2 | 2026-12-03 | Repeated verse 2 | 7 | no | lectio | Notes for afterword on record 2. |
| Sit 3 | 2026-12-04 | Repeated verse 3 | 11 | yes | silence | Notes for afterword on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Stillness can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts stillness rows and households.
3. Open **Stillness**. Edit a seeded row or create one.
4. Fill Sit, Date, Repeated verse, Minutes, Alone in the nave, Method, Afterword.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Quietnave does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `quiet_sits` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Quietnave row without overwriting each other’s last note.
- Keep a weekly digest that lists open stillness rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

