# TP3 Answers

## Question 1 — Replacing the hidden status field value with `sleeping`

A **validation error** is returned: "The selected status is invalid."  
The `Rule::in(Ticket::STATUSES)` rule on the server rejects any value that is not in
`['waiting', 'helping', 'done']`. `sleeping` is not in that list, so the update is
refused and the form is redisplayed with the error message.

---

## Question 2 — SQL produced by `Ticket::waiting()->toSql()`

```sql
select * from "tickets" where "status" = ? order by "id" asc
```

The scope appends a `WHERE status = 'waiting'` clause and an `ORDER BY id ASC` clause
to the base query.

---

## Question 3 — How many people are ahead?

After running `migrate:fresh --seed` there are 8 waiting tickets. When a new ticket is
created it gets the highest id, so all 8 existing tickets have a lower id and are ahead.
The page shows **8 people ahead of you**. This matches the 8 tickets visible in the
Waiting section of the queue.

---

## Question 4 — What do the topic badges contain after the migration?

Before exercise 5 the badges display the raw PHP **object** serialised to a string (or
JSON), because `$ticket->topic` now returns a `Topic` Eloquent model object, not a plain
string. Blade renders the object by calling `__toString()`, which produces something like
`{"id":1,"name":"Git",...}`.  
The fix (exercise 5) is to write `$ticket->topic->name` to access the name property of
the related model.

---

## Question 5 — Replacing an option value with 99 and submitting

The form returns a **validation error**: "The selected topic is invalid."  
The rule `'exists:topics,id'` checks that the submitted value exists as an `id` in the
`topics` table. 99 does not exist, so Laravel rejects it server-side.

---

## Question 6 — How many tickets does a topic have?

It varies (the seeder assigns topics randomly). With 8 tickets distributed across 5
topics, most topics have 1–2 tickets. The topic page shows the exact count for whichever
badge was clicked.

---

## Question 7 — `/queue.json` details

- The list contains **8 items** (all tickets currently in `waiting` status after a fresh
  seed — count varies if statuses have been changed).
- Each item's `topic` object contains: `id`, `name`, `created_at`, `updated_at`.
- Other programs that could consume this data: a **mobile app** (iOS/Android), a
  **Python/Node.js script**, a **dashboard** built with React or Vue, or a
  **screen/display board** in the classroom.

---

## Question 8 — Did your neighbour's project start?

Yes. All required steps are listed in the README in the correct order. The key step that
is easy to forget is `php artisan key:generate` (without it Laravel throws a
"No application encryption key has been specified" error) and answering **yes** when
`migrate` asks to create the SQLite database file.
