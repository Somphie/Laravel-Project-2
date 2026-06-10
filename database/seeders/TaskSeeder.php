<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'group_id' => 1,
            'naam' => 'Login pagina toevoegen',
            'content' => 'Voeg een login pagina toe.',
            'status' => 1,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 1,
            'naam' => 'Authenticatie implementeren',
            'content' => 'Implementeer authenticatie.',
            'status' => 1,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 1,
            'naam' => 'Registratie pagina toevoegen',
            'content' => 'Voeg een registratie pagina toe.',
            'status' => 0,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 1,
            'naam' => 'Profiel pagina toevoegen',
            'content' => 'Voeg een profiel pagina toe.',
            'status' => 0,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 1,
            'naam' => 'Wachtwoord reset functionaliteit',
            'content' => 'Implementeer wachtwoord reset.',
            'status' => 0,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 2,
            'naam' => 'Winkelmandje toevoegen',
            'content' => 'Voeg een winkelmandje toe.',
            'status' => 0,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 2,
            'naam' => 'Bestelling plaatsen',
            'content' => 'Implementeer bestelling plaatsen.',
            'status' => 0,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 2,
            'naam' => 'Producten weergeven',
            'content' => 'Voeg een pagina toe waar producten worden weergegeven.',
            'status' => 1,
            'prioriteit' => 2,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 2,
            'naam' => 'Betalingsgateway integreren',
            'content' => 'Integreer een betalingsgateway.',
            'status' => 1,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 3,
            'naam' => 'Bedrijven zoeken',
            'content' => 'Zoek naar beschikbare bedrijven.',
            'status' => 1,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 3,
            'naam' => 'Mails versturen',
            'content' => 'Verstuur mails.',
            'status' => 1,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 3,
            'naam' => 'Afspraak maken',
            'content' => 'Maak een afspraak.',
            'status' => 0,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
        Task::create([
            'group_id' => 3,
            'naam' => 'Contract ontvangen',
            'content' => 'Ontvang contract.',
            'status' => 0,
            'prioriteit' => 1,
            'deadline' => now()->addDays(7),
        ]);
    }
}
