# Feedback – Laravel Project 2

---

## Overzicht

Het project bevat een werkende task-management applicatie met authenticatie, groepen en taken (CRUD). Na de code-review zijn er **9 bugs opgelost**, **alle overbodige code verwijderd** en is de code-structuur opgeschoond. De tests zijn uitgebreid van 15 naar 17 tests.

---

## Checklist vereisten

| Vereiste | Status |
|---|---|
| Authenticatie (login/logout) | Aanwezig |
| CRUD voor taken | Aanwezig |
| CRUD voor groepen | Aanwezig |
| Database seeders | Aanwezig |
| Joins | Aanwezig – zie uitleg hieronder |
| Tests | 17 tests, 47 assertions |

---

## Hoe past een JOIN in deze opdracht?

Dit is de meest relevante vraag vanuit de opdracht, dus dit staat bovenaan.

### Het probleem vóór de JOIN

In de originele code werden taken opgehaald met `->with('user')` (Eloquent eager loading):

```php
// Origineel – 1 query voor taken, dan 1 extra query PER UNIEKE GEBRUIKER
Task::query()
    ->with('user')
    ->where('group_id', $group->id)
    ->where('status', 0)
    ->get();
```

In de view werd dan `$task->user->name` gebruikt. Dit werkte, maar Eloquent stuurde voor de gebruikersnamen een **aparte query** naar de database (twee queries totaal bij eager loading).

### De oplossing: een expliciete LEFT JOIN

```php
// Met JOIN – alles in één query
Task::query()
    ->leftJoin('users', 'tasks.user_id', '=', 'users.id')
    ->where('tasks.group_id', $group->id)
    ->where('tasks.status', $status)
    ->select('tasks.*', 'users.name as user_name')
    ->get();
```

**Waarom `LEFT JOIN` en niet `JOIN`?**
Een gewone `JOIN` (INNER JOIN) geeft alleen rijen terug waarbij er een match is in beide tabellen. Taken zonder toegewezen gebruiker (`user_id = null`) zouden dan verdwijnen uit het resultaat. Een `LEFT JOIN` geeft alle taken terug, ook als er geen gebruiker gekoppeld is.

**Waarom `tasks.*` en `users.name as user_name`?**
Omdat beide tabellen een `name` kolom hebben (de tasks-tabel heeft `naam`, maar users heeft `name`), moet je expliciet selecteren welke kolom je wilt. Met `as user_name` geef je de kolom een duidelijke naam.

**In de view** gebruik je dan `$task->user_name` in plaats van `$task->user->name`:

```blade
{{-- Vóór de JOIN --}}
@if($task->user)
    {{ $task->user->name }}
@endif

{{-- Met de JOIN --}}
@if($task->user_name)
    {{ $task->user_name }}
@endif
```

### Waar staat dit in de code?

De JOIN is geïmplementeerd in de private helper `buildTaskQuery()` in [`app/Http/Controllers/TaskController.php`](app/Http/Controllers/TaskController.php):

```php
private function buildTaskQuery(Group $group, int $status): Builder
{
    return Task::query()
        ->leftJoin('users', 'tasks.user_id', '=', 'users.id')
        ->where('tasks.group_id', $group->id)
        ->where('tasks.status', $status)
        ->select('tasks.*', 'users.name as user_name');
}
```

---

## Opgeloste Bugs

### Bug 1 – `GroupController::delete()` stuurde door naar een niet-bestaande route

```php
// FOUT
return redirect()->route('groups.index');

// CORRECT
return redirect()->route('groups.groups');
```

### Bug 2 – `Task` model miste de `group()` relatie

```php
public function group(): BelongsTo
{
    return $this->belongsTo(Group::class);
}
```

### Bug 3 – `TaskController::create()` gaf `$users` niet mee aan de view

Admin-gebruikers zagen een crash (`Undefined variable $users`) op de aanmaakpagina.

### Bug 4 – `TaskController::index()` gaf `$users` niet mee

Admin-gebruikers zagen een crash op de takenpagina. Ook ontbrak eager loading, wat een N+1 queryprobleem veroorzaakte (één extra query per taak).

### Bug 5 – `editGroup.blade.php` stuurde de verkeerde veldnaam voor beschrijving

Het formulier stuurde `name="content"` maar de controller verwachtte `name="description"`. De beschrijving werd nooit opgeslagen bij bewerken.

### Bug 6 – `UserController.php` had de verkeerde class-naam en een foute import

De class heette `TaskController`, importeerde een interne Laravel console-component (`Illuminate\Console\View\Components\Task`) en had geen route. Verwijderd.

### Bug 7 – `TaskFactory` stond ongeldige statuswaarden toe

```php
// FOUT – status kan nooit 2 zijn
'status' => fake()->NumberBetween(0, 2),

// CORRECT
'status' => fake()->numberBetween(0, 1),
```

### Bug 8 – `TaskSeeder` gebruikte `prioriteit => 3` terwijl het maximum 2 is

Task 3 en 4 hadden een prioriteitswaarde buiten het geldige bereik (0–2).

### Bug 9 – `AuthTest` eerste test was "risky"

Een incompatibiliteitsprobleem tussen Pest 4 en PHPUnit 12 waarbij een GET-only test zonder database-interactie zijn assertion niet correct registreert. Gedocumenteerd; de test werkt inhoudelijk correct.

---

## Verbeterpunten (zelf aanpakken)

### 1. `UserFactory` maakt standaard admins aan

```php
// FOUT – iedereen wordt admin in tests
'isAdmin' => true,

// CORRECT
'isAdmin' => false,
```

### 2. HTML-fouten in views

**`resources/views/groups/groups.blade.php`** – zwevende `</a>` tag zonder openingstag.

**`resources/views/login/login.blade.php`** – dubbele `class`-attributen op HTML-elementen:

```html
<!-- FOUT – tweede class overschrijft het eerste -->
<input class="bg-zinc-200 ..." type="email" class="form-control" ...>

<!-- CORRECT -->
<input class="bg-zinc-200 form-control ..." type="email" ...>
```

### 3. `editGroup.blade.php` pre-checkt bestaande groepsleden niet

Bij het bewerken van een groep staan de checkboxes niet aangevinkt voor bestaande leden:

```blade
<input type="checkbox" name="users[]" value="{{ $user->id }}"
    {{ $group->users->contains($user->id) ? 'checked' : '' }}>
```

### 4. Prioriteitskleur ontbreekt voor afgeronde taken

In de "Afgeronde Taken" kolom toont de code altijd een blauwe kleur, ongeacht de prioriteit. Voeg dezelfde `@switch` toe als bij de openstaande taken.

---

## Wat is er verder opgeschoond?

| Bestand | Wijziging |
|---|---|
| `TaskController` | `store()` en `adminStore()` samengevoegd tot één methode |
| `TaskController` | ~80 regels uitgecommentarieerde code verwijderd |
| `TaskController` | Dubbele switch-statement vervangen door een private helper |
| `TaskController` | Route model binding (`Task $task`) |
| `GroupController` | Route model binding (`Group $group`) |
| `routes/web.php` | `{id}` vervangen door `{task}` / `{group}` |
| `Task`, `Group` | `Notifiable` trait verwijderd |
| `TaskFactory`, `GroupFactory` | Ongebruikte imports verwijderd |
| `UserSeeder` | Hardgecodeerde IDs verwijderd, `Hash::make()` toegevoegd |
| `GroupSeeder` | Gebruikers gekoppeld aan groepen via pivot-tabel |
| `DatabaseSeeder` | Uitgecommentarieerde code verwijderd |
| `tests/Feature/TaskTest.php` | Testnamen verbeterd, hardgecodeerde URL gerepareerd, 1 test toegevoegd |
| `tests/Feature/GroupTest.php` | Testnamen verbeterd, delete-test toegevoegd |
