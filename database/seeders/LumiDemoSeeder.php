<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Post;
use App\Models\User;

class LumiDemoSeeder extends Seeder
{
    public function run(): void
    {
        // EVENTOS REAIS

        $eventos = [
            [
                'title' => '2026 K-POP Chronicle Live SUHO Fan-Con',
                'group_name' => 'EXO / SUHO',
                'event_date' => '2026-12-20',
                'event_time' => '20:00:00',
                'city' => 'São Paulo - SP',
                'location' => 'Komplexo Tempo',
                'description' => 'Fan-con de SUHO. Consulte as informações e condições de entrada na página oficial.',
                'ticket_url' => 'https://bileto.sympla.com.br/event/128200',
            ],
            [
                'title' => 'HEYOON - Seriously on Tour',
                'group_name' => 'HEYOON',
                'event_date' => '2027-01-20',
                'event_time' => '19:00:00',
                'city' => 'Fortaleza - CE',
                'location' => 'Valentina Club',
                'description' => 'Apresentação da turnê Seriously on Tour.',
                'ticket_url' => 'https://www.passline.com/eventos/heyoon-seriously-on-tour-in-fortaleza',
            ],
            [
                'title' => 'HEYOON - Seriously on Tour',
                'group_name' => 'HEYOON',
                'event_date' => '2027-01-22',
                'event_time' => '19:00:00',
                'city' => 'Rio de Janeiro - RJ',
                'location' => 'Kalesa',
                'description' => 'Apresentação da turnê Seriously on Tour.',
                'ticket_url' => 'https://www.passline.com/eventos/heyoon-seriously-on-tour-in-rio-de-janeiro',
            ],
            [
                'title' => 'HEYOON - Seriously on Tour',
                'group_name' => 'HEYOON',
                'event_date' => '2027-01-24',
                'event_time' => '19:00:00',
                'city' => 'São Paulo - SP',
                'location' => 'Fabrique Club',
                'description' => 'Apresentação da turnê Seriously on Tour.',
                'ticket_url' => 'https://www.passline.com/eventos/heyoon-seriously-on-tour-in-sao-paulo',
            ],
            [
                'title' => 'BABYMONSTER - WORLD TOUR CHOOM',
                'group_name' => 'BABYMONSTER',
                'event_date' => '2027-03-18',
                'event_time' => null,
                'city' => 'São Paulo - SP',
                'location' => 'Suhai Music Hall',
                'description' => 'Show da turnê mundial CHOOM. Confira os horários e informações na página de ingressos.',
                'ticket_url' => 'https://www.ticketmaster.com.br/event/babymonster-sao-paulo',
            ],
            [
                'title' => 'BABYMONSTER - WORLD TOUR CHOOM',
                'group_name' => 'BABYMONSTER',
                'event_date' => '2027-03-19',
                'event_time' => null,
                'city' => 'São Paulo - SP',
                'location' => 'Suhai Music Hall',
                'description' => 'Data adicional da turnê mundial CHOOM. Confira os horários e informações na página de ingressos.',
                'ticket_url' => 'https://www.ticketmaster.com.br/event/babymonster-sao-paulo',
            ],
        ];

        foreach ($eventos as $evento) {
            Event::firstOrCreate(
                [
                    'title' => $evento['title'],
                    'event_date' => $evento['event_date'],
                    'city' => $evento['city'],
                ],
                $evento
            );
        }

        // PUBLICAÇÕES DE EXEMPLO

        $usuario = User::first();

        if ($usuario) {
            $publicacoes = [
                '💗 Oi, comunidade LUMI! Qual grupo de K-pop vocês estão ouvindo hoje?',
                '🎧 Qual música de K-pop vocês nunca enjoam de escutar? Quero conhecer novas recomendações!',
                '✨ Se vocês pudessem ir a qualquer show de K-pop, qual escolheriam?',
                '🌷 Vamos movimentar a comunidade! Contem qual foi o primeiro grupo de K-pop que vocês conheceram.',
                '🎤 Qual comeback vocês estão esperando ansiosamente? Compartilhem suas expectativas!',
            ];

            foreach ($publicacoes as $conteudo) {
                Post::firstOrCreate([
                    'user_id' => $usuario->id,
                    'content' => $conteudo,
                ]);
            }
        }
    }
}