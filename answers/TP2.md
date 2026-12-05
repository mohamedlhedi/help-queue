# TP2 Answers

## Question 1 — Are the ticket names the same after a second `migrate:fresh --seed`?

No, the names are different each time. The factory uses `fake()->firstName()` and
`fake()->randomElement()`, which generate random data on every call. `migrate:fresh`
wipes the database before reseeding, so each run produces a fresh set of random tickets.

---

## Question 2 — `/tickets/999` response and which code looked for the ticket?

A **404 Not Found** response is returned.  
The `show` method uses **route model binding**: the type-hint `Ticket $ticket` in the
method signature tells Laravel to automatically look up a `Ticket` by its primary key
using the `{ticket}` route parameter. When no record with id 999 exists, Laravel
automatically returns 404 — no manual `findOrFail` needed.

---

## Question 3 — `/tickets/create` returned 404 before the route was moved. Why?

Routes are matched **top to bottom**. The `{ticket}` wildcard route was listed before
the `create` route, so the string `"create"` was matched as the `{ticket}` parameter.
Laravel then tried to find a ticket whose id is `"create"`, found nothing, and returned
404. Moving the `create` route **above** the `{ticket}` route fixes the ambiguity.

---

## Question 4 — Error without `@csrf`, and the attack it prevents

Without `@csrf`, submitting the form returns HTTP **419 Page Expired**.  
The CSRF token protects against **Cross-Site Request Forgery (CSRF)**: an attack where
a malicious site tricks a logged-in user's browser into sending an unintended state-
changing request to your application. The hidden token proves the form was served by
your own application.

---

## Question 5 — What happens to the name in try 2? Which part of the view is responsible?

The name typed by the user is **preserved** in the input field after the form is
rejected.  
The `value="{{ old('name') }}"` attribute in the view is responsible: `old('name')`
retrieves the previously submitted value from the session, so the user does not have to
retype it.

---

## Question 6 — Why must validation always run on the server?

Client-side constraints (HTML `<select>` options, `required`, `maxlength`, etc.) can be
bypassed trivially — for example with browser developer tools, `curl`, or any HTTP
client. A user can inject any value they want. Server-side validation is the only
authoritative check; it cannot be circumvented by the client.

---

## Question 7 — Hidden fields in the delete form

The delete form contains two hidden fields:

| Field | Value | Purpose |
|-------|-------|---------|
| `_token` | CSRF token string | Protects against Cross-Site Request Forgery (same as `@csrf` on any form) |
| `_method` | `DELETE` | Method spoofing — HTML forms only support GET and POST, so Laravel reads this field to treat the request as a DELETE |

---

## Question 8 — Comparison of route:list before and after `Route::resource`

**Before (5 manual routes):**
```
GET|HEAD   tickets .................. tickets.index › TicketController@index
POST       tickets .................. tickets.store › TicketController@store
GET|HEAD   tickets/create ......... tickets.create › TicketController@create
GET|HEAD   tickets/{ticket} ........... tickets.show › TicketController@show
DELETE     tickets/{ticket} ..... tickets.destroy › TicketController@destroy
```

**After (`Route::resource` + `->only([...])`):**
```
GET|HEAD   tickets .................. tickets.index › TicketController@index
POST       tickets .................. tickets.store › TicketController@store
GET|HEAD   tickets/create ......... tickets.create › TicketController@create
GET|HEAD   tickets/{ticket} ........... tickets.show › TicketController@show
DELETE     tickets/{ticket} ..... tickets.destroy › TicketController@destroy
```

The route table is **identical**. `Route::resource` works without any changes to the
controller because it follows Laravel's RESTful naming convention: it maps each HTTP
verb + URI pattern to the method name that our controller already implements (`index`,
`create`, `store`, `show`, `destroy`). As long as the controller methods have those
exact names, the resource route connects to them automatically.

---

## Exercise 7.1 — `php artisan route:list --path=tickets` (before resource route)

```
GET|HEAD   tickets .................. tickets.index › TicketController@index
POST       tickets .................. tickets.store › TicketController@store
GET|HEAD   tickets/create ......... tickets.create › TicketController@create
GET|HEAD   tickets/{ticket} ........... tickets.show › TicketController@show
DELETE     tickets/{ticket} ..... tickets.destroy › TicketController@destroy
                                                            Showing [5] routes
```
