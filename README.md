# Tableshare

Tableshare plans one interfaith table: who is hosting, which traditions are in the room, and the question you agreed not to debate.

![List in Tableshare](docs/screenshots/list.svg)

![Form in Tableshare](docs/screenshots/form.svg)

![Pocket view of Tableshare](docs/screenshots/pocket.svg)

Tableshare is a Multi-faith desk for **Interfaith Community**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Gatherings** and **Circle**.

## The work this week

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Tableshare, that week is not a banner. You open **Gatherings** and write **Gathering** while the date is still true. Tableshare plans one interfaith table: who is hosting, which traditions are in the room, and the question you agreed not to debate.

## Screens

The three pictures are this product. The list shows saved gatherings rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Gathering | `gathering_name` | string | written by the steward |
| Host | `host_name` | string | written by the steward |
| Meets | `meets_on` | date | written by the steward |
| Traditions present | `traditions` | string | written by the steward |
| Seats | `seats` | int | written by the steward |
| Debate stayed off | `debate_off` | bool | written by the steward |
| Shared question | `question` | text | written by the steward |

**Gathering.** On the Gatherings form this is the string a steward fills for Tableshare. A saved example from the seeder looks like: Gathering 1.

**Host.** On the Gatherings form this is the string a steward fills for Tableshare. A saved example from the seeder looks like: Host 1.

**Meets.** On the Gatherings form this is the date a steward fills for Tableshare. A saved example from the seeder looks like: 2026-12-02.

**Traditions present.** On the Gatherings form this is the string a steward fills for Tableshare. A saved example from the seeder looks like: Traditions present 1.

**Seats.** On the Gatherings form this is the int a steward fills for Tableshare. A saved example from the seeder looks like: 3.

**Debate stayed off.** On the Gatherings form this is the bool a steward fills for Tableshare. A saved example from the seeder looks like: yes.

**Shared question.** On the Gatherings form this is the text a steward fills for Tableshare. A saved example from the seeder looks like: Notes for shared question on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Gathering | Host | Meets | Traditions present | Seats | Debate stayed off | Shared question |
| --- | --- | --- | --- | --- | --- | --- |
| Gathering 1 | Host 1 | 2026-12-02 | Traditions present 1 | 3 | yes | Notes for shared question on record 1. |
| Gathering 2 | Host 2 | 2026-12-03 | Traditions present 2 | 7 | no | Notes for shared question on record 2. |
| Gathering 3 | Host 3 | 2026-12-04 | Traditions present 3 | 11 | yes | Notes for shared question on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Gatherings can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts gatherings rows and circle.
3. Open **Gatherings**. Edit a seeded row or create one.
4. Fill Gathering, Host, Meets, Traditions present, Seats, Debate stayed off, Shared question.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Tableshare does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `table_nights` when a household asks for its own copy.
- Remind stewards the day before a dated **Host** falls due.
- Let two people edit the same Tableshare row without overwriting each other’s last note.
- Keep a weekly digest that lists open gatherings rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

