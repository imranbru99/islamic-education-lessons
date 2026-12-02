# Madrasahour

Madrasahour plans a class, the book on the desk, the teacher, and the homework ayah the students take home.

![List in Madrasahour](docs/screenshots/list.svg)

![Form in Madrasahour](docs/screenshots/form.svg)

![Pocket view of Madrasahour](docs/screenshots/pocket.svg)

Madrasahour is a Islam desk for **Islamic Education Lessons**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Classes** and **Households**.

## The practice

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Madrasahour, that week is not a banner. You open **Classes** and write **Class** while the date is still true. Madrasahour plans a class, the book on the desk, the teacher, and the homework ayah the students take home.

## Visuals

The three pictures are this product. The list shows saved classes rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Class | `class_name` | string | written by the steward |
| Book | `book_name` | string | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Taught | `taught_on` | date | written by the steward |
| Homework ayah | `homework_ayah` | string | written by the steward |
| Ready | `ready` | bool | written by the steward |
| Plan | `plan` | text | written by the steward |

**Class.** On the Classes form this is the string a steward fills for Madrasahour. A saved example from the seeder looks like: Class 1.

**Book.** On the Classes form this is the string a steward fills for Madrasahour. A saved example from the seeder looks like: Book 1.

**Teacher.** On the Classes form this is the string a steward fills for Madrasahour. A saved example from the seeder looks like: Teacher 1.

**Taught.** On the Classes form this is the date a steward fills for Madrasahour. A saved example from the seeder looks like: 2026-12-02.

**Homework ayah.** On the Classes form this is the string a steward fills for Madrasahour. A saved example from the seeder looks like: Homework ayah 1.

**Ready.** On the Classes form this is the bool a steward fills for Madrasahour. A saved example from the seeder looks like: yes.

**Plan.** On the Classes form this is the text a steward fills for Madrasahour. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Class | Book | Teacher | Taught | Homework ayah | Ready | Plan |
| --- | --- | --- | --- | --- | --- | --- |
| Class 1 | Book 1 | Teacher 1 | 2026-12-02 | Homework ayah 1 | yes | Notes for plan on record 1. |
| Class 2 | Book 2 | Teacher 2 | 2026-12-03 | Homework ayah 2 | no | Notes for plan on record 2. |
| Class 3 | Book 3 | Teacher 3 | 2026-12-04 | Homework ayah 3 | yes | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Classes can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts classes rows and households.
3. Open **Classes**. Edit a seeded row or create one.
4. Fill Class, Book, Teacher, Taught, Homework ayah, Ready, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Madrasahour does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `madrasa_lessons` when a household asks for its own copy.
- Remind stewards the day before a dated **Book** falls due.
- Let two people edit the same Madrasahour row without overwriting each other’s last note.
- Keep a weekly digest that lists open classes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

