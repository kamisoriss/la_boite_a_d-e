<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BoiteADesSeeder extends Seeder
{
    public function run(): void
    {
        $db = DB::connection('pgsql');

        // 1. Table ROLE (Id_ROLE, role_name)
        $db->table('role')->insert([
            ['role_name' => 'USER'],
            ['role_name' => 'ADMIN'],
        ]);

        // 2. Table USERS (Id_USERS, first_name, last_name, email, password_hash, Id_ROLE)
        $db->table('users')->insert([
            [
                'first_name' => 'Alice',
                'last_name' => 'Martin',
                'email' => 'client@laboiteades.fr',
                'password_hash' => Hash::make('password123'),
                'id_role' => 1, // USER
            ],
            [
                'first_name' => 'Gérant',
                'last_name' => 'Admin',
                'email' => 'admin@laboiteades.fr',
                'password_hash' => Hash::make('password123'),
                'id_role' => 2, // ADMIN
            ],
        ]);

        // 3. Table TABLES (Id_TABLES, name, capacity, is_active)
        $db->table('tables')->insert([
            ['name' => 'Table 1 - Coin Fenêtre', 'capacity' => 4, 'is_active' => true],
            ['name' => 'Table 2 - Grande Tablée', 'capacity' => 6, 'is_active' => true],
            ['name' => 'Table 3 - Duo Cosy', 'capacity' => 2, 'is_active' => true],
            ['name' => 'Table 4 - Salon Privé', 'capacity' => 8, 'is_active' => true],
            ['name' => 'Table 5 - En réparation', 'capacity' => 4, 'is_active' => false],
        ]);

        // 4. Table GAMES (Id_GAMES, title, description, image_url, category, min_players, max_players, duration_min, difficulty, status, rules_summary)
        $db->table('games')->insert([
            [
                'title' => 'Catan',
                'description' => 'Colonisez une île riche en ressources et négociez avec vos adversaires.',
                'image_url' => 'http://127.0.0',
                'category' => 'Stratégie',
                'min_players' => 3,
                'max_players' => 4,
                'duration_min' => 90,
                'difficulty' => 'Moyen',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Collectez bois, argile, blé, mouton et pierre pour bâtir routes, colonies et villes. Le premier à 10 points gagne.',
            ],
            [
                'title' => 'Dixit',
                'description' => 'Un jeu de devinettes poétique et illustré qui fait appel à votre imagination.',
                'image_url' => 'http://127.0.0',
                'category' => 'Ambiance',
                'min_players' => 3,
                'max_players' => 8,
                'duration_min' => 30,
                'difficulty' => 'Facile',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Le conteur donne un indice sur l’une de ses cartes. Les autres joueurs choisissent une carte proche, puis tout le monde vote.',
            ],
            [
                'title' => '7 Wonders',
                'description' => 'Prenez la tête de l’une des sept grandes cités du monde antique.',
                'image_url' => 'http://127.0.0',
                'category' => 'Stratégie',
                'min_players' => 3,
                'max_players' => 7,
                'duration_min' => 45,
                'difficulty' => 'Moyen',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Choisissez une carte par tour, passez le reste à votre voisin et développez votre merveille sur trois âges.',
            ],
            [
                'title' => 'Pandemic',
                'description' => 'Travaillez en équipe pour stopper quatre épidémies mondiales avant qu’il ne soit trop tard.',
                'image_url' => 'http://127.0.0',
                'category' => 'Coopératif',
                'min_players' => 2,
                'max_players' => 4,
                'duration_min' => 60,
                'difficulty' => 'Moyen',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Chaque joueur incarne un spécialiste avec un pouvoir unique. Coordonnez vos actions pour découvrir les 4 remèdes.',
            ],
            [
                'title' => 'Azul',
                'description' => 'Décorez les murs du palais royal d’Evora avec de magnifiques tuiles en céramique.',
                'image_url' => 'http://127.0.0',
                'category' => 'Famille',
                'min_players' => 2,
                'max_players' => 4,
                'duration_min' => 40,
                'difficulty' => 'Facile',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Sélectionnez des tuiles de même couleur dans les fabriques et alignez-les sur votre plateau pour marquer des points.',
            ],
            [
                'title' => 'Code Names',
                'description' => 'Deux équipes d’espions s’affrontent pour retrouver leurs agents secrets grâce à des indices d’un seul mot.',
                'image_url' => 'http://127.0.0',
                'category' => 'Ambiance',
                'min_players' => 4,
                'max_players' => 8,
                'duration_min' => 20,
                'difficulty' => 'Facile',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Le maître-espion donne un mot et un chiffre. Son équipe doit deviner les cartes correspondantes sans toucher l’assassin.',
            ],
            [
                'title' => 'Terraforming Mars',
                'description' => 'Incarnez une corporation et rendez la planète Mars habitable pour l’humanité.',
                'image_url' => 'http://127.0.0',
                'category' => 'Expert',
                'min_players' => 1,
                'max_players' => 5,
                'duration_min' => 150,
                'difficulty' => 'Difficile',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Jouez des cartes projet pour augmenter la température, le niveau d’oxygène et créer des océans sur le plateau.',
            ],
            [
                'title' => 'Les Aventuriers du Rail : Europe',
                'description' => 'Reliez les plus grandes villes d’Europe en construisant vos lignes ferroviaires.',
                'image_url' => 'http://127.0.0',
                'category' => 'Famille',
                'min_players' => 2,
                'max_players' => 5,
                'duration_min' => 60,
                'difficulty' => 'Facile',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Piochez des cartes wagon, prenez possession des routes entre les villes et complétez vos cartes destination secrètes.',
            ],
            [
                'title' => 'Unlock! Escape Adventures',
                'description' => 'Vivez l’expérience d’un véritable escape game autour d’une table avec des cartes et une application.',
                'image_url' => 'http://127.0.0',
                'category' => 'Coopératif',
                'min_players' => 2,
                'max_players' => 6,
                'duration_min' => 60,
                'difficulty' => 'Moyen',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Fouillez les lieux, combinez des objets et résolvez des énigmes en moins de 60 minutes.',
            ],
            [
                'title' => 'Splendor',
                'description' => 'Devenez un riche marchand de la Renaissance en acquérant mines et pierres précieuses.',
                'image_url' => 'http://127.0.0',
                'category' => 'Famille',
                'min_players' => 2,
                'max_players' => 4,
                'duration_min' => 30,
                'difficulty' => 'Facile',
                'status' => 'AVAILABLE',
                'rule_summary' => 'Récupérez des jetons gemmes pour acheter des cartes développement qui offrent des réductions permanentes et du prestige.',
            ],
            [
                'title' => 'Mysterium',
                'description' => 'Un fantôme muet envoie des visions abstraites aux médiums pour résoudre le mystère de sa mort.',
                'image_url' => 'http://127.0.0',
                'category' => 'Coopératif',
                'min_players' => 2,
                'max_players' => 7,
                'duration_min' => 45,
                'difficulty' => 'Moyen',
                'status' => 'MAINTENANCE',
                'rule_summary' => 'Le fantôme distribue des cartes visions illustrées ; les enquêteurs doivent identifier le suspect, le lieu et l’arme.',
            ],
            [
                'title' => 'Time’s Up! Party',
                'description' => 'Faites deviner un maximum de personnalités à votre équipe en trois manches de plus en plus drôles.',
                'image_url' => 'http://127.0.0',
                'category' => 'Ambiance',
                'min_players' => 4,
                'max_players' => 12,
                'duration_min' => 40,
                'difficulty' => 'Facile',
                'status' => 'LOST',
                'rule_summary' => 'Manche 1 : parlez librement. Manche 2 : un seul mot autorisé. Manche 3 : uniquement par mime.',
            ],
        ]);
        $db->table('reservation')->insert([
            [
                'reservation_date' => now()->addDays(2)->toDateString(),
                'time_slot_start_at' => '18:00:00',
                'time_slot_end_at' => '21:00:00',
                'participants' => '4',
                'status' => 'CONFIRMED',
                'created_at' => now(),
                'id_tables' => 1,
                'id_users' => 1,
            ],
            [
                'reservation_date' => now()->addDays(5)->toDateString(),
                'time_slot_start_at' => '14:00:00',
                'time_slot_end_at' => '17:00:00',
                'participants' => '5',
                'status' => 'PENDING',
                'created_at' => now(),
                'id_tables' => 2,
                'id_users' => 1,
            ],
        ]);
// 6. Table pivot GAME_RESERVATION (Id_GAMES, Id_RESERVATION)
        $db->table('game_reservation')->insert([
            ['id_games' => 1, 'id_reservation' => 1], // Catan sur la réservation 1
            ['id_games' => 2, 'id_reservation' => 1], // Dixit sur la réservation 1
            ['id_games' => 3, 'id_reservation' => 2], // 7 Wonders sur la réservation 2
        ]);
    }
}

