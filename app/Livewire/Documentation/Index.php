<?php

namespace App\Livewire\Documentation;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeTab = 'general';

    public string $activeTopic = 'overview';

    public array $documentation = [
        'general' => [
            'label' => 'Généralités',
            'icon' => 'la-info-circle',
            'topics' => [
                'overview' => [
                    'title' => 'Présentation de l’application',
                    'content' => "Bienvenue dans la documentation de l'application.\n\nCette documentation présente les différents modules, fonctionnalités et procédures d'utilisation.",
                ],
                'navigation' => [
                    'title' => 'Navigation',
                    'content' => "Cette rubrique explique comment naviguer dans les différents menus de l'application.",
                ],
            ],
        ],

        'administration' => [
            'label' => 'Administration',
            'icon' => 'la-cogs',
            'topics' => [
                'users' => [
                    'title' => 'Gestion du personnel',
                    'content' => "Cette rubrique explique comment gérer les utilisateurs et les informations du personnel.",
                ],
                'roles' => [
                    'title' => 'Rôles et permissions',
                    'content' => "Cette rubrique présente la gestion des rôles et des permissions d'accès aux fonctionnalités.",
                ],
                'settings' => [
                    'title' => 'Paramètres',
                    'content' => "Cette rubrique présente les différents paramètres de configuration de l'application.",
                ],
            ],
        ],

        'projects' => [
            'label' => 'Projets',
            'icon' => 'la-project-diagram',
            'topics' => [
                'management' => [
                    'title' => 'Gestion des projets',
                    'content' => "Cette rubrique explique comment créer, modifier et suivre les projets.",
                    'video' => 'https://www.youtube.com/embed/your-video-id', 
                ],
                'activities' => [
                    'title' => 'Suivi des activités',
                    'content' => "Cette rubrique explique comment déclarer et consulter les activités liées aux projets.",
                ],
            ],
        ],

        'reports' => [
            'label' => 'Rapports',
            'icon' => 'la-chart-bar',
            'topics' => [
                'monthly' => [
                    'title' => 'Rapports mensuels',
                    'content' => "Cette rubrique présente la consultation et le suivi des rapports mensuels.",
                ],
            ],
        ],
    ];

    public function selectTab(string $tab): void
    {
        if (!isset($this->documentation[$tab])) {
            return;
        }

        $this->activeTab = $tab;

        $this->activeTopic = array_key_first(
            $this->documentation[$tab]['topics']
        );
    }

    public function selectTopic(string $topic): void
    {
        if (!isset($this->documentation[$this->activeTab]['topics'][$topic])) {
            return;
        }

        $this->activeTopic = $topic;
    }

    public function render()
    {
        return view('livewire.documentation.index', [
            'activeContent' => $this->documentation[$this->activeTab]['topics'][$this->activeTopic] ?? null,
        ]);
    }
}