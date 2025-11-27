<?php

namespace Database\Seeders;

use App\Models\Opponent;
use App\Models\Player;
use App\Models\Referee;
use App\Models\Team;
use Illuminate\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Crea i giocatori U19
        $players = [
            ['surname' => 'Cortinovis', 'name' => 'Andrea', 'birth_date' => '2006-01-15', 'number' => 1],
            ['surname' => 'Brioschi', 'name' => 'Emanuele', 'birth_date' => '2006-02-20', 'number' => 2],
            ['surname' => 'Rusconi', 'name' => 'Simone', 'birth_date' => '2006-03-10', 'number' => 3],
            ['surname' => 'Ratti', 'name' => 'Leandro', 'birth_date' => '2006-04-05', 'number' => 4],
            ['surname' => 'Abuagela', 'name' => 'Mohammed', 'birth_date' => '2006-05-12', 'number' => 5],
            ['surname' => 'Redaelli', 'name' => 'Alex', 'birth_date' => '2006-06-18', 'number' => 6],
            ['surname' => 'Perego', 'name' => 'Marco', 'birth_date' => '2006-07-22', 'number' => 7],
            ['surname' => 'Bertani', 'name' => 'Andrea', 'birth_date' => '2006-08-08', 'number' => 8],
            ['surname' => 'Magni', 'name' => 'Andrea', 'birth_date' => '2006-09-14', 'number' => 9],
            ['surname' => 'Cereda', 'name' => 'Davide', 'birth_date' => '2006-10-30', 'number' => 10],
            ['surname' => 'Colombo', 'name' => 'Alessandro', 'birth_date' => '2006-11-25', 'number' => 11],
            ['surname' => 'D\'amico', 'name' => 'Stefano', 'birth_date' => '2006-12-01', 'number' => 12],
            ['surname' => 'Scotti', 'name' => 'Francesco', 'birth_date' => '2007-01-17', 'number' => 13],
            ['surname' => 'Binda', 'name' => 'Alessandro', 'birth_date' => '2007-02-28', 'number' => 14],
            ['surname' => 'Riva', 'name' => 'Marco', 'birth_date' => '2007-03-09', 'number' => 15],
            ['surname' => 'Mandelli', 'name' => 'Filippo', 'birth_date' => '2007-04-21', 'number' => 16],
            ['surname' => 'Brambilla', 'name' => 'Gabriele', 'birth_date' => '2007-05-15', 'number' => 17],
        ];

        $createdPlayers = [];
        foreach ($players as $playerData) {
            $createdPlayers[] = Player::create($playerData);
        }

        // Crea la squadra U19
        $team = Team::create([
            'name' => 'U19',
            'club' => 'Aurora 1966 Trezzo',
            'jersey_colors' => ['Rosso', 'Bianco'],
        ]);

        // Associa tutti i giocatori alla squadra
        foreach ($createdPlayers as $player) {
            $team->players()->attach($player->id);
        }

        // Crea alcune squadre avversarie
        $opponents = [
            'Pallacanestro Carugate',
            'Basket Vimercate',
            'Virtus Paderno',
            'Aurora Desio',
            'Basket Seregno',
            'Robur Saronno',
        ];

        foreach ($opponents as $name) {
            Opponent::create(['name' => $name]);
        }

        // Crea alcuni arbitri
        $referees = [
            'Rossi Mario',
            'Bianchi Luigi',
            'Verdi Giuseppe',
        ];

        foreach ($referees as $name) {
            Referee::create(['name' => $name]);
        }
    }
}
